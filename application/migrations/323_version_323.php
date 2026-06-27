<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_323 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Add status field to property_portal_requests (pending, denied)
        if (!$CI->db->field_exists('status', db_prefix() . 'property_portal_requests')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'property_portal_requests` ADD `status` VARCHAR(20) NOT NULL DEFAULT "pending" AFTER `portal`');
        }

        // Add denial_note field to property_portal_requests
        if (!$CI->db->field_exists('denial_note', db_prefix() . 'property_portal_requests')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'property_portal_requests` ADD `denial_note` TEXT NULL AFTER `status`');
        }

        // Add denied_by field to property_portal_requests
        if (!$CI->db->field_exists('denied_by', db_prefix() . 'property_portal_requests')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'property_portal_requests` ADD `denied_by` INT(11) NULL AFTER `denial_note`');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        if ($CI->db->field_exists('status', db_prefix() . 'property_portal_requests')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'property_portal_requests` DROP COLUMN `status`');
        }

        if ($CI->db->field_exists('denial_note', db_prefix() . 'property_portal_requests')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'property_portal_requests` DROP COLUMN `denial_note`');
        }

        if ($CI->db->field_exists('denied_by', db_prefix() . 'property_portal_requests')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'property_portal_requests` DROP COLUMN `denied_by`');
        }
    }
}
