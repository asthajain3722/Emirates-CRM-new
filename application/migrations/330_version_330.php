<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_330 extends CI_Migration
{
    public function up()
    {
        // Add bayut_property_access column to properties table
        if (!$this->db->field_exists('bayut_property_access', db_prefix() . 'properties')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `bayut_property_access` TEXT NULL AFTER `property_access`;');
        }
    }

    public function down()
    {
        // Remove bayut_property_access column
        if ($this->db->field_exists('bayut_property_access', db_prefix() . 'properties')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `bayut_property_access`;');
        }
    }
}
