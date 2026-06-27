<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_335 extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('tblproperties')) {

            if (!$this->db->field_exists('bayut_location', 'tblproperties')) {
                $this->db->query("
                    ALTER TABLE `tblproperties`
                    ADD `bayut_location` VARCHAR(255) NULL AFTER `location`
                ");
            }

        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblproperties')) {

            if ($this->db->field_exists('bayut_location', 'tblproperties')) {
                $this->db->query("ALTER TABLE `tblproperties` DROP COLUMN `bayut_location`");
            }

        }
    }
}
