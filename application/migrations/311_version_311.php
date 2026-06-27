<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_311 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        // Add trakheesi_permit_number and rent_duration fields to properties table
        if (!$CI->db->field_exists('trakheesi_permit_number', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `trakheesi_permit_number` VARCHAR(255) NULL DEFAULT NULL AFTER `parking_availability`;');
        }

        if (!$CI->db->field_exists('rent_duration', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `rent_duration` VARCHAR(50) NULL DEFAULT NULL AFTER `trakheesi_permit_number`;');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        if ($CI->db->field_exists('trakheesi_permit_number', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `trakheesi_permit_number`;');
        }

        if ($CI->db->field_exists('rent_duration', db_prefix() . 'properties')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `rent_duration`;');
        }
    }
}
