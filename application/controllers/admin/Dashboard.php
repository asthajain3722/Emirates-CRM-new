<?php

use app\services\utilities\Str;

defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('dashboard_model');
    }

    /* This is admin dashboard view */
    public function index()
    {
        close_setup_menu();
        $this->load->model('departments_model');
        $this->load->model('todo_model');
        $data['departments'] = $this->departments_model->get();

        $data['todos'] = $this->todo_model->get_todo_items(0);
        // Only show last 5 finished todo items
        $this->todo_model->setTodosLimit(5);
        $data['todos_finished'] = $this->todo_model->get_todo_items(1);
        $data['upcoming_events_next_week'] = $this->dashboard_model->get_upcoming_events_next_week();
        $data['upcoming_events'] = $this->dashboard_model->get_upcoming_events();
        $data['title'] = _l('dashboard_string');

        $this->load->model('contracts_model');
        $data['expiringContracts'] = $this->contracts_model->get_contracts_about_to_expire(get_staff_user_id());

        $this->load->model('currencies_model');
        $data['currencies'] = $this->currencies_model->get();
        $data['base_currency'] = $this->currencies_model->get_base_currency();
        $data['activity_log'] = $this->misc_model->get_activity_log();
        // Tickets charts
        $tickets_awaiting_reply_by_status = $this->dashboard_model->tickets_awaiting_reply_by_status();
        $tickets_awaiting_reply_by_department = $this->dashboard_model->tickets_awaiting_reply_by_department();

        $data['tickets_reply_by_status'] = json_encode($tickets_awaiting_reply_by_status);
        $data['tickets_awaiting_reply_by_department'] = json_encode($tickets_awaiting_reply_by_department);

        $data['tickets_reply_by_status_no_json'] = $tickets_awaiting_reply_by_status;
        $data['tickets_awaiting_reply_by_department_no_json'] = $tickets_awaiting_reply_by_department;

        $data['projects_status_stats'] = json_encode($this->dashboard_model->projects_status_stats());
        $data['leads_status_stats'] = json_encode($this->dashboard_model->leads_status_stats());
        // print_r($data['leads_status_stats']);die;
        $data['google_ids_calendars'] = $this->misc_model->get_google_calendar_ids();
        $data['bodyclass'] = 'dashboard invoices-total-manual';
        $this->load->model('announcements_model');
        $data['staff_announcements'] = $this->announcements_model->get();
        $data['total_undismissed_announcements'] = $this->announcements_model->get_total_undismissed_announcements();

        $this->load->model('projects_model');
        $data['projects_activity'] = $this->projects_model->get_activity('', hooks()->apply_filters('projects_activity_dashboard_limit', 20));
        add_calendar_assets();
        $this->load->model('utilities_model');
        $this->load->model('estimates_model');
        $data['estimate_statuses'] = $this->estimates_model->get_statuses();

        $this->load->model('proposals_model');
        $data['proposal_statuses'] = $this->proposals_model->get_statuses();

        $wps_currency = 'undefined';
        if (is_using_multiple_currencies()) {
            $wps_currency = $data['base_currency']->id;
        }
        $data['weekly_payment_stats'] = json_encode($this->dashboard_model->get_weekly_payments_statistics($wps_currency));

        $data['dashboard'] = true;

        $data['user_dashboard_visibility'] = get_staff_meta(get_staff_user_id(), 'dashboard_widgets_visibility');

        if (!$data['user_dashboard_visibility']) {
            $data['user_dashboard_visibility'] = [];
        } else {
            $data['user_dashboard_visibility'] = unserialize($data['user_dashboard_visibility']);
        }
        $data['user_dashboard_visibility'] = json_encode($data['user_dashboard_visibility']);

        $data['tickets_report'] = [];
        if (is_admin()) {
            $data['tickets_report'] = (new \app\services\TicketsReportByStaff())->filterBy('this_month');
        }

        // need to find the call logs and other details for staff.
        if (is_staff_member() && !is_admin()) {
            // need to find the staff total calls for today.
            $ext_parms = '';
            $type = 'extcallstatistics';
            $strStart = date('m/d/Y 00:00:00');
            $strEnd = date('m/d/Y 23:59:59');
            $ext_parms .= '&start_time=' . $strStart . '&end_time=' . $strEnd;

            $extension = get_staff_extension_number();
            if ($extension > 0) {
                $this->getAccessToken();
                error_reporting(null);

                $ext_parms .= '&call_from=' . $extension;
                //get call logs search
                $calllogs_url = 'https://agre.ras.yeastar.com/openapi/v1.0/cdr/search?access_token=' . $this->session->userdata('access_token') . $ext_parms;

                $calllogs_url = str_replace(" ", '%20', $calllogs_url);

                $curl = curl_init($calllogs_url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

                //execute the session
                $curl_response = curl_exec($curl);
                //finish off the session
                curl_close($curl);
                $curl_jason = json_decode($curl_response, true);

                $data['total_calls'] = $curl_jason['total_number'];
            } else {
                $data['total_calls'] = 0;
            }

            // find the call masking data using model
            $data['total_masking_data'] = $this->dashboard_model->get_total_masking_data(get_staff_user_id());

            //need to find the today's reminders and todo's using model
            $data['r_count'] = $this->dashboard_model->get_today_reminders_count(get_staff_user_id());
            $data['t_count'] = $this->dashboard_model->get_today_todos_count(get_staff_user_id());

            // Check if current user is a team manager first
            $this->db->where('team_manager', get_staff_user_id());
            $user_teams = $this->db->get(db_prefix() . 'teams')->result_array();
            $data['is_team_manager'] = !empty($user_teams);

            // Collect all team member IDs if user is team manager
            $all_team_member_ids = [];
            if ($data['is_team_manager']) {
                foreach ($user_teams as $team) {
                    $members = array_filter(explode(',', $team['team_members']), function ($v) {
                        return $v !== '';
                    });
                    $all_team_member_ids = array_merge($all_team_member_ids, $members);
                }
                // Add the team manager himself
                $all_team_member_ids[] = (string) get_staff_user_id();
                $all_team_member_ids = array_values(array_unique($all_team_member_ids));
            } else {
                $all_team_member_ids = [get_staff_user_id()];
            }

            // get the details of last 7 days - for team managers, show all team members' data
            $confirmation_array = [];
            $reminder_array = [];
            $meeting_array = [];
            $date_array = [];

            for ($i = 6; $i >= 0; $i--) {
                $day = date('Y-m-d', strtotime('-' . $i . 'days'));

                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where(array('dateadded >=' => $day . ' 00:00:00', 'dateadded <=' => $day . ' 23:59:59', 'status' => 1));
                $this->db->where_in('assigned', $all_team_member_ids);
                $conf_count = $this->db->get(db_prefix() . 'leads')->num_rows();

                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where(array('dateadded >=' => $day . ' 00:00:00', 'dateadded <=' => $day . ' 23:59:59', 'status' => 16));
                $this->db->where_in('assigned', $all_team_member_ids);
                $rem_count = $this->db->get(db_prefix() . 'leads')->num_rows();

                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where(array('dateadded >=' => $day . ' 00:00:00', 'dateadded <=' => $day . ' 23:59:59', 'status' => 8));
                $this->db->where_in('assigned', $all_team_member_ids);
                $meet_count = $this->db->get(db_prefix() . 'leads')->num_rows();

                array_push($confirmation_array, $conf_count);
                array_push($reminder_array, $rem_count);
                array_push($meeting_array, $meet_count);
                array_push($date_array, date('dS M', strtotime($day)));
            }

            $data['confirmation_array'] = $confirmation_array;
            $data['reminder_array'] = $reminder_array;
            $data['meeting_array'] = $meeting_array;
            $data['date_array'] = $date_array;

            // Get sources funnel data - for team managers, aggregate all team members' data
            if ($data['is_team_manager']) {
                // Aggregate data for all team members
                $aggregated_data = [];
                $colors = [];
                $status_categories = [];
                
                foreach ($all_team_member_ids as $member_id) {
                    $member_data = $this->dashboard_model->get_sources_funnel_data($member_id, null);
                    
                    if (empty($colors)) {
                        $colors = $member_data['colors'];
                        $status_categories = $member_data['status_categories'];
                    }
                    
                    // Aggregate the sources_funnels data
                    foreach ($member_data['sources_funnels'] as $source) {
                        if (!isset($aggregated_data[$source['name']])) {
                            $aggregated_data[$source['name']] = [
                                'name' => $source['name'],
                                'data' => array_fill(0, count($source['data']), 0)
                            ];
                        }
                        
                        foreach ($source['data'] as $data_idx => $value) {
                            $aggregated_data[$source['name']]['data'][$data_idx] += $value;
                        }
                    }
                }
                
                $data['sources_funnels'] = array_values($aggregated_data);
            } else {
                $funnel_data = $this->dashboard_model->get_sources_funnel_data(get_staff_user_id(), null);
                $data['sources_funnels'] = $funnel_data['sources_funnels'];
            }

            // Get total leads count (from tblleads) and total database count (from tbldb_leads)
            $data['total_leads'] = $this->dashboard_model->get_total_leads(get_staff_user_id());
            $data['total_database'] = $this->dashboard_model->get_total_db_leads(get_staff_user_id());

            // If team manager, load team members from all their teams for dropdowns
            if ($data['is_team_manager']) {
                // Load only staff who are team members or the team manager
                $this->db->where_in('staffid', $all_team_member_ids);
                $this->db->where('active', 1);
                $data['team_staff'] = $this->db->get(db_prefix() . 'staff')->result_array();
            }
            // find the top 3 top caller teams.
            // $this->db->reset_query(); $this->db->cache_off();
            // $teams = $this->db->get(db_prefix().'teams');
            // $team_result = [];
            // $this->getAccessToken();
            // foreach($teams->result() as $team)
            // {
            //     $ext_parms = '&type='.$type;
            //     $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
            //     $menuoption_url = 'https://agre.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token='.$this->session->userdata('access_token').'&menu=extension';
            //     $curl = curl_init($menuoption_url);
            //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            //     curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            //     curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            //     $curl_response = curl_exec($curl);
            //     curl_close($curl);
            //     $curl_jason = json_decode($curl_response, true);

            //     $team_arr = explode(',',$team->team_members.','.$team->team_manager);
            //     $team_ext = array();
            //     foreach($team_arr as $t)
            //     {
            //         $this->db->reset_query(); $this->db->cache_off();
            //         $this->db->where('staffid',$t);
            //         $staff_extension = $this->db->get(db_prefix().'staff ')->row()->extension;
            //         $team_ext[] = $staff_extension;
            //     }

            //     $ext_id = array();

            //     // print_r($curl_jason['data']);print_r($team_ext);die;
            //     foreach($curl_jason['data'] as $d)
            //     {
            //         if(in_array($d['text'], $team_ext))
            //         {
            //           $ext_id[] = $d['value'];
            //         }
            //     }
            //     $ext_parms .= '&ext_id_list='.implode(',',$ext_id);

            //     $call_report_list = 'https://agre.ras.yeastar.com/openapi/v1.0/call_report/list?access_token='.$this->session->userdata('access_token').$ext_parms;
            //     $call_report_list = str_replace(" ", '%20', $call_report_list);
            //     $curl = curl_init($call_report_list);
            //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            //     curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            //     curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            //     //execute the session
            //     $curl_response = curl_exec($curl);
            //     curl_close($curl);
            //     $curl_jason = json_decode($curl_response, true);

            //     $total_team_calls      = 0;
            //     $total_team_calls_data = $curl_jason['ext_call_statistics_list'];

            //     foreach($total_team_calls_data as $calls)
            //     {
            //         $total_team_calls += $calls['total_call_count'];
            //     }

            //     $temp_array = array();

            //     $temp_array['team_name']  = $team->team_name;
            //     $temp_array['team_calls'] = $total_team_calls;

            //     $this->db->reset_query(); $this->db->cache_off();
            //     $this->db->where(array('lastcontact >=' => date('Y-m-d 00:00:00'), 'lastcontact <= ' => date('Y-m-d 23:59:59'),'status'=>3));
            //     $this->db->where_in('assigned',$team_arr);
            //     $co_count = $this->db->get(db_prefix().'leads')->num_rows();
            //     $temp_array['co_count'] = $co_count;

            //     $this->db->reset_query(); $this->db->cache_off();
            //     $this->db->where(array('lastcontact >=' => date('Y-m-d 00:00:00'), 'lastcontact <= ' => date('Y-m-d 23:59:59'),'status'=>4));
            //     $this->db->where_in('assigned',$team_arr);
            //     $me_count = $this->db->get(db_prefix().'leads')->num_rows();
            //     $temp_array['me_count'] = $me_count;

            //     $team_result[] = $temp_array;
            // }

            // $keys = array_column($team_result, 'team_calls');
            // array_multisort($keys, SORT_DESC, $team_result);

            // $data['team_result'] = $team_result;


            // need to hit call api for top caller
            // $ext_parms = '&type='.$type;
            // $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;

            // $this->getAccessToken();
            // $menuoption_url = 'https://agre.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token='.$this->session->userdata('access_token').'&menu=ext_group';
            // $curl = curl_init($menuoption_url);
            // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            // $curl_response = curl_exec($curl);
            // curl_close($curl);
            // $curl_jason = json_decode($curl_response, true);
            // $ext_id = $curl_jason['data'][0]['value'];
            // $ext_parms .= '&ext_id_list='.$ext_id;

            // //hit call reports api
            // $call_report_list = 'https://agre.ras.yeastar.com/openapi/v1.0/call_report/list?access_token='.$this->session->userdata('access_token').$ext_parms;
            // $call_report_list = str_replace(" ", '%20', $call_report_list);
            // $curl = curl_init($call_report_list);
            // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            // //execute the session
            // $curl_response = curl_exec($curl);
            // curl_close($curl);
            // $curl_jason = json_decode($curl_response, true);

            // $call_report_data = $curl_jason['ext_call_statistics_list'];

            // $keys = array_column($call_report_data, 'total_call_count');
            // array_multisort($keys, SORT_DESC, $call_report_data);

            // $data['call_report_data'] = $call_report_data;

            $data['staff'] = $this->staff_model->get('', ['active' => 1]);

            $staff_name = array();
            foreach ($data['staff'] as $staff) {
                $staff_name[$staff['extension']] = $staff['firstname'] . ' ' . $staff['lastname'];
            }
            $data['staff_name'] = $staff_name;


        } else {
            // Admin dashboard - use model methods for dynamic statistics
            $month = null; // You can add month filter logic here if needed

            // Get contact counts by status using model (now returns array of status objects)
            $contact_counts = $this->dashboard_model->get_contact_counts_by_status(null, $month);
            $data['contact_counts'] = $contact_counts; // Pass all status counts to view

            // Get sources funnel data using model
            $funnel_data = $this->dashboard_model->get_sources_funnel_data(null, $month);
            $data['sources_funnels'] = $funnel_data['sources_funnels'];
            $data['sources_funnels_colors'] = $funnel_data['colors'];
            $data['status_categories'] = $funnel_data['status_categories']; // Dynamic status names for charts

            // Get total leads count (from tblleads) and total database count (from tbldb_leads)
            $data['total_leads'] = $this->dashboard_model->get_total_leads(null);
            $data['total_database'] = $this->dashboard_model->get_total_db_leads(null);

            // Get total masking data using model
            $data['total_masking_data'] = $this->dashboard_model->get_total_masking_data(null);

            // Get today's reminders and todos using model
            $data['r_count'] = $this->dashboard_model->get_today_reminders_count(null);
            $data['t_count'] = $this->dashboard_model->get_today_todos_count(null);

            $data['total_calls'] = 0;

            // Get teams and staff for filters
            $data['teams'] = $this->db->get(db_prefix() . 'teams')->result_array();
            $data['staff'] = $this->staff_model->get('', ['active' => 1]);

            // Build teams members map for client-side agent filtering (including team_manager)
            $teams_members_map = [];
            foreach ($data['teams'] as $team) {
                $members = array_filter(explode(',', $team['team_members']), function ($v) {
                    return $v !== '';
                });
                $members[] = (string) $team['team_manager'];
                $members = array_unique(array_filter($members));
                $teams_members_map[$team['team_id']] = array_values(array_map('strval', $members));
            }
            $data['teams_members_map'] = $teams_members_map;

            // DB Leads contact counts for dashboard
            $data['db_leads_contact_counts'] = $this->dashboard_model->get_db_leads_contact_counts_by_status(null, null);

            // Deals contact counts for dashboard
            $data['deals_contact_counts'] = $this->dashboard_model->get_deals_contact_counts_by_status(null, null);
        }


        $data = hooks()->apply_filters('before_dashboard_render', $data);
        $this->load->view('admin/dashboard/dashboard', $data);
    }

    /* Get the total points for each sales Date: 12-03-24 */
    public function get_points_data()
    {
        if (is_admin()) {
            $sales_range = $this->input->get('sales_range');
            // need to get the each and every active sales agent and find the points of that agent.
            $staffs = $this->staff_model->get('', ['active' => 1]);

            $users_array = array();
            $total_points_array = array();
            foreach ($staffs as $staff) {
                if ($staff['admin'] == 0) {
                    $this->db->reset_query();
                    $this->db->cache_off();
                    $this->db->select_sum('lead_points');
                    $this->db->from(db_prefix() . 'leads');
                    $this->db->where('assigned', $staff['staffid']);

                    if ($sales_range == "today") {
                        $this->db->where('lastcontact >=', date('Y-m-d H:i:s'));
                        $this->db->where('lastcontact <=', date('Y-m-d H:i:s'));
                    } elseif ($sales_range == "this_month") {
                        $pm = intval(date('m'));
                        $pmy = intval(date('Y'));

                        $this->db->where('MONTH(lastcontact) >=', $pm);
                        $this->db->where('YEAR(lastcontact) <=', $pmy);
                    } elseif ($sales_range == "last_month") {

                        $pm = intval(date('m', strtotime("first day of last month")));
                        $pmy = intval(date('Y', strtotime("first day of last month")));

                        $this->db->where('MONTH(lastcontact) >=', $pm);
                        $this->db->where('YEAR(lastcontact) <=', $pmy);
                    } elseif ($sales_range == "this_week") {
                        $pm = date('Y-m-d H:i:s', strtotime("Monday this week"));
                        $pmy = date('Y-m-d H:i:s', strtotime("Sunday this week"));

                        $this->db->where('lastcontact >=', $pm);
                        $this->db->where('lastcontact <=', $pmy);
                    } elseif ($sales_range == "last_week") {
                        $pm = date('Y-m-d H:i:s', strtotime("Monday last week"));
                        $pmy = date('Y-m-d H:i:s', strtotime("Sunday last week"));

                        $this->db->where('lastcontact >=', $pm);
                        $this->db->where('lastcontact <=', $pmy);
                    } elseif ($sales_range == "period") {
                        $pm = date('Y-m-d H:i:s', strtotime($this->input->get('period_from')));
                        $pmy = date('Y-m-d H:i:s', strtotime($this->input->get('period_to')));

                        if ($this->input->get('period_from') != "" && $this->input->get('period_to') != "") {
                            $this->db->where('lastcontact >=', $pm);
                            $this->db->where('lastcontact <=', $pmy);
                        }
                    }

                    $query = $this->db->get()->row();

                    // echo $this->db->last_query();die;

                    $count = $query->lead_points;
                    if ($count > 0) {
                        $lead_points = $count;
                    } else {
                        $lead_points = 0;
                    }

                    $users_array[] = $staff['firstname'] . ' ' . $staff['lastname'];
                    $total_points_array[] = $lead_points;
                }
            }
            echo json_encode([
                'errcode' => 0,
                'users' => $users_array,
                'points' => $total_points_array
            ]);
        } else {
            echo json_encode([
                'errcode' => 1
            ]);
        }
    }

    /* Chart weekly payments statistics on home page / ajax */
    public function weekly_payments_statistics($currency)
    {
        if ($this->input->is_ajax_request()) {
            echo json_encode($this->dashboard_model->get_weekly_payments_statistics($currency));
            die();
        }
    }

    /* Chart monthly payments statistics on home page / ajax */
    public function monthly_payments_statistics($currency)
    {
        if ($this->input->is_ajax_request()) {
            echo json_encode($this->dashboard_model->get_monthly_payments_statistics($currency));
            die();
        }
    }

    public function ticket_widget($type)
    {
        $data['tickets_report'] = (new \app\services\TicketsReportByStaff())->filterBy($type);
        $this->load->view('admin/dashboard/widgets/tickets_report_table', $data);
    }

    /* Get funnel data with date filters / ajax */
    public function get_funnel_data()
    {
        if (!is_admin()) {
            echo json_encode(['error' => 'Unauthorized']);
            die();
        }

        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $date_type = $this->input->get('date_type') ? $this->input->get('date_type') : 'lastcontact';

        $funnel_data = $this->dashboard_model->get_sources_funnel_data(null, null, $date_from, $date_to, $date_type);

        $has_data = !empty($funnel_data['sources_funnels']);

        echo json_encode([
            'success' => true,
            'has_data' => $has_data,
            'sources_funnels' => $funnel_data['sources_funnels'],
            'colors' => $funnel_data['colors'],
            'status_categories' => $funnel_data['status_categories']
        ]);
        die();
    }

    /* Get pie chart data with filters / ajax */
    public function get_pie_chart_data()
    {
        if (!is_admin()) {
            echo json_encode(['error' => 'Unauthorized']);
            die();
        }

        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $date_type = $this->input->get('date_type') ? $this->input->get('date_type') : 'lastcontact';
        $team_id = $this->input->get('team_id');
        $agent_id = $this->input->get('agent_id');

        // Validate team-agent relationship
        if (!empty($team_id) && !empty($agent_id)) {
            $team = $this->db->get_where(db_prefix() . 'teams', ['team_id' => $team_id])->row();
            if ($team) {
                $all_members = array_filter(explode(',', $team->team_members));
                $all_members[] = (string) $team->team_manager;
                $all_members = array_unique($all_members);
                if (!in_array($agent_id, $all_members)) {
                    // Get agent name
                    $agent = $this->db->get_where(db_prefix() . 'staff', ['staffid' => $agent_id])->row();
                    $agent_name = $agent ? $agent->firstname . ' ' . $agent->lastname : 'Selected agent';

                    echo json_encode([
                        'success' => false,
                        'message' => $agent_name . ' is not a team member of ' . $team->team_name
                    ]);
                    die();
                }
            }
        }

        // Get team members if team is selected
        $assigned_to = null;
        if (!empty($agent_id)) {
            // If agent is selected, use only that agent (regardless of team selection)
            $assigned_to = [$agent_id];
        } elseif (!empty($team_id)) {
            // If only team is selected, use all team members
            $team = $this->db->get_where(db_prefix() . 'teams', ['team_id' => $team_id])->row();
            if ($team) {
                $assigned_to = array_filter(explode(',', $team->team_members));
                $assigned_to[] = (string) $team->team_manager;
                $assigned_to = array_values(array_unique($assigned_to));
            }
        }

        $contact_counts = $this->dashboard_model->get_contact_counts_by_status($assigned_to, null, $date_from, $date_to, $date_type);

        // Check if any data exists
        $total_count = array_sum(array_column($contact_counts, 'count'));
        $has_data = $total_count > 0;

        echo json_encode([
            'success' => true,
            'has_data' => $has_data,
            'contact_counts' => $contact_counts
        ]);
        die();
    }

    /* Get leads status chart data with filters / ajax */
    public function get_leads_status_data()
    {
        if (!is_admin()) {
            echo json_encode(['error' => 'Unauthorized']);
            die();
        }

        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $date_type = $this->input->get('date_type') ? $this->input->get('date_type') : 'lastcontact';
        $team_id = $this->input->get('team_id');
        $agent_id = $this->input->get('agent_id');

        // Validate team-agent relationship
        if (!empty($team_id) && !empty($agent_id)) {
            $team = $this->db->get_where(db_prefix() . 'teams', ['team_id' => $team_id])->row();
            if ($team) {
                $team_members = explode(',', $team->team_members);
                if (!in_array($agent_id, $team_members)) {
                    $agent = $this->db->get_where(db_prefix() . 'staff', ['staffid' => $agent_id])->row();
                    $agent_name = $agent ? $agent->firstname . ' ' . $agent->lastname : 'Selected agent';

                    echo json_encode([
                        'success' => false,
                        'message' => $agent_name . ' is not a team member of ' . $team->team_name
                    ]);
                    die();
                }
            }
        }

        // Get team members if team is selected
        $assigned_to = null;
        if (!empty($team_id)) {
            $team = $this->db->get_where(db_prefix() . 'teams', ['team_id' => $team_id])->row();
            if ($team) {
                $assigned_to = explode(',', $team->team_members);
            }
        } elseif (!empty($agent_id)) {
            $assigned_to = [$agent_id];
        }

        $leads_data = $this->dashboard_model->get_filtered_leads_status_stats($assigned_to, $date_from, $date_to, $date_type);

        // Check if any data exists
        $total_count = array_sum($leads_data['datasets'][0]['data']);
        $has_data = $total_count > 0;

        echo json_encode([
            'success' => true,
            'has_data' => $has_data,
            'leads_data' => $leads_data
        ]);
        die();
    }

    /* Get DB Leads pie chart data with filters / ajax */
    public function get_db_leads_pie_chart_data()
    {
        if (!is_admin()) {
            echo json_encode(['error' => 'Unauthorized']);
            die();
        }

        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $team_id = $this->input->get('team_id');
        $agent_id = $this->input->get('agent_id');

        // Validate team-agent relationship
        if (!empty($team_id) && !empty($agent_id)) {
            $team = $this->db->get_where(db_prefix() . 'teams', ['team_id' => $team_id])->row();
            if ($team) {
                $all_members = array_filter(explode(',', $team->team_members));
                $all_members[] = (string) $team->team_manager;
                $all_members = array_unique($all_members);
                if (!in_array($agent_id, $all_members)) {
                    $agent = $this->db->get_where(db_prefix() . 'staff', ['staffid' => $agent_id])->row();
                    $agent_name = $agent ? $agent->firstname . ' ' . $agent->lastname : 'Selected agent';
                    echo json_encode([
                        'success' => false,
                        'message' => $agent_name . ' is not a team member of ' . $team->team_name
                    ]);
                    die();
                }
            }
        }

        $assigned_to = null;
        if (!empty($agent_id)) {
            // If agent is selected, use only that agent (regardless of team selection)
            $assigned_to = [$agent_id];
        } elseif (!empty($team_id)) {
            // If only team is selected, use all team members
            $team = $this->db->get_where(db_prefix() . 'teams', ['team_id' => $team_id])->row();
            if ($team) {
                $assigned_to = array_filter(explode(',', $team->team_members));
                $assigned_to[] = (string) $team->team_manager;
                $assigned_to = array_values(array_unique($assigned_to));
            }
        }

        $contact_counts = $this->dashboard_model->get_db_leads_contact_counts_by_status($assigned_to, null, $date_from, $date_to);
        $total_count = array_sum(array_column($contact_counts, 'count'));
        $has_data = $total_count > 0;

        echo json_encode([
            'success' => true,
            'has_data' => $has_data,
            'contact_counts' => $contact_counts
        ]);
        die();
    }

    /* Get Deals pie chart data with filters / ajax */
    public function get_deals_pie_chart_data()
    {
        if (!is_admin()) {
            echo json_encode(['error' => 'Unauthorized']);
            die();
        }

        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $team_id = $this->input->get('team_id');
        $agent_id = $this->input->get('agent_id');

        // Validate team-agent relationship
        if (!empty($team_id) && !empty($agent_id)) {
            $team = $this->db->get_where(db_prefix() . 'teams', ['team_id' => $team_id])->row();
            if ($team) {
                $all_members = array_filter(explode(',', $team->team_members));
                $all_members[] = (string) $team->team_manager;
                $all_members = array_unique($all_members);
                if (!in_array($agent_id, $all_members)) {
                    $agent = $this->db->get_where(db_prefix() . 'staff', ['staffid' => $agent_id])->row();
                    $agent_name = $agent ? $agent->firstname . ' ' . $agent->lastname : 'Selected agent';
                    echo json_encode([
                        'success' => false,
                        'message' => $agent_name . ' is not a team member of ' . $team->team_name
                    ]);
                    die();
                }
            }
        }

        $assigned_to = null;
        if (!empty($agent_id)) {
            // If agent is selected, use only that agent (regardless of team selection)
            $assigned_to = [$agent_id];
        } elseif (!empty($team_id)) {
            // If only team is selected, use all team members
            $team = $this->db->get_where(db_prefix() . 'teams', ['team_id' => $team_id])->row();
            if ($team) {
                $assigned_to = array_filter(explode(',', $team->team_members));
                $assigned_to[] = (string) $team->team_manager;
                $assigned_to = array_values(array_unique($assigned_to));
            }
        }

        $contact_counts = $this->dashboard_model->get_deals_contact_counts_by_status($assigned_to, null, $date_from, $date_to);
        $total_count = array_sum(array_column($contact_counts, 'count'));
        $has_data = $total_count > 0;

        echo json_encode([
            'success' => true,
            'has_data' => $has_data,
            'contact_counts' => $contact_counts
        ]);
        die();
    }

    /* Get staff funnel data with agent/date filters / ajax - For team managers only */
    public function get_staff_funnel_data()
    {
        // Check if current user is a team manager
        $this->db->where('team_manager', get_staff_user_id());
        $user_teams = $this->db->get(db_prefix() . 'teams')->result_array();

        if (empty($user_teams)) {
            echo json_encode(['error' => 'Unauthorized - Only team managers can access this']);
            die();
        }

        $agent_id = $this->input->get('agent_id');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');

        // Validate agent is a team member
        if (!empty($agent_id)) {
            // Collect all valid team member IDs
            $all_team_member_ids = [];
            foreach ($user_teams as $team) {
                $members = array_filter(explode(',', $team['team_members']));
                $all_team_member_ids = array_merge($all_team_member_ids, $members);
            }
            $all_team_member_ids[] = (string) get_staff_user_id();
            $all_team_member_ids = array_unique($all_team_member_ids);

            if (!in_array($agent_id, $all_team_member_ids)) {
                $agent = $this->db->get_where(db_prefix() . 'staff', ['staffid' => $agent_id])->row();
                $agent_name = $agent ? $agent->firstname . ' ' . $agent->lastname : 'Selected agent';

                echo json_encode([
                    'success' => false,
                    'message' => $agent_name . ' is not a team member'
                ]);
                die();
            }
        }

        // Get funnel data with filters
        if (!empty($agent_id)) {
            // Specific agent selected
            $funnel_data = $this->dashboard_model->get_sources_funnel_data($agent_id, null, $date_from, $date_to, 'dateadded');
        } else {
            // No agent selected - aggregate all team members' data
            $all_team_member_ids = [];
            foreach ($user_teams as $team) {
                $members = array_filter(explode(',', $team['team_members']));
                $all_team_member_ids = array_merge($all_team_member_ids, $members);
            }
            $all_team_member_ids[] = (string) get_staff_user_id();
            $all_team_member_ids = array_values(array_unique($all_team_member_ids));

            // Aggregate data for all team members
            $aggregated_data = [];
            $colors = [];
            $status_categories = [];

            foreach ($all_team_member_ids as $member_id) {
                $member_data = $this->dashboard_model->get_sources_funnel_data($member_id, null, $date_from, $date_to, 'dateadded');

                if (empty($colors)) {
                    $colors = $member_data['colors'];
                    $status_categories = $member_data['status_categories'];
                }

                // Aggregate the sources_funnels data
                foreach ($member_data['sources_funnels'] as $source) {
                    if (!isset($aggregated_data[$source['name']])) {
                        $aggregated_data[$source['name']] = [
                            'name' => $source['name'],
                            'data' => array_fill(0, count($source['data']), 0)
                        ];
                    }

                    foreach ($source['data'] as $data_idx => $value) {
                        $aggregated_data[$source['name']]['data'][$data_idx] += $value;
                    }
                }
            }

            $funnel_data = [
                'sources_funnels' => array_values($aggregated_data),
                'colors' => $colors,
                'status_categories' => $status_categories
            ];
        }

        // Check if data exists
        $has_data = false;
        if (!empty($funnel_data['sources_funnels'])) {
            foreach ($funnel_data['sources_funnels'] as $source) {
                if (array_sum($source['data']) > 0) {
                    $has_data = true;
                    break;
                }
            }
        }

        echo json_encode([
            'success' => true,
            'has_data' => $has_data,
            'sources_funnels' => $funnel_data['sources_funnels'],
            'colors' => $funnel_data['colors'],
            'status_categories' => $funnel_data['status_categories']
        ]);
        die();
    }

    /* Get staff call performance data with agent/date filters / ajax - For team managers only */
    public function get_staff_performance_data()
    {
        // Check if current user is a team manager
        $this->db->where('team_manager', get_staff_user_id());
        $user_teams = $this->db->get(db_prefix() . 'teams')->result_array();

        if (empty($user_teams)) {
            echo json_encode(['error' => 'Unauthorized - Only team managers can access this']);
            die();
        }

        $agent_id = $this->input->get('agent_id');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');

        // Validate agent is a team member
        if (!empty($agent_id)) {
            $all_team_member_ids = [];
            foreach ($user_teams as $team) {
                $members = array_filter(explode(',', $team['team_members']));
                $all_team_member_ids = array_merge($all_team_member_ids, $members);
            }
            $all_team_member_ids[] = (string) get_staff_user_id();
            $all_team_member_ids = array_unique($all_team_member_ids);

            if (!in_array($agent_id, $all_team_member_ids)) {
                $agent = $this->db->get_where(db_prefix() . 'staff', ['staffid' => $agent_id])->row();
                $agent_name = $agent ? $agent->firstname . ' ' . $agent->lastname : 'Selected agent';

                echo json_encode([
                    'success' => false,
                    'message' => $agent_name . ' is not a team member'
                ]);
                die();
            }
        }

        // Get all team member IDs
        $all_team_member_ids = [];
        if (empty($agent_id)) {
            // No agent selected - get all team members
            foreach ($user_teams as $team) {
                $members = array_filter(explode(',', $team['team_members']));
                $all_team_member_ids = array_merge($all_team_member_ids, $members);
            }
            $all_team_member_ids[] = (string) get_staff_user_id();
            $all_team_member_ids = array_values(array_unique($all_team_member_ids));
        } else {
            // Specific agent selected
            $all_team_member_ids = [$agent_id];
        }

        // Calculate date range (default last 7 days if not provided)
        $start_date = !empty($date_from) ? $date_from : date('Y-m-d', strtotime('-6 days'));
        $end_date = !empty($date_to) ? $date_to : date('Y-m-d');

        $confirmation_array = [];
        $reminder_array = [];
        $meeting_array = [];
        $date_array = [];

        $current_date = strtotime($start_date);
        $end_timestamp = strtotime($end_date);

        while ($current_date <= $end_timestamp) {
            $day = date('Y-m-d', $current_date);

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('dateadded >=' => $day . ' 00:00:00', 'dateadded <=' => $day . ' 23:59:59', 'status' => 1));
            $this->db->where_in('assigned', $all_team_member_ids);
            $conf_count = $this->db->get(db_prefix() . 'leads')->num_rows();

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('dateadded >=' => $day . ' 00:00:00', 'dateadded <=' => $day . ' 23:59:59', 'status' => 16));
            $this->db->where_in('assigned', $all_team_member_ids);
            $rem_count = $this->db->get(db_prefix() . 'leads')->num_rows();

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('dateadded >=' => $day . ' 00:00:00', 'dateadded <=' => $day . ' 23:59:59', 'status' => 8));
            $this->db->where_in('assigned', $all_team_member_ids);
            $meet_count = $this->db->get(db_prefix() . 'leads')->num_rows();

            array_push($confirmation_array, $conf_count);
            array_push($reminder_array, $rem_count);
            array_push($meeting_array, $meet_count);
            array_push($date_array, date('dS M', $current_date));

            $current_date = strtotime('+1 day', $current_date);
        }

        $has_data = (array_sum($confirmation_array) + array_sum($reminder_array) + array_sum($meeting_array)) > 0;

        echo json_encode([
            'success' => true,
            'has_data' => $has_data,
            'confirmation_array' => $confirmation_array,
            'reminder_array' => $reminder_array,
            'meeting_array' => $meeting_array,
            'date_array' => $date_array
        ]);
        die();
    }
}