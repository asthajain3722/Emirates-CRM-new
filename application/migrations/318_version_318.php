<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_318 extends CI_Migration
{
    public function up()
    {
        if (!$this->db->table_exists('tblfb_campaigns')) {

            $this->db->query("
                CREATE TABLE `tblfb_campaigns` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `campaign_id` VARCHAR(100) NOT NULL,
                    `name` VARCHAR(255) DEFAULT NULL,
                    `status` VARCHAR(50) DEFAULT NULL,
                    `objective` VARCHAR(100) DEFAULT NULL,
                    `dateadded` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `campaign_id_unique` (`campaign_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
            ");
        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblfb_campaigns')) {
            $this->db->query("DROP TABLE `tblfb_campaigns`;");
        }
    }
}
