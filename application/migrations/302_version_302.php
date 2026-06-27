<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_302 extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
    }

    public function up()
    {
        $CI = &get_instance();

        // Add new fields to db_leads table
        if (!$CI->db->field_exists('country', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `country` INT(11) NULL DEFAULT NULL AFTER `location_preference`');
        }

        if (!$CI->db->field_exists('language', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `language` VARCHAR(40) NULL DEFAULT NULL AFTER `country`');
        }

        if (!$CI->db->field_exists('area', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `area` VARCHAR(100) NULL DEFAULT NULL AFTER `language`');
        }

        // Add indexes for better performance
        $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD INDEX(`country`)');
        $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD INDEX(`language`)');
        $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD INDEX(`area`)');
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove fields
        if ($CI->db->field_exists('country', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `country`');
        }

        if ($CI->db->field_exists('language', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `language`');
        }

        if ($CI->db->field_exists('area', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `area`');
        }
    }
}
