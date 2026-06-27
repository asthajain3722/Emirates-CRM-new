<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_337 extends CI_Migration
{
    public function up()
    {
        // Add custom_activity column to db_leads_activity_log
        // Allows distinguishing manually entered activities from system-generated ones
        if ($this->db->table_exists(db_prefix() . 'db_leads_activity_log')) {

            if (!$this->db->field_exists('custom_activity', db_prefix() . 'db_leads_activity_log')) {
                $this->db->query("
                    ALTER TABLE `" . db_prefix() . "db_leads_activity_log`
                    ADD `custom_activity` TINYINT(1) NOT NULL DEFAULT 0 AFTER `full_name`
                ");
            }

        }
    }

    public function down()
    {
        if ($this->db->table_exists(db_prefix() . 'db_leads_activity_log')) {

            if ($this->db->field_exists('custom_activity', db_prefix() . 'db_leads_activity_log')) {
                $this->db->query("ALTER TABLE `" . db_prefix() . "db_leads_activity_log` DROP COLUMN `custom_activity`");
            }

        }
    }
}
