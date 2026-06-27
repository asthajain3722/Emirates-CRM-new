<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_308 extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
    }

    public function up()
    {
        $CI = &get_instance();

        // Create properties table
        $CI->db->query(
            'CREATE TABLE IF NOT EXISTS ' . db_prefix() . 'properties (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `property_type` VARCHAR(50) NOT NULL,
            `developer` VARCHAR(191) DEFAULT NULL,
            `project_name` VARCHAR(191) DEFAULT NULL,
            `unit_type` VARCHAR(50) DEFAULT NULL,
            `price` DECIMAL(15,2) DEFAULT NULL,
            `area` DECIMAL(10,2) DEFAULT NULL,
            `location` VARCHAR(191) DEFAULT NULL,
            `payment_plan` TEXT DEFAULT NULL,
            `handover_date` DATE DEFAULT NULL,
            `property_status` VARCHAR(50) NOT NULL DEFAULT "Available",
            `assigned_agent` INT NOT NULL DEFAULT 0,
            `thumbnail` TEXT DEFAULT NULL,
            `images` TEXT DEFAULT NULL,
            `description` TEXT DEFAULT NULL,
            `dateadded` DATETIME NOT NULL,
            `addedfrom` INT NOT NULL,
            `last_updated` DATETIME DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `property_type` (`property_type`),
            KEY `property_status` (`property_status`),
            KEY `assigned_agent` (`assigned_agent`),
            KEY `dateadded` (`dateadded`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;'
        );

        // Add options for properties
        add_option('properties_default_status', 'Available');
    }

    public function down()
    {
        $CI = &get_instance();

        // Drop properties table
        $CI->db->query('DROP TABLE IF EXISTS ' . db_prefix() . 'properties');

        // Remove options
        $CI->db->where('name', 'properties_default_status');
        $CI->db->delete(db_prefix() . 'options');
    }
}
