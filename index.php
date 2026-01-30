<?php
/**
 * Main administration page for the dboptimizer tool plugin.
 *
 * @package    tool_dboptimizer
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

require_once('../../config.php');
require_once($CFG->dirroot . '/admin/tool/dboptimizer/lib.php');
require_once($CFG->libdir . '/adminlib.php');

// Require login and capabilities
require_login();
$context = context_system::instance();
require_capability('tool/dboptimizer:view', $context);

// Admin navigation setup
admin_externalpage_setup('tool_dboptimizer', '', null, '', ['pagecssurl' => new moodle_url('/admin/tool/dboptimizer/styles.css')]);

$action = optional_param('action', 'overview', PARAM_ALPHANUMEXT);
$confirm = optional_param('confirm', 0, PARAM_INT);

// Page header rendering
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('pluginname', 'tool_dboptimizer'));

echo '<div class="tool_dboptimizer_container">';

// Process actions if confirmed
if ($confirm) {
    require_sesskey(); // Crucial security check for any data-modifying action
    if (has_capability('tool/dboptimizer:runoptimizations', $context)) {
        if ($action === 'optimize_tables') {
            $results = tool_dboptimizer_run_full_optimization(false);
            if ($results['success']) {
                
                $report = tool_dboptimizer_get_last_report();
                if ($report) {
                   $message = get_string('optimization_success', 'tool_dboptimizer') . '<br>';
                   $message .= get_string('database_size_before', 'tool_dboptimizer') . ': ' . format_size($report->dbsizebefore) . '<br>';
                   $message .= get_string('database_size_after', 'tool_dboptimizer') . ': ' . format_size($report->dbsizeafter) . '<br>';
                   $message .= get_string('optimization_savings', 'tool_dboptimizer') . ': ' . format_size($report->savings);
                   echo $OUTPUT->notification($message, 'notifysuccess');
                } else {
                    echo $OUTPUT->notification(get_string('optimization_success', 'tool_dboptimizer'), 'notifysuccess');
                }

            } else {
                echo $OUTPUT->notification($results['message'], 'notifyproblem');
            }
        } else if ($action === 'cleanup_orphans') {
            // Get current potential orphan records again before cleanup
            $orphans = tool_dboptimizer_get_orphan_records();
            if (empty($orphans)) {
                echo $OUTPUT->notification(get_string('no_orphan_records', 'tool_dboptimizer'), 'notifysuccess');
            } else {
                $results = tool_dboptimizer_perform_orphan_cleanup($orphans);
                if ($results['success']) {
                    echo $OUTPUT->notification($results['message'], 'notifysuccess');
                } else {
                    echo $OUTPUT->notification($results['message'], 'notifyproblem');
                }
            }
        }
    } else {
        // User does not have capability to run optimizations.
        echo $OUTPUT->notification(get_string('nopermissiontodelete', 'error'), 'notifyproblem');
    }
    // Redirect to avoid re-submission upon refresh
    redirect(new moodle_url('/admin/tool/dboptimizer/index.php', ['action' => $action]));
}

// Display sections based on action parameter
switch ($action) {
    case 'overview':
        echo '<h2>' . s(get_string('overview', 'tool_dboptimizer')) . '</h2>';
        echo '<p>' . s(get_string('dboptimizer_description', 'tool_dboptimizer')) . '</p>';

        echo '<h3>' . s(get_string('report_title_summary', 'tool_dboptimizer')) . '</h3>';
        $healthsummary = tool_dboptimizer_get_health_summary();
        echo '<div class="dboptimizer_health_summary dboptimizer_status_' . strtolower($healthsummary->overallstatus) . '">';
        echo '<strong>' . s($healthsummary->status) . '</strong>';
        if (!empty($healthsummary->issues)) {
            echo '<ul>';
            foreach ($healthsummary->issues as $issue) {
                echo '<li>' . s($issue) . '</li>';
            }
            echo '</ul>';
        }
        echo '</div>';

        echo '<h3>' . s(get_string('run_optimization', 'tool_dboptimizer')) . '</h3>';
        echo '<p>' . s(get_string('analyze_and_optimize_db', 'tool_dboptimizer')) . '</p>';
        if (has_capability('tool/dboptimizer:runoptimizations', $context)) {
            $options = [
                'action' => 'optimize_tables',
                'confirm' => 1,
                'sesskey' => sesskey()
            ];
            $url = new moodle_url('/admin/tool/dboptimizer/index.php', $options);
            echo $OUTPUT->confirm(
                get_string('confirm_optimize', 'tool_dboptimizer'),
                $url,
                new moodle_url('/admin/tool/dboptimizer/index.php', ['action' => 'overview'])
            );
        } else {
            echo $OUTPUT->notification(get_string('nopermission', 'error'), 'notifyproblem');
        }
        
        echo '<h3>' . s(get_string('report_title_last_run', 'tool_dboptimizer')) . '</h3>';
        $lastreport = tool_dboptimizer_get_last_report();
        if ($lastreport) {
            echo '<table class="generaltable dboptimizer_report_table">';
            echo '<tr><th>' . s(get_string('date_time', 'tool_dboptimizer')) . '</th><td>' . s(userdate($lastreport->timestamp)) . '</td></tr>';
            echo '<tr><th>' . s(get_string('database_size_before', 'tool_dboptimizer')) . '</th><td>' . s(format_size($lastreport->dbsizebefore)) . '</td></tr>';
            echo '<tr><th>' . s(get_string('database_size_after', 'tool_dboptimizer')) . '</th><td>' . s(format_size($lastreport->dbsizeafter)) . '</td></tr>';
            echo '<tr><th>' . s(get_string('optimization_savings', 'tool_dboptimizer')) . '</th><td>' . s(format_size($lastreport->savings)) . '</td></tr>';
            echo '<tr><th>' . s(get_string('status', 'admin')) . '</th><td>' . s($lastreport->status) . '</td></tr>';
            echo '</table>';
             if (!empty($lastreport->error)) {
                echo '<p class="dboptimizer_error">Last Error: ' . s($lastreport->error) . '</p>';
            }
            // Link to detailed report if that feature was implemented with a custom table
            // echo '<p><a href="' . new moodle_url('/admin/tool/dboptimizer/index.php', ['action' => 'health_reports']) . '">' . s(get_string('view_detailed_report', 'tool_dboptimizer')) . '</a></p>';
        } else {
            echo '<p>' . s(get_string('no_data_available', 'tool_dboptimizer')) . '</p>';
        }

        echo '<h3>Current Database Size</h3>';
        echo '<p>Total Moodle Database Size: <strong>' . s(tool_dboptimizer_get_database_size_human_readable()) . '</strong></p>';

        break;

    case 'table_analysis':
        echo '<h2>' . s(get_string('table_analysis', 'tool_dboptimizer')) . '</h2>';
        $tables = tool_dboptimizer_get_table_analysis();
        if (!empty($tables)) {
            $table = new html_table();
            $table->attributes = ['class' => 'generaltable fullwidth'];
            $table->head = [
                s(get_string('table_name', 'tool_dboptimizer')),
                s(get_string('table_size', 'tool_dboptimizer')),
                s(get_string('table_rows', 'tool_dboptimizer')),
                s(get_string('table_overhead', 'tool_dboptimizer')),
                s(get_string('recommended_action', 'tool_dboptimizer'))
            ];
            foreach ($tables as $t) {
                $actionrecommendation = ($t->overhead > 0) ? 'Run OPTIMIZE TABLE' : 'OK';
                 if($t->size === 0 && $t->rows === 0 && $t->overhead === 0 ){
                     $actionrecommendation = 'N/A (SQLite/No info)'; // Handles SQLite size reporting limitation
                 }
                $table->data[] = [
                    s($t->name),
                    s(format_size($t->size)),
                    s(format_number($t->rows)),
                    s(format_size($t->overhead)),
                    s($actionrecommendation)
                ];
            }
            echo html_writer::table($table);
        } else {
            echo '<p>' . s(get_string('no_data_available', 'tool_dboptimizer')) . '</p>';
        }

        if (has_capability('tool/dboptimizer:runoptimizations', $context)) {
            $options = [
                'action' => 'optimize_tables',
                'confirm' => 1,
                'sesskey' => sesskey()
            ];
            $url = new moodle_url('/admin/tool/dboptimizer/index.php', $options);
            echo $OUTPUT->confirm(
                get_string('confirm_optimize', 'tool_dboptimizer'),
                $url,
                new moodle_url('/admin/tool/dboptimizer/index.php', ['action' => 'table_analysis'])
            );
        }
        break;

    case 'index_recommendations':
        echo '<h2>' . s(get_string('index_recommendations', 'tool_dboptimizer')) . '</h2>';
        echo '<p>This section provides recommendations for database indexes. Actual implementation requires deep database-specific query analysis.</p>';
        $recommendations = tool_dboptimizer_get_index_recommendations();
        if (!empty($recommendations)) {
            $table = new html_table();
            $table->attributes = ['class' => 'generaltable fullwidth'];
            $table->head = [
                s(get_string('table_name', 'tool_dboptimizer')),
                s(get_string('column', 'moodle')),
                s(get_string('current_indexes', 'tool_dboptimizer')),
                s(get_string('recommended_indexes', 'tool_dboptimizer')),
                s(get_string('status', 'admin'))
            ];
            foreach ($recommendations as $rec) {
                $table->data[] = [
                    s($rec->table),
                    s($rec->column),
                    s($rec->current),
                    s($rec->recommendation),
                    s($rec->status)
                ];
            }
            echo html_writer::table($table);
        } else {
            echo '<p>' . s(get_string('no_data_available', 'tool_dboptimizer')) . '</p>';
        }
        break;

    case 'query_insights':
        echo '<h2>' . s(get_string('query_insights', 'tool_dboptimizer')) . '</h2>';
        echo '<p>This section displays insights into slow or inefficient database queries. Actual data requires database monitoring setup (e.g., slow query logs).</p>';
        $insights = tool_dboptimizer_get_query_performance_insights();
        if (!empty($insights)) {
            $table = new html_table();
            $table->attributes = ['class' => 'generaltable fullwidth'];
            $table->head = [
                s(get_string('query_text', 'tool_dboptimizer')),
                s(get_string('execution_time', 'tool_dboptimizer')),
                s(get_string('occurrences', 'tool_dboptimizer')),
                s(get_string('recommendation', 'tool_dboptimizer')),
                s(get_string('date_time', 'tool_dboptimizer'))
            ];
            foreach ($insights as $insight) {
                $table->data[] = [
                    s($insight->query),
                    s($insight->executiontime),
                    s(format_number($insight->occurrences)),
                    s($insight->recommendation),
                    s($insight->date)
                ];
            }
            echo html_writer::table($table);
        } else {
            echo '<p>' . s(get_string('no_data_available', 'tool_dboptimizer')) . '</p>';
        }
        break;

    case 'orphan_cleanup':
        echo '<h2>' . s(get_string('orphan_cleanup', 'tool_dboptimizer')) . '</h2>';
        echo '<p>This tool identifies and helps clean up records that no longer have a valid parent or reference in the Moodle database. <strong>Exercise extreme caution when using this feature. Always backup your database first.</strong></p>';

        $orphans = tool_dboptimizer_get_orphan_records();
        if (!empty($orphans)) {
            echo '<p class="dboptimizer_warning">' . s(get_string('confirm_cleanup', 'tool_dboptimizer')) . '</p>';
            $table = new html_table();
            $table->attributes = ['class' => 'generaltable fullwidth'];
            $table->head = [
                s(get_string('orphan_table', 'tool_dboptimizer')),
                s(get_string('orphan_id', 'tool_dboptimizer')),
                s(get_string('description', 'tool_dboptimizer'))
            ];
            foreach ($orphans as $orphan) {
                $table->data[] = [
                    s($orphan->table),
                    s($orphan->id),
                    s($orphan->description)
                ];
            }
            echo html_writer::table($table);
            
            if (has_capability('tool/dboptimizer:runoptimizations', $context)) {
                 $options = [
                    'action' => 'cleanup_orphans',
                    'confirm' => 1,
                    'sesskey' => sesskey()
                 ];
                 $url = new moodle_url('/admin/tool/dboptimizer/index.php', $options);
                 echo $OUTPUT->confirm(
                    get_string('cleanup_orphans', 'tool_dboptimizer'),
                    $url,
                    new moodle_url('/admin/tool/dboptimizer/index.php', ['action' => 'orphan_cleanup'])
                 );
            } else {
                echo $OUTPUT->notification(get_string('nopermission', 'error'), 'notifyproblem');
            }


        } else {
            echo '<p>' . s(get_string('no_orphan_records', 'tool_dboptimizer')) . '</p>';
            echo '<p>Consider running a full analysis to refresh this data.</p>';
        }
        break;

    case 'scheduled_maintenance':
        echo '<h2>' . s(get_string('scheduled_maintenance', 'tool_dboptimizer')) . '</h2>';
        echo '<p>Configure automatic database optimization tasks. The actual scheduling is handled by Moodle cron.</p>';

        echo '<div class="dboptimizer_settings_info">';
        echo '<h3>Current Scheduled Task Status</h3>';
        $enablescheduler = get_config('tool_dboptimizer', 'enablescheduler');
        echo '<p>Scheduled Optimizations: <strong>' . ($enablescheduler ? 'Enabled' : 'Disabled') . '</strong></p>';

        $lastrun = get_config('tool_dboptimizer', 'lastrun');
        echo '<p>Last Run: <strong>' . ($lastrun ? userdate($lastrun) : get_string('no_data_available', 'tool_dboptimizer')) . '</strong></p>';

        $lasterror = get_config('tool_dboptimizer', 'lasterror');
        if (!empty($lasterror)){
            echo '<p class="dboptimizer_error">Last Error: ' . s($lasterror) . '</p>';
        }

        // Find next run time for the task
        $task = new tool_dboptimizer\task\optimize_task();
        $taskinfo = \core\task\manager::get_scheduled_task_info($task->get_classname());
        if ($taskinfo) {
            echo '<p>Next Scheduled Run: <strong>' . userdate($taskinfo->nextexecution) . '</strong></p>';
        } else {
            echo '<p>Next Scheduled Run: <strong>' . get_string('notconfigured', 'tool_dboptimizer') . '</strong></p>';
        }
        echo '</div>';

        echo '<p> <a href="' . new moodle_url('/admin/settings.php', ['section' => 'tool_dboptimizer_settings']) . '">' . s(get_string('dboptimizer_settings', 'tool_dboptimizer')) . '</a></p>';
        break;

    case 'health_reports':
        echo '<h2>' . s(get_string('health_reports', 'tool_dboptimizer')) . '</h2>';
        echo '<p>View detailed reports on database health and past optimization runs.</p>';

        echo '<h3>' . s(get_string('report_title_last_run', 'tool_dboptimizer')) . '</h3>';
        $lastreport = tool_dboptimizer_get_last_report();
        if ($lastreport) {
            echo '<table class="generaltable dboptimizer_report_table">';
            echo '<tr><th>' . s(get_string('date_time', 'tool_dboptimizer')) . '</th><td>' . s(userdate($lastreport->timestamp)) . '</td></tr>';
            echo '<tr><th>' . s(get_string('database_size_before', 'tool_dboptimizer')) . '</th><td>' . s(format_size($lastreport->dbsizebefore)) . '</td></tr>';
            echo '<tr><th>' . s(get_string('database_size_after', 'tool_dboptimizer')) . '</th><td>' . s(format_size($lastreport->dbsizeafter)) . '</td></tr>';
            echo '<tr><th>' . s(get_string('optimization_savings', 'tool_dboptimizer')) . '</th><td>' . s(format_size($lastreport->savings)) . '</td></tr>';
            echo '<tr><th>' . s(get_string('status', 'admin')) . '</th><td>' . s($lastreport->status) . '</td></tr>';
            echo '</table>';
             if (!empty($lastreport->error)) {
                echo '<p class="dboptimizer_error">Last Error: ' . s($lastreport->error) . '</p>';
            }
        } else {
            echo '<p>' . s(get_string('no_data_available', 'tool_dboptimizer')) . '</p>';
        }

        echo '<h3>' . s(get_string('report_title_summary', 'tool_dboptimizer')) . '</h3>';
        $healthsummary = tool_dboptimizer_get_health_summary();
        echo '<div class="dboptimizer_health_summary dboptimizer_status_' . strtolower($healthsummary->overallstatus) . '">';
        echo '<strong>' . s($healthsummary->status) . '</strong>';
        if (!empty($healthsummary->issues)) {
            echo '<ul>';
            foreach ($healthsummary->issues as $issue) {
                echo '<li>' . s($issue) . '</li>';
            }
            echo '</ul>';
        }
        echo '</div>';

        echo '<p>Detailed historical reports would require a dedicated database table for storing past optimization results over time.</p>';
        break;

    default:
        echo $OUTPUT->notification(get_string('error'));
        break;
}

echo '</div>';

echo '<div class="dboptimizer_footer_developer">';
echo '<p>' . s(get_string('developer', 'tool_dboptimizer')) . ' &ndash; ' . s(get_string('developer_email', 'tool_dboptimizer')) . '</p>';
echo '</div>';

echo $OUTPUT->footer();
