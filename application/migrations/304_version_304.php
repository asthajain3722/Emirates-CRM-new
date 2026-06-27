<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_304 extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
    }

    public function up()
    {
        $CI = &get_instance();

        // Create property finder access tokens table
        if (!$CI->db->table_exists(db_prefix() . 'propertyfinder_tokens')) {
            $CI->db->query('CREATE TABLE `' . db_prefix() . 'propertyfinder_tokens` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `api_key_option` VARCHAR(100) NOT NULL COMMENT "The option name from tbloptions (e.g., prope_api_key_1)",
                `access_token` TEXT NOT NULL,
                `token_type` VARCHAR(50) DEFAULT "Bearer",
                `expires_in` INT(11) NOT NULL COMMENT "Token lifetime in seconds",
                `created_at` DATETIME NOT NULL,
                `expires_at` DATETIME NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `api_key_option` (`api_key_option`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');
        }

        // Add prope_api_last_created_at option for tracking last synced lead
        add_option('prope_api_last_created_at', '');
        
        // Add API key and secret options if they don't exist
        if (!get_option('prope_api_key_1')) {
            add_option('prope_api_key_1', '');
        }
        if (!get_option('prope_api_secret_1')) {
            add_option('prope_api_secret_1', '');
        }
        if (!get_option('prope_api_key_2')) {
            add_option('prope_api_key_2', '');
        }
        if (!get_option('prope_api_secret_2')) {
            add_option('prope_api_secret_2', '');
        }
        if (!get_option('bayut_api_key_1')) {
            add_option('bayut_api_key_1', '');
        }
        if (!get_option('bayut_api_secret_1')) {
            add_option('bayut_api_secret_1', '');
        }
        if (!get_option('bayut_api_key_2')) {
            add_option('bayut_api_key_2', '');
        }
        if (!get_option('bayut_api_secret_2')) {
            add_option('bayut_api_secret_2', '');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        // Drop table
        if ($CI->db->table_exists(db_prefix() . 'propertyfinder_tokens')) {
            $CI->db->query('DROP TABLE `' . db_prefix() . 'propertyfinder_tokens`');
        }

        // Remove option
        $CI->db->where('name', 'prope_api_last_created_at');
        $CI->db->delete(db_prefix() . 'options');
    }
}
