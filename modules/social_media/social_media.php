<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: Social Media
Description: Manage Facebook/Instagram posts and view Facebook Ads campaign reports.
Version: 1.0.0
Author: LenzCreative
Requires at least: 3.1.*
*/

define('SOCIAL_MEDIA_MODULE_NAME', 'social_media');
define('SOCIAL_MEDIA_REVISION', 100);

define('SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH', FCPATH . 'uploads/fb_posts/');
define('SOCIAL_MEDIA_FB_POSTS_UPLOAD_URL', 'uploads/fb_posts/');

hooks()->add_action('admin_init', 'social_media_module_init_menu_items');
hooks()->add_action('admin_init', 'social_media_permissions');

register_activation_hook(SOCIAL_MEDIA_MODULE_NAME, 'social_media_module_activation_hook');

function social_media_module_activation_hook()
{
    $CI = &get_instance();
    require_once(__DIR__ . '/install.php');
}

register_language_files(SOCIAL_MEDIA_MODULE_NAME, [SOCIAL_MEDIA_MODULE_NAME]);

function social_media_permissions()
{
    register_staff_capabilities('social_media_report', [
        'capabilities' => [
            'view'   => _l('permission_view') . '(' . _l('permission_global') . ')',
            'create' => _l('permission_create'),
        ],
    ], 'Social Media Report');

    register_staff_capabilities('social_media_post', [
        'capabilities' => [
            'view'   => _l('permission_view') . '(' . _l('permission_global') . ')',
            'create' => _l('permission_create'),
            'edit'   => _l('permission_edit'),
            'delete' => _l('permission_delete'),
        ],
    ], 'Social Media Post');
}

function social_media_module_init_menu_items()
{
    $CI = &get_instance();

    if (!is_admin()
        && !has_permission('social_media_report', '', 'view')
        && !has_permission('social_media_post', '', 'view')) {
        return;
    }

    $CI->app_menu->add_sidebar_menu_item('social_media', [
        'collapse' => true,
        'name'     => 'Social Media',
        'position' => 37,
        'icon'     => 'fa fa-share-alt',
        'badge'    => [],
    ]);

    if (is_admin() || has_permission('social_media_report', '', 'view')) {
        $CI->app_menu->add_sidebar_children_item('social_media', [
            'slug'     => 'social_media_report',
            'name'     => 'Report',
            'href'     => admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_campaigns'),
            'position' => 1,
            'badge'    => [],
        ]);
    }

    if (is_admin() || has_permission('social_media_post', '', 'view')) {
        $CI->app_menu->add_sidebar_children_item('social_media', [
            'slug'     => 'social_media_post',
            'name'     => 'Post',
            'href'     => admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts'),
            'position' => 2,
            'badge'    => [],
        ]);
    }
}
