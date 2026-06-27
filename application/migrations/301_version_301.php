<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_301 extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
    }

    public function up()
    {
        $CI = &get_instance();

        // Create db_leads table
        $CI->db->query(
            'CREATE TABLE IF NOT EXISTS ' . db_prefix() . 'db_leads (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `hash` VARCHAR(65) DEFAULT NULL,
            `full_name` VARCHAR(191) NOT NULL,
            `mobile_number` VARCHAR(50) NOT NULL,
            `email` VARCHAR(100) DEFAULT NULL,
            `source` INT NOT NULL DEFAULT 0,
            `campaign_id` INT NOT NULL DEFAULT 0,
            `property_type` VARCHAR(50) DEFAULT NULL,
            `budget` DECIMAL(15,2) DEFAULT NULL,
            `location_preference` TEXT DEFAULT NULL,
            `assigned` INT NOT NULL DEFAULT 0,
            `status` INT NOT NULL,
            `notes` TEXT DEFAULT NULL,
            `dateadded` DATETIME NOT NULL,
            `addedfrom` INT NOT NULL,
            `last_status_change` DATETIME DEFAULT NULL,
            `is_public` TINYINT(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`),
            KEY `full_name` (`full_name`),
            KEY `mobile_number` (`mobile_number`),
            KEY `email` (`email`),
            KEY `assigned` (`assigned`),
            KEY `status` (`status`),
            KEY `source` (`source`),
            KEY `dateadded` (`dateadded`),
            KEY `campaign_id` (`campaign_id`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;'
        );

        // Create db_leads_status table
        $CI->db->query(
            'CREATE TABLE IF NOT EXISTS ' . db_prefix() . 'db_leads_status (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(100) NOT NULL,
            `statusorder` INT DEFAULT NULL,
            `color` VARCHAR(10) DEFAULT NULL,
            `isdefault` TINYINT(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;'
        );

        // Create db_leads_sources table
        $CI->db->query(
            'CREATE TABLE IF NOT EXISTS ' . db_prefix() . 'db_leads_sources (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(150) NOT NULL,
            PRIMARY KEY (`id`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;'
        );

        // Create db_leads_activity_log table
        $CI->db->query(
            'CREATE TABLE IF NOT EXISTS ' . db_prefix() . 'db_leads_activity_log (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `leadid` INT NOT NULL,
            `description` TEXT NOT NULL,
            `additional_data` TEXT DEFAULT NULL,
            `date` DATETIME NOT NULL,
            `staffid` INT NOT NULL,
            `full_name` VARCHAR(100) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `leadid` (`leadid`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;'
        );

        // Insert default statuses
        $CI->db->query(
            "INSERT INTO " . db_prefix() . "db_leads_status (`name`, `statusorder`, `color`, `isdefault`) VALUES
            ('New', 1, '#28a745', 0),
            ('Contacted', 2, '#007bff', 0),
            ('Qualified', 3, '#ffc107', 0),
            ('Closed', 4, '#dc3545', 1);"
        );

        // Insert default sources
        $CI->db->query(
            "INSERT INTO " . db_prefix() . "db_leads_sources (`name`) VALUES
            ('Campaign'),
            ('Event'),
            ('WhatsApp'),
            ('Website'),
            ('Referral');"
        );

        // Add options for db_leads
        add_option('db_leads_default_status', 1);
        add_option('db_leads_default_source', 1);
    }

    public function down()
    {
        $CI = &get_instance();

        // Drop tables in reverse order due to potential foreign key constraints
        $CI->db->query('DROP TABLE IF EXISTS ' . db_prefix() . 'db_leads_activity_log');
        $CI->db->query('DROP TABLE IF EXISTS ' . db_prefix() . 'db_leads_sources');
        $CI->db->query('DROP TABLE IF EXISTS ' . db_prefix() . 'db_leads_status');
        $CI->db->query('DROP TABLE IF EXISTS ' . db_prefix() . 'db_leads');

        // Remove options
        $CI->db->where('name', 'db_leads_default_status');
        $CI->db->delete(db_prefix() . 'options');
        
        $CI->db->where('name', 'db_leads_default_source');
        $CI->db->delete(db_prefix() . 'options');
    }
}
