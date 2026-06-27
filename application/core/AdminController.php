<?php

defined('BASEPATH') or exit('No direct script access allowed');

class AdminController extends App_Controller
{
    // protected $company_slug = null;

    public function __construct()
    {
        parent::__construct();

        // $adminUri = get_admin_uri();
        // $firstSegment = $this->uri->segment(1);
        // $secondSegment = $this->uri->segment(2);

        // if ($secondSegment === $adminUri && !empty($firstSegment) && $firstSegment !== $adminUri) {
        //     $this->company_slug = $firstSegment;
        //     $this->session->set_userdata('active_company_slug', $this->company_slug);
        // }

        // if ($firstSegment === $adminUri) {
        //     $activeCompanySlug = $this->session->userdata('active_company_slug');

        //     if (!empty($activeCompanySlug)) {
        //         $currentUri = ltrim(uri_string(), '/');
        //         redirect(site_url($activeCompanySlug . '/' . $currentUri));
        //     }

        //     show_404();
        // }

        // $this->config->set_item('company_slug', $this->company_slug);

        if ($this->app->is_db_upgrade_required($this->current_db_version)) {
            if ($this->input->post('upgrade_database')) {
                hooks()->do_action('pre_upgrade_database');

                $this->app->upgrade_database();
            }

            die(include_once(VIEWPATH . 'admin/includes/db_update_required.php'));
        }

        hooks()->do_action('pre_admin_init');

        if (!is_staff_logged_in()) {
            if (strpos(current_full_url(), get_admin_uri() . '/authentication') === false) {
                redirect_after_login_to_current_url();
            }

            redirect(admin_url('authentication'));
        }

        if ($this->uri->segment(3) != 'notifications_check') {
            // In case staff have setup logged in as client - This is important don't change it
            foreach (['client_user_id', 'contact_user_id', 'client_logged_in', 'logged_in_as_client'] as $sk) {
                if ($this->session->has_userdata($sk)) {
                    $this->session->unset_userdata($sk);
                }
            }
        }

        // Update staff last activity
        $this->db->where('staffid', get_staff_user_id());
        $this->db->update('staff', ['last_activity' => date('Y-m-d H:i:s')]);

        $this->load->model('staff_model');

        // Do not check on ajax requests
        if (!$this->input->is_ajax_request()) {
            if (ENVIRONMENT == 'production' && is_admin()) {
                if ($this->config->item('encryption_key') === '') {
                    die('<h1>Encryption key not sent in application/config/app-config.php</h1>For more info visit <a href="https://help.perfexcrm.com/encryption-key-explained/">encryption key explained</a>');
                } elseif (strlen($this->config->item('encryption_key')) != 32) {
                    die('<h1>Encryption key length should be 32 charachters</h1>For more info visit <a href="https://help.perfexcrm.com/encryption-key-explained/">encryption key explained</a>');
                }
            }

            _maybe_system_setup_warnings();

            $this->init_quick_actions_links();
        }

        $currentUser = $this->staff_model->get(get_staff_user_id());

        // Deleted or inactive but have session
        if (!$currentUser || $currentUser->active == 0) {
            $this->authentication_model->logout();
            redirect(admin_url('authentication'));
        }

        $GLOBALS['current_user'] = $currentUser;

        init_admin_assets();

        hooks()->do_action('admin_init');

        $vars = [
            'current_user' => $currentUser,
            'current_version' => $this->current_db_version,
            'task_statuses' => $this->tasks_model->get_statuses(),
            'company_slug' => $this->company_slug,
        ];

        if (!$this->input->is_ajax_request()) {
            $vars['sidebar_menu'] = $this->app_menu->get_sidebar_menu_items();
            $vars['setup_menu'] = $this->app_menu->get_setup_menu_items();
        }

        /**
         * Autoloaded view variables
         * @var array
         */
        $vars = hooks()->apply_filters('admin_area_auto_loaded_vars', $vars);
        $this->load->vars($vars);
    }

    public function get_company_slug()
    {
        return $this->company_slug;
    }

    private function init_quick_actions_links()
    {
        $this->app->add_quick_actions_link([
            'name' => _l('invoice'),
            'permission' => 'invoices',
            'url' => 'invoices/invoice',
            'position' => 5,
            'icon' => 'fa-solid fa-file-invoice',
        ]);

        // $this->app->add_quick_actions_link([
        //     'name'       => _l('estimate'),
        //     'permission' => 'estimates',
        //     'url'        => 'estimates/estimate',
        //     'position'   => 10,
        //     'icon'       => 'fa-regular fa-file',
        // ]);

        // $this->app->add_quick_actions_link([
        //     'name'       => _l('proposal'),
        //     'permission' => 'proposals',
        //     'url'        => 'proposals/proposal',
        //     'position'   => 15,
        //     'icon'       => 'fa-regular fa-file-powerpoint',
        // ]);

        // $this->app->add_quick_actions_link([
        //     'name'       => _l('credit_note'),
        //     'permission' => 'credit_notes',
        //     'url'        => 'credit_notes/credit_note',
        //     'position'   => 20,
        //     'icon'       => 'fa-regular fa-file-lines',
        // ]);

        $this->app->add_quick_actions_link([
            'name' => _l('client'),
            'permission' => 'customers',
            'url' => 'clients/client',
            'position' => 25,
            'icon' => 'fa-regular fa-building',
        ]);

        // $this->app->add_quick_actions_link([
        //     'name'       => _l('subscription'),
        //     'permission' => 'subscriptions',
        //     'url'        => 'subscriptions/create',
        //     'position'   => 30,
        //     'icon'       => 'fa-solid fa-repeat',
        // ]);


        // $this->app->add_quick_actions_link([
        //     'name'       => _l('project'),
        //     'url'        => 'projects/project',
        //     'permission' => 'projects',
        //     'position'   => 35,
        //     'icon'       => 'fa-solid fa-chart-gantt',
        // ]);


        $this->app->add_quick_actions_link([
            'name' => _l('task'),
            'url' => '#',
            'custom_url' => true,
            'href_attributes' => [
                'onclick' => 'new_task();return false;',
            ],
            'permission' => 'tasks',
            'position' => 40,
            'icon' => 'fa-regular fa-circle-check',
        ]);

        $this->app->add_quick_actions_link([
            'name' => _l('lead'),
            'url' => '#',
            'custom_url' => true,
            'permission' => 'is_staff_member',
            'href_attributes' => [
                'onclick' => 'init_lead(); return false;',
            ],
            'position' => 45,
            'icon' => 'fa-solid fa-tty',
        ]);
        $this->app->add_quick_actions_link([
            'name' => _l('acs_db_leads_deals_submenu'),

            'url' => admin_url('deals/deal'),
            'custom_url' => true,
            'permission' => 'is_staff_member',

            'position' => 50,
            'icon' => 'fa-solid fa-handshake',
        ]);
        $this->app->add_quick_actions_link([
            'name' => _l('database'),
            'url' => '#',
            'custom_url' => true,
            'permission' => 'is_staff_member',
            'href_attributes' => [
                'onclick' => is_admin() ? 'init_db_lead(); return false;' : 'init_db_lead_contacts(); return false;',
            ],
            'position' => 50,
            'icon' => 'fa-solid fa-tty',
        ]);

        // $this->app->add_quick_actions_link([
        //     'name'       => _l('expense'),
        //     'permission' => 'expenses',
        //     'url'        => 'expenses/expense',
        //     'position'   => 50,
        //     'icon'       => 'fa-solid fa-file-lines',
        // ]);


        // $this->app->add_quick_actions_link([
        //     'name'       => _l('contract'),
        //     'permission' => 'contracts',
        //     'url'        => 'contracts/contract',
        //     'position'   => 55,
        //     'icon'       => 'fa-solid fa-file-contract',
        // ]);


        // $this->app->add_quick_actions_link([
        //     'name'       => _l('kb_article'),
        //     'permission' => 'knowledge_base',
        //     'url'        => 'knowledge_base/article',
        //     'position'   => 60,
        //     'icon'       => 'fa-solid fa-circle-info',
        // ]);

        // $tickets = [
        //     'name'     => _l('ticket'),
        //     'url'      => 'tickets/add',
        //     'position' => 65,
        //     'icon'     => 'fa-solid fa-life-ring',
        // ];

        if (get_option('access_tickets_to_none_staff_members') == 0 && !is_staff_member()) {
            $tickets['permission'] = 'is_staff_member';
        }

        // $this->app->add_quick_actions_link($tickets);

        $this->app->add_quick_actions_link([
            'name' => _l('staff_member'),
            'url' => 'staff/member',
            'permission' => 'staff',
            'position' => 70,
            'icon' => 'fa-regular fa-user',
        ]);

        // $this->app->add_quick_actions_link([
        //     'name'       => _l('calendar_event'),
        //     'url'        => 'utilities/calendar?new_event=true&date=' . _d(date('Y-m-d')),
        //     'permission' => '',
        //     'position'   => 75,
        //     'icon'       => 'fa-regular fa-calendar',
        // ]);
    }

    //new methods with SQL DB for access token of yeastar Calling api
    public function getAccessToken()
    {
        error_reporting(null);

        // hit the sql query first.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('id', 1);
        $token_data = $this->db->get(db_prefix() . 'api_accesstoken')->row();
        $currentTime = date('Y-m-d H:i:s');

        if (date($currentTime) > date('Y-m-d H:i:s', strtotime($token_data->access_expiry))) {
            if (date($currentTime) > date('Y-m-d H:i:s', strtotime($token_data->refresh_token))) {
                //get token
                $token_url = 'https://agre.ras.yeastar.com/openapi/v1.0/get_token';
                $login_data = '{
                    "username": "WpFB1nl3cVSF1hGtCd4NEmN3ivnKtw3t",
                    "password": "6griP5FpzSQyxdIV2h2pf0ksGs9Hqmts"
                }';

                $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
                $curl = curl_init($token_url);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
                curl_setopt($curl, CURLOPT_HEADER, false);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-type: application/json"));
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $login_data);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);

                $json_response = curl_exec($curl);
                curl_close($curl);
                $json_response = json_decode($json_response);

                //update the token in db
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where('id', 1);
                $this->db->update(db_prefix() . 'api_accesstoken', array('access_token' => $json_response->access_token, 'access_expiry' => date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token' => $json_response->refresh_token, 'refresh_expiry' => date('Y-m-d H:i:s', strtotime(' +24 hours '))));

                $this->session->set_userdata('access_token', $json_response->access_token);
                $this->session->set_userdata('refresh_token', $json_response->refresh_token);
            } else {
                // refresh token
                $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
                $token_url = 'https://agre.ras.yeastar.com/openapi/v1.0/refresh_token';
                $token_data = '{
                    "refresh_token": "' . $this->session->userdata('refresh_token') . '"
                }';

                $curl = curl_init($token_url);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
                curl_setopt($curl, CURLOPT_HEADER, false);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-type: application/json"));
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $token_data);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);

                $json_response = curl_exec($curl);
                curl_close($curl);
                $json_response = json_decode($json_response);

                //update the token in db
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where('id', 1);
                $this->db->update(db_prefix() . 'api_accesstoken', array('access_token' => $json_response->access_token, 'access_expiry' => date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token' => $json_response->refresh_token, 'refresh_expiry' => date('Y-m-d H:i:s', strtotime(' +24 hours '))));

                $this->session->set_userdata('access_token', $json_response->access_token);
                $this->session->set_userdata('refresh_token', $json_response->refresh_token);
            }
        } else {
            $this->session->set_userdata('access_token', $token_data->access_token);
            $this->session->set_userdata('refresh_token', $token_data->refresh_token);
        }

        // $this->refreshAccessToken();

        return true;
    }

    //new methods with SQL DB for access token of yeastar Calling api
    public function get_sdk_access_token()
    {
        error_reporting(null);

        // hit the sql query first.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('id', 2);
        $token_data = $this->db->get(db_prefix() . 'api_accesstoken')->row();
        $currentTime = date('Y-m-d H:i:s');

        if (date($currentTime) > date('Y-m-d H:i:s', strtotime($token_data->access_expiry))) {
            if (date($currentTime) > date('Y-m-d H:i:s', strtotime($token_data->refresh_token))) {
                //get token
                $token_url = 'https://agre.ras.yeastar.com/openapi/v1.0/get_token';
                $login_data = '{
                    "username": "WpFB1nl3cVSF1hGtCd4NEmN3ivnKtw3t",
                    "password": "6griP5FpzSQyxdIV2h2pf0ksGs9Hqmts"
                }';

                $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
                $curl = curl_init($token_url);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
                curl_setopt($curl, CURLOPT_HEADER, false);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-type: application/json"));
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $login_data);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);

                $json_response = curl_exec($curl);
                curl_close($curl);
                $json_response = json_decode($json_response);

                //update the token in db
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where('id', 2);
                $this->db->update(db_prefix() . 'api_accesstoken', array('access_token' => $json_response->access_token, 'access_expiry' => date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token' => $json_response->refresh_token, 'refresh_expiry' => date('Y-m-d H:i:s', strtotime(' +24 hours '))));

                $this->session->set_userdata('sdk_access_token', $json_response->access_token);
                $this->session->set_userdata('sdk_refresh_token', $json_response->refresh_token);
            } else {
                // refresh token
                $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
                $token_url = 'https://agre.ras.yeastar.com/openapi/v1.0/refresh_token';
                $token_data = '{
                    "refresh_token": "' . $this->session->userdata('refresh_token') . '"
                }';

                $curl = curl_init($token_url);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
                curl_setopt($curl, CURLOPT_HEADER, false);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-type: application/json"));
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $token_data);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);

                $json_response = curl_exec($curl);
                curl_close($curl);
                $json_response = json_decode($json_response);

                //update the token in db
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where('id', 2);
                $this->db->update(db_prefix() . 'api_accesstoken', array('access_token' => $json_response->access_token, 'access_expiry' => date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token' => $json_response->refresh_token, 'refresh_expiry' => date('Y-m-d H:i:s', strtotime(' +24 hours '))));

                $this->session->set_userdata('sdk_access_token', $json_response->access_token);
                $this->session->set_userdata('sdk_refresh_token', $json_response->refresh_token);
            }
        } else {
            $this->session->set_userdata('sdk_access_token', $token_data->access_token);
            $this->session->set_userdata('sdk_refresh_token', $token_data->refresh_token);
        }

        // $this->refreshAccessToken();

        return true;
    }

}