<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_333 extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('tblproperties')) {

            if (!$this->db->field_exists('reelly_amenities', 'tblproperties')) {
                $this->db->query("
                    ALTER TABLE `tblproperties`
                    ADD `reelly_amenities` TEXT NULL AFTER `bayut_amenities`
                ");
            }

            if (!$this->db->field_exists('reelly_unit_type', 'tblproperties')) {
                $this->db->query("
                    ALTER TABLE `tblproperties`
                    ADD `reelly_unit_type` VARCHAR(100) NULL AFTER `reelly_amenities`
                ");
            }

        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblproperties')) {

            if ($this->db->field_exists('reelly_amenities', 'tblproperties')) {
                $this->db->query("ALTER TABLE `tblproperties` DROP COLUMN `reelly_amenities`");
            }

            if ($this->db->field_exists('reelly_unit_type', 'tblproperties')) {
                $this->db->query("ALTER TABLE `tblproperties` DROP COLUMN `reelly_unit_type`");
            }

        }
    }
}
