<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_331 extends CI_Migration
{

    public function up()
    {

        if ($this->db->table_exists('tblfb_posts')) {

            // Check if column does NOT exist
            if (!$this->db->field_exists('page_token', 'tblfb_posts')) {

                $this->db->query("
                    ALTER TABLE `tblfb_posts`
                    ADD `page_token` TEXT NULL AFTER `page_id`
                ");

            }

        }

    }


    public function down()
    {

        if ($this->db->table_exists('tblfb_posts')) {

            // Check if column exists before dropping
            if ($this->db->field_exists('page_token', 'tblfb_posts')) {

                $this->db->query("
                    ALTER TABLE `tblfb_posts`
                    DROP COLUMN `page_token`
                ");

            }

        }

    }

}
