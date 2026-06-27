<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_332 extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('tblfb_posts')) {

            // Add page_token column if not exists
            if (!$this->db->field_exists('page_token', 'tblfb_posts')) {
                $this->db->query("
                    ALTER TABLE `tblfb_posts`
                    ADD `page_token` TEXT NULL AFTER `page_id`
                ");
            }

            // Add Instagram status column
            if (!$this->db->field_exists('instagram_status', 'tblfb_posts')) {
                $this->db->query("
                    ALTER TABLE `tblfb_posts`
                    ADD `instagram_status` VARCHAR(20) NULL AFTER `status`
                ");
            }

            // Add Instagram post ID column
            if (!$this->db->field_exists('instagram_post_id', 'tblfb_posts')) {
                $this->db->query("
                    ALTER TABLE `tblfb_posts`
                    ADD `instagram_post_id` VARCHAR(50) NULL AFTER `instagram_status`
                ");
            }

            // Add Instagram response column
            if (!$this->db->field_exists('instagram_response', 'tblfb_posts')) {
                $this->db->query("
                    ALTER TABLE `tblfb_posts`
                    ADD `instagram_response` TEXT NULL AFTER `instagram_post_id`
                ");
            }

        }
    }

    public function down()
    {
        if ($this->db->table_exists('tblfb_posts')) {

            if ($this->db->field_exists('page_token', 'tblfb_posts')) {
                $this->db->query("ALTER TABLE `tblfb_posts` DROP COLUMN `page_token`");
            }

            if ($this->db->field_exists('instagram_status', 'tblfb_posts')) {
                $this->db->query("ALTER TABLE `tblfb_posts` DROP COLUMN `instagram_status`");
            }

            if ($this->db->field_exists('instagram_post_id', 'tblfb_posts')) {
                $this->db->query("ALTER TABLE `tblfb_posts` DROP COLUMN `instagram_post_id`");
            }

            if ($this->db->field_exists('instagram_response', 'tblfb_posts')) {
                $this->db->query("ALTER TABLE `tblfb_posts` DROP COLUMN `instagram_response`");
            }

        }
    }
}