<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_314 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Add owner_name field to properties table
        if (!$CI->db->field_exists('owner_name', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `owner_name` VARCHAR(255) NULL AFTER `developer`');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove owner_name field from properties table
        if ($CI->db->field_exists('owner_name', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `owner_name`');
        }
    }
}
