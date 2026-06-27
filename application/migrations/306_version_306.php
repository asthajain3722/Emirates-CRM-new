<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_306 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Rename property_type to property_status in db_leads table
        if ($CI->db->field_exists('property_type', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` CHANGE `property_type` `property_status` VARCHAR(50) NULL;');
        }

        // Create unit types table
        if (!$CI->db->table_exists(db_prefix() . 'db_leads_unit_types')) {
            $CI->db->query('CREATE TABLE `' . db_prefix() . 'db_leads_unit_types` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `name` varchar(100) NOT NULL,
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');
        }

        // Add unit_type field to db_leads table
        if (!$CI->db->field_exists('unit_type', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `unit_type` VARCHAR(100) NULL AFTER `bedroom`;');
        }

        // Add index for unit_type
        if ($CI->db->field_exists('unit_type', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD INDEX `unit_type` (`unit_type`);');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove index for unit_type
        if ($CI->db->field_exists('unit_type', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP INDEX `unit_type`;');
        }

        // Remove unit_type field
        if ($CI->db->field_exists('unit_type', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `unit_type`;');
        }

        // Drop unit types table
        if ($CI->db->table_exists(db_prefix() . 'db_leads_unit_types')) {
            $CI->db->query('DROP TABLE `' . db_prefix() . 'db_leads_unit_types`;');
        }

        // Rename property_status back to property_type
        if ($CI->db->field_exists('property_status', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` CHANGE `property_status` `property_type` VARCHAR(50) NULL;');
        }
    }
}
