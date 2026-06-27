<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_336 extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('tblproperties')) {

            if (!$this->db->field_exists('bayut_location_name', 'tblproperties')) {
                $this->db->query("
                    ALTER TABLE `tblproperties`
                    ADD `bayut_location_name` VARCHAR(255) NULL AFTER `bayut_location`
                ");
            }

        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblproperties')) {

            if ($this->db->field_exists('bayut_location_name', 'tblproperties')) {
                $this->db->query("ALTER TABLE `tblproperties` DROP COLUMN `bayut_location_name`");
            }

        }
    }
}
