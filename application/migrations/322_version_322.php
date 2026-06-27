<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_322 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Rename phone to owner_phone_1
        if ($CI->db->field_exists('phone', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` CHANGE `phone` `owner_phone_1` VARCHAR(50) NULL');
        }

        // Rename property_phone to owner_phone_2
        if ($CI->db->field_exists('property_phone', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` CHANGE `property_phone` `owner_phone_2` VARCHAR(50) NULL');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Revert owner_phone_1 to phone
        if ($CI->db->field_exists('owner_phone_1', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` CHANGE `owner_phone_1` `phone` VARCHAR(50) NULL');
        }

        // Revert owner_phone_2 to property_phone
        if ($CI->db->field_exists('owner_phone_2', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` CHANGE `owner_phone_2` `property_phone` VARCHAR(50) NULL');
        }
    }
}
