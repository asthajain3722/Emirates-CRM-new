<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_325 extends CI_Migration
{
    public function up()
    {
        if (!$this->db->table_exists('tblfb_posts')) {

            $this->db->query("
                CREATE TABLE `tblfb_posts` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    
                    `page_id` VARCHAR(100) NOT NULL,
                    `message` TEXT NOT NULL,
                    `image` VARCHAR(255) DEFAULT NULL,
                    
                    `status` ENUM('draft','posted','failed') 
                        NOT NULL DEFAULT 'draft',
                    
                    `facebook_post_id` VARCHAR(150) DEFAULT NULL,
                    `response` TEXT DEFAULT NULL,
                    
                    `dateadded` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    `last_updated` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
                    
                    PRIMARY KEY (`id`),
                    KEY `page_id_index` (`page_id`),
                    KEY `status_index` (`status`)
                    
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
            ");
        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblfb_posts')) {
            $this->db->query("DROP TABLE `tblfb_posts`;");
        }
    }
}
