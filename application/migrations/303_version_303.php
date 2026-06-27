<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_303 extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
    }

    public function up()
    {
        $CI = &get_instance();

        // Add area field to leads table
        if (!$CI->db->field_exists('area', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` ADD `area` VARCHAR(100) NULL DEFAULT NULL AFTER `country`');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Remove fields
        if ($CI->db->field_exists('area', db_prefix() . 'leads')) {
            $CI->db->query('ALTER TABLE `' . db_prefix() . 'leads` DROP COLUMN `area`');
        }
    }
}
