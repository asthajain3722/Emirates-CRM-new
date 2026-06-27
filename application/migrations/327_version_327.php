<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_327 extends CI_Migration
{

    public function up()
    {

        if (!$this->db->table_exists(db_prefix() . 'call_log')) {

            $this->db->query("
                CREATE TABLE `" . db_prefix() . "call_log` (

                    `id` INT NOT NULL AUTO_INCREMENT,

                    `leadid` INT NOT NULL,

                    `staffid` INT NOT NULL,

                    `date` DATETIME NOT NULL,

                    `duration` INT DEFAULT 0,

                    `rel_type` VARCHAR(20) DEFAULT 'lead',

                    `recording_link` TEXT,

                    PRIMARY KEY (`id`),

                    INDEX (`leadid`),

                    INDEX (`staffid`)

                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
            ");

        }

    }


    public function down()
    {

        $this->dbforge->drop_table(db_prefix() . 'call_log', TRUE);

    }

}
