<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_309 extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
    }

    public function up()
    {
        $CI = &get_instance();

        // Remove old images column
        if ($CI->db->field_exists('images', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties DROP COLUMN `images`');
        }

        // Add new image columns (multiple images stored as JSON)
        if (!$CI->db->field_exists('architecture_images', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `architecture_images` TEXT DEFAULT NULL AFTER `thumbnail`');
        }

        if (!$CI->db->field_exists('lobby_images', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `lobby_images` TEXT DEFAULT NULL AFTER `architecture_images`');
        }

        if (!$CI->db->field_exists('interior_images', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `interior_images` TEXT DEFAULT NULL AFTER `lobby_images`');
        }

        // Add master plan image (single image like thumbnail)
        if (!$CI->db->field_exists('master_plan_image', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `master_plan_image` TEXT DEFAULT NULL AFTER `interior_images`');
        }

        // Add youtube video link field
        if (!$CI->db->field_exists('youtube_video_link', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `youtube_video_link` VARCHAR(500) DEFAULT NULL AFTER `description`');
        }

        // Add near by locations field (rich text)
        if (!$CI->db->field_exists('near_by_locations', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `near_by_locations` TEXT DEFAULT NULL AFTER `youtube_video_link`');
        }

        // Rename payment_plan to payment_plans (JSON array of objects)
        // First check if old column exists and new doesn't
        if ($CI->db->field_exists('payment_plan', db_prefix() . 'properties') && !$CI->db->field_exists('payment_plans', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties CHANGE COLUMN `payment_plan` `payment_plans` LONGTEXT DEFAULT NULL');
        } elseif (!$CI->db->field_exists('payment_plans', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `payment_plans` LONGTEXT DEFAULT NULL AFTER `near_by_locations`');
        }

        // Add property reference number field
        if (!$CI->db->field_exists('property_reference', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `property_reference` VARCHAR(191) DEFAULT NULL AFTER `project_name`');
        }

        // Add amenities field (JSON array of objects)
        if (!$CI->db->field_exists('amenities', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `amenities` LONGTEXT DEFAULT NULL AFTER `payment_plans`');
        }

        // Add latitude field
        if (!$CI->db->field_exists('latitude', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `latitude` DECIMAL(10,8) DEFAULT NULL AFTER `location`');
        }

        // Add longitude field
        if (!$CI->db->field_exists('longitude', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `longitude` DECIMAL(11,8) DEFAULT NULL AFTER `latitude`');
        }

        // Add purpose field
        if (!$CI->db->field_exists('purpose', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `purpose` VARCHAR(50) DEFAULT NULL AFTER `property_type`');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove new columns
        $columns_to_remove = [
            'architecture_images',
            'lobby_images',
            'interior_images',
            'master_plan_image',
            'youtube_video_link',
            'near_by_locations',
            'payment_plans',
            'property_reference',
            'amenities',
            'latitude',
            'longitude',
            'purpose'
        ];

        foreach ($columns_to_remove as $column) {
            if ($CI->db->field_exists($column, db_prefix() . 'properties')) {
                $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties DROP COLUMN `' . $column . '`');
            }
        }

        // Re-add original images column
        if (!$CI->db->field_exists('images', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `images` TEXT DEFAULT NULL AFTER `thumbnail`');
        }

        // Re-add original payment_plan column
        if (!$CI->db->field_exists('payment_plan', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `payment_plan` TEXT DEFAULT NULL AFTER `location`');
        }
    }
}
