<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_315 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Add email field to properties table
        if (!$CI->db->field_exists('email', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `email` VARCHAR(255) NULL AFTER `owner_name`');
        }

        // Add phone field to properties table
        if (!$CI->db->field_exists('phone', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `phone` VARCHAR(50) NULL AFTER `email`');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove email field from properties table
        if ($CI->db->field_exists('email', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `email`');
        }

        // Remove phone field from properties table
        if ($CI->db->field_exists('phone', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `phone`');
        }
    }
}
