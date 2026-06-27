<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_312 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Add category field (residential/commercial)
        if (!$CI->db->field_exists('category', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `category` VARCHAR(100) NULL DEFAULT NULL AFTER `property_type`;');
        }

        // Add listing_type field (will hold Off-plan/Secondary - migrated from property_type)
        if (!$CI->db->field_exists('listing_type', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `listing_type` VARCHAR(100) NULL DEFAULT NULL AFTER `category`;');
            
            // Migrate existing property_type values (Off-plan/Secondary) to listing_type
            $CI->db->query('UPDATE `' . db_prefix() . 'properties` SET `listing_type` = `property_type` WHERE `property_type` IN ("Off-plan", "Secondary")');
            
            // Set all existing properties to 'apartment' as the default property_type
            $CI->db->query('UPDATE `' . db_prefix() . 'properties` SET `property_type` = "apartment"');
        }

        // Add permit_type field (for DLD compliance)
        if (!$CI->db->field_exists('permit_type', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `permit_type` VARCHAR(255) NULL DEFAULT NULL AFTER `rent_duration`;');
        }

        // Add permit_number field (for DLD compliance)
        if (!$CI->db->field_exists('permit_number', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `permit_number` VARCHAR(255) NULL DEFAULT NULL AFTER `permit_type`;');
        }

        // Add license_number field (for DLD compliance)
        if (!$CI->db->field_exists('license_number', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `license_number` VARCHAR(255) NULL DEFAULT NULL AFTER `permit_number`;');
        }

        // Add propertyfinder_listing_id field (to track published listings)
        if (!$CI->db->field_exists('propertyfinder_listing_id', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `propertyfinder_listing_id` VARCHAR(255) NULL DEFAULT NULL AFTER `license_number`;');
        }

        // Add bayut_listing_id field (to track published listings)
        if (!$CI->db->field_exists('bayut_listing_id', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `bayut_listing_id` VARCHAR(255) NULL DEFAULT NULL AFTER `propertyfinder_listing_id`;');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        if ($CI->db->field_exists('category', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `category`;');
        }

        if ($CI->db->field_exists('listing_type', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `listing_type`;');
        }

        if ($CI->db->field_exists('permit_type', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `permit_type`;');
        }

        if ($CI->db->field_exists('permit_number', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `permit_number`;');
        }

        if ($CI->db->field_exists('license_number', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `license_number`;');
        }

        if ($CI->db->field_exists('propertyfinder_listing_id', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `propertyfinder_listing_id`;');
        }

        if ($CI->db->field_exists('bayut_listing_id', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `bayut_listing_id`;');
        }
    }
}
