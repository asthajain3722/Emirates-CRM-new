# Database Setup Guide

## Initial Database Setup

### 1. Apply Base Database Schema

The project is missing migration files 1-100. Apply the base database dump first:

```bash
# If using Docker MySQL
docker exec -i emirates_crm_mysql mysql -u root -prootpassword123 -e "CREATE DATABASE IF NOT EXISTS u140131513_emi_stage;"
docker exec -i emirates_crm_mysql mysql -u root -prootpassword123 u140131513_emi_stage < u140131513_emi_stage.sql

# If using local MySQL
mysql -u username -p -e "CREATE DATABASE IF NOT EXISTS u140131513_emi_stage;"
mysql -u username -p u140131513_emi_stage < u140131513_emi_stage.sql
```

This sets the database to **version 300**.

### 2. Run Existing Migrations

Apply any migrations after version 300:

```bash
php index.php migrate
```

This will automatically detect and apply all migrations numbered 301 and above.

---

## Creating New Migrations

### Step 1: Create Migration File

Create a new file in `application/migrations/` with the next sequential number:

```bash
# Example: If last migration is 302, create 303
application/migrations/303_add_new_feature.php
```

**File naming pattern:** `{number}_{descriptive_name}.php`

### Step 2: Migration Template

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_new_feature extends CI_Migration
{
    public function up()
    {
        $CI = & get_instance();

        // Your schema changes here
        // Example: Create table, add columns, etc.
    }

    public function down()
    {
        $CI = & get_instance();

        // Reverse the changes made in up()
        // Example: Drop table, remove columns, etc.
    }
}
```

**Important:** Always implement both `up()` and `down()` methods for safe rollbacks.

### Step 3: Create Model (Optional)

If you created a new table, create a corresponding model in `application/models/`:

```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Your_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Your model methods here
}
```

### Step 4: Apply Migration

```bash
php index.php migrate
```

No need to manually update config files - the system auto-detects the highest migration number.

---

## Rolling Back Migrations

### Check Current Version

```bash
php index.php migrate version
```

### Rollback to Specific Version

```bash
# Rollback to version 300
php index.php migrate rollback 300

# Rollback to version 301
php index.php migrate rollback 301
```

**Note:** Rollback requires `down()` methods in migration files. If missing, rollback will fail.

### Step 5: update $config['migration_version'] in application/config/migration.php to current version

## eg: $config['migration_version'] = 301;

## Common Commands

| Command                                    | Description                    |
| ------------------------------------------ | ------------------------------ |
| `php index.php migrate`                    | Apply all pending migrations   |
| `php index.php migrate version`            | Show current migration version |
| `php index.php migrate rollback <version>` | Rollback to specific version   |

---

## Database Naming Convention

All tables use the prefix `tbl` (configured in `db_prefix()` helper):

- `tblclients`
- `tblinvoices`
- `tblproducts`
- etc.

Always use `db_prefix()` in migrations and models:

```php
$CI->db->get(db_prefix() . 'your_table')
```

---

## Requirements

- PHP 7.4
- MySQL 5.7+ or MySQL 8.0
- CodeIgniter 3.1.11
