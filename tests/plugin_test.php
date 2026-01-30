<?php
/**
 * PHPUnit tests for the dboptimizer tool plugin.
 *
 * @package    tool_dboptimizer
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../lib.php');
require_once(__DIR__ . '/../classes/task/optimize_task.php');

/**
 * Test class for tool_dboptimizer plugin.
 */
class tool_dboptimizer_test extends advanced_testcase {

    /**
     * Setup for tests. Cleans up any config settings related to dboptimizer.
     */
    public function setUp() : void {
        parent::setUp();
        $this->resetAfterTest(true);

        set_config('lastrun', 0, 'tool_dboptimizer');
        set_config('lasterror', '', 'tool_dboptimizer');
        set_config('lastreport', '', 'tool_dboptimizer');
        set_config('enablescheduler', 0, 'tool_dboptimizer'); // Disable scheduler by default for tests
    }

    /**
     * Test if a Moodle database is available for testing.
     */
    public function test_moodle_database_is_available() {
        global $DB;
        $this->assertNotNull($DB);
        $this->assertTrue($DB->is_connected());
    }

    /**
     * Test core navigation extension.
     */
    public function test_extend_admin_navigation() {
        $this->user = $this->getDataGenerator()->create_user();
        $this->setAdminUser($this->user->id);

        $navigation = new settings_navigation();
        tool_dboptimizer_extend_admin_navigation($navigation, context_system::instance());

        $this->assertNotNull($navigation->find('tool_dboptimizer', null));
        $this->assertNotNull($navigation->find('tool_dboptimizer_overview', null));
        $this->assertNotNull($navigation->find('tool_dboptimizer_table_analysis', null));
        $this->assertNotNull($navigation->find('tool_dboptimizer_orphan_cleanup', null));
    }

    /**
     * Test get_database_size function from optimize_task.
     */
    public function test_get_database_size() {
        $task = new tool_dboptimizer\task\optimize_task();
        $size = $task->get_database_size();

        $this->assertIsInt($size);
        $this->assertGreaterThanOrEqual(0, $size);

        global $DB;
        if ($DB->get_dbfamily() !== 'sqlite') {
            $numusers = $DB->count_records('user');
            $this->getDataGenerator()->create_user();
            $this->assertEquals($numusers + 1, $DB->count_records('user'), 'User count did not increase.');
            $newsize = $task->get_database_size();
            $this->assertGreaterThanOrEqual($size, $newsize, 'Database size did not increase or remained same after adding data.');
        }
    }

    /**
     * Test tool_dboptimizer_get_table_analysis.
     */
    public function test_get_table_analysis() {
        global $CFG;
        $tables = tool_dboptimizer_get_table_analysis();

        $this->assertIsArray($tables);
        $this->assertNotEmpty($tables);

        foreach ($tables as $table) {
            $this->assertIsObject($table);
            $this->assertObjectHasAttribute('name', $table);
            $this->assertObjectHasAttribute('size', $table);
            $this->assertObjectHasAttribute('rows', $table);
            $this->assertObjectHasAttribute('overhead', $table);

            $this->assertStringStartsWith($CFG->prefix, $table->name);
            $this->assertGreaterThanOrEqual(0, $table->size);
            $this->assertGreaterThanOrEqual(0, $table->rows);
            $this->assertGreaterThanOrEqual(0, $table->overhead);
        }
    }

    /**
     * Test orphan record retrieval.
     */
    public function test_get_orphan_records_no_user_enrolment_issue() {
        $orphans = tool_dboptimizer_get_orphan_records();
        foreach ($orphans as $orphan) {
            if ($orphan->table === 'mdl_user_enrolments') {
                $this->fail("Found unexpected orphan user enrolment: " . print_r($orphan, true));
            }
        }
    }

    /**
     * Test that scheduled task runs without critical errors.
     */
    public function test_scheduled_optimization_task() {
        set_config('enablescheduler', 1, 'tool_dboptimizer');
        $task = new tool_dboptimizer\task\optimize_task();
        $task->execute();

        $this->assertGreaterThan(0, get_config('tool_dboptimizer', 'lastrun'));

        $lastreport = json_decode(get_config('tool_dboptimizer', 'lastreport'));
        $this->assertIsObject($lastreport);
        $this->assertObjectHasAttribute('status', $lastreport);
        $this->assertStringContainsString('completed successfully', $lastreport->status);
    }

    /**
     * Test running a full optimization manually.
     */
    public function test_run_full_optimization_manual() {
        $this->user = $this->getDataGenerator()->create_user();
        $this->setAdminUser($this->user->id);

        $context = context_system::instance();
        $this->grant_capability('tool/dboptimizer:runoptimizations', $context, $this->user->id);

        $results = tool_dboptimizer_run_full_optimization(false);
        $this->assertTrue($results['success']);
        $this->assertGreaterThan(0, $results['dbsizebefore']);
        $this->assertGreaterThanOrEqual(0, $results['savings']);
        $this->assertStringContainsString('complete', $results['message']);
    }

    /**
     * Test orphan cleanup (destructive, DB reverted after).
     */
    public function test_perform_orphan_cleanup() {
        global $DB;

        $this->user = $this->getDataGenerator()->create_user();
        $this->setAdminUser($this->user->id);
        $this->grant_capability('tool/dboptimizer:runoptimizations', context_system::instance(), $this->user->id);

        $originalenrols = $DB->count_records('user_enrolments');

        $data = new stdClass();
        $data->enrolid = 1;
        $data->userid = 999999; // Non-existent user
        $data->timestart = time();
        $data->timeend = 0;
        $data->timecreated = time();
        $data->timemodified = time();
        $data->status = 0;

        $orphanid = $DB->insert_record('user_enrolments', $data);
        $this->assertNotFalse($orphanid);

        $orphans = tool_dboptimizer_get_orphan_records();
        $foundtestorphan = false;
        foreach ($orphans as $orphan) {
            if ($orphan->table === 'mdl_user_enrolments' && (int)$orphan->id === (int)$orphanid) {
                $foundtestorphan = true;
                break;
            }
        }
        $this->assertTrue($foundtestorphan, 'The mock orphan record was not detected.');

        // **FIXED LINE:** Use proper object array syntax
        $cleanupresults = tool_dboptimizer_perform_orphan_cleanup([
            (object)['table' => 'mdl_user_enrolments', 'id' => $orphanid]
        ]);

        $this->assertTrue($cleanupresults['success']);
        $this->assertEquals(1, $cleanupresults['cleanedcount']);
        $this->assertFalse($DB->record_exists('user_enrolments', ['id' => $orphanid]));
        $this->assertEquals($originalenrols, $DB->count_records('user_enrolments'));
    }

    /**
     * Test get_health_summary function.
     */
    public function test_get_health_summary() {
        $summary = tool_dboptimizer_get_health_summary();
        $this->assertIsObject($summary);
        $this->assertObjectHasAttribute('status', $summary);
        $this->assertObjectHasAttribute('issues', $summary);
        $this->assertObjectHasAttribute('overallstatus', $summary);
        $this->assertIsArray($summary->issues);
    }

    /**
     * Test the default state of the scheduler in settings.
     */
    public function test_scheduler_default_disabled() {
        $this->assertEquals(0, get_config('tool_dboptimizer', 'enablescheduler'));
    }
}
