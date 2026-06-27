<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Teams extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('teams_model');
        $this->load->model('todo_model');
        $this->load->model('leads_model');
    }

    /* List all Teams */
    public function index()
    {
        if (!is_admin()) {
            access_denied('Teams List.');
        }

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);

        $staff_name = [];

        foreach ($data['staff'] as $st) {
            $staff_name[$st['staffid']] = $st['firstname'] . ' ' . $st['lastname'];
        }

        $data['staff_name'] = $staff_name;

        // get the all teams
        $this->db->reset_query();
        $this->db->cache_off();
        $data['teams'] = $this->db->get(db_prefix() . 'teams')->result_array();

        // need to find the calls based on teams
        $teams_summery = [];
        foreach ($data['teams'] as $team) {
            $tempData = [];

            $tempData['team_name'] = $team['team_name'];
            $tempData['color'] = $team['color'];

            // Count number of team members
            $team_members_array = explode(',', $team['team_members']);
            $tempData['team_members_count'] = count($team_members_array);

            // need to find the total calls.
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where_in('assigned', explode(',', $team['team_members']));
            $t_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
            $tempData['t_calls'] = $t_calls;

            $teams_summery[] = $tempData;
        }

        $keys = array_column($teams_summery, 't_calls');
        array_multisort($keys, SORT_DESC, $teams_summery);

        $data['teams_summery'] = $teams_summery;
        $data['title'] = _l('als_teams');
        $this->load->view('admin/teams/manage', $data);
    }

    /* Add or update team */
    public function team()
    {
        if (!is_admin()) {
            access_denied('Team List.');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->teams_model->add_team();
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('team')));
                }
            } else {
                $id = $data['id'];
                $success = $this->teams_model->update_team($id);
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('team')));
                }
            }
        }

        redirect(admin_url() . 'teams');
    }

    /* Delete team */
    public function delete_team($id)
    {
        if (!is_admin()) {
            access_denied('Delete team');
        }
        if (!$id) {
            redirect(admin_url('teams'));
        }
        $response = $this->teams_model->delete_team($id);

        if ($response == true) {
            set_alert('success', _l('deleted', _l('team')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('team')));
        }
        redirect(admin_url('teams'));
    }


    /* Team Call Report for admin. */
    public function teams_call_reports()
    {
        if (!is_admin()) {
            access_denied('Team Call reports');
        }

        $team = $this->input->get('team') ? $this->input->get('team') : '';
        $strStart = $this->input->get('sdate') ? $this->input->get('sdate') : '';
        $strEnd = $this->input->get('edate') ? $this->input->get('edate') : '';

        if ($strStart != "" && $strEnd != "") {
            $strStart = date('Y-m-d H:i:s', strtotime($strStart . ' 00:00:00'));
            $strEnd = date('Y-m-d H:i:s', strtotime($strEnd . ' 23:59:59'));
        }
        // else
        // {

        //     $strStart = date('Y-m-d 00:00:00');
        //     $strEnd   = date('Y-m-d 23:59:59');
        // }

        // get the all teams
        $this->db->reset_query();
        $this->db->cache_off();
        $data['teams'] = $this->db->get(db_prefix() . 'teams')->result_array();

        $teamsData = $data['teams'];
        if ($team > 0) {
            $this->db->reset_query();
            $this->db->cache_off();
            $teamsData = $this->db->get_where(db_prefix() . 'teams', array('team_id' => $team))->result_array();
        }

        // need to find the calls based on teams
        $teams_summery = [];
        foreach ($teamsData as $team) {
            $tempData = [];

            $tempData['team_name'] = $team['team_name'];
            $tempData['color'] = $team['color'];

            // need to find the total calls.
            $this->db->reset_query();
            $this->db->cache_off();
            if ($strStart != "" && $strEnd != "") {
                $this->db->where('last_calldate >=', $strStart);
                $this->db->where('last_calldate <=', $strEnd);
            }
            $this->db->where_in('assigned', explode(',', $team['team_members']));
            $t_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
            $tempData['t_calls'] = $t_calls;

            // need to find the interested calls.
            $this->db->reset_query();
            $this->db->cache_off();
            if ($strStart != "" && $strEnd != "") {
                $this->db->where('last_calldate >=', $strStart);
                $this->db->where('last_calldate <=', $strEnd);
            }
            $this->db->where_in('assigned', explode(',', $team['team_members']));
            $this->db->where('last_callstatus', 3);
            $i_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
            $tempData['i_calls'] = $i_calls;

            // need to find the not interested calls.
            $this->db->reset_query();
            $this->db->cache_off();
            if ($strStart != "" && $strEnd != "") {
                $this->db->where('last_calldate >=', $strStart);
                $this->db->where('last_calldate <=', $strEnd);
            }
            $this->db->where_in('assigned', explode(',', $team['team_members']));
            $this->db->where('last_callstatus', 17);
            $ni_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
            $tempData['ni_calls'] = $ni_calls;

            // need to find the meeting calls.
            $this->db->reset_query();
            $this->db->cache_off();
            if ($strStart != "" && $strEnd != "") {
                $this->db->where('last_calldate >=', $strStart);
                $this->db->where('last_calldate <=', $strEnd);
            }
            $this->db->where_in('assigned', explode(',', $team['team_members']));
            $this->db->where('last_callstatus', 4);
            $m_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
            $tempData['m_calls'] = $m_calls;

            // need to find the reminder calls.
            $this->db->reset_query();
            $this->db->cache_off();
            if ($strStart != "" && $strEnd != "") {
                $this->db->where('last_calldate >=', $strStart);
                $this->db->where('last_calldate <=', $strEnd);
            }
            $this->db->where_in('assigned', explode(',', $team['team_members']));
            $this->db->where('last_callstatus', 13);
            $r_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
            $tempData['r_calls'] = $r_calls;


            // need to find the no answer calls.
            $this->db->reset_query();
            $this->db->cache_off();
            if ($strStart != "" && $strEnd != "") {
                $this->db->where('last_calldate >=', $strStart);
                $this->db->where('last_calldate <=', $strEnd);
            }
            $this->db->where_in('assigned', explode(',', $team['team_members']));
            $this->db->where('last_callstatus', 16);
            $no_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
            $tempData['no_calls'] = $no_calls;

            // need to find the wrong calls.
            $this->db->reset_query();
            $this->db->cache_off();
            if ($strStart != "" && $strEnd != "") {
                $this->db->where('last_calldate >=', $strStart);
                $this->db->where('last_calldate <=', $strEnd);
            }
            $this->db->where_in('assigned', explode(',', $team['team_members']));
            $this->db->where('last_callstatus', 0);
            $w_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
            $tempData['w_calls'] = $w_calls;

            $teams_summery[] = $tempData;
        }
        $keys = array_column($teams_summery, 't_calls');
        array_multisort($keys, SORT_DESC, $teams_summery);

        $data['tbl_data'] = $teams_summery;
        $data['title'] = _l('team_call_reports');
        $this->load->view('admin/teams/teams_call_reports', $data);
    }

    /* Above all modules is for team manager */

    // public function team_dashboard()
    // {
    //     if(!get_staff_team_id())
    //     {
    //         access_denied('Team Dashboard.');
    //     }

    //     $data['staff'] = $this->staff_model->get('', ['active' => 1]);

    //     $staff_name = [];

    //     foreach($data['staff'] as $st)
    //     {
    //         $staff_name[$st['staffid']] = $st['firstname'].' '.$st['lastname'];
    //     }

    //     $data['staff_name'] = $staff_name;

    //     // todo's for team members.
    //     $data['todos'] = $this->todo_model->get_team_todo_items(0);

    //     // need to get the data for call masking.

    //     // need to get the team details.
    //     $team_id = get_staff_team_id();

    //     $this->db->reset_query(); $this->db->cache_off();
    //     $this->db->where('team_id',$team_id);
    //     $team_data = $this->db->get(db_prefix().'teams');

    //     $team_members_array = array();
    //     if($team_data->num_rows() > 0)
    //     {
    //         $team_data = $team_data->row();
    //         $team_members_array = explode(',',$team_data->team_members);
    //     }

    //     $strStart = date('Y-m-d 00:00:00');
    //     $strEnd   = date('Y-m-d 23:59:59');

    //     // need to get the team details.
    //     $team_id = get_staff_team_id();

    //     $this->db->reset_query(); $this->db->cache_off();
    //     $this->db->where('team_id',$team_id);
    //     $team_data = $this->db->get(db_prefix().'teams');

    //     $team_members_array = array();
    //     if($team_data->num_rows() > 0)
    //     {
    //         $team_data = $team_data->row();
    //         $team_members_array = explode(',',$team_data->team_members);
    //     }

    //     // need to find the team members.
    //     $this->db->reset_query(); $this->db->cache_off();
    //     $this->db->where_in('staffid',$team_members_array);
    //     $staffs = $this->db->get(db_prefix().'staff')->result_array();

    //     foreach($staffs as $staff)
    //     {
    //         if($staff['extension'] > 0)
    //         {
    //             $nestedData = [];

    //             $nestedData['username'] = $staff['firstname'].' '.$staff['lastname'];

    //             // need to find the total calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($strStart != "" && $strEnd != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $t_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['t_calls'] = $t_calls;

    //             // need to find the interested calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($strStart != "" && $strEnd != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',3);
    //             $i_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['i_calls'] = $i_calls;

    //             // need to find the not interested calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($strStart != "" && $strEnd != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',17);
    //             $ni_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['ni_calls'] = $ni_calls;

    //             // need to find the meeting calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($strStart != "" && $strEnd != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',4);
    //             $m_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['m_calls'] = $m_calls;

    //             // need to find the reminder calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($strStart != "" && $strEnd != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',13);
    //             $r_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['r_calls'] = $r_calls;


    //             // need to find the no answer calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($strStart != "" && $strEnd != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',16);
    //             $no_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['no_calls'] = $no_calls;

    //             // need to find the wrong calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($strStart != "" && $strEnd != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',0);
    //             $w_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['w_calls'] = $w_calls;

    //             $tbl_data[] = $nestedData;
    //         }
    //     }

    //     add_calendar_assets();

    //     $data['title'] = _l('team_dashboard');
    //     $data['tbl_data'] = $tbl_data;
    //     $this->load->view('admin/teams/team_dashboard', $data);
    // }

    public function team_dashboard()
    {
        if (!get_staff_team_id()) {
            access_denied('Team Dashboard.');
        }

        $data['staff_1'] = $this->staff_model->get('', ['active' => 1]);

        $staff_name_1 = [];

        foreach ($data['staff_1'] as $st) {
            $staff_name_1[$st['staffid']] = $st['firstname'] . ' ' . $st['lastname'];
        }

        $data['staff_name_1'] = $staff_name_1;

        $type = 'extcallstatistics';
        $sdate = $this->input->get('sdate') ? $this->input->get('sdate') : '';
        $edate = $this->input->get('edate') ? $this->input->get('edate') : '';
        $status = $this->input->get('ctype') ? $this->input->get('ctype') : '';
        $extension = $this->input->get('ext') ? $this->input->get('ext') : 0;

        $team_id = get_staff_team_id();

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('team_id', $team_id);
        $team_data = $this->db->get(db_prefix() . 'teams');

        $team_members_array = '';
        $data['staff'] = array();
        if ($team_data->num_rows() > 0) {
            $team_data = $team_data->row();
            $team_members_array = $team_data->team_members;

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where_in('staffid', explode(',', $team_members_array));
            $staff_data = $this->db->get(db_prefix() . 'staff')->result_array();
            $data['staff'] = $staff_data;
        }

        $staff_name = array();
        foreach ($data['staff'] as $staff) {
            $staff_name[$staff['extension']] = $staff['firstname'] . ' ' . $staff['lastname'];
        }
        $data['staff_name'] = $staff_name;

        $staff_id = array();
        foreach ($data['staff'] as $staff) {
            $staff_id[$staff['extension']] = $staff['staffid'];
        }
        $data['staff_id'] = $staff_id;

        $ext_parms = '&type=' . $type;

        if ($sdate != "" && $edate != "") {
            $strStart = date('m/d/Y H:i:s', strtotime($sdate . ' 00:00:00'));
            $strEnd = date('m/d/Y H:i:s', strtotime($edate . ' 23:59:59'));
            $ext_parms .= '&start_time=' . $strStart . '&end_time=' . $strEnd;


        } else {
            $strStart = date('m/d/Y 00:00:00');
            $strEnd = date('m/d/Y 23:59:59');
            $ext_parms .= '&start_time=' . $strStart . '&end_time=' . $strEnd;
        }


        $this->getAccessToken();
        error_reporting(null);

        // hit API to get Menu Option
        $ext_id = 1;
        if ($extension == 0) {
            $menuoption_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token=' . $this->session->userdata('access_token') . '&menu=extension';
            $curl = curl_init($menuoption_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $curl_response = curl_exec($curl);
            curl_close($curl);
            $curl_jason = json_decode($curl_response, true);

            $team_arr = explode(',', $team_members_array);
            $team_ext = [];
            foreach ($team_arr as $t) {
                $team_ext[] = get_staff_extension_number_by_id($t);
            }

            $ext_id = [];

            // print_r($curl_jason['data']);print_r($team_ext);die;
            foreach ($curl_jason['data'] as $d) {
                if (in_array($d['text'], $team_ext)) {
                    $ext_id[] = $d['value'];
                }
            }
            $ext_parms .= '&ext_id_list=' . implode(',', $ext_id);

            // echo $ext_parms;die;

        } else {
            $menuoption_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token=' . $this->session->userdata('access_token') . '&menu=extension';
            $curl = curl_init($menuoption_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $curl_response = curl_exec($curl);
            curl_close($curl);
            $curl_jason = json_decode($curl_response, true);

            foreach ($curl_jason['data'] as $d) {
                if ($d['text'] == $extension) {
                    $ext_id = $d['value'];
                }
            }
            $ext_parms .= '&ext_id_list=' . $ext_id;
        }

        // echo $ext_parms;die;

        if ($status != "") {
            $ext_parms .= '&communication_type=' . $status;
        }

        //hit call reports api
        $call_report_list = 'https://invesq.ras.yeastar.com/openapi/v1.0/call_report/list?access_token=' . $this->session->userdata('access_token') . $ext_parms;
        $call_report_list = str_replace(" ", '%20', $call_report_list);
        $curl = curl_init($call_report_list);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        //execute the session
        $curl_response = curl_exec($curl);
        curl_close($curl);
        $curl_jason = json_decode($curl_response, true);

        $data['call_report_data'] = $curl_jason['ext_call_statistics_list'];

        $data['team_members'] = $team_members_array;

        // todo's for team members.
        $data['todos'] = $this->todo_model->get_team_todo_items(0);

        // need to get the data for call masking.

        $strStart = date('Y-m-d 00:00:00');
        $strEnd = date('Y-m-d 23:59:59');

        // need to get the team details.
        // $team_id = get_staff_team_id();

        // $this->db->reset_query(); $this->db->cache_off();
        // $this->db->where('team_id',$team_id);
        // $team_data = $this->db->get(db_prefix().'teams');

        // $team_members_array = array();
        // if($team_data->num_rows() > 0)
        // {
        //     $team_data = $team_data->row();
        //     $team_members_array = explode(',',$team_data->team_members);
        // }

        $team_members_array = explode(',', $team_data->team_members);

        // need to find the quick counters.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where_in('campaign_assigned', $team_members_array);
        $this->db->where(array('status' => 2, 'lead_call' => 0, 'phonenumber!=' => ''));
        $this->db->order_by('campaign_id', 'DESC');
        $data['total_masking_data'] = $this->db->get(db_prefix() . 'leads')->num_rows();

        //need to find the today's reminders and todo's
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where_in('staff', $team_members_array);
        $this->db->where(array('date >=' => date('Y-m-d 00:00:00'), 'date <=' => date('Y-m-d 23:59:59'), 'rel_type' => 'lead'));
        $r_count = $this->db->get(db_prefix() . 'reminders')->num_rows();
        $data['r_count'] = $r_count;

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where_in('staffid', $team_members_array);
        $this->db->where(array('dateadded >=' => date('Y-m-d 00:00:00'), 'dateadded <=' => date('Y-m-d 23:59:59')));
        $t_count = $this->db->get(db_prefix() . 'todos')->num_rows();
        $data['t_count'] = $t_count;

        // need to find the team members.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where_in('staffid', $team_members_array);
        $staffs = $this->db->get(db_prefix() . 'staff')->result_array();

        // need to find the private funnel based on teams.
        $statuses_array = array(3, 13, 4, 6, 15, 14, 8);

        $sales_funnels = [];

        foreach ($team_members_array as $agent) {
            $total_row = total_rows(db_prefix() . 'leads', ['assigned' => $agent]);

            if ($total_row > 0) {
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where(array('active' => 1, 'staffid' => $agent));
                $staff_details = $this->db->get(db_prefix() . 'staff');
                if ($staff_details->num_rows() > 0) {
                    $staff_details = $staff_details->row();

                    $counter_array = array();

                    foreach ($statuses_array as $status) {
                        // find the counter based on source for each funnel step.
                        $this->db->reset_query();
                        $this->db->cache_off();
                        $this->db->where(array('assigned' => $agent, 'status' => $status));
                        $counter = $this->db->get(db_prefix() . 'leads')->num_rows();

                        //add the statuses counter on array.
                        array_push($counter_array, $counter);
                    }
                    $sales_funnels[] = array(
                        'name' => $staff_details->firstname . ' ' . $staff_details->lastname,
                        'data' => $counter_array
                    );
                }
            }
        }
        $data['sales_funnels'] = $sales_funnels;

        // get the details of last 7 days.
        $confirmation_array = [];
        $reminder_array = [];
        $meeting_array = [];
        $date_array = [];

        for ($i = 7; $i >= 1; $i--) {
            $day = date('Y-m-d', strtotime('-' . $i . 'days'));

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where_in('assigned', $team_members_array);
            $this->db->where(array('lastcontact >=' => $day . ' 00:00:00', 'lastcontact <=' => $day . ' 23:59:59', 'status' => 3));
            $conf_count = $this->db->get(db_prefix() . 'leads')->num_rows();

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where_in('assigned', $team_members_array);
            $this->db->where(array('lastcontact >=' => $day . ' 00:00:00', 'lastcontact <=' => $day . ' 23:59:59', 'status' => 13));
            $rem_count = $this->db->get(db_prefix() . 'leads')->num_rows();

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where_in('assigned', $team_members_array);
            $this->db->where(array('lastcontact >=' => $day . ' 00:00:00', 'lastcontact <=' => $day . ' 23:59:59', 'status' => 4));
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

        add_calendar_assets();

        $data['title'] = _l('team_dashboard');
        $data['tbl_data'] = $tbl_data;
        $this->load->view('admin/teams/team_dashboard', $data);
    }

    public function team_contacts()
    {
        if (!get_staff_team_id()) {
            access_denied('Team Dashboard.');
        }

        // need to get the team details.
        $team_id = get_staff_team_id();

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('team_id', $team_id);
        $team_data = $this->db->get(db_prefix() . 'teams');

        $team_members_array = '';
        $data['staff'] = array();
        if ($team_data->num_rows() > 0) {
            $team_data = $team_data->row();
            $team_members_array = $team_data->team_members;

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where_in('staffid', explode(',', $team_members_array));
            $staff_data = $this->db->get(db_prefix() . 'staff')->result_array();

            $data['staff'] = $staff_data;
        }

        $data['summary'] = get_leads_team_summary($team_members_array);
        $data['statuses'] = $this->leads_model->get_status();
        $data['form_statuses'] = $this->leads_model->get_status_form();
        $data['sources'] = $this->leads_model->get_source();
        $data['canned_messages'] = $this->leads_model->get_canned_messages();
        $data['title'] = _l('team_contacts');

        $this->load->view('admin/teams/manage_team_contacts', $data);

    }

    public function get_team_contacts()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('team-contact-cards');
    }

    // Old call report method for team
    // public function team_call_reports()
    // {

    //     if(get_staff_team_id() == 0)
    //     {
    //         access_denied('Team Call Reports.');
    //     }

    //     $team_id = get_staff_team_id();

    //     $this->db->reset_query(); $this->db->cache_off();
    //     $this->db->where('team_id',$team_id);
    //     $team_data = $this->db->get(db_prefix().'teams');

    //     $team_members_array = '';
    //     $data['staff'] = array();
    //     if($team_data->num_rows() > 0)
    //     {
    //         $team_data = $team_data->row();
    //         $team_members_array = $team_data->team_members;

    //         $this->db->reset_query(); $this->db->cache_off();
    //         $this->db->where_in('staffid',explode(',',$team_members_array));
    //         $staff_data = $this->db->get(db_prefix().'staff')->result_array();

    //         $data['staff'] = $staff_data;
    //         $staffs = $staff_data;
    //     }

    //     $dt_tbl = []; 
    //     $sdate       = $this->input->get('sdate')?$this->input->get('sdate'):'';
    //     $edate       = $this->input->get('edate')?$this->input->get('edate'):'';
    //     $extension   = $this->input->get('extension')?$this->input->get('extension'):0;

    //     if( $sdate !="" && $edate != "" )
    //     {
    //         $strStart = date('Y-m-d H:i:s',strtotime($sdate.' 00:00:00'));
    //         $strEnd   = date('Y-m-d H:i:s',strtotime($edate.' 23:59:59'));
    //     }
    //     else
    //     {
    //         $sdate = date('Y-m-d 00:00:00');
    //         $edate = date('Y-m-d 23:59:59');

    //         $strStart = date('Y-m-d 00:00:00');
    //         $strEnd   = date('Y-m-d 23:59:59');
    //     }

    //     if($extension > 0)
    //     {
    //          $staffs = $this->staff_model->get('', ['staffid'=>$extension,'active' => 1]);
    //     }
    //     foreach($staffs as $staff)
    //     {
    //         if($staff['extension'] > 0)
    //         {
    //             $nestedData = [];

    //             $nestedData['username'] = $staff['firstname'].' '.$staff['lastname'];

    //             // need to find the total calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($sdate != "" && $edate != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $t_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['t_calls'] = $t_calls;

    //             // need to find the interested calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($sdate != "" && $edate != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',3);
    //             $i_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['i_calls'] = $i_calls;

    //             // need to find the not interested calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($sdate != "" && $edate != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',17);
    //             $ni_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['ni_calls'] = $ni_calls;

    //             // need to find the meeting calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($sdate != "" && $edate != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',4);
    //             $m_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['m_calls'] = $m_calls;

    //             // need to find the reminder calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($sdate != "" && $edate != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',13);
    //             $r_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['r_calls'] = $r_calls;


    //             // need to find the no answer calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($sdate != "" && $edate != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',16);
    //             $no_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['no_calls'] = $no_calls;

    //             // need to find the wrong calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             if($sdate != "" && $edate != "")
    //             {
    //                 $this->db->where('last_calldate >=',$strStart);
    //                 $this->db->where('last_calldate <=',$strEnd);
    //             }
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',0);
    //             $w_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['w_calls'] = $w_calls;

    //             $tbl_data[] = $nestedData;
    //         }
    //     }

    //     $data['title'] = _l('team_call_reports');
    //     $data['tbl_data'] = $tbl_data;

    //     $this->load->view('admin/teams/team_call_report', $data);
    // }

    public function team_call_reports()
    {
        $type = 'extcallstatistics';
        $sdate = $this->input->get('sdate') ? $this->input->get('sdate') : '';
        $edate = $this->input->get('edate') ? $this->input->get('edate') : '';
        $status = $this->input->get('ctype') ? $this->input->get('ctype') : '';
        $extension = $this->input->get('ext') ? $this->input->get('ext') : 0;

        $team_id = get_staff_team_id();

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('team_id', $team_id);
        $team_data = $this->db->get(db_prefix() . 'teams');

        $team_members_array = '';
        $data['staff'] = array();
        if ($team_data->num_rows() > 0) {
            $team_data = $team_data->row();
            $team_members_array = $team_data->team_members;

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where_in('staffid', explode(',', $team_members_array));
            $staff_data = $this->db->get(db_prefix() . 'staff')->result_array();
            $data['staff'] = $staff_data;
        }

        $staff_name = array();
        foreach ($data['staff'] as $staff) {
            $staff_name[$staff['extension']] = $staff['firstname'] . ' ' . $staff['lastname'];
        }
        $data['staff_name'] = $staff_name;

        $staff_id = array();
        foreach ($data['staff'] as $staff) {
            $staff_id[$staff['extension']] = $staff['staffid'];
        }
        $data['staff_id'] = $staff_id;

        $ext_parms = '&type=' . $type;

        if ($sdate != "" && $edate != "") {
            $strStart = date('m/d/Y H:i:s', strtotime($sdate . ' 00:00:00'));
            $strEnd = date('m/d/Y H:i:s', strtotime($edate . ' 23:59:59'));
            $ext_parms .= '&start_time=' . $strStart . '&end_time=' . $strEnd;


        } else {
            $strStart = date('m/d/Y 00:00:00');
            $strEnd = date('m/d/Y 23:59:59');
            $ext_parms .= '&start_time=' . $strStart . '&end_time=' . $strEnd;
        }


        $this->getAccessToken();
        error_reporting(null);

        // hit API to get Menu Option
        $ext_id = 1;
        if ($extension == 0) {
            $menuoption_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token=' . $this->session->userdata('access_token') . '&menu=extension';
            $curl = curl_init($menuoption_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $curl_response = curl_exec($curl);
            curl_close($curl);
            $curl_jason = json_decode($curl_response, true);

            $team_arr = explode(',', $team_members_array);
            $team_ext = [];
            foreach ($team_arr as $t) {
                $team_ext[] = get_staff_extension_number_by_id($t);
            }

            $ext_id = [];

            // print_r($curl_jason['data']);print_r($team_ext);die;
            foreach ($curl_jason['data'] as $d) {
                if (in_array($d['text'], $team_ext)) {
                    $ext_id[] = $d['value'];
                }
            }
            $ext_parms .= '&ext_id_list=' . implode(',', $ext_id);

            // echo $ext_parms;die;

        } else {
            $menuoption_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token=' . $this->session->userdata('access_token') . '&menu=extension';
            $curl = curl_init($menuoption_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $curl_response = curl_exec($curl);
            curl_close($curl);
            $curl_jason = json_decode($curl_response, true);

            foreach ($curl_jason['data'] as $d) {
                if ($d['text'] == $extension) {
                    $ext_id = $d['value'];
                }
            }
            $ext_parms .= '&ext_id_list=' . $ext_id;
        }

        // echo $ext_parms;die;

        if ($status != "") {
            $ext_parms .= '&communication_type=' . $status;
        }

        //hit call reports api
        $call_report_list = 'https://invesq.ras.yeastar.com/openapi/v1.0/call_report/list?access_token=' . $this->session->userdata('access_token') . $ext_parms;
        $call_report_list = str_replace(" ", '%20', $call_report_list);
        $curl = curl_init($call_report_list);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        //execute the session
        $curl_response = curl_exec($curl);
        curl_close($curl);
        $curl_jason = json_decode($curl_response, true);

        $data['call_report_data'] = $curl_jason['ext_call_statistics_list'];

        $data['team_members'] = $team_members_array;

        $data['title'] = _l('als_call_reports_submenu');

        $this->load->view('admin/teams/team_call_report', $data);
    }

    public function team_todos()
    {
        if (get_staff_team_id() == 0) {
            access_denied('Team Todos.');
        }

        // need to load all todos for the team.
        if ($this->input->is_ajax_request()) {
            echo json_encode($this->todo_model->get_team_todo_items($this->input->post('finished'), $this->input->post('todo_page')));
            exit;
        }

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);

        $staff_name = [];

        foreach ($data['staff'] as $st) {
            $staff_name[$st['staffid']] = $st['firstname'] . ' ' . $st['lastname'];
        }

        $data['staff_name'] = $staff_name;

        $data['bodyclass'] = 'main-todo-page';
        $data['total_pages_finished'] = ceil(total_rows(db_prefix() . 'todos', [
            'finished' => 1,
            'staffid' => get_staff_user_id(),
        ]) / $this->todo_model->getTodosLimit());
        $data['total_pages_unfinished'] = ceil(total_rows(db_prefix() . 'todos', [
            'finished' => 0,
            'staffid' => get_staff_user_id(),
        ]) / $this->todo_model->getTodosLimit());
        $data['title'] = _l('my_todos');
        $this->load->view('admin/teams/all_todos', $data);
    }

}
