---

# Moodle DB Optimizer Plugin

![Moodle DB Optimizer Logo](pix/icon.svg)

## Overview

The **Moodle DB Optimizer** is a powerful administration tool designed to enhance the performance and health of your Moodle database. It offers comprehensive features including **table analysis**, **index recommendations**, **query performance insights**, **orphan record cleanup**, **scheduled maintenance**, and **detailed health reports**.

This plugin helps Moodle administrators ensure their platform runs smoothly and efficiently, surpassing the capabilities of many standard database management tools.

---

## Features

### Table Analysis

* Provides detailed insights into table sizes, row counts, and overhead/fragmentation across your Moodle database.
* Identifies large or fragmented tables that may benefit from optimization.

### Index Recommendations

* Suggests creating or improving database indexes based on common Moodle usage patterns and performance best practices.
* *Note:* Recommendations are illustrative and require deep database analysis in a real-world scenario.

### Query Performance Insights

* Highlights potentially slow or inefficient database queries.
* Helps pinpoint performance bottlenecks within your Moodle instance.
* *Note:* This is a placeholder for integrations with actual database slow query logs.

### Orphan Records Cleanup

* Identifies orphaned records in core Moodle tables that are no longer linked to valid references.
* Provides safe cleanup options to remove unnecessary database entries without affecting system integrity.

### Scheduled Maintenance

* Allows automated optimization tasks to run at configurable intervals (daily, weekly, monthly).
* Supports cron-based execution to keep your database healthy without manual intervention.

### Health Reports

* Generates detailed summaries of database health, including table fragmentation, orphan records, and optimization status.
* Provides actionable insights to improve overall database performance.

---

## Benefits

* **Improved Performance**: Faster queries and reduced database overhead.
* **Data Integrity**: Safe detection and removal of orphaned records.
* **Automation**: Schedule regular maintenance without manual intervention.
* **Insightful Reporting**: Understand your database usage and potential optimization areas.

---

## Installation

1. **Download or clone the plugin** into the Moodle `admin/tool` directory:

   ```bash
   git clone https://github.com/yourusername/moodle-tool_dboptimizer.git admin/tool/dboptimizer
   ```

2. **Navigate to your Moodle site** and log in as an administrator.

3. Moodle will detect the new plugin and prompt you to **upgrade the database**. Follow the on-screen instructions.

4. After the upgrade, the **DB Optimizer** tool will appear under:

   ```
   Site administration → Development → DB Optimizer
   ```

---

## Configuration

1. Go to **Site administration → Development → DB Optimizer → Settings**.

2. Configure **scheduled optimization** frequency (daily, weekly, monthly).

3. Adjust **report retention periods** to control how long optimization reports are stored.

4. Monitor **last run information** and **health reports** to track database performance over time.

---

## Usage

* Run **manual optimization** to analyze tables, optimize indexes, and clean orphan records.
* Use **scheduled tasks** to automate database maintenance.
* Review **health reports** regularly to identify fragmentation or potential issues.

---

## Security and Safety

* Orphan record cleanup is **destructive**. Always **backup your database** before performing any manual cleanup operations.
* Access to the DB Optimizer tool can be restricted via capabilities:

  * `tool/dboptimizer:view` – View dashboards and reports.
  * `tool/dboptimizer:runoptimizations` – Run optimization tasks.
  * `tool/dboptimizer:scheduletasks` – Schedule automated tasks.
  * `tool/dboptimizer:managesettings` – Manage plugin settings.

---

## Support & Contributions

* Plugin maintained by **John Mulama** ([johnmulama001@gmail.com](mailto:johnmulama001@gmail.com)).
* Contributions, bug reports, and feature requests are welcome via GitHub.

---

## License

This plugin is released under the **GNU GPL v3 or later**. See [LICENSE](http://www.gnu.org/copyleft/gpl.html) for details.

---


