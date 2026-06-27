<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_307 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Rename property_type to property_status in leads table
        if ($CI->db->field_exists('property_type', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` CHANGE `property_type` `property_status` VARCHAR(50) NULL;');
        }

        // Add unit_type field to leads table
        if (!$CI->db->field_exists('unit_type', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `unit_type` VARCHAR(100) NULL AFTER `phonenumber`;');
        }

        // Add city field to leads table
        if (!$CI->db->field_exists('city', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `city` VARCHAR(100) NULL AFTER `country`;');
        }

        // Add observer field to leads table
        if (!$CI->db->field_exists('observer', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `observer` VARCHAR(150) NULL AFTER `city`;');
        }

        // Add bedroom field to leads table
        if (!$CI->db->field_exists('bedroom', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `bedroom` INT(11) NULL AFTER `observer`;');
        }

        // Add unit_number field to leads table
        if (!$CI->db->field_exists('unit_number', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `unit_number` VARCHAR(50) NULL AFTER `bedroom`;');
        }

        // Add developer_id field to leads table
        if (!$CI->db->field_exists('developer_id', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `developer_id` INT(11) NULL AFTER `unit_number`;');
        }

        // Add project_id field to leads table
        if (!$CI->db->field_exists('project_id', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `project_id` INT(11) NULL AFTER `developer_id`;');
        }

        // Add custom_fields field to leads table
        if (!$CI->db->field_exists('custom_fields', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `custom_fields` TEXT NULL AFTER `project_id`;');
        }

        // Add indexes for performance
        if ($CI->db->field_exists('city', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD INDEX `city` (`city`);');
        }
        if ($CI->db->field_exists('developer_id', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD INDEX `developer_id` (`developer_id`);');
        }
        if ($CI->db->field_exists('project_id', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD INDEX `project_id` (`project_id`);');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove indexes
        if ($CI->db->field_exists('project_id', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP INDEX `project_id`;');
        }
        if ($CI->db->field_exists('developer_id', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP INDEX `developer_id`;');
        }
        if ($CI->db->field_exists('city', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP INDEX `city`;');
        }

        // Remove fields
        if ($CI->db->field_exists('custom_fields', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `custom_fields`;');
        }
        if ($CI->db->field_exists('project_id', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `project_id`;');
        }
        if ($CI->db->field_exists('developer_id', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `developer_id`;');
        }
        if ($CI->db->field_exists('unit_number', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `unit_number`;');
        }
        if ($CI->db->field_exists('bedroom', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `bedroom`;');
        }
        if ($CI->db->field_exists('observer', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `observer`;');
        }
        if ($CI->db->field_exists('city', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `city`;');
        }
        if ($CI->db->field_exists('unit_type', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `unit_type`;');
        }

        // Rename property_status back to property_type
        if ($CI->db->field_exists('property_status', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` CHANGE `property_status` `property_type` VARCHAR(50) NULL;');
        }
    }
}
