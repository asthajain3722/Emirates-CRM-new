<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!$CI->db->table_exists(db_prefix() . 'fb_campaigns')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "fb_campaigns` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `campaign_id` varchar(100) NOT NULL,
        `name` varchar(255) DEFAULT NULL,
        `status` varchar(50) DEFAULT NULL,
        `objective` varchar(100) DEFAULT NULL,
        `dateadded` datetime NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `campaign_id_unique` (`campaign_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!$CI->db->table_exists(db_prefix() . 'fb_campaign_insights')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "fb_campaign_insights` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `campaign_id` varchar(100) NOT NULL,
        `campaign_name` varchar(255) DEFAULT NULL,
        `ad_account_id` varchar(50) NOT NULL,
        `date` date NOT NULL,
        `spend` decimal(15,2) DEFAULT 0.00,
        `reach` int(11) DEFAULT 0,
        `impressions` int(11) DEFAULT 0,
        `leads` int(11) DEFAULT 0,
        `cpl` decimal(15,2) DEFAULT 0.00,
        `investor_leads` int(11) DEFAULT 0,
        `interested_leads` int(11) DEFAULT 0,
        `disqualified_leads` int(11) DEFAULT 0,
        `dateadded` datetime NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `campaign_date_unique` (`campaign_id`, `date`),
        KEY `date` (`date`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!$CI->db->table_exists(db_prefix() . 'fb_posts')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "fb_posts` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `page_id` varchar(100) NOT NULL,
        `page_token` text DEFAULT NULL,
        `message` text NOT NULL,
        `image` varchar(255) DEFAULT NULL,
        `status` enum('draft','posted','failed') NOT NULL DEFAULT 'draft',
        `instagram_status` varchar(20) DEFAULT NULL,
        `instagram_post_id` varchar(50) DEFAULT NULL,
        `instagram_response` text DEFAULT NULL,
        `facebook_post_id` varchar(150) DEFAULT NULL,
        `response` text DEFAULT NULL,
        `dateadded` datetime NOT NULL DEFAULT current_timestamp(),
        `last_updated` datetime DEFAULT NULL ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`),
        KEY `page_id_index` (`page_id`),
        KEY `status_index` (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

$social_media_options = [
    'fb_app_id'               => '',
    'fb_app_secret'           => '',
    'fb_access_token'         => '',
    'fb_ad_account_id'        => '',
    'fb_connected_user_id'    => '',
    'fb_connected_user_name'  => '',
    'fb_connected_user_email' => '',
    'fb_token_expires_at'     => '',
];

foreach ($social_media_options as $key => $default) {
    if (get_option($key) === false) {
        add_option($key, $default);
    }
}

if (get_option('fb_ad_account_id_enabled') === false) {
    add_option('fb_ad_account_id_enabled', 0);
}

if (get_option('fb_sync_enabled') === false) {
    add_option('fb_sync_enabled', 0);
}

$uploadDir = FCPATH . 'uploads/fb_posts/';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}
