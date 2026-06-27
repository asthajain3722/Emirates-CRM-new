<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_317 extends CI_Migration
{
    public function up()
    {
        /*
        |--------------------------------------------------
        | Create Facebook Campaign Insights Table (Clean)
        |--------------------------------------------------
        */
        if (!$this->db->table_exists('tblfb_campaign_insights')) {

            $this->db->query("
                CREATE TABLE `tblfb_campaign_insights` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `campaign_id` VARCHAR(100) NOT NULL,
                    `campaign_name` VARCHAR(255) NULL,
                    `ad_account_id` VARCHAR(50) NOT NULL,
                    `date` DATE NOT NULL,
                    `spend` DECIMAL(15,2) DEFAULT 0,
                    `leads` INT(11) DEFAULT 0,
                    `cpl` DECIMAL(15,2) DEFAULT 0,
                    `investor_leads` INT(11) DEFAULT 0,
                    `interested_leads` INT(11) DEFAULT 0,
                    `disqualified_leads` INT(11) DEFAULT 0,
                    `dateadded` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `campaign_date_unique` (`campaign_id`,`date`),
                    KEY `date` (`date`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
            ");
        }

        /*
        |--------------------------------------------------
        | Add Settings
        |--------------------------------------------------
        */
        if (!get_option('fb_access_token')) {
            add_option('fb_access_token', '');
        }

        if (!get_option('fb_ad_account_id')) {
            add_option('fb_ad_account_id', '');
        }

        if (!get_option('fb_sync_enabled')) {
            add_option('fb_sync_enabled', 0);
        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblfb_campaign_insights')) {
            $this->db->query("DROP TABLE `tblfb_campaign_insights`;");
        }

        delete_option('fb_access_token');
        delete_option('fb_ad_account_id');
        delete_option('fb_sync_enabled');
    }
}
