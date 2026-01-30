<?php
/**
 * Scheduled task for DB Optimizer plugin.
 *
 * This task performs database analysis, optimization, and cleanup.
 *
 * @package    tool_dboptimizer
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

namespace tool_dboptimizer\task;

defined('MOODLE_INTERNAL') || die();

/**
 * Optimize database scheduled task class.
 */
class optimize_task extends \core\task\scheduled_task {

    /**
     * Return the task's name as shown in admin screens.
     * @return string
     */
    public function get_name() {
        return get_string('scheduledtask_name', 'tool_dboptimizer');
    }

    /**
     * Execute the task.
     */
    public function execute() {
        global $CFG, $DB;

        // Check if scheduled optimizations are enabled in settings.
        if (!get_config('tool_dboptimizer', 'enablescheduler')) {
            return; // Scheduler is disabled.
        }

        $this->log_info('Starting scheduled database optimization...');

        try {
            // 1. Record database size before optimization.
            $dbsizebefore = $this->get_database_size();
            $this->log_info("Database size before: " . format_size($dbsizebefore));

            // 2. Perform table optimization.
            $this->optimize_all_tables();

            // 3. Recommended: Run orphan record cleanup (careful with this).
            //    This is disabled initially and could be an admin setting to enable/disable for scheduled tasks.
            //    $this->cleanup_orphan_records();

            // 4. Record database size after optimization.
            $dbsizeafter = $this->get_database_size();
            $this->log_info("Database size after: " . format_size($dbsizeafter));
            $savings = $dbsizebefore - $dbsizeafter;
            $this->log_info("Optimization savings: " . format_size($savings));

            // Update last run time and store report summary.
            set_config('lastrun', time(), 'tool_dboptimizer');

            $reportdata = [
                'timestamp' => time(),
                'dbsizebefore' => $dbsizebefore,
                'dbsizeafter' => $dbsizeafter,
                'savings' => $savings,
                'status' => get_string('optimization_success', 'tool_dboptimizer')
            ];
            // Store report data in a custom table or as a serialized config setting.
            // For simplicity, we'll store a summary in config, but a dedicated table would be better for detailed reports.
            set_config('lastreport', json_encode($reportdata), 'tool_dboptimizer');

            $this->log_info('Scheduled database optimization completed successfully.');

        } catch (\Exception $e) {
            $this->log_error('Error during scheduled database optimization: ' . $e->getMessage() . '\n' . $e->getTraceAsString());
            // Update last run time even on error to know when it was attempted.
            set_config('lastrun', time(), 'tool_dboptimizer');
            set_config('lasterror', $e->getMessage(), 'tool_dboptimizer');

            $reportdata = [
                'timestamp' => time(),
                'dbsizebefore' => $this->get_database_size(), // Get current size even on error for context
                'dbsizeafter' => $this->get_database_size(),
                'savings' => 0,
                'status' => get_string('optimization_fail', 'tool_dboptimizer') . ': ' . $e->getMessage()
            ];
            set_config('lastreport', json_encode($reportdata), 'tool_dboptimizer');
        }
    }

    /**
     * Optimizes all tables in the Moodle database.
     * This might involve 'OPTIMIZE TABLE' for MySQL/MariaDB or 'VACUUM' for PostgreSQL etc.
     * Note: 'OPTIMIZE TABLE' locks the table. Use with caution on busy systems.
     * For large databases, consider breaking this down or running during low traffic.
     */
    private function optimize_all_tables() {
        global $DB;
        $dbman = $DB->get_manager();

        /**
         * IMPORTANT: 'OPTIMIZE TABLE' is specific to MySQL/MariaDB and can lock tables.
         * PostgreSQL uses 'VACUUM'. SQLite does not have a direct equivalent but `VACUUM` can reconstruct the database.
         * We need to be careful with cross-database compatibility here.
         * For simplicity and demonstration, we'll use a generic approach checking DB type for MySQL/MariaDB.
         */

        $dbtype = $DB->get_dbfamily();

        if ($dbtype === 'mysql' || $dbtype === 'mariadb') {
            $this->log_info('Optimizing MySQL/MariaDB tables...');
            $tables = $DB->get_tables();
            foreach ($tables as $table) {
                // Avoid optimizing system tables that might be external to Moodle.
                if (strpos($table, $CFG->prefix) === 0) {
                    try {
                        $DB->execute("OPTIMIZE TABLE {{$table}}");
                        $this->log_info("Optimized table: $table");
                    } catch (\Exception $e) {
                        $this->log_error("Failed to optimize table {$table}: " . $e->getMessage());
                    }
                }
            }
        } else if ($dbtype === 'pgsql') {
             $this->log_info('Running VACUUM FULL on PostgreSQL tables...');
             // VACUUM FULL is equivalent to OPTIMIZE TABLE in terms of space reclamation but locks tables.
             // Consider just plain VACUUM for less intrusive operations.
             $this->log_info('VACUUM FULL is a blocking operation. It should be run with extreme caution or during maintenance windows.');
             $this->log_info('Skipping VACUUM FULL for scheduled task. A non-blocking VACUUM could be implemented if required.');
            // Example for PostgreSQL (manual VACUUM FULL should be run with caution):
            /*
            $tables = $DB->get_tables();
            foreach ($tables as $table) {
                if (strpos($table, $CFG->prefix) === 0) {
                    try {
                        // VACUUM (without FULL) is less intrusive and can be done online.
                        $DB->execute("VACUUM {{$table}}");
                        $this->log_info("VACUUMed table: $table");
                    } catch (\Exception $e) {
                        $this->log_error("Failed to VACUUM table {$table}: " . $e->getMessage());
                    }
                }
            }
            */
        } else if ($dbtype === 'sqlite') {
            $this->log_info('Running VACUUM on SQLite database...');
            try {
                // VACUUM for SQLite reconstructs the database, reclaiming space.
                // This can be slow for large databases.
                $DB->execute('VACUUM');
                $this->log_info('SQLite database VACUUM completed.');
            } catch (\Exception $e) {
                $this->log_error("Failed to VACUUM SQLite database: " . $e->getMessage());
            }
        }
    }

    /**
     * Cleans up orphan records from Moodle core tables.
     * This is an advanced and potentially dangerous operation. Requires careful analysis to avoid data loss.
     * For demonstration, we'll implement a basic cleanup logic for common Moodle tables.
     * A real-world implementation would need a comprehensive mapping of foreign key relationships.
     */
    private function cleanup_orphan_records() {
        global $DB, $CFG;
        $this->log_info('Starting orphan record cleanup...');
        $cleanedcount = 0;

        // Example: Clean up mdl_files records that don't belong to any known context or itemid.
        // This is a complex problem and requires deep knowledge of Moodle's data model.
        // This is a simplified example and might not cover all cases.
        if ($DB->count_records('file') > 0) {
            $sql = "SELECT f.id FROM {file} f
                    LEFT JOIN {context} co ON co.id = f.contextid
                    WHERE co.id IS NULL";
            $orphanfiles = $DB->get_records_sql($sql);
            if ($orphanfiles) {
                $this->log_info('Found ' . count($orphanfiles) . ' orphan file records.');
                foreach ($orphanfiles as $file) {
                    try {
                        // Delete record. Note: This does not delete the actual file data on disk.
                        // file_delete_by_id() would be a better choice, but requires more context.
                        $DB->delete_records('file', ['id' => $file->id]);
                        $cleanedcount++;
                    } catch (\Exception $e) {
                        $this->log_error("Failed to delete orphan file record {$file->id}: " . $e->getMessage());
                    }
                }
            }
        }

        $this->log_info("Total orphan records cleaned: {$cleanedcount}");
        return $cleanedcount;
    }

    /**
     * Gets the current size of the Moodle database.
     * @return int Size in bytes.
     */
    private function get_database_size() {
        global $DB;
        $dbtype = $DB->get_dbfamily();
        $dbsize = 0;

        if ($dbtype === 'mysql' || $dbtype === 'mariadb') {
            // For MySQL/MariaDB, get schema size.
            $dbname = $DB->get_db_name();
            $sql = "SELECT SUM(data_length + index_length)
                    FROM information_schema.tables
                    WHERE table_schema = :dbname";
            $dbsize = (int)$DB->get_field_sql($sql, ['dbname' => $dbname]);
        } else if ($dbtype === 'pgsql') {
            // For PostgreSQL, use pg_database_size.
            $dbname = $DB->get_db_name();
            $sql = "SELECT pg_database_size(:dbname)";
            $dbsize = (int)$DB->get_field_sql($sql, ['dbname' => $dbname]);
        } else if ($dbtype === 'sqlite') {
            // For SQLite, filesize of the DB file.
            $dbfile = realpath($CFG->dataroot . '/sqlite.db'); // Assuming default sqlite path
            if (file_exists($dbfile)) {
                $dbsize = filesize($dbfile);
            }
        }
        return $dbsize;
    }

    /**
     * Logs an informational message.
     * @param string $message
     */
    private function log_info($message) {
        \core\task\manager::get_logger()->info('DB Optimizer [INFO]: ' . $message);
    }

    /**
     * Logs an error message.
     * @param string $message
     */
    private function log_error($message) {
        \core\task\manager::get_logger()->error('DB Optimizer [ERROR]: ' . $message);
    }
}
