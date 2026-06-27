<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_334 extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('tblcampaigns')) {

            if (!$this->db->field_exists('database_expiry', 'tblcampaigns')) {
                $this->db->query("
                    ALTER TABLE `tblcampaigns`
                    ADD `database_expiry` DATETIME NULL AFTER `dateadded`
                ");
            }

        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblcampaigns')) {

            if ($this->db->field_exists('database_expiry', 'tblcampaigns')) {
                $this->db->query("ALTER TABLE `tblcampaigns` DROP COLUMN `database_expiry`");
            }

        }
    }
}
