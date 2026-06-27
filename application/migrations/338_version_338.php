<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_338 extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists(db_prefix() . 'deals')) {

            if (!$this->db->field_exists('addedfrom', db_prefix() . 'deals')) {
                $this->db->query("ALTER TABLE `" . db_prefix() . "deals` ADD `addedfrom` INT(11) NOT NULL DEFAULT 0 AFTER `agent`");
            }

        }
    }

    public function down()
    {
        if ($this->db->table_exists(db_prefix() . 'deals')) {

            if ($this->db->field_exists('addedfrom', db_prefix() . 'deals')) {
                $this->db->query("ALTER TABLE `" . db_prefix() . "deals` DROP COLUMN `addedfrom`");
            }

        }
    }
}
