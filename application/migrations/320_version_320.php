<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_320 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();
        $prefix = db_prefix();

        // Add expires_at column to db_leads table
        if (!$CI->db->field_exists('expires_at', $prefix . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'db_leads` ADD `expires_at` DATETIME NULL DEFAULT NULL AFTER `last_status_change`');
        }
    }

    public function down()
    {
        $CI = &get_instance();
        $prefix = db_prefix();

        // Remove expires_at column
        if ($CI->db->field_exists('expires_at', $prefix . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'db_leads` DROP COLUMN `expires_at`');
        }
    }
}
