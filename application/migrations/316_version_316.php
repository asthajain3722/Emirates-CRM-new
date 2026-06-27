<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_316 extends CI_Migration
{
    public function up()
    {
        $CI = &get_instance();

        if (!$CI->db->table_exists(db_prefix() . 'deals')) {
            $CI->db->query('CREATE TABLE `' . db_prefix() . 'deals` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `company` varchar(191) DEFAULT NULL,
                `phonenumber` varchar(30) DEFAULT NULL,
                `country` int(11) NOT NULL DEFAULT 0,
                `city` varchar(100) DEFAULT NULL,
                `zip` varchar(15) DEFAULT NULL,
                `state` varchar(50) DEFAULT NULL,
                `address` varchar(191) DEFAULT NULL,
                `website` varchar(150) DEFAULT NULL,
                `datecreated` datetime NOT NULL,
                `active` int(11) NOT NULL DEFAULT 1,
                `leadid` int(11) DEFAULT NULL,
                `addedfrom` int(11) NOT NULL DEFAULT 0,
                `firstname` varchar(191) DEFAULT NULL,
                `lastname` varchar(191) DEFAULT NULL,
                `title` varchar(100) DEFAULT NULL,
                `email` varchar(100) DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `country` (`country`),
                KEY `leadid` (`leadid`),
                KEY `company` (`company`),
                KEY `active` (`active`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;');
        }
    }

    public function down()
    {
        $CI = &get_instance();

        if ($CI->db->table_exists(db_prefix() . 'deals')) {
            $CI->db->query('DROP TABLE `' . db_prefix() . 'deals`');
        }
    }
}
