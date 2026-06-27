<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_305 extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
    }

    public function up()
    {
        $CI = &get_instance();

        // Create developers table
        $CI->db->query('CREATE TABLE IF NOT EXISTS `' . db_prefix() . 'db_leads_developers` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(150) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');

        // Create projects table
        $CI->db->query('CREATE TABLE IF NOT EXISTS `' . db_prefix() . 'db_leads_projects` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(150) NOT NULL,
            `developer_id` int(11) NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `developer_id` (`developer_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');

        // Add new fields to db_leads table
        if (!$CI->db->field_exists('city', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `city` VARCHAR(100) NULL DEFAULT NULL AFTER `area`');
        }

        if (!$CI->db->field_exists('observer', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `observer` VARCHAR(150) NULL DEFAULT NULL AFTER `city`');
        }

        if (!$CI->db->field_exists('bedroom', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `bedroom` INT(11) NULL DEFAULT NULL AFTER `observer`');
        }

        if (!$CI->db->field_exists('unit_number', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `unit_number` VARCHAR(50) NULL DEFAULT NULL AFTER `bedroom`');
        }

        if (!$CI->db->field_exists('developer_id', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `developer_id` INT(11) NULL DEFAULT NULL AFTER `unit_number`');
        }

        if (!$CI->db->field_exists('project_id', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `project_id` INT(11) NULL DEFAULT NULL AFTER `developer_id`');
        }

        if (!$CI->db->field_exists('custom_fields', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD `custom_fields` TEXT NULL DEFAULT NULL AFTER `project_id`');
        }

        // Add indexes for better performance
        $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD INDEX(`city`)');
        $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD INDEX(`developer_id`)');
        $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` ADD INDEX(`project_id`)');
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove fields from db_leads
        if ($CI->db->field_exists('city', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `city`');
        }

        if ($CI->db->field_exists('observer', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `observer`');
        }

        if ($CI->db->field_exists('bedroom', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `bedroom`');
        }

        if ($CI->db->field_exists('unit_number', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `unit_number`');
        }

        if ($CI->db->field_exists('developer_id', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `developer_id`');
        }

        if ($CI->db->field_exists('project_id', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `project_id`');
        }

        if ($CI->db->field_exists('custom_fields', db_prefix() . 'db_leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'db_leads` DROP COLUMN `custom_fields`');
        }

        // Drop tables
        $CI->db->query('DROP TABLE IF EXISTS `' . db_prefix() . 'db_leads_projects`');
        $CI->db->query('DROP TABLE IF EXISTS `' . db_prefix() . 'db_leads_developers`');
    }
}
