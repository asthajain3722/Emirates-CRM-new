<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_310 extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
    }

    public function up()
    {
        $CI = &get_instance();

        // Add furnishing field (dropdown: 'furnished', 'unfurnished', 'semi-furnished')
        if (!$CI->db->field_exists('furnishing', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `furnishing` VARCHAR(50) DEFAULT NULL AFTER `unit_type`');
        }

        // Add parking_availability field (checkbox: 0 or 1)
        if (!$CI->db->field_exists('parking_availability', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `parking_availability` TINYINT(1) DEFAULT 0 AFTER `furnishing`');
        }

        // Add bathrooms field (similar to bedrooms - integer)
        if (!$CI->db->field_exists('bathrooms', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `bathrooms` INT(11) DEFAULT NULL AFTER `parking_availability`');
        }

        // Add bedrooms field if it doesn't exist
        if (!$CI->db->field_exists('bedrooms', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties ADD COLUMN `bedrooms` INT(11) DEFAULT NULL AFTER `bathrooms`');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        $columns_to_remove = [
            'furnishing',
            'parking_availability',
            'bathrooms',
            'bedrooms'
        ];

        foreach ($columns_to_remove as $column) {
            if ($CI->db->field_exists($column, db_prefix() . 'properties')) {
                $CI->db->query('ALTER TABLE ' . db_prefix() . 'properties DROP COLUMN `' . $column . '`');
            }
        }
    }
}
