<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();

$tables = [
    'fb_posts',
    'fb_campaign_insights',
    'fb_campaigns',
];

foreach ($tables as $table) {
    $fullTable = db_prefix() . $table;
    if ($CI->db->table_exists($fullTable)) {
        $CI->db->query('DROP TABLE IF EXISTS `' . $fullTable . '`');
    }
}

delete_option('fb_access_token');
delete_option('fb_ad_account_id');
delete_option('fb_ad_account_id_enabled');
delete_option('fb_sync_enabled');
