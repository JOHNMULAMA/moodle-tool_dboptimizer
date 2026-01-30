<?php
/**
 * Language strings for the dboptimizer tool plugin.
 *
 * @package    tool_dboptimizer
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer
 */

$string['pluginname'] = 'DB Optimizer';

// Capabilities
$string['tool/dboptimizer:view'] = 'View DB Optimizer pages';
$string['tool/dboptimizer:runoptimizations'] = 'Run database optimization tasks';
$string['tool/dboptimizer:managesettings'] = 'Manage DB Optimizer settings';
$string['tool/dboptimizer:scheduletasks'] = 'Schedule DB Optimizer tasks';

// General
$string['dboptimizer_settings'] = 'DB Optimizer Settings';
$string['dboptimizer_description'] = 'A powerful tool to analyze, optimize, and maintain your Moodle database for optimal performance.';
$string['overview'] = 'Overview';
$string['table_analysis'] = 'Table Analysis';
$string['index_recommendations'] = 'Index Recommendations';
$string['query_insights'] = 'Query Performance Insights';
$string['orphan_cleanup'] = 'Orphan Records Cleanup';
$string['scheduled_maintenance'] = 'Scheduled Maintenance';
$string['health_reports'] = 'Health Reports';
$string['run_optimization'] = 'Run Optimization';
$string['optimize_tables'] = 'Optimize Tables';
$string['create_missing_indexes'] = 'Create Missing Indexes';
$string['cleanup_orphans'] = 'Cleanup Orphan Records';
$string['analyze_and_optimize_db'] = 'Analyze and Optimize Database';

// Notifications / Messages
$string['optimization_complete'] = 'Database optimization complete!';
$string['optimization_success'] = 'Database optimization completed successfully.';
$string['optimization_fail'] = 'Database optimization failed.';
$string['error_optimization_failed'] = 'Database optimization failed. Please check logs for details.';
$string['no_orphan_records'] = 'No orphan records found.';
$string['records_cleaned_up'] = '{$a} orphan records cleaned up.';
$string['orphancleanup_success'] = 'Orphan records cleanup completed successfully.';
$string['orphancleanup_fail'] = 'Failed to cleanup orphan records.';

// Confirmations
$string['confirm_cleanup'] = 'Are you sure you want to clean up orphan records? This action cannot be undone.';
$string['confirm_optimize'] = 'Are you sure you want to run the database optimization? This might temporarily impact performance.';

// Settings
$string['setting_enable_scheduler'] = 'Enable Scheduled Optimizations';
$string['setting_enable_scheduler_desc'] = 'Enable or disable automatic scheduled database optimization tasks.';
$string['setting_schedule_frequency'] = 'Schedule Frequency';
$string['setting_schedule_frequency_desc'] = 'How often should the optimization tasks run?';
$string['setting_last_run'] = 'Last Optimization Run';
$string['setting_next_run'] = 'Next Scheduled Run';

// Reports
$string['report_title_last_run'] = 'Last Optimization Report';
$string['report_title_summary'] = 'Database Health Summary';
$string['view_detailed_report'] = 'View Detailed Report';
$string['no_data_available'] = 'No data available for this section yet. Run an analysis first.';

// Table Analysis
$string['table_name'] = 'Table Name';
$string['table_size'] = 'Size';
$string['table_rows'] = 'Rows';
$string['table_overhead'] = 'Overhead';
$string['recommended_action'] = 'Recommended Action';
$string['current_indexes'] = 'Current Indexes';
$string['recommended_indexes'] = 'Recommended Indexes';
$string['query_text'] = 'Query Text';
$string['execution_time'] = 'Execution Time';
$string['date_time'] = 'Date/Time';
$string['orphan_table'] = 'Orphan Table';
$string['orphan_id'] = 'Orphan ID';
$string['run_full_analysis'] = 'Run Full Analysis';
$string['database_size_before'] = 'DB Size Before';
$string['database_size_after'] = 'DB Size After';
$string['optimization_savings'] = 'Savings';

// Health / Status
$string['db_status_ok'] = 'Database status is GOOD.';
$string['db_status_warning'] = 'Database status has WARNINGS. Review recommendations.';
$string['db_status_critical'] = 'Database status is CRITICAL. Immediate action required!';

// Permissions / Errors
$string['nopermission'] = 'You do not have permission to perform this action.';
$string['nopermissiontodelete'] = 'You do not have permission to run optimizations or delete records.';
$string['notconfigured'] = 'Not configured';
$string['status'] = 'Status';

// SQLite / Info placeholders
$string['na_sqlite_noinfo'] = 'N/A (SQLite / No info available)';
$string['ok'] = 'OK';

// Developer info
$string['developer'] = 'Developed by John Mulama - Senior Software Engineer';
$string['developer_email'] = 'johnmulama001@gmail.com';

// Scheduled Task
$string['scheduledtask_name'] = 'DB Optimizer Scheduled Task';
$string['scheduledtask_description'] = 'Performs routine database analysis and optimization.';
