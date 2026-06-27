<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_313 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Add property_access field to properties table (comma-separated staff IDs who can publish)
        if (!$CI->db->field_exists('property_access', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `property_access` TEXT NULL AFTER `bayut_listing_id`');
        }

        // Create property portal requests table
        if (!$CI->db->table_exists(db_prefix() . 'property_portal_requests')) {
            $CI->db->query('CREATE TABLE `' . db_prefix() . 'property_portal_requests` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `staffid` INT(11) NOT NULL,
                `property_id` INT(11) NOT NULL,
                `portal` VARCHAR(50) NOT NULL,
                `dateadded` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `staffid` (`staffid`),
                KEY `property_id` (`property_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove property_access field from properties table
        if ($CI->db->field_exists('property_access', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `property_access`');
        }

        // Drop property portal requests table
        if ($CI->db->table_exists(db_prefix() . 'property_portal_requests')) {
            $CI->db->query('DROP TABLE `' . db_prefix() . 'property_portal_requests`');
        }
    }
}
