<?php
/**
 * Capabilities definition for the DB Optimizer tool plugin.
 *
 * @package    tool_dboptimizer
 * @copyright  2024 John Mulama
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer
 */

defined('MOODLE_INTERNAL') || die();

$capabilities = [

    // Allows viewing the DB Optimizer dashboard and reports.
    'tool/dboptimizer:view' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'admin'   => CAP_ALLOW
        ],
        'description' => 'Allow users to view the DB Optimizer dashboard, table analysis, index recommendations, query insights, and health reports.'
    ],

    // Allows running database optimizations, including table analysis, index creation, and orphan record cleanup.
    'tool/dboptimizer:runoptimizations' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'admin' => CAP_ALLOW
        ],
        'riskbitmask' => RISK_DATALOSS | RISK_CONFIG,
        'description' => 'Allow users to run database optimization tasks, including table cleanup, index optimization, and orphan record removal.'
    ],

    // Allows managing plugin settings such as scheduler and frequency.
    'tool/dboptimizer:managesettings' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'admin' => CAP_ALLOW
        ],
        'riskbitmask' => RISK_CONFIG,
        'description' => 'Allow users to manage DB Optimizer plugin settings, including scheduler configuration and optimization preferences.'
    ],

    // Allows configuring and scheduling automated database optimization tasks.
    'tool/dboptimizer:scheduletasks' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'admin' => CAP_ALLOW
        ],
        'riskbitmask' => RISK_CONFIG,
        'description' => 'Allow users to schedule automated database optimization tasks using Moodle cron.'
    ],

];
