<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_326 extends CI_Migration
{
    public function up()
    {
        /*
        |--------------------------------------------------
        | Add Reach & Impressions to Campaign Insights
        |--------------------------------------------------
        */

        if ($this->db->table_exists('tblfb_campaign_insights')) {

            if (!$this->db->field_exists('reach', 'tblfb_campaign_insights')) {
                $this->db->query("
                    ALTER TABLE `tblfb_campaign_insights`
                    ADD `reach` INT(11) DEFAULT 0 AFTER `spend`;
                ");
            }

            if (!$this->db->field_exists('impressions', 'tblfb_campaign_insights')) {
                $this->db->query("
                    ALTER TABLE `tblfb_campaign_insights`
                    ADD `impressions` INT(11) DEFAULT 0 AFTER `reach`;
                ");
            }
        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblfb_campaign_insights')) {

            if ($this->db->field_exists('impressions', 'tblfb_campaign_insights')) {
                $this->db->query("
                    ALTER TABLE `tblfb_campaign_insights`
                    DROP COLUMN `impressions`;
                ");
            }

            if ($this->db->field_exists('reach', 'tblfb_campaign_insights')) {
                $this->db->query("
                    ALTER TABLE `tblfb_campaign_insights`
                    DROP COLUMN `reach`;
                ");
            }
        }
    }
}
