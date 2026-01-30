<?php
defined('MOODLE_INTERNAL') || die();

function tool_dboptimizer_extend_admin_navigation(\settings_navigation $navigation, \context_system $context) {
    if (has_capability('tool/dboptimizer:view', $context)) {
        $url = new moodle_url('/admin/tool/dboptimizer/index.php');
        $mainnode = $navigation->add(get_string('pluginname', 'tool_dboptimizer'), $url, 'tool_dboptimizer');

        $mainnode->add(get_string('overview', 'tool_dboptimizer'), $url, 'tool_dboptimizer_overview');
        $mainnode->add(get_string('table_analysis', 'tool_dboptimizer'),
            new moodle_url($url, ['action' => 'table_analysis']),
            'tool_dboptimizer_table_analysis'
        );

        if (has_capability('tool/dboptimizer:runoptimizations', $context)) {
            $mainnode->add(get_string('orphan_cleanup', 'tool_dboptimizer'),
                new moodle_url($url, ['action' => 'orphan_cleanup']),
                'tool_dboptimizer_orphan_cleanup'
            );
        }
    }
}

function tool_dboptimizer_get_extra_scheduled_tasks() {
    return [[
        'classname' => 'tool_dboptimizer\task\optimize_task',
        'blocking' => 0,
        'minute' => '5',
        'hour' => '3',
        'day' => '*',
        'month' => '*',
        'dayofweek' => '*',
    ]];
}

function tool_dboptimizer_run_full_optimization($cleanupOrphans = false) {
    global $CFG;
    require_once($CFG->dirroot . '/admin/tool/dboptimizer/classes/task/optimize_task.php');

    $task = new tool_dboptimizer\task\optimize_task();

    $results = [
        'status' => 'fail',
        'message' => '',
        'dbsizebefore' => 0,
        'dbsizeafter' => 0,
        'savings' => 0,
        'cleanedrecords' => 0,
    ];

    try {
        $results['dbsizebefore'] = $task->get_database_size();
        $task->optimize_all_tables();

        if ($cleanupOrphans) {
            $results['cleanedrecords'] = $task->cleanup_orphan_records();
        }

        $results['dbsizeafter'] = $task->get_database_size();
        $results['savings'] = $results['dbsizebefore'] - $results['dbsizeafter'];
        $results['status'] = 'success';
        $results['message'] = 'Optimization completed';

    } catch (Throwable $e) {
        $results['message'] = $e->getMessage();
    }

    return $results;
}

function tool_dboptimizer_get_table_analysis() {
    global $DB, $CFG;

    $tablesdata = [];
    $dbtype = $DB->get_dbfamily();

    if (in_array($dbtype, ['mysql', 'mariadb'])) {
        $sql = "SELECT table_name, data_length, index_length, data_free, table_rows
                FROM information_schema.tables
                WHERE table_schema = :db AND table_name LIKE :p";
        $records = $DB->get_records_sql($sql, [
            'db' => $DB->get_db_name(),
            'p' => $CFG->prefix . '%'
        ]);

        foreach ($records as $r) {
            $tablesdata[] = (object)[
                'name' => $r->table_name,
                'size' => $r->data_length + $r->index_length,
                'rows' => $r->table_rows,
                'overhead' => $r->data_free,
            ];
        }
    }

    return $tablesdata;
}

function tool_dboptimizer_get_orphan_records() {
    global $DB;
    $orphans = [];

    $sql = "SELECT ue.id
            FROM {user_enrolments} ue
            LEFT JOIN {user} u ON u.id = ue.userid
            WHERE u.id IS NULL";

    foreach ($DB->get_records_sql($sql) as $r) {
        $orphans[] = (object)[
            'table' => 'mdl_user_enrolments',
            'id' => $r->id,
            'description' => 'User enrolment references missing user'
        ];
    }

    return $orphans;
}

function tool_dboptimizer_perform_orphan_cleanup(array $orphans) {
    global $DB;

    $result = [
        'success' => true,
        'cleanedcount' => 0,
        'errors' => [],
    ];

    foreach ($orphans as $o) {
        if ($DB->delete_records($o->table, ['id' => $o->id])) {
            $result['cleanedcount']++;
        }
    }

    return $result;
}

function tool_dboptimizer_get_health_summary() {
    $summary = (object)[
        'status' => 'OK',
        'issues' => [],
        'overallstatus' => 'GOOD'
    ];

    $orphans = count(tool_dboptimizer_get_orphan_records());
    if ($orphans > 0) {
        $summary->issues[] = "Orphan records detected: {$orphans}";
        $summary->overallstatus = 'WARNING';
    }

    return $summary;
}
