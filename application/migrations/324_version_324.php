<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_324 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();
        $prefix = db_prefix();

        // --- Create deals_statuses table ---
        if (!$CI->db->table_exists($prefix . 'deals_statuses')) {
            $CI->db->query('CREATE TABLE `' . $prefix . 'deals_statuses` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `name` VARCHAR(255) NOT NULL,
                `color` VARCHAR(10) DEFAULT "#333",
                `statusorder` INT(11) DEFAULT 0,
                `isdefault` TINYINT(1) DEFAULT 0,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');

            // Default entries
            $CI->db->insert($prefix . 'deals_statuses', ['name' => 'New', 'color' => '#3498db', 'statusorder' => 1, 'isdefault' => 1]);
            $CI->db->insert($prefix . 'deals_statuses', ['name' => 'In Progress', 'color' => '#f39c12', 'statusorder' => 2]);
            $CI->db->insert($prefix . 'deals_statuses', ['name' => 'Pending Payment', 'color' => '#e67e22', 'statusorder' => 3]);
            $CI->db->insert($prefix . 'deals_statuses', ['name' => 'Closed Won', 'color' => '#27ae60', 'statusorder' => 4]);
            $CI->db->insert($prefix . 'deals_statuses', ['name' => 'Closed Lost', 'color' => '#e74c3c', 'statusorder' => 5]);
        }

        // --- Create deals_sources table ---
        if (!$CI->db->table_exists($prefix . 'deals_sources')) {
            $CI->db->query('CREATE TABLE `' . $prefix . 'deals_sources` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `name` VARCHAR(255) NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');

            $CI->db->insert($prefix . 'deals_sources', ['name' => 'Website']);
            $CI->db->insert($prefix . 'deals_sources', ['name' => 'Referral']);
            $CI->db->insert($prefix . 'deals_sources', ['name' => 'Walk-in']);
            $CI->db->insert($prefix . 'deals_sources', ['name' => 'Social Media']);
            $CI->db->insert($prefix . 'deals_sources', ['name' => 'Cold Call']);
        }

        // --- Create deals_types table ---
        if (!$CI->db->table_exists($prefix . 'deals_types')) {
            $CI->db->query('CREATE TABLE `' . $prefix . 'deals_types` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `name` VARCHAR(255) NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');

            $CI->db->insert($prefix . 'deals_types', ['name' => 'Primary']);
            $CI->db->insert($prefix . 'deals_types', ['name' => 'Secondary']);
            $CI->db->insert($prefix . 'deals_types', ['name' => 'Resale']);
            $CI->db->insert($prefix . 'deals_types', ['name' => 'Rental']);
        }

        // --- Create deals_classifications table ---
        if (!$CI->db->table_exists($prefix . 'deals_classifications')) {
            $CI->db->query('CREATE TABLE `' . $prefix . 'deals_classifications` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `name` VARCHAR(255) NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');

            $CI->db->insert($prefix . 'deals_classifications', ['name' => 'VIP']);
            $CI->db->insert($prefix . 'deals_classifications', ['name' => 'Regular']);
            $CI->db->insert($prefix . 'deals_classifications', ['name' => 'Corporate']);
            $CI->db->insert($prefix . 'deals_classifications', ['name' => 'Investor']);
        }

        // --- Create deals_activities table ---
        if (!$CI->db->table_exists($prefix . 'deals_activities')) {
            $CI->db->query('CREATE TABLE `' . $prefix . 'deals_activities` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `name` VARCHAR(255) NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');

            $CI->db->insert($prefix . 'deals_activities', ['name' => 'Follow Up']);
            $CI->db->insert($prefix . 'deals_activities', ['name' => 'Meeting']);
            $CI->db->insert($prefix . 'deals_activities', ['name' => 'Site Visit']);
            $CI->db->insert($prefix . 'deals_activities', ['name' => 'Document Collection']);
            $CI->db->insert($prefix . 'deals_activities', ['name' => 'Negotiation']);
        }

        // --- Add 3 new document columns to tbldeals ---
        if (!$CI->db->field_exists('personal_documents', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `personal_documents` TEXT DEFAULT NULL');
        }
        if (!$CI->db->field_exists('finance_documents', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `finance_documents` TEXT DEFAULT NULL');
        }
        if (!$CI->db->field_exists('property_documents', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `property_documents` TEXT DEFAULT NULL');
        }
    }

    public function down()
    {
        $CI = &get_instance();
        $prefix = db_prefix();

        // Drop the lookup tables
        $CI->db->query('DROP TABLE IF EXISTS `' . $prefix . 'deals_statuses`');
        $CI->db->query('DROP TABLE IF EXISTS `' . $prefix . 'deals_sources`');
        $CI->db->query('DROP TABLE IF EXISTS `' . $prefix . 'deals_types`');
        $CI->db->query('DROP TABLE IF EXISTS `' . $prefix . 'deals_classifications`');
        $CI->db->query('DROP TABLE IF EXISTS `' . $prefix . 'deals_activities`');

        // Drop the document columns
        $cols = ['personal_documents', 'finance_documents', 'property_documents'];
        foreach ($cols as $col) {
            if ($CI->db->field_exists($col, $prefix . 'deals')) {
                $CI->db->query('ALTER TABLE `' . $prefix . 'deals` DROP COLUMN `' . $col . '`');
            }
        }
    }
}
