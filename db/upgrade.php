<?php
/**
 * Upgrade functions for the DB Optimizer tool plugin.
 *
 * @package    tool_dboptimizer
 * @copyright  2024 John Mulama
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Upgrade function for the tool_dboptimizer plugin.
 *
 * @param int $oldversion The old version of the plugin
 * @return bool Result of success or failure
 */
function xmldb_tool_dboptimizer_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    // Example: Upgrade steps for future versions.
    // Replace with actual steps when a new version is released.
    
    if ($oldversion < 2024111500) {
        // Initial release upgrade step (could be used to create default config values, if needed).
        // No changes needed for first release, but this block is required for future-proofing.
    }

    // Example for future upgrade:
    // if ($oldversion < 2025010100) {
    //     // Add a new field to existing table.
    //     $table = new xmldb_table('tool_dboptimizer');
    //     $field = new xmldb_field('newfield', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, 'defaultvalue', 'timemodified');
    //     if (!$dbman->field_exists($table, $field)) {
    //         $dbman->add_field($table, $field);
    //     }
    //     upgrade_plugin_savepoint(true, 2025010100, 'tool', 'dboptimizer');
    // }

    return true;
}
