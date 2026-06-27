<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_321 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Add remarks field to properties table
        if (!$CI->db->field_exists('remarks', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `remarks` TEXT NULL AFTER `near_by_locations`');
        }

        // Add property_phone field to properties table (different from owner phone)
        if (!$CI->db->field_exists('property_phone', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `property_phone` VARCHAR(50) NULL AFTER `phone`');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove remarks field from properties table
        if ($CI->db->field_exists('remarks', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `remarks`');
        }

        // Remove property_phone field from properties table
        if ($CI->db->field_exists('property_phone', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `property_phone`');
        }
    }
}
