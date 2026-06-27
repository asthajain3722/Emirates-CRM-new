<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_329 extends CI_Migration
{
    public function up()
    {
        // Add bayut_property_type column (stores Bayut category slug)
        if (!$this->db->field_exists('bayut_property_type', db_prefix() . 'properties')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `bayut_property_type` TEXT NULL');
        }

        // Add bayut_amenities column (stores JSON array of Bayut amenity IDs)
        if (!$this->db->field_exists('bayut_amenities', db_prefix() . 'properties')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD `bayut_amenities` TEXT NULL');
        }
    }

    public function down()
    {
        if ($this->db->field_exists('bayut_property_type', db_prefix() . 'properties')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `bayut_property_type`');
        }
        if ($this->db->field_exists('bayut_amenities', db_prefix() . 'properties')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP COLUMN `bayut_amenities`');
        }
    }
}
