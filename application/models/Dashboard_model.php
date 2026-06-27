<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @return array
     * Used in home dashboard page
     * Return all upcoming events this week
     */
    public function get_upcoming_events()
    {
        $monday_this_week = date('Y-m-d', strtotime('monday this week'));
        $sunday_this_week = date('Y-m-d', strtotime('sunday this week'));

        $this->db->where("(start BETWEEN '$monday_this_week' and '$sunday_this_week')");
        $this->db->where('(userid = ' . get_staff_user_id() . ' OR public = 1)');
        $this->db->order_by('start', 'desc');
        $this->db->limit(6);

        return $this->db->get(db_prefix() . 'events')->result_array();
    }

    /**
     * @param  integer (optional) Limit upcoming events
     * @return integer
     * Used in home dashboard page
     * Return total upcoming events next week
     */
    public function get_upcoming_events_next_week()
    {
        $monday_this_week = date('Y-m-d', strtotime('monday next week'));
        $sunday_this_week = date('Y-m-d', strtotime('sunday next week'));
        $this->db->where("(start BETWEEN '$monday_this_week' and '$sunday_this_week')");
        $this->db->where('(userid = ' . get_staff_user_id() . ' OR public = 1)');

        return $this->db->count_all_results(db_prefix() . 'events');
    }

    /**
     * @param  mixed
     * @return array
     * Used in home dashboard page, currency passed from javascript (undefined or integer)
     * Displays weekly payment statistics (chart)
     */
    public function get_weekly_payments_statistics($currency)
    {
        $all_payments = [];
        $has_permission_payments_view = has_permission('payments', '', 'view');
        $this->db->select(db_prefix() . 'invoicepaymentrecords.id, amount,' . db_prefix() . 'invoicepaymentrecords.date');
        $this->db->from(db_prefix() . 'invoicepaymentrecords');
        $this->db->join(db_prefix() . 'invoices', '' . db_prefix() . 'invoices.id = ' . db_prefix() . 'invoicepaymentrecords.invoiceid');
        $this->db->where('YEARWEEK(' . db_prefix() . 'invoicepaymentrecords.date) = YEARWEEK(CURRENT_DATE)');
        $this->db->where('' . db_prefix() . 'invoices.status !=', 5);
        if ($currency != 'undefined') {
            $this->db->where('currency', $currency);
        }

        if (!$has_permission_payments_view) {
            $this->db->where('invoiceid IN (SELECT id FROM ' . db_prefix() . 'invoices WHERE addedfrom=' . get_staff_user_id() . ' and addedfrom IN (SELECT staff_id FROM ' . db_prefix() . 'staff_permissions WHERE feature="invoices" AND capability="view_own"))');
        }

        // Current week
        $all_payments[] = $this->db->get()->result_array();
        $this->db->select(db_prefix() . 'invoicepaymentrecords.id, amount,' . db_prefix() . 'invoicepaymentrecords.date');
        $this->db->from(db_prefix() . 'invoicepaymentrecords');
        $this->db->join(db_prefix() . 'invoices', '' . db_prefix() . 'invoices.id = ' . db_prefix() . 'invoicepaymentrecords.invoiceid');
        $this->db->where('YEARWEEK(' . db_prefix() . 'invoicepaymentrecords.date) = YEARWEEK(CURRENT_DATE - INTERVAL 7 DAY) ');

        $this->db->where('' . db_prefix() . 'invoices.status !=', 5);
        if ($currency != 'undefined') {
            $this->db->where('currency', $currency);
        }

        if (!$has_permission_payments_view) {
            $this->db->where('invoiceid IN (SELECT id FROM ' . db_prefix() . 'invoices WHERE addedfrom=' . get_staff_user_id() . ' and addedfrom IN (SELECT staff_id FROM ' . db_prefix() . 'staff_permissions WHERE feature="invoices" AND capability="view_own"))');
        }

        // Last Week
        $all_payments[] = $this->db->get()->result_array();

        $chart = [
            'labels' => get_weekdays(),
            'datasets' => [
                [
                    'label' => _l('this_week_payments'),
                    'backgroundColor' => 'rgba(37,155,35,0.2)',
                    'borderColor' => '#84c529',
                    'borderWidth' => 1,
                    'tension' => false,
                    'data' => [
                        0,
                        0,
                        0,
                        0,
                        0,
                        0,
                        0,
                    ],
                ],
                [
                    'label' => _l('last_week_payments'),
                    'backgroundColor' => 'rgba(197, 61, 169, 0.5)',
                    'borderColor' => '#c53da9',
                    'borderWidth' => 1,
                    'tension' => false,
                    'data' => [
                        0,
                        0,
                        0,
                        0,
                        0,
                        0,
                        0,
                    ],
                ],
            ],
        ];


        for ($i = 0; $i < count($all_payments); $i++) {
            foreach ($all_payments[$i] as $payment) {
                $payment_day = date('l', strtotime($payment['date']));
                $x = 0;
                foreach (get_weekdays_original() as $day) {
                    if ($payment_day == $day) {
                        $chart['datasets'][$i]['data'][$x] += $payment['amount'];
                    }
                    $x++;
                }
            }
        }

        return $chart;
    }


    /**
     * @param  mixed
     * @return array
     * Used in home dashboard page, currency passed from javascript (undefined or integer)
     * Displays monthly payment statistics (chart)
     */
    public function get_monthly_payments_statistics($currency)
    {
        $all_payments = [];
        $has_permission_payments_view = has_permission('payments', '', 'view');
        $this->db->select('SUM(amount) as total, MONTH(' . db_prefix() . 'invoicepaymentrecords.date) as month');
        $this->db->from(db_prefix() . 'invoicepaymentrecords');
        $this->db->join(db_prefix() . 'invoices', '' . db_prefix() . 'invoices.id = ' . db_prefix() . 'invoicepaymentrecords.invoiceid');
        $this->db->where('YEAR(' . db_prefix() . 'invoicepaymentrecords.date) = YEAR(CURRENT_DATE)');
        $this->db->where('' . db_prefix() . 'invoices.status !=', 5);
        $this->db->group_by('month');

        if ($currency != 'undefined') {
            $this->db->where('currency', $currency);
        }

        if (!$has_permission_payments_view) {
            $this->db->where('invoiceid IN (SELECT id FROM ' . db_prefix() . 'invoices WHERE addedfrom=' . get_staff_user_id() . ' and addedfrom IN (SELECT staff_id FROM ' . db_prefix() . 'staff_permissions WHERE feature="invoices" AND capability="view_own"))');
        }

        $all_payments = $this->db->get()->result_array();

        for ($i = 1; $i <= 12; $i++) {
            if (!isset($all_payments[$i])) {
                $all_payments[$i]['total'] = 0;
                $all_payments[$i]['month'] = $i;
            }
            $all_payments[$i]['label'] = _l(date("F", mktime(0, 0, 0, $i, 1)));
        }
        usort($all_payments, function ($a, $b) {
            return (int) $a['month'] <=> (int) $b['month'];
        });

        $chart = [
            'labels' => array_column($all_payments, 'label'),
            'datasets' => [
                [
                    'label' => _l('report_sales_type_income'),
                    'backgroundColor' => 'rgba(37,155,35,0.2)',
                    'borderColor' => '#84c529',
                    'borderWidth' => 1,
                    'tension' => false,
                    'data' => array_column($all_payments, 'total'),
                ],
            ],
        ];
        return $chart;
    }

    public function projects_status_stats()
    {
        $this->load->model('projects_model');
        $statuses = $this->projects_model->get_project_statuses();
        $colors = get_system_favourite_colors();

        $chart = [
            'labels' => [],
            'datasets' => [],
        ];

        $_data = [];
        $_data['data'] = [];
        $_data['backgroundColor'] = [];
        $_data['hoverBackgroundColor'] = [];
        $_data['statusLink'] = [];


        $has_permission = has_permission('projects', '', 'view');
        $sql = '';
        foreach ($statuses as $status) {
            $sql .= ' SELECT COUNT(*) as total';
            $sql .= ' FROM ' . db_prefix() . 'projects';
            $sql .= ' WHERE status=' . $status['id'];
            if (!$has_permission) {
                $sql .= ' AND id IN (SELECT project_id FROM ' . db_prefix() . 'project_members WHERE staff_id=' . get_staff_user_id() . ')';
            }
            $sql .= ' UNION ALL ';
            $sql = trim($sql);
        }

        $result = [];
        if ($sql != '') {
            // Remove the last UNION ALL
            $sql = substr($sql, 0, -10);
            $result = $this->db->query($sql)->result();
        }

        foreach ($statuses as $key => $status) {
            array_push($_data['statusLink'], admin_url('projects?status=' . $status['id']));
            array_push($chart['labels'], $status['name']);
            array_push($_data['backgroundColor'], $status['color']);
            array_push($_data['hoverBackgroundColor'], adjust_color_brightness($status['color'], -20));
            array_push($_data['data'], $result[$key]->total);
        }

        $chart['datasets'][] = $_data;
        $chart['datasets'][0]['label'] = _l('home_stats_by_project_status');

        return $chart;
    }

    public function leads_status_stats()
    {
        $chart = [
            'labels' => [],
            'datasets' => [],
        ];

        $_data = [];
        $_data['data'] = [];
        $_data['backgroundColor'] = [];
        $_data['hoverBackgroundColor'] = [];
        $_data['statusLink'] = [];

        $result = get_leads_summary();

        foreach ($result as $status) {
            if ($status['color'] == '') {
                $status['color'] = '#737373';
            }
            array_push($chart['labels'], $status['name']);
            array_push($_data['backgroundColor'], $status['color']);
            if (!isset($status['junk']) && !isset($status['lost'])) {
                if (is_admin()) {
                    array_push($_data['statusLink'], admin_url('leads?status=' . $status['id']));
                } else {
                    array_push($_data['statusLink'], admin_url('contact_cards?status=' . $status['id']));
                }
            }
            array_push($_data['hoverBackgroundColor'], adjust_color_brightness($status['color'], -20));
            array_push($_data['data'], $status['total']);
        }

        $chart['datasets'][] = $_data;

        return $chart;
    }

    /**
     * Display total tickets awaiting reply by department (chart)
     * @return array
     */
    public function tickets_awaiting_reply_by_department()
    {
        $this->load->model('departments_model');
        $departments = $this->departments_model->get();
        $colors = get_system_favourite_colors();
        $chart = [
            'labels' => [],
            'datasets' => [],
        ];

        $_data = [];
        $_data['data'] = [];
        $_data['backgroundColor'] = [];
        $_data['hoverBackgroundColor'] = [];

        $i = 0;
        foreach ($departments as $department) {
            if (!is_admin()) {
                if (get_option('staff_access_only_assigned_departments') == 1) {
                    $staff_deparments_ids = $this->departments_model->get_staff_departments(get_staff_user_id(), true);
                    $departments_ids = [];
                    if (count($staff_deparments_ids) == 0) {
                        $departments = $this->departments_model->get();
                        foreach ($departments as $department) {
                            array_push($departments_ids, $department['departmentid']);
                        }
                    } else {
                        $departments_ids = $staff_deparments_ids;
                    }
                    if (count($departments_ids) > 0) {
                        $this->db->where('department IN (SELECT departmentid FROM ' . db_prefix() . 'staff_departments WHERE departmentid IN (' . implode(',', $departments_ids) . ') AND staffid="' . get_staff_user_id() . '")');
                    }
                }
            }
            $this->db->where_in('status', [
                1,
                2,
                4,
            ]);

            $this->db->where('department', $department['departmentid']);
            $this->db->where(db_prefix() . 'tickets.merged_ticket_id IS NULL', null, false);
            $total = $this->db->count_all_results(db_prefix() . 'tickets');

            if ($total > 0) {
                $color = '#333';
                if (isset($colors[$i])) {
                    $color = $colors[$i];
                }
                array_push($chart['labels'], $department['name']);
                array_push($_data['backgroundColor'], $color);
                array_push($_data['hoverBackgroundColor'], adjust_color_brightness($color, -20));
                array_push($_data['data'], $total);
            }
            $i++;
        }

        $chart['datasets'][] = $_data;

        return $chart;
    }

    /**
     * Display total tickets awaiting reply by status (chart)
     * @return array
     */
    public function tickets_awaiting_reply_by_status()
    {
        $this->load->model('tickets_model');
        $statuses = $this->tickets_model->get_ticket_status();
        $_statuses_with_reply = [
            1,
            2,
            4,
        ];

        $chart = [
            'labels' => [],
            'datasets' => [],
        ];

        $_data = [];
        $_data['data'] = [];
        $_data['backgroundColor'] = [];
        $_data['hoverBackgroundColor'] = [];
        $_data['statusLink'] = [];

        foreach ($statuses as $status) {
            if (in_array($status['ticketstatusid'], $_statuses_with_reply)) {
                if (!is_admin()) {
                    if (get_option('staff_access_only_assigned_departments') == 1) {
                        $staff_deparments_ids = $this->departments_model->get_staff_departments(get_staff_user_id(), true);
                        $departments_ids = [];
                        if (count($staff_deparments_ids) == 0) {
                            $departments = $this->departments_model->get();
                            foreach ($departments as $department) {
                                array_push($departments_ids, $department['departmentid']);
                            }
                        } else {
                            $departments_ids = $staff_deparments_ids;
                        }
                        if (count($departments_ids) > 0) {
                            $this->db->where('department IN (SELECT departmentid FROM ' . db_prefix() . 'staff_departments WHERE departmentid IN (' . implode(',', $departments_ids) . ') AND staffid="' . get_staff_user_id() . '")');
                        }
                    }
                }

                $this->db->where('status', $status['ticketstatusid']);
                $this->db->where(db_prefix() . 'tickets.merged_ticket_id IS NULL', null, false);
                $total = $this->db->count_all_results(db_prefix() . 'tickets');
                if ($total > 0) {
                    array_push($chart['labels'], ticket_status_translate($status['ticketstatusid']));
                    array_push($_data['statusLink'], admin_url('tickets/index/' . $status['ticketstatusid']));
                    array_push($_data['backgroundColor'], $status['statuscolor']);
                    array_push($_data['hoverBackgroundColor'], adjust_color_brightness($status['statuscolor'], -20));
                    array_push($_data['data'], $total);
                }
            }
        }

        $chart['datasets'][] = $_data;

        return $chart;
    }

    /**
     * Get contact counts by status
     * @param mixed $assigned_to Staff ID, array of staff IDs (for teams), or null for all
     * @param string|null $month Month filter in format 'Y-m'
     * @param string|null $date_from Start date filter
     * @param string|null $date_to End date filter
     * @param string $date_type Type of date to filter ('lastcontact' or 'dateadded')
     * @return array Array of contact counts by status
     */
    public function get_contact_counts_by_status($assigned_to = null, $month = null, $date_from = null, $date_to = null, $date_type = 'lastcontact')
    {
        $dateStartFilter = null;
        $dateEndFilter = null;
        $dateField = ($date_type == 'dateadded') ? 'dateadded' : 'lastcontact';

        // Priority: date_from/date_to > month > no filter
        if ($date_from != null && $date_from != "" && $date_to != null && $date_to != "") {
            $dateStartFilter = date('Y-m-d 00:00:00', strtotime($date_from));
            $dateEndFilter = date('Y-m-d 23:59:59', strtotime($date_to));
        } elseif ($month != null && $month != "") {
            $dateStartFilter = date('Y-m-01 00:00:00', strtotime($month));
            $dateEndFilter = date('Y-m-t 23:59:59', strtotime($month));
        }

        // Load leads model to get statuses dynamically
        $CI =& get_instance();
        $CI->load->model('leads_model');

        // Get all statuses from database
        $statuses = $CI->leads_model->get_status();

        $counts = [];

        foreach ($statuses as $status) {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('status' => $status['id'], 'lost' => 0, 'junk' => 0));

            if ($assigned_to !== null) {
                if (is_array($assigned_to)) {
                    $this->db->where_in('assigned', $assigned_to);
                } else {
                    $this->db->where('assigned', $assigned_to);
                }
            }

            if ($dateStartFilter != null && $dateEndFilter != null) {
                $this->db->where(array($dateField . ' >=' => $dateStartFilter, $dateField . ' <=' => $dateEndFilter));
            }

            $count = $this->db->get(db_prefix() . 'leads')->num_rows();

            // Generate abbreviation
            $words = explode(' ', $status['name']);
            $abbreviation = '';
            foreach ($words as $word) {
                if (strlen($word) > 0) {
                    $abbreviation .= strtoupper($word[0]);
                }
            }

            // Store with status details
            $counts[] = [
                'id' => $status['id'],
                'name' => $status['name'],
                'short_name' => $abbreviation,
                'color' => $status['color'],
                'count' => $count,
                'order' => $status['statusorder']
            ];
        }

        return $counts;
    }

    /**
     * Get sources funnel data
     * @param mixed $assigned_to Staff ID, array of staff IDs (for teams), or null for all
     * @param string|null $month Month filter in format 'Y-m'
     * @param string|null $date_from Start date filter
     * @param string|null $date_to End date filter
     * @param string $date_type Type of date to filter ('lastcontact' or 'dateadded')
     * @return array Array of sources with their funnel data
     */
    public function get_sources_funnel_data($assigned_to = null, $month = null, $date_from = null, $date_to = null, $date_type = 'lastcontact')
    {
        $dateStartFilter = null;
        $dateEndFilter = null;
        $dateField = ($date_type == 'dateadded') ? 'dateadded' : 'lastcontact';

        // Priority: date_from/date_to > month > no filter
        if ($date_from != null && $date_from != "" && $date_to != null && $date_to != "") {
            $dateStartFilter = date('Y-m-d 00:00:00', strtotime($date_from));
            $dateEndFilter = date('Y-m-d 23:59:59', strtotime($date_to));
        } elseif ($month != null && $month != "") {
            $dateStartFilter = date('Y-m-01 00:00:00', strtotime($month));
            $dateEndFilter = date('Y-m-t 23:59:59', strtotime($month));
        }

        $this->db->reset_query();
        $this->db->cache_off();
        $contact_sources = $this->db->get(db_prefix() . 'leads_sources')->result_array();

        // Load leads model to get statuses dynamically
        $CI =& get_instance();
        $CI->load->model('leads_model');
        $all_statuses = $CI->leads_model->get_status();

        $sources_funnels = [];
        $colors = [];

        // Get full status names instead of abbreviations for chart categories
        $status_categories = array_map(function ($status) {
            return $status['name'];
        }, $all_statuses);

        // Generate abbreviated status categories
        // $status_categories = array_map(function ($status) {
        //     $words = explode(' ', $status['name']);
        //     $abbreviation = '';
        //     foreach ($words as $word) {
        //         if (strlen($word) > 0) {
        //             $abbreviation .= strtoupper($word[0]);
        //         }
        //     }
        //     return $abbreviation;
        // }, $all_statuses);

        foreach ($contact_sources as $source) {
            // Check if source has any leads
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('source' => $source['id'], 'lost' => 0, 'junk' => 0));

            if ($assigned_to !== null) {
                if (is_array($assigned_to)) {
                    $this->db->where_in('assigned', $assigned_to);
                } else {
                    $this->db->where('assigned', $assigned_to);
                }
            }

            if ($dateStartFilter != null && $dateEndFilter != null) {
                $this->db->where(array($dateField . ' >=' => $dateStartFilter, $dateField . ' <=' => $dateEndFilter));
            }

            $total_row = $this->db->count_all_results(db_prefix() . 'leads');

            if ($total_row > 0) {
                $counter_array = array();

                foreach ($all_statuses as $status) {
                    $this->db->reset_query();
                    $this->db->cache_off();
                    $this->db->where(array('status' => $status['id'], 'source' => $source['id'], 'lost' => 0, 'junk' => 0));

                    if ($assigned_to !== null) {
                        if (is_array($assigned_to)) {
                            $this->db->where_in('assigned', $assigned_to);
                        } else {
                            $this->db->where('assigned', $assigned_to);
                        }
                    }

                    if ($dateStartFilter != null && $dateEndFilter != null) {
                        $this->db->where(array($dateField . ' >=' => $dateStartFilter, $dateField . ' <=' => $dateEndFilter));
                    }

                    $counter = $this->db->get(db_prefix() . 'leads')->num_rows();
                    array_push($counter_array, $counter);
                }

                $sources_funnels[] = array(
                    'name' => $source['name'],
                    'data' => $counter_array
                );

                $colors[] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
            }
        }

        return [
            'sources_funnels' => $sources_funnels,
            'colors' => $colors,
            'status_categories' => $status_categories
        ];
    }

    /**
     * Get total leads count (from leads table)
     * @param int|null $assigned_to Staff ID to filter by (null for all)
     * @return int Total leads count
     */
    public function get_total_leads($assigned_to = null)
    {
        $this->db->reset_query();
        $this->db->cache_off();

        if ($assigned_to !== null) {
            $this->db->where('assigned', $assigned_to);
        }

        return $this->db->count_all_results(db_prefix() . 'leads');
    }

    /**
     * Get total database leads count (from db_leads table)
     * @param int|null $assigned_to Staff ID to filter by (null for all)
     * @return int Total database leads count
     */
    public function get_total_db_leads($assigned_to = null)
    {
        $this->db->reset_query();
        $this->db->cache_off();

        if ($assigned_to !== null) {
            $this->db->where('assigned', $assigned_to);
        }

        return $this->db->count_all_results(db_prefix() . 'db_leads');
    }

    /**
     * Get total masking data (calls to make)
     * @param int|null $assigned_to Staff ID to filter by (null for all)
     * @return int Total masking data count
     */
    public function get_total_masking_data($assigned_to = null)
    {
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where(array('status' => 2, 'lead_call' => 0, 'phonenumber!=' => ''));

        if ($assigned_to !== null) {
            $this->db->where('campaign_assigned', $assigned_to);
        }

        $this->db->order_by('campaign_id', 'DESC');
        return $this->db->get(db_prefix() . 'leads')->num_rows();
    }

    /**
     * Get today's reminders count
     * @param int|null $staff_id Staff ID to filter by (null for all)
     * @return int Reminders count
     */
    public function get_today_reminders_count($staff_id = null)
    {
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where(array(
            'date >=' => date('Y-m-d 00:00:00'),
            'date <=' => date('Y-m-d 23:59:59'),
            'rel_type' => 'lead'
        ));

        if ($staff_id !== null) {
            $this->db->where('staff', $staff_id);
        }

        return $this->db->get(db_prefix() . 'reminders')->num_rows();
    }

    /**
     * Get today's todos count
     * @param int|null $staff_id Staff ID to filter by (null for all)
     * @return int Todos count
     */
    public function get_today_todos_count($staff_id = null)
    {
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where(array(
            'dateadded >=' => date('Y-m-d 00:00:00'),
            'dateadded <=' => date('Y-m-d 23:59:59')
        ));

        if ($staff_id !== null) {
            $this->db->where('staffid', $staff_id);
        }

        return $this->db->get(db_prefix() . 'todos')->num_rows();
    }

    /**
     * Get filtered leads status stats in Chart.js format
     * @param mixed $assigned_to Staff ID, array of staff IDs (for teams), or null for all
     * @param string|null $date_from Start date filter
     * @param string|null $date_to End date filter
     * @param string $date_type Type of date to filter ('lastcontact' or 'dateadded')
     * @return array Chart.js formatted data
     */
    public function get_filtered_leads_status_stats($assigned_to = null, $date_from = null, $date_to = null, $date_type = 'lastcontact')
    {
        $dateStartFilter = null;
        $dateEndFilter = null;
        $dateField = ($date_type == 'dateadded') ? 'dateadded' : 'lastcontact';

        if ($date_from != null && $date_from != '' && $date_to != null && $date_to != '') {
            $dateStartFilter = date('Y-m-d 00:00:00', strtotime($date_from));
            $dateEndFilter = date('Y-m-d 23:59:59', strtotime($date_to));
        }

        $CI = &get_instance();
        $CI->load->model('leads_model');
        $statuses = $CI->leads_model->get_status();

        // Add lost leads status
        $statuses[] = [
            'id' => '1000012',
            'lost' => true,
            'name' => _l('lost_leads'),
            'color' => '#fc2d42',
        ];

        $chart = [
            'labels' => [],
            'datasets' => [],
        ];

        $_data = [];
        $_data['data'] = [];
        $_data['backgroundColor'] = [];
        $_data['hoverBackgroundColor'] = [];
        $_data['statusLink'] = [];

        foreach ($statuses as $status) {
            $this->db->reset_query();
            $this->db->cache_off();

            if (isset($status['lost'])) {
                $this->db->where('lost', 1);
            } elseif (isset($status['junk'])) {
                $this->db->where('junk', 1);
            } else {
                $this->db->where('status', $status['id']);
            }

            if ($assigned_to !== null) {
                if (is_array($assigned_to)) {
                    $this->db->where_in('assigned', $assigned_to);
                } else {
                    $this->db->where('assigned', $assigned_to);
                }
            }

            if ($dateStartFilter != null && $dateEndFilter != null) {
                $this->db->where($dateField . ' >=', $dateStartFilter);
                $this->db->where($dateField . ' <=', $dateEndFilter);
            }

            $count = $this->db->count_all_results(db_prefix() . 'leads');

            $color = isset($status['color']) && $status['color'] != '' ? $status['color'] : '#737373';

            array_push($chart['labels'], $status['name']);
            array_push($_data['backgroundColor'], $color);
            array_push($_data['hoverBackgroundColor'], adjust_color_brightness($color, -20));
            array_push($_data['data'], $count);

            if (!isset($status['junk']) && !isset($status['lost'])) {
                array_push($_data['statusLink'], admin_url('leads?status=' . $status['id']));
            }
        }

        $chart['datasets'][] = $_data;

        return $chart;
    }

    /**
     * Get DB Leads contact counts by status
     * @param mixed $assigned_to Staff ID, array of staff IDs, or null for all
     * @param string|null $month Month filter
     * @param string|null $date_from Start date
     * @param string|null $date_to End date
     * @return array
     */
    public function get_db_leads_contact_counts_by_status($assigned_to = null, $month = null, $date_from = null, $date_to = null)
    {
        $dateStartFilter = null;
        $dateEndFilter = null;

        if ($date_from != null && $date_from != "") {
            $dateStartFilter = date('Y-m-d 00:00:00', strtotime($date_from));
        }
        if ($date_to != null && $date_to != "") {
            $dateEndFilter = date('Y-m-d 23:59:59', strtotime($date_to));
        }
        if ($month != null && $month != "" && $dateStartFilter == null && $dateEndFilter == null) {
            $dateStartFilter = date('Y-m-01 00:00:00', strtotime($month));
            $dateEndFilter = date('Y-m-t 23:59:59', strtotime($month));
        }

        $CI =& get_instance();
        $CI->load->model('db_leads_model');
        $statuses = $CI->db_leads_model->get_status();

        $counts = [];
        foreach ($statuses as $status) {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('status', $status['id']);

            if ($assigned_to !== null) {
                if (is_array($assigned_to)) {
                    $this->db->where_in('assigned', $assigned_to);
                } else {
                    $this->db->where('assigned', $assigned_to);
                }
            }

            if ($dateStartFilter != null) {
                $this->db->where('dateadded >=', $dateStartFilter);
            }
            if ($dateEndFilter != null) {
                $this->db->where('dateadded <=', $dateEndFilter);
            }

            $count = $this->db->get(db_prefix() . 'db_leads')->num_rows();

            $counts[] = [
                'id' => $status['id'],
                'name' => $status['name'],
                'color' => isset($status['color']) ? $status['color'] : '#737373',
                'count' => $count,
                'order' => isset($status['statusorder']) ? $status['statusorder'] : 0
            ];
        }

        return $counts;
    }

    /**
     * Get Deals contact counts by status
     * @param mixed $assigned_to Staff ID, array of staff IDs, or null for all
     * @param string|null $month Month filter
     * @param string|null $date_from Start date
     * @param string|null $date_to End date
     * @return array
     */
    public function get_deals_contact_counts_by_status($assigned_to = null, $month = null, $date_from = null, $date_to = null)
    {
        $dateStartFilter = null;
        $dateEndFilter = null;

        if ($date_from != null && $date_from != "") {
            $dateStartFilter = date('Y-m-d 00:00:00', strtotime($date_from));
        }
        if ($date_to != null && $date_to != "") {
            $dateEndFilter = date('Y-m-d 23:59:59', strtotime($date_to));
        }
        if ($month != null && $month != "" && $dateStartFilter == null && $dateEndFilter == null) {
            $dateStartFilter = date('Y-m-01 00:00:00', strtotime($month));
            $dateEndFilter = date('Y-m-t 23:59:59', strtotime($month));
        }

        $CI =& get_instance();
        $CI->load->model('deals_model');
        $statuses = $CI->deals_model->get_status();

        $counts = [];
        foreach ($statuses as $status) {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('deal_status', $status['id']);

            if ($assigned_to !== null) {
                if (is_array($assigned_to)) {
                    $this->db->where_in('agent', $assigned_to);
                } else {
                    $this->db->where('agent', $assigned_to);
                }
            }

            if ($dateStartFilter != null) {
                $this->db->where('datecreated >=', $dateStartFilter);
            }
            if ($dateEndFilter != null) {
                $this->db->where('datecreated <=', $dateEndFilter);
            }

            $count = $this->db->get(db_prefix() . 'deals')->num_rows();

            $counts[] = [
                'id' => $status['id'],
                'name' => $status['name'],
                'color' => isset($status['color']) ? $status['color'] : '#737373',
                'count' => $count,
                'order' => isset($status['statusorder']) ? $status['statusorder'] : 0
            ];
        }

        return $counts;
    }
}
