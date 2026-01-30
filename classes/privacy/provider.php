<?php
/**
 * Privacy provider for the tool_dboptimizer plugin.
 *
 * @package    tool_dboptimizer
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

namespace tool_dboptimizer\privacy;

defined('MOODLE_INTERNAL') || die();


/**
 *  Privacy provider for DB Optimizer tool. For privacy, we need to declare what data is handled.
 *  This plugin does not directly store personal user data. It analyzes database structure and performance.
 *  However, some analysis might indirectly touch upon tables containing user data (e.g., mdl_user).
 *  It does not export, delete, or retrieve identifiable user data for its own purposes.
 *  Therefore, it mainly acts as a system utility rather than a data controller/processor.
 */
class provider implements \core_privacy\local\request\plugin\provider {

    /**
     * Get the list of all personal data that your plugin stores.
     *
     * @param  int $userid The user to export data for.
     * @return \core_privacy\local\request\plugin\area[]
     */
    public static function get_contexts_for_userid(int $userid) : array {
        // The DB Optimizer tool primarily deals with system-level database information
        // and does *not* store personal user data directly. Therefore, there are no
        // contexts for which a user's ID would be relevant for data export/deletion.
        return [];
    }

    /**
     * Returns the name of the component being processed.
     *
     * @return string
     */
    public static function get_component_name() : string {
        return 'tool_dboptimizer';
    }

    /**
     * Export all personal data for the given user.
     *
     * Given a user, all personal data for the user in this plugin will be exported
     * as an array of {@see \core_privacy\local\request\plugin\data_request} objects.
     *
     * @param   int $userid The user to export data for.
     * @return  \core_privacy\local\request\plugin\data_request[]
     */
    public static function export_user_data(int $userid) : array {
        // This plugin does not store personal user data. No data to export.
        return [];
    }

    /**
     * Delete all personal data for the given user.
     *
     * @param   int $userid The user to delete data for.
     */
    public static function delete_user_data(int $userid) {
        // This plugin does not store personal user data. Nothing to delete.
    }

    /**
     * Delete all data for the given context.
     *
     * @param   \context $context
     */
    public static function delete_data_for_context(\context $context) {
        // This plugin does not store data associated with specific Moodle contexts.
    }

    /**
     * Returns a list of capability names that are checked by the plugin
     * when managing personal data.
     *
     * @return string[] The list of capability names.
     */
    public static function get_capabilities() : array {
        // The DB Optimizer works at a system level and does not interact with user personal data
        // such that a specific capability for managing personal data would be required.
        // Its capabilities are for viewing system health and running optimizations.
        return [
            'tool/dboptimizer:view',
            'tool/dboptimizer:runoptimizations',
            'tool/dboptimizer:managesettings',
            'tool/dboptimizer:scheduletasks'
        ];
    }

    /**
     * Returns the time that a user's data was last modified in this plugin.
     *
     * @param   int $userid The user to check data for.
     * @return  int Unix timestamp, or 0 if no data for the user.
     */
    public static function get_user_last_modified(int $userid) : int {
        // This plugin does not store or modify user-specific data, so it effectively never modifies user data.
        return 0; // No user data modified by this plugin.
    }
}
