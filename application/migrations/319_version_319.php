<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_319 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        $prefix = db_prefix();

        // Drop columns that are being replaced
        $drop_cols = ['company', 'firstname', 'lastname', 'title', 'website', 'zip', 'state', 'address', 'city'];
        foreach ($drop_cols as $col) {
            if ($CI->db->field_exists($col, $prefix . 'deals')) {
                $CI->db->query('ALTER TABLE `' . $prefix . 'deals` DROP COLUMN `' . $col . '`');
            }
        }

        // --- Deal Overview fields ---
        if (!$CI->db->field_exists('deal_name', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `deal_name` VARCHAR(255) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('close_date', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `close_date` DATE DEFAULT NULL');
        }
        if (!$CI->db->field_exists('deal_status', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `deal_status` VARCHAR(100) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('deal_type', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `deal_type` VARCHAR(100) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('deal_source', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `deal_source` VARCHAR(100) DEFAULT NULL');
        }

        // --- Client Information fields ---
        if (!$CI->db->field_exists('client_name', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `client_name` VARCHAR(255) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('client_phone', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `client_phone` VARCHAR(50) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('client_email', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `client_email` VARCHAR(150) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('client_classification', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `client_classification` VARCHAR(100) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('client_activity', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `client_activity` VARCHAR(100) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('client_country', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `client_country` VARCHAR(100) DEFAULT NULL');
        }

        // --- Property Details fields ---
        if (!$CI->db->field_exists('unit_number', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `unit_number` VARCHAR(100) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('unit_type', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `unit_type` VARCHAR(100) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('unit_price', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `unit_price` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('building_number', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `building_number` VARCHAR(100) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('floor_number', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `floor_number` VARCHAR(50) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('project', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `project` VARCHAR(255) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('developers', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `developers` VARCHAR(255) DEFAULT NULL');
        }

        // --- Financial Details fields ---
        if (!$CI->db->field_exists('down_payment', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `down_payment` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('dld_fee', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `dld_fee` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('total_commission', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `total_commission` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('company_commission', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `company_commission` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('outside_commission', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `outside_commission` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('resolved_amount', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `resolved_amount` DECIMAL(15,2) DEFAULT NULL');
        }

        // --- Agent Commission fields ---
        if (!$CI->db->field_exists('agent', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `agent` VARCHAR(255) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('agent_commission', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `agent_commission` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('deal_value', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `deal_value` DECIMAL(15,2) DEFAULT NULL');
        }

        // --- Summary / calculated fields ---
        if (!$CI->db->field_exists('admin_fee', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `admin_fee` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('paid_amount', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `paid_amount` DECIMAL(15,2) DEFAULT NULL');
        }
        if (!$CI->db->field_exists('unpaid_amount', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `unpaid_amount` DECIMAL(15,2) DEFAULT NULL');
        }

        // --- Attachments (JSON array of file URLs, same pattern as property architecture_images) ---
        if (!$CI->db->field_exists('attachments', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `attachments` TEXT DEFAULT NULL');
        }

        // --- Password (retained from lead conversion) ---
        // if (!$CI->db->field_exists('password', $prefix . 'deals')) {
        //     $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `password` VARCHAR(255) NOT NULL');
        // } else {
        //     $CI->db->query('ALTER TABLE `' . $prefix . 'deals` MODIFY `password` VARCHAR(255) NOT NULL');
        // }

        // Drop old columns that are no longer needed
        if ($CI->db->field_exists('phonenumber', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` DROP COLUMN `phonenumber`');
        }
        if ($CI->db->field_exists('email', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` DROP COLUMN `email`');
        }
        if ($CI->db->field_exists('country', $prefix . 'deals')) {
            $CI->db->query('ALTER TABLE `' . $prefix . 'deals` DROP COLUMN `country`');
        }
    }

    public function down()
    {
        $CI = &get_instance();
        $prefix = db_prefix();

        // Drop all columns that were added in up()
        $added_cols = [
            'deal_name',
            'close_date',
            'deal_status',
            'deal_type',
            'deal_source',
            'client_name',
            'client_phone',
            'client_email',
            'client_classification',
            'client_activity',
            'client_country',
            'unit_number',
            'unit_type',
            'unit_price',
            'building_number',
            'floor_number',
            'project',
            'developers',
            'down_payment',
            'dld_fee',
            'total_commission',
            'company_commission',
            'outside_commission',
            'resolved_amount',
            'agent',
            'agent_commission',
            'deal_value',
            'admin_fee',
            'paid_amount',
            'unpaid_amount',
            'attachments',
            // 'password',
        ];
        foreach ($added_cols as $col) {
            if ($CI->db->field_exists($col, $prefix . 'deals')) {
                $CI->db->query('ALTER TABLE `' . $prefix . 'deals` DROP COLUMN `' . $col . '`');
            }
        }

        // Re-add columns that were dropped in up()
        $restore_cols = [
            'company' => 'VARCHAR(255) DEFAULT NULL',
            'firstname' => 'VARCHAR(255) DEFAULT NULL',
            'lastname' => 'VARCHAR(255) DEFAULT NULL',
            'title' => 'VARCHAR(100) DEFAULT NULL',
            'website' => 'VARCHAR(255) DEFAULT NULL',
            'zip' => 'VARCHAR(20) DEFAULT NULL',
            'state' => 'VARCHAR(100) DEFAULT NULL',
            'address' => 'TEXT DEFAULT NULL',
            'city' => 'VARCHAR(100) DEFAULT NULL',
            'phonenumber' => 'VARCHAR(50) DEFAULT NULL',
            'email' => 'VARCHAR(150) DEFAULT NULL',
            'country' => 'INT(11) DEFAULT 0',
        ];
        foreach ($restore_cols as $col => $definition) {
            if (!$CI->db->field_exists($col, $prefix . 'deals')) {
                $CI->db->query('ALTER TABLE `' . $prefix . 'deals` ADD `' . $col . '` ' . $definition);
            }
        }
    }
}
