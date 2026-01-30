<?php
/**
 * Admin settings for the dboptimizer tool plugin.
 *
 * @package    tool_dboptimizer
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer
 */

defined('MOODLE_INTERNAL') || die();

// Include adminlib to ensure admin_setting_* classes are available
require_once($CFG->libdir . '/adminlib.php');

// Define constants for schedule intervals if they are not already defined
defined('MINSECS')   || define('MINSECS', 60);
defined('HOURSECS')  || define('HOURSECS', 3600);
defined('DAYSECS')   || define('DAYSECS', 86400);
defined('WEEKSECS')  || define('WEEKSECS', 604800);
defined('MONTHSECS') || define('MONTHSECS', 2592000);

if ($ADMIN->fulltree) {

    // Create a new settings page for DB Optimizer
    $settings = new admin_settingpage(
        'tool_dboptimizer_settings',
        get_string('dboptimizer_settings', 'tool_dboptimizer')
    );

    // Scheduled Optimization Settings Heading
    $settings->add(new admin_setting_heading(
        'tool_dboptimizer_scheduled_heading',
        get_string('scheduled_maintenance', 'tool_dboptimizer'),
        get_string('setting_enable_scheduler_desc', 'tool_dboptimizer')
    ));

    // Enable/Disable Scheduled Optimizations
    $settings->add(new admin_setting_configcheckbox(
        'tool_dboptimizer/enablescheduler',
        get_string('setting_enable_scheduler', 'tool_dboptimizer'),
        get_string('setting_enable_scheduler_desc', 'tool_dboptimizer'),
        0
    ));

    // Scheduled Frequency Selection
    $frequencies = [
        MINSECS   => 'Every minute (for testing)',
        HOURSECS  => 'Hourly',
        DAYSECS   => 'Daily (Recommended)',
        WEEKSECS  => 'Weekly',
        MONTHSECS => 'Monthly'
    ];

    $settings->add(new admin_setting_configselect(
        'tool_dboptimizer/schedulefrequency',
        get_string('setting_schedule_frequency', 'tool_dboptimizer'),
        get_string('setting_schedule_frequency_desc', 'tool_dboptimizer'),
        DAYSECS,
        $frequencies
    ));

    // Display Last Run Time using admin_setting_heading instead of statictext
    $lastrun = get_config('tool_dboptimizer', 'lastrun');
    $lastrunstring = $lastrun ? userdate($lastrun) : get_string('no_data_available', 'tool_dboptimizer');

    $settings->add(new admin_setting_heading(
        'tool_dboptimizer_last_run_display',
        get_string('setting_last_run', 'tool_dboptimizer'),
        $lastrunstring
    ));

    // Report Settings Heading
    $settings->add(new admin_setting_heading(
        'tool_dboptimizer_report_heading',
        get_string('report_settings', 'tool_dboptimizer'),
        get_string('report_settings_desc', 'tool_dboptimizer')
    ));

    // Report Retention Period
    $reportoptions = [
        7  => '7 Days',
        30 => '30 Days',
        90 => '90 Days',
        0  => 'Indefinitely'
    ];

    $settings->add(new admin_setting_configselect(
        'tool_dboptimizer/reportretention',
        get_string('setting_report_retention', 'tool_dboptimizer'),
        get_string('setting_report_retention_desc', 'tool_dboptimizer'),
        30,
        $reportoptions
    ));

    // Add the settings page under the "Development" category
    $ADMIN->add('development', $settings);
}
