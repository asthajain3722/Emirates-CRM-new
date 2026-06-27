<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Api_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        // echo 1;die;
        
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, OPTIONS, POST, GET, PUT");
        header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
        
        $this->load->model('Authentication_model');
        $this->load->model('Leads_model');
        $this->load->library('form_validation');

        $this->form_validation->set_message('required', _l('form_validation_required'));
        $this->form_validation->set_message('valid_email', _l('form_validation_valid_email'));
        $this->form_validation->set_message('matches', _l('form_validation_matches'));

    }
    
    public function index()
    {
        $this->login();
    }
    
    public function login()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $email    = $this->input->post('email');
                $password = $this->input->post('password', false);
                $ip = $this->input->post('ip');
                
                // need to check the user details.
                
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('email', $email);
                
                $data = $this->db->get(db_prefix() . 'staff')->row();
                
                if($data)
                {
                    if (!app_hasher()->CheckPassword($password, $data->password)) {
                        log_activity('Failed Login Attempt [Email: ' . $email . ', Is Staff Member: Yes, IP: ' . $ip . ']');
                        
                        echo json_encode([
                            'code' => 400,
                            'success' => 0,
                            'message' => _l('admin_auth_invalid_email_or_password')
                        ]);
                        exit;
                    }
                }
                else
                {
                    log_activity('Non Existing User Tried to Login [Email: ' . $email . ', Is Staff Member: No, IP: ' . $ip . ']');
                    
                    echo json_encode([
                            'code' => 400,
                            'success' => 0,
                            'message' => 'Invalid Username'
                        ]);
                        exit;
                }
                
                if ($data->active == 0) {
                    log_activity('Inactive User Tried to Login [Email: ' . $email . ', Is Staff Member: Yes, IP: ' . $ip . ']');
                    
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => _l('admin_auth_inactive_account')
                    ]);
                    exit;
                }

                // is logged in
                // maybe_redirect_to_previous_url();
                log_activity('User Successfully Logged In [User Id: ' . $data->staffid . ', Is Staff Member: Yes, IP: ' . $ip . ']');
                
                echo json_encode([
                    'code' => 200,
                    'success' => 1,
                    'message' => 'Logged in successfully.',
                    'data'    => array(
                        'staffid' => $data->staffid,
                        'email'   => $data->email,
                        'firstname' => $data->firstname,
                        'lastname' => $data->lastname,
                        'extension' => $data->extension,
                        'ph_wa_id' => isset($data->ph_wa_id)?$data->ph_wa_id:0,
                        'waba_id' => isset($data->waba_id)?$data->waba_id:0,
                        'temp_id' => isset($data->temp_id)?$data->temp_id:"-",
                        'admin' => $data->admin,
                        'role' => $data->role,
                        'active' => $data->active,
                        'is_not_staff' => $data->is_not_staff,
                        'is_not_staff' => $data->is_not_staff,
                    )
                ]);
                exit;
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function get_dashboard_data()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $is_admin   = $this->input->post('is_admin');
                $staffid    = $this->input->post('staffid');
                $extension  = $this->input->post('extension');
                
                if($is_admin == 1)
                {
                    $total_calls = 0;
                    $total_masking_data = 0;
                    $reminders = 0;
                    
                    // find the call masking data
                    $this->db->reset_query(); $this->db->cache_off();
                    // $this->db->where(array('assigned' => $staffid));
                    $total_masking_data = $this->db->get(db_prefix().'leads')->num_rows();
                    
                    //need to find the today's reminders and todo's
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->where(array('date >=' => date('Y-m-d 00:00:00'),'date <=' => date('Y-m-d 23:59:59')));
                    $reminders_data = $this->db->get(db_prefix().'reminders');
                    $reminders = $reminders_data->num_rows();
                    $reminders_data = $reminders_data->result_array();
                    
                    //need to find the events
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->where(array('start >=' => date('Y-m-d H:i:s',strtotime($date.' 00:00:00')),'end <=' => date('Y-m-d H:i:s',strtotime($date.' 23:59:59'))));
                    $events_data = $this->db->get(db_prefix().'events')->num_rows();
                    
                    $reminders = $reminders + $events_data;
                    
                    // need to find the sources based funnels.
                    $this->db->reset_query(); $this->db->cache_off();
                    $contact_sources = $this->db->get(db_prefix().'leads_sources')->result_array();
        
                    $sales_funnels = [];
        
                    foreach($contact_sources as $source)
                    {
                        $total_row = total_rows(db_prefix() . 'leads', ['source' => $source['id']]);
                        if($total_row > 0)
                        {
                            $statuses_array = array(3,13,4,6,15,14,8);
                            $counter_array  = array();
        
                            foreach($statuses_array as $status)
                            {
                                // find the counter based on source for each funnel step.
                                $this->db->reset_query(); $this->db->cache_off();
                                $this->db->where(array('status' => $status,'source' => $source['id']));
                                $counter = $this->db->get(db_prefix().'leads')->num_rows();
                                
                                //add the statuses counter on array.
                                array_push($counter_array, $counter);
                            }
                            $sales_funnels[] = array(
                                'name' => $source['name'],
                                'data' => $counter_array
                            );
                        }
                    }
                }
                else
                {
                    // need to find the staff total calls for today.
                    $ext_parms = '';
                    $type = 'extcallstatistics';
                    $strStart = date('m/d/Y 00:00:00');
                    $strEnd   = date('m/d/Y 23:59:59');
                    $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
        
                    if($extension > 0){
                        // $this->getAccessToken();
                        // error_reporting(null);
                        
                        // $ext_parms .='&call_from='.$extension;
                        // //get call logs search
                        // $calllogs_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/cdr/search?access_token='.$this->session->userdata('access_token').$ext_parms;
        
                        // $calllogs_url = str_replace(" ", '%20', $calllogs_url);
        
                        // $curl = curl_init($calllogs_url);
                        // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                        // curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                
                        // //execute the session
                        // $curl_response = curl_exec($curl);
                        // //finish off the session
                        // curl_close($curl);
                        // $curl_jason = json_decode($curl_response, true);
                        
                        // $total_calls = $curl_jason['total_number'];
                        
                        $total_calls = 100;
                    }
                    else
                    {
                        $total_calls = 0;
                    }
                    
                    // find the call masking data
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->where(array('assigned' => $staffid));
                    $total_masking_data = $this->db->get(db_prefix().'leads')->num_rows();
                    
                    //need to find the today's reminders and todo's
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->where(array('date >=' => date('Y-m-d 00:00:00'),'date <=' => date('Y-m-d 23:59:59'),'staff'=>$staffid));
                    $reminders_data = $this->db->get(db_prefix().'reminders');
                    $reminders = $reminders_data->num_rows();
                    $reminders_data = $reminders_data->result_array();
                    
                    //need to find the events
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->where(array('start >=' => date('Y-m-d H:i:s',strtotime($date.' 00:00:00')),'end <=' => date('Y-m-d H:i:s',strtotime($date.' 23:59:59'))));
                    $this->db->where('userid',$staffid);
                    $events_data = $this->db->get(db_prefix().'events')->num_rows();
                    
                    $reminders = $reminders + $events_data;
                    
                    // need to find the sources based funnels.
                    $this->db->reset_query(); $this->db->cache_off();
                    $contact_sources = $this->db->get(db_prefix().'leads_sources')->result_array();
        
                    $sales_funnels = [];
        
                    foreach($contact_sources as $source)
                    {
                        $total_row = total_rows(db_prefix() . 'leads', ['assigned' => $staffid,'source' => $source['id']]);
                        if($total_row > 0)
                        {
                            $statuses_array = array(3,13,4,6,15,14,8);
                            $counter_array  = array();
        
                            foreach($statuses_array as $status)
                            {
                                // find the counter based on source for each funnel step.
                                $this->db->reset_query(); $this->db->cache_off();
                                $this->db->where(array('assigned' => $staffid,'status' => $status,'source' => $source['id']));
                                $counter = $this->db->get(db_prefix().'leads')->num_rows();
                                
                                //add the statuses counter on array.
                                array_push($counter_array, $counter);
                            }
                            $sales_funnels[] = array(
                                'name' => $source['name'],
                                'data' => $counter_array
                            );
                        }
                    }
                }
                
                echo json_encode([
                    'code' =>200,
                    'success' => 1,
                    'message' => 'Data Found.',
                    'data' => array(
                        'total_calls' => $total_calls,
                        'total_masking_data' => $total_masking_data,
                        'reminders' => $reminders,
                        'sales_funnels' => $sales_funnels,
                        'reminders_data' => $reminders_data
                    )
                ]);
                exit;
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function get_reminders()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $is_admin   = $this->input->post('is_admin');
                $staffid    = $this->input->post('staffid');
                $date       = $this->input->post('date');
                
                $reminders = array();
                
                //need to find the reminders
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where(array('date >=' => date('Y-m-d H:i:s',strtotime($date.' 00:00:00')),'date <=' => date('Y-m-d H:i:s',strtotime($date.' 23:59:59')),'rel_type'=>'lead'));
                if($is_admin == 0)
                {
                    $this->db->where('staff',$staffid);
                }
                $reminders_data = $this->db->get(db_prefix().'reminders');
                
                foreach($reminders_data->result() as $reminder)
                {
                    $temp_array = array();
                    $temp_array['type'] = 'Reminder';
                    $temp_array['id']   = $reminder->id;
                    $temp_array['description'] = $reminder->description;
                    $temp_array['lead_id'] = $reminder->rel_id;
                    $temp_array['user_id'] = $reminder->staff;
                    $temp_array['date'] = $reminder->date;
                    
                    $reminders[] = $temp_array;
                }
                
                //need to find the events
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where(array('start >=' => date('Y-m-d H:i:s',strtotime($date.' 00:00:00')),'start <=' => date('Y-m-d H:i:s',strtotime($date.' 23:59:59'))));
                if($is_admin == 0)
                {
                    $this->db->where('userid',$staffid);
                }
                $events_data = $this->db->get(db_prefix().'events');
                
                foreach($events_data->result() as $reminder)
                {
                    $temp_array = array();
                    $temp_array['type'] = 'Event';
                    $temp_array['id']   = $reminder->eventid;
                    $temp_array['description'] = $reminder->title.' '.$reminder->description;
                    $temp_array['lead_id'] = 0;
                    $temp_array['user_id'] = $reminder->userid;
                    $temp_array['date'] = $reminder->start;
                    
                    $reminders[] = $temp_array;
                }
                
                if($reminders_data->num_rows() > 0){
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Data Found.',
                        'data' => array(
                            'reminders_data' => $reminders
                        )
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'There is no reminders for this Date.',
                        'data' => array()
                    ]);
                    exit;
                }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function get_events()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $is_admin   = $this->input->post('is_admin');
                $staffid    = $this->input->post('staffid');
                $date       = $this->input->post('date');
                
                //need to find the events
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where(array('start >=' => date('Y-m-d H:i:s',strtotime($date.' 00:00:00')),'end <=' => date('Y-m-d H:i:s',strtotime($date.' 23:59:59'))));
                if($is_admin == 0)
                {
                    $this->db->where('userid',$staffid);
                }
                $events_data = $this->db->get(db_prefix().'events');
                
                if($events_data->num_rows() > 0){
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Data Found.',
                        'data' => array(
                            'reminders_data' => $events_data->result_array()
                        )
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'There is no Events for this Date.',
                        'data' => array()
                    ]);
                    exit;
                }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function get_user_info()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $staffid    = $this->input->post('staffid');
                
                //need to find the reminders
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('staffid',$staffid);
                $data = $this->db->get(db_prefix().'staff');
                
                if($data->num_rows() > 0){
                    
                    $data = $data->row();
                    
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Data Found.',
                        'data' => array(
                            'staffid' => $data->staffid,
                            'email'   => $data->email,
                            'firstname' => $data->firstname,
                            'lastname' => $data->lastname,
                            'extension' => $data->extension,
                            'ph_wa_id' => isset($data->ph_wa_id)?$data->ph_wa_id:0,
                            'waba_id' => isset($data->waba_id)?$data->waba_id:0,
                            'temp_id' => isset($data->temp_id)?$data->temp_id:"-",
                            'admin' => $data->admin,
                            'role' => $data->role,
                            'active' => $data->active,
                            'is_not_staff' => $data->is_not_staff,
                            'is_not_staff' => $data->is_not_staff,
                        )
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'There is no user with this ID.',
                        'data' => array()
                    ]);
                    exit;
                }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function load_call_masking_data()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $staffid    = $this->input->post('staffid');
                
                // get all leads sources.
                $this->db->reset_query(); $this->db->cache_off();
                $query = $this->db->get(db_prefix().'leads_sources');
        
                $sources = array();
                foreach($query->result() as $source)
                {
                    $sources[$source->id] = $source->name;
                }
                
                // get all Countries.
                $this->db->reset_query(); $this->db->cache_off();
                $query = $this->db->get(db_prefix().'countries');
        
                $countries = array();
                foreach($query->result() as $country)
                {
                    $countries[$country->country_id] = $country->short_name;
                }
        
                // need to load the data of calling.
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where(array('campaign_assigned' => $staffid, 'status' => 2, 'lead_call' => 0 ,'phonenumber!=' => ''));
                $this->db->order_by('campaign_id','DESC'); 
                $lead_data = $this->db->get(db_prefix().'leads');
                
        
                if($lead_data->num_rows() > 0)
                {
                    $lead_data = $lead_data->row_array();
                    
                    // get latest call feedback
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->where('lead_id',$l_data['id']);
                    $this->db->order_by('feedback_id','DESC');
                    $feed_back = $this->db->get(db_prefix().'call_feedback')->row_array();
                    
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Data Found.',
                        'data' => array(
                            'lead_id' => $lead_data['id'],
                            'name' => $lead_data['name'],
                            'phonenumber' => $lead_data['phonenumber'],
                            'title' => isset($lead_data['title'])?$lead_data['title']:"-",
                            'lead_old_status' => $lead_data['status'],
                            'source' => $sources[$lead_data['source']],
                            'company' => isset($lead_data['company'])?$lead_data['company']:"-",
                            'lead_value' => isset($lead_data['lead_value'])?$lead_data['lead_value']:"-",
                            'country' => isset($countries[$lead_value['country']])?$countries[$lead_value['country']]:"-",
                            'city' => isset($lead_data['city'])?$lead_data['city']:"-",
                            'lastcontact' => isset($lead_data['lastcontact'])?date('d F, Y',strtotime($lead_data['lastcontact'])):"-",
                            'description' => isset($lead_data['description'])?$lead_data['description']:"-",
                            'call_feedback' => isset($feed_back['feedback_notes'])?$feed_back['feedback_notes']:"-",
                            'campaign_id' => isset($lead_data['campaign_id'])?$lead_data['campaign_id']:0,
                            'campaign_assigned' => isset($lead_data['campaign_assigned'])?$lead_data['campaign_assigned']:0,
                        )
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 200,
                        'success' => 0,
                        'message' => 'Masking Data is Over kindly contact to Admin.',
                        'data' => array()
                    ]);
                    exit;
                }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    //store the call feedback
    public function store_call_masking_data()
    {
        if ($this->input->post()) {
            $success = false;
            if($this->input->post('lead_id') > 0 ) {
    
                $lead_desc = $this->input->post('lead_desc');
                if($lead_desc == "")
                {
                    $lead_desc = '';
                }
    
                // $no_ans_count = $this->input->post('no_answer_count');
                // if($this->input->post('lead_status') == 16)
                // {
                //     $no_ans_count += $no_ans_count;   
                // }
    
                // store the call feedback on table
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->insert(db_prefix() . 'call_feedback',array(
                    'lead_id'          => $this->input->post('lead_id'),
                    'feedback_status'  => $this->input->post('lead_status'),
                    'feedback_notes'   => $this->input->post('feedback_notes'),
                    'addedfrom'        => $this->input->post('staffid'),
                    'created_datetime' => date('Y-m-d H:i:s')
                ));
    
                $affected_rows = $this->db->insert_id();
    
                // it will store the activity for call
                $not_additional_data = [
                    '<a href="' . admin_url('profile/' . $this->input->post('staffid')) . '" target="_blank">' . $this->input->post('staff_name') . '</a>',
                ];
                $not_additional_data = serialize($not_additional_data);
                $not_desc = 'not_lead_activity_made_call';
                
                $log = [
                    'date'            => date('Y-m-d H:i:s'),
                    'description'     => $not_desc,
                    'leadid'          => $this->input->post('lead_id'),
                    'staffid'         => $this->input->post('staffid'),
                    'additional_data' => $not_additional_data,
                    'full_name'       => $this->input->post('staff_name'),
                ];
        
                $this->db->insert(db_prefix() . 'lead_activity_log', $log);
                
                // $this->leads_model->log_lead_activity($this->input->post('lead_id'), $not_desc, '', $not_additional_data);
    
                //setup a reminder module
                $r_data = $this->input->post();
                if($this->input->post('lead_status') == 13 || $this->input->post('lead_status') == 4 || $this->input->post('lead_status') == 3)
                {
                    $description = $this->input->post('feedback_notes');
                    if($this->input->post('lead_status') == 4)
                    {
                        $description = $this->input->post('feedback_notes').'. Meeting - Reminder';
                        // need to add one todo list for call back reminder.
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->insert(db_prefix().'todos',array(
                            'description' => nl2br($description.' - '.$this->input->post('lead_name')),
                            'staffid'     => $this->input->post('campaign_assigned'),
                            'dateadded'   => to_sql_date($this->input->post('date'), true),
                            'finished'    => 0,
                            'lead_id'     => $this->input->post('lead_id')
                        ));
    
                        $reminder_data = array(
                            'rel_id'       => $this->input->post('lead_id'),
                            'rel_type'     => 'lead',
                            'date'         => to_sql_date($this->input->post('date'), true),
                            'staff'        => $this->input->post('staffid'),
                            'description'  => $description,
                            'notify_by_email' => 0,
                            'creator'      => $this->input->post('staffid')
                        ); 
                    }
                    elseif($this->input->post('lead_status') == 3)
                    {
                        $description = $this->input->post('feedback_notes').'. Follow Back Call - Reminder';
                        // need to add one todo list for call back reminder.
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->insert(db_prefix().'todos',array(
                            'description' => nl2br($description.' - '.$this->input->post('lead_name')),
                            'staffid'     => $this->input->post('campaign_assigned'),
                            'dateadded'   => to_sql_date($this->input->post('date'), true),
                            'finished'    => 0,
                            'lead_id'     => $this->input->post('lead_id')
                        ));
    
                        $reminder_data = array(
                            'rel_id'       => $this->input->post('lead_id'),
                            'rel_type'     => 'lead',
                            'date'         => to_sql_date($this->input->post('date'), true),
                            'staff'        => $this->input->post('staffid'),
                            'description'  => $description,
                            'notify_by_email' => 0,
                            'creator'      => $this->input->post('staffid')
                        );
                    }
                    else
                    {
                        $description = $this->input->post('feedback_notes').'. Follow Back - Reminder';
                        // need to add one todo list for call back reminder.
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->insert(db_prefix().'todos',array(
                            'description' => nl2br($description.' - '.$this->input->post('lead_name')),
                            'staffid'     => $this->input->post('campaign_assigned'),
                            'dateadded'   => to_sql_date($this->input->post('date'), true),
                            'finished'    => 0,
                            'lead_id'     => $this->input->post('lead_id')
                        ));
    
                        $reminder_data = array(
                            'rel_id'       => $this->input->post('lead_id'),
                            'rel_type'     => 'lead',
                            'date'         => to_sql_date($this->input->post('date'), true),
                            'staff'        => $this->input->post('staffid'),
                            'description'  => $description,
                            'notify_by_email' => 0,
                            'creator'      => $this->input->post('staffid')
                        );
                    }
                    
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->insert(db_prefix() . 'reminders', $reminder_data);
                    $insert_id = $this->db->insert_id();
                    if ($insert_id) {
                        if ($reminder_data['rel_type'] == 'lead') {
                            $log = [
                                'date'            => date('Y-m-d H:i:s'),
                                'description'     => 'not_activity_new_reminder_created',
                                'leadid'          => $reminder_data['rel_id'],
                                'staffid'         => $this->input->post('staffid'),
                                'additional_data' => serialize([
                                                        $this->input->post('staff_name'),
                                                        _dt($reminder_data['date']),
                                                    ]),
                                'full_name'       => $this->input->post('staff_name'),
                            ];
                    
                            $this->db->insert(db_prefix() . 'lead_activity_log', $log);
                            
                            // $this->leads_model->log_lead_activity($reminder_data['rel_id'], 'not_activity_new_reminder_created', false, serialize([
                            //     $this->input->post('staff_name'),
                            //     _dt($reminder_data['date']),
                            //     ]));
                        }
                        log_activity('New Reminder Added [' . ucfirst($reminder_data['rel_type']) . 'ID: ' . $reminder_data['rel_id'] . ' Description: ' . $reminder_data['description'] . ']');
                    }
                }
    
                if ($affected_rows > 0) {
    
                    if($this->input->post('lead_status') == 3 || $this->input->post('lead_status') == 13 || $this->input->post('lead_status') == 4){
                        
                        $is_approved = 1;
                        if($this->input->post('lead_status') == 13 || $this->input->post('lead_status') == 4)
                        {
                         $is_approved = 1;   
                        }
                        
                        $lead_points = 0;
                        if($this->input->post('lead_status') == 3)
                        {
                            $lead_points = get_option('coa_points');
                        }
                        elseif($this->input->post('lead_status') == 4)
                        {
                            $lead_points = get_option('am_points');
                        }
    
                        //move the data on private funnel.                    
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->update(db_prefix() . 'leads', array('assigned' => $this->input->post('campaign_assigned'), 'status'=>$this->input->post('lead_status'),'lead_call' => 1 , 'lead_feedback' => 0,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s'),'last_calldate' => date('Y-m-d H:i:s'),'last_callstatus'=>$this->input->post('lead_status'),'is_approved'=>$is_approved,'lead_points'=>$lead_points),array('id'=>$this->input->post('lead_id')));
                        
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->where('id',$this->input->post('lead_old_status'));
                        $old_status_data = $this->db->get(db_prefix().'leads_status');
                        
                        $old_status = '';
                        
                        if($old_status_data->num_rows() > 0)
                        {
                            $old_status = $old_status_data->row()->name;
                        }
                        
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->where('id',$this->input->post('lead_status'));
                        $current_status_data = $this->db->get(db_prefix().'leads_status');
                        
                        $current_status = '';
                        
                        if($current_status_data->num_rows() > 0)
                        {
                            $current_status = $current_status_data->row()->name;
                        }
                        
                        // $old_status     = $this->leads_model->get_status_name($this->input->post('lead_old_status'))->name;
                        // $current_status = $this->leads_model->get_status_name($this->input->post('lead_status'))->name;
    
                        $_log_message    = 'not_lead_activity_status_updated';
                        $additional_data = serialize([
                            $this->input->post('staff_name'),
                            $old_status,
                            $current_status,
                        ]);
    
                        // $this->leads_model->log_lead_activity($this->input->post('lead_id'), $_log_message, false, $additional_data);
                        
                        $log = [
                            'date'            => date('Y-m-d H:i:s'),
                            'description'     => $_log_message,
                            'leadid'          => $this->input->post('lead_id'),
                            'staffid'         => $this->input->post('staffid'),
                            'additional_data' => $additional_data,
                            'full_name'       => $this->input->post('staff_name'),
                        ];
                
                        $this->db->insert(db_prefix() . 'lead_activity_log', $log);
    
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->insert(db_prefix().'campaign_report',array(
                            'campaign_id'     => $this->input->post('campaign_id'),
                            'assigned'        => $this->input->post('campaign_assigned'),
                            'lead_id'         => $this->input->post('lead_id'),
                            'call_id'         => $this->input->post('campaign_id'),
                            'last_callstatus' => $this->input->post('lead_status'),
                            'last_calldate'   => date('Y-m-d H:i:s'),
                            'dateadded'       => date('Y-m-d H:i:s')
                        ));
                    }
                    elseif($this->input->post('lead_status') == 0)
                    {
                        //move the data on Main Database with Junk Status.
                        $this->db->reset_query(); $this->db->cache_off();
                        // $this->db->update(db_prefix() . 'leads', array('status'=>$this->input->post('lead_status') ,'junk' => 1 ,'assigned' => 0 ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s')),array('id'=>$this->input->post('lead_id')));
                        $this->db->update(db_prefix() . 'leads', array('status'=>$this->input->post('lead_status') ,'junk' => 1 ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s'),'last_calldate' => date('Y-m-d H:i:s'),'last_callstatus'=>$this->input->post('lead_status'),'campaign_id' => 0,'campaign_assigned' => 0),array('id'=>$this->input->post('lead_id')));
                        
                        $log = [
                            'date'            => date('Y-m-d H:i:s'),
                            'description'     => 'not_lead_activity_marked_junk',
                            'leadid'          => $this->input->post('lead_id'),
                            'staffid'         => $this->input->post('staffid'),
                            'additional_data' => '',
                            'full_name'       => $this->input->post('staff_name'),
                        ];
                
                        $this->db->insert(db_prefix() . 'lead_activity_log', $log);
                        
                        // $this->leads_model->log_lead_activity($this->input->post('lead_id'), 'not_lead_activity_marked_junk');
                        
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->insert(db_prefix().'campaign_report',array(
                            'campaign_id'     => $this->input->post('campaign_id'),
                            'assigned'        => $this->input->post('campaign_assigned'),
                            'lead_id'         => $this->input->post('lead_id'),
                            'call_id'         => $this->input->post('campaign_id'),
                            'last_callstatus' => $this->input->post('lead_status'),
                            'last_calldate'   => date('Y-m-d H:i:s'),
                            'dateadded'       => date('Y-m-d H:i:s')
                        ));
                    }
                    elseif($this->input->post('lead_status') == 16)
                    {
                        //move the data on Main Database.
                        $this->db->reset_query(); $this->db->cache_off();
                        // $this->db->update(db_prefix() . 'leads', array('status'=>$this->input->post('lead_status') , 'assigned' => 0 ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s')),array('id'=>$this->input->post('lead_id')));
                        $this->db->update(db_prefix() . 'leads', array('assigned' => $this->input->post('campaign_assigned'),'status'=>$this->input->post('lead_status') ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s'),'last_calldate' => date('Y-m-d H:i:s'),'last_callstatus'=>$this->input->post('lead_status'),'is_approved'=>1,'campaign_id' => 0,'campaign_assigned' => 0),array('id'=>$this->input->post('lead_id')));
                        
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->where('id',$this->input->post('lead_old_status'));
                        $old_status_data = $this->db->get(db_prefix().'leads_status');
                        
                        $old_status = '';
                        
                        if($old_status_data->num_rows() > 0)
                        {
                            $old_status = $old_status_data->row()->name;
                        }
                        
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->where('id',$this->input->post('lead_status'));
                        $current_status_data = $this->db->get(db_prefix().'leads_status');
                        
                        $current_status = '';
                        
                        if($current_status_data->num_rows() > 0)
                        {
                            $current_status = $current_status_data->row()->name;
                        }
    
                        // $old_status     = $this->leads_model->get_status_name($this->input->post('lead_old_status'))->name;
                        // $current_status = $this->leads_model->get_status_name($this->input->post('lead_status'))->name;
    
                        $_log_message    = 'not_lead_activity_status_updated';
                        $additional_data = serialize([
                            $this->input->post('staff_name'),
                            $old_status,
                            $current_status,
                        ]);
                        
                        $log = [
                            'date'            => date('Y-m-d H:i:s'),
                            'description'     => $_log_message,
                            'leadid'          => $this->input->post('lead_id'),
                            'staffid'         => $this->input->post('staffid'),
                            'additional_data' => $additional_data,
                            'full_name'       => $this->input->post('staff_name'),
                        ];
                
                        $this->db->insert(db_prefix() . 'lead_activity_log', $log);
    
                        // $this->leads_model->log_lead_activity($this->input->post('lead_id'), $_log_message, false, $additional_data);
    
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->insert(db_prefix().'campaign_report',array(
                            'campaign_id'     => $this->input->post('campaign_id'),
                            'assigned'        => $this->input->post('campaign_assigned'),
                            'lead_id'         => $this->input->post('lead_id'),
                            'call_id'         => $this->input->post('campaign_id'),
                            'last_callstatus' => $this->input->post('lead_status'),
                            'last_calldate'   => date('Y-m-d H:i:s'),
                            'dateadded'       => date('Y-m-d H:i:s')
                        ));
                    }
                    else
                    {
                        //move the data on Main Database.
                        $this->db->reset_query(); $this->db->cache_off();
                        // $this->db->update(db_prefix() . 'leads', array('status'=>$this->input->post('lead_status') , 'assigned' => 0 ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s')),array('id'=>$this->input->post('lead_id')));
                        $this->db->update(db_prefix() . 'leads', array('status'=>$this->input->post('lead_status') ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s'),'last_calldate' => date('Y-m-d H:i:s'),'last_callstatus'=>$this->input->post('lead_status'),'campaign_id' => 0,'campaign_assigned' => 0),array('id'=>$this->input->post('lead_id')));
                        
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->where('id',$this->input->post('lead_old_status'));
                        $old_status_data = $this->db->get(db_prefix().'leads_status');
                        
                        $old_status = '';
                        
                        if($old_status_data->num_rows() > 0)
                        {
                            $old_status = $old_status_data->row()->name;
                        }
                        
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->where('id',$this->input->post('lead_status'));
                        $current_status_data = $this->db->get(db_prefix().'leads_status');
                        
                        $current_status = '';
                        
                        if($current_status_data->num_rows() > 0)
                        {
                            $current_status = $current_status_data->row()->name;
                        }
    
                        // $old_status     = $this->leads_model->get_status_name($this->input->post('lead_old_status'))->name;
                        // $current_status = $this->leads_model->get_status_name($this->input->post('lead_status'))->name;
    
                        $_log_message    = 'not_lead_activity_status_updated';
                        $additional_data = serialize([
                            $this->input->post('staff_name'),
                            $old_status,
                            $current_status,
                        ]);
                        
                        $log = [
                            'date'            => date('Y-m-d H:i:s'),
                            'description'     => $_log_message,
                            'leadid'          => $this->input->post('lead_id'),
                            'staffid'         => $this->input->post('staffid'),
                            'additional_data' => $additional_data,
                            'full_name'       => $this->input->post('staff_name'),
                        ];
                
                        $this->db->insert(db_prefix() . 'lead_activity_log', $log);
    
                        // $this->leads_model->log_lead_activity($this->input->post('lead_id'), $_log_message, false, $additional_data);
    
                        $this->db->reset_query(); $this->db->cache_off();
                        $this->db->insert(db_prefix().'campaign_report',array(
                            'campaign_id'     => $this->input->post('campaign_id'),
                            'assigned'        => $this->input->post('campaign_assigned'),
                            'lead_id'         => $this->input->post('lead_id'),
                            'call_id'         => $this->input->post('campaign_id'),
                            'last_callstatus' => $this->input->post('lead_status'),
                            'last_calldate'   => date('Y-m-d H:i:s'),
                            'dateadded'       => date('Y-m-d H:i:s')
                        ));
                    }
    
                    $success = true;
                    // set_alert('success', _l('updated_successfully', _l('call_feedback_popup')));
    
                    echo json_encode([
                        'code' =>200,
                        'success' => 1,
                        'message' => 'Call Feedback Updated.'
                    ]);
                    exit;
                }
                else
                {
                    // set_alert('warning', _l('update_failed', _l('call_feedback_popup')));
                    echo json_encode([
                        'code' =>400,
                        'success' => 0,
                        'message' => 'Call Feedback not Updated.'
                    ]);
                    exit;
                }
            }
            else{
                echo json_encode([
                    'code' =>400,
                    'success' => 0,
                    'message' => 'Invalid Data.'
                ]);
                exit;
            }
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function get_contacts_data()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $staffid       = $this->input->post('staffid');
                $is_admin      = $this->input->post('is_admin');
                $page          = $this->input->post('page_number')?intval($this->input->post('page_number')):1;
                $per_page      = $this->input->post('no_of_records')?intval($this->input->post('no_of_records')):10;
                $se_text       = $this->input->post('search_text')?$this->input->post('search_text'):'';
                $se_statuses   = $this->input->post('search_status')?$this->input->post('search_status'):'';
                $se_source     = $this->input->post('search_source')?intval($this->input->post('search_source')):0;
                $se_country    = $this->input->post('search_country')?intval($this->input->post('search_country')):0;
                $se_date_type  = $this->input->post('date_type')?intval($this->input->post('date_type')):'';
                $se_start_date = $this->input->post('startdate')?$this->input->post('startdate'):'';
                $se_end_date   = $this->input->post('enddate')?$this->input->post('enddate'):'';
                
                // echo $statuses;die;
                
                // get all leads sources.
                $this->db->reset_query(); $this->db->cache_off();
                $query = $this->db->get(db_prefix().'leads_sources');
        
                $sources = array();
                foreach($query->result() as $source)
                {
                    $sources[$source->id] = $source->name;
                }
                
                // get all Statuses.
                $this->db->reset_query(); $this->db->cache_off();
                $query = $this->db->get(db_prefix().'leads_status');
        
                $statuses = array();
                foreach($query->result() as $status)
                {
                    $statuses[$status->id] = $status->name;
                }
                
                // get all Staffs.
                $this->db->reset_query(); $this->db->cache_off();
                $query = $this->db->get(db_prefix().'staff');
        
                $staffs = array();
                foreach($query->result() as $staff)
                {
                    $staffs[$staff->staffid] = $staff->firstname.' '.$staff->lastname;
                }
                
                // calculate the starting row
                $start_row = $page * $per_page - $per_page;
                
                
                // need to load the data of calling.
                $this->db->reset_query(); $this->db->cache_off();
                if($is_admin == 0)
                {
                    $this->db->where('assigned',$staffid);
                    $this->db->where('status!=',2);
                    $this->db->where('status!=',17);
                }
                if($se_text != "")
                {
                    $this->db->like('name',$se_text);
                    $this->db->or_like('phonenumber',$se_text);
                }
                if($se_statuses != "")
                {
                    $this->db->where_in('status',explode(',',$se_statuses));
                }
                if($se_source !="" && $se_source > 0)
                {
                    $this->db->where('source',$se_source);
                }
                if($se_country !="" && $se_country > 0)
                {
                    $this->db->where('country',$se_country);
                }
                if($se_date_type !="" && $se_start_date !="" && $se_end_date !="")
                {
                    $start_date = date('Y-m-d H:i:s',strtotime($se_start_date. ' 00:00:00'));
                    $end_date   = date('Y-m-d H:i:s',strtotime($se_end_date. ' 23:59:00'));
                    
                    if($se_date_type == 0)
                    {
                        $this->db->where('lastcontact >=',$start_date);
                        $this->db->where('lastcontact <=',$end_date);
                    }
                    else
                    {
                        $this->db->where('dateadded >=',$start_date);
                        $this->db->where('dateadded <=',$end_date);
                    }
                }
                
                $this->db->where('lost',0);
                $this->db->where('junk',0);
                $this->db->order_by('id','DESC');
                $this->db->limit($per_page, $start_row);
                $leads_data = $this->db->get(db_prefix().'leads');
                
                // echo $this->db->last_query();die;
        
                if($leads_data->num_rows() > 0)
                {
                    $leads_data = $leads_data->result();
                    
                    $leads_array = [];
                    
                    foreach($leads_data as $lead)
                    {
                        $temp_array = array();
                        $show_phone = false;
                        if($lead->lead_access == 1){$show_phone = false;}
                        
                        $temp_array['id']           = $lead->id;
                        $temp_array['name']         = $lead->name;
                        $temp_array['company']      = isset($lead->company)?$lead->company:'-';
                        $temp_array['email']        = isset($lead->email)?$lead->email:'-';
                        $temp_array['phonenumber']  = isset($lead->phonenumber)?$lead->phonenumber:'-';
                        $temp_array['lead_value']   = isset($lead->lead_value)?$lead->lead_value:'-';
                        $temp_array['assigned']     = isset($lead->assigned)?$staffs[$lead->assigned]:'-';
                        $temp_array['status']       = isset($lead->status)?$statuses[$lead->status]:'-';
                        $temp_array['source']       = isset($lead->source)?$sources[$lead->source]:'-';
                        $temp_array['assigned_id']  = isset($lead->assigned)?intval($lead->assigned):0;
                        $temp_array['status_id']    = isset($lead->status)?intval($lead->status):0;
                        $temp_array['source_id']    = isset($lead->source)?intval($lead->source):0;
                        $temp_array['show_phone']   = $show_phone;
                        $temp_array['lastcontact']  = isset($lead->lastcontact)?date('d F, Y',strtotime($lead->lastcontact)):'-';
                        $temp_array['dateadded']    = isset($lead->dateadded)?date('d F, Y',strtotime($lead->dateadded)):'-';
                        
                        $leads_array[] = $temp_array;
                    }
                    
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Data Found.',
                        'data' => $leads_array
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 200,
                        'success' => 0,
                        'message' => 'No Data Found.',
                        'data' => array()
                    ]);
                    exit;
                }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function get_leads_summery_counts()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $staffid       = $this->input->post('staffid');
                $is_admin      = $this->input->post('is_admin');
                $se_source     = $this->input->post('search_source')?intval($this->input->post('search_source')):0;
                $se_country    = $this->input->post('search_country')?intval($this->input->post('search_country')):0;
                $se_date_type  = $this->input->post('date_type')?intval($this->input->post('date_type')):'';
                $se_start_date = $this->input->post('startdate')?$this->input->post('startdate'):'';
                $se_end_date   = $this->input->post('enddate')?$this->input->post('enddate'):'';
                
                // echo $statuses;die;
                
                $this->db->reset_query(); $this->db->cache_off();
                if($is_admin == 0)
                {
                    $this->db->where('id!=',2);
                    $this->db->where('id!=',17);
                }
                
                $statuses = $this->db->get(db_prefix() . 'leads_status')->result_array();
        
                $totalStatuses         = count($statuses);
                $sql                   = '';
        
                $statuses[] = [
                    'id'    =>"1000012",
                    'lost'  => true,
                    'name'  => _l('lost_leads'),
                    'color' => '#fc2d42',
                ];
        
                foreach ($statuses as $status) {
                    
                    $sql .= ' SELECT COUNT(*) as total';
                    $sql .= ',SUM(lead_value) as value';
                    $sql .= ' FROM ' . db_prefix() . 'leads';
        
                    if (isset($status['lost'])) {
                        $sql .= ' WHERE lost=1';
                    } elseif (isset($status['junk'])) {
                        $sql .= ' WHERE junk=1';
                    } else {
                        $sql .= ' WHERE status=' . $status['id'];
                    }
                    if($is_admin == 0)
                    {
                        $sql .= ' AND assigned ='.$staffid;
                    }
                    if ( isset($se_source) && $se_source > 0 )
                    {
                        $sql .= ' AND source ='.$se_source;
                    }
                    if ( isset($se_country) && $se_country > 0 )
                    {
                        $sql .= ' AND country ='.$se_country;
                    }
                    if(isset($se_date_type) && $se_date_type != "" && isset($se_start_date) && $se_start_date != "" && isset($se_end_date) && $se_end_date != "" )
                    {
                        $start_date = date('Y-m-d H:i:s',strtotime($se_start_date. ' 00:00:00'));
                        $end_date   = date('Y-m-d H:i:s',strtotime($se_end_date. ' 23:59:59'));
                        
                        if($se_date_type == 0)
                        {
                            $sql .= ' AND lastcontact >="' . $start_date . '" AND lastcontact <="' . $end_date.'"';
                        }
                        else
                        {
                            $sql .= ' AND dateadded >="' . $start_date . '" AND dateadded <="' . $end_date.'"';
                        }
                        
                        $sql .= ' AND '.$d_type .' >="' . $start_date . '" AND '.$d_type .' <="' . $end_date.'"';
                    }
        
                    $sql .= ' UNION ALL ';
                    $sql = trim($sql);
                    // echo $sql;die;
                }
        
                $result = [];
        
                // Remove the last UNION ALL
                $sql    = substr($sql, 0, -10);
                $result = $this->db->query($sql)->result();
        
                // if (!$has_permission_view) {
                //     $this->db->where($whereNoViewPermission);
                // }
                if($is_admin == 0)
                {
                    $this->db->where('assigned',$staffid);
                }
        
                $total_leads = $this->db->count_all_results(db_prefix() . 'leads');
                $data_statuses = array();
        
                foreach ($statuses as $key => $status) {
                    if (isset($status['lost']) || isset($status['junk'])) {
                        $statuses[$key]['percent'] = ($total_leads > 0 ? number_format(($result[$key]->total * 100) / $total_leads, 2) : 0);
                    }
        
                    $statuses[$key]['total'] = $result[$key]->total;
                    $statuses[$key]['value'] = $result[$key]->value;
                }
                
            echo json_encode([
                'code' =>200,
                'success' => 1,
                'message' => 'Data Found.',
                'data'    => $statuses
            ]);
            exit;
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    // public function get_contact_details()
    // {
    //     if ($this->input->post()) {
                
    //             $headers = apache_request_headers();
                
    //             $this->validateAuthtoken($headers['Authorization']);
                
    //             $contact_id    = $this->input->post('contact_id');
                
    //             //need to find the contact details.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('id',$contact_id);
    //             $data = $this->db->get(db_prefix().'leads');
                
    //             if($data->num_rows() > 0){
                    
    //                 $data = $data->row();
                    
    //                 echo json_encode([
    //                     'code' => 200,
    //                     'success' => 1,
    //                     'message' => 'Data Found.',
    //                     'data' => array(
    //                         'id' => $data->id,
    //                         'name' => $data->name,
    //                         'title' => $data->title,
    //                         'company' => $data->company,
    //                         'status'  => $data->status,
    //                         'source'  => $data->source,
    //                         'lastcontact'  => date('d F, Y',strtotime($data->lastcontact)),
    //                     )
    //                 ]);
    //                 exit;
    //             }
    //             else
    //             {
    //                 echo json_encode([
    //                     'code' => 400,
    //                     'success' => 0,
    //                     'message' => 'There is no contact with this ID.',
    //                     'data' => array()
    //                 ]);
    //                 exit;
    //             }
                
    //     }
        
    //     echo json_encode([
    //         'code' =>400,
    //         'success' => 0,
    //         'message' => 'Invalid Data.'
    //     ]);
    //     exit;
    // }
    public function get_contact_details()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $contact_id    = $this->input->post('contact_id');
                
                // get all leads sources.
                $this->db->reset_query(); $this->db->cache_off();
                $query = $this->db->get(db_prefix().'leads_sources');
        
                $sources = array();
                foreach($query->result() as $source)
                {
                    $sources[$source->id] = $source->name;
                }
                
                // get all Statuses.
                $this->db->reset_query(); $this->db->cache_off();
                $query = $this->db->get(db_prefix().'leads_status');
        
                $statuses = array();
                foreach($query->result() as $status)
                {
                    $statuses[$status->id] = $status->name;
                }
                
                // get all Staffs.
                $this->db->reset_query(); $this->db->cache_off();
                $query = $this->db->get(db_prefix().'staff');
        
                $staffs = array();
                foreach($query->result() as $staff)
                {
                    $staffs[$staff->staffid] = $staff->firstname.' '.$staff->lastname;
                }
                
                //need to find the contact details.
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('id',$contact_id);
                $data = $this->db->get(db_prefix().'leads');
                
                if($data->num_rows() > 0){
                    
                    $data = $data->row();
                    
                    $assigned     = isset($data->assigned)?$staffs[$data->assigned]:'-';
                    $status       = isset($data->status)?$statuses[$data->status]:'-';
                    $source       = isset($data->source)?$sources[$data->source]:'-';
                    
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Data Found.',
                        'data' => array(
                            'id' => $data->id,
                            'name' => $data->name,
                            'title' => $data->title,
                            'company' => $data->company,
                            'status'  => $data->status,
                            'source'  => $data->source,
                            'phonenumber'  => $data->phonenumber,
                            'email'  => $data->email,
                            'lead_value'  => $data->lead_value,
                            'assigned'  => $data->assigned,
                            'assigned_name'  => $assigned,
                            'status_name'    => $status,
                            'source_name'    => $source,
                            'lastcontact'  => isset($data->lastcontact)?date('d F, Y',strtotime($data->lastcontact)):'',
                        )
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'There is no contact with this ID.',
                        'data' => array()
                    ]);
                    exit;
                }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function delete_contact()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $contact_id    = $this->input->post('contact_id');
                $staffid       = $this->input->post('staffid');
                
                //need to Delete the contact details.
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('id',$contact_id);
                $this->db->delete(db_prefix().'leads');
                
                
                if($this->db->affected_rows() > 0){
                    
                    //need to get the staff name.
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->where('staffid',$$staffid);
                    $staff_data = $this->db->get(db_prefix().'staff')->row_array();
                    
                    $staff_name = '';
                    if(isset($staff_data))$staff_name = $staff_data['firstname'].' '.$staff_data['lastname'];
                    
                    log_activity('Lead Deleted [Deleted By: '.$staff_name.', ID: '.$staffid. ']');
                    
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Contact Deleted.'
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'There is no contact with this ID.',
                        'data' => array()
                    ]);
                    exit;
                }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function get_statuses()
    {
        if ($this->input->post()) {
                
                $headers = apache_request_headers();
                
                $this->validateAuthtoken($headers['Authorization']);
                
                $is_admin  =  $this->input->post('is_admin');
                
                //need to find the contact details.
                $this->db->reset_query(); $this->db->cache_off();
                if($is_admin == 0)
                {
                    $this->db->where('id !=',2);
                    $this->db->where('id !=',17);
                }
                $this->db->order_by('id','DESC');
                $data = $this->db->get(db_prefix().'leads_status');
                
                if($data->num_rows() > 0){
                    
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Data Found.',
                        'data' => $data->result_array()
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'Status not Found.',
                        'data' => array()
                    ]);
                    exit;
                }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function get_sources()
    {
        $headers = apache_request_headers();
        
        $this->validateAuthtoken($headers['Authorization']);
        
        //need to find the contact details.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->order_by('id','DESC');
        $data = $this->db->get(db_prefix().'leads_sources');
        
        if($data->num_rows() > 0){
            
            echo json_encode([
                'code' => 200,
                'success' => 1,
                'message' => 'Data Found.',
                'data' => $data->result_array()
            ]);
            exit;
        }
        else
        {
            echo json_encode([
                'code' => 400,
                'success' => 0,
                'message' => 'Source not Found.',
                'data' => array()
            ]);
            exit;
        }
             
    }
    
    public function get_staffs()
    {
        $headers = apache_request_headers();
        
        $this->validateAuthtoken($headers['Authorization']);
        
        //need to find the contact details.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('active',1);
        $this->db->order_by('staffid','DESC');
        $data = $this->db->get(db_prefix().'staff');
        
        if($data->num_rows() > 0){
            
            $staff_data = [];
            
            foreach($data->result() as $staff)
            {
                $temp_array = array();
                
                $temp_array['id'] = $staff->staffid;
                $temp_array['name']    = $staff->firstname.' '.$staff->lastname; 
                
                $staff_data[] = $temp_array;
            }
            
            echo json_encode([
                'code' => 200,
                'success' => 1,
                'message' => 'Data Found.',
                'data' => $staff_data
            ]);
            exit;
        }
        else
        {
            echo json_encode([
                'code' => 400,
                'success' => 0,
                'message' => 'Staff not Found.',
                'data' => array()
            ]);
            exit;
        }
             
    }
    
    public function manage_contact()
    {
        if ($this->input->post()) {
                
            $headers = apache_request_headers();
            $this->validateAuthtoken($headers['Authorization']);
                
            $contact_id = intval($this->input->post('contact_id'));
            $name = $this->input->post('name');
            $company = $this->input->post('company');
            $email = $this->input->post('email');
            $phone = $this->input->post('phone');
            $value = $this->input->post('value');
            $status = $this->input->post('status');
            $source = $this->input->post('source');
            $staffid = $this->input->post('staffid');
            $assigned = $this->input->post('assigned');
            
            if($phone != "" && $contact_id == 0)
            {
                // need to check the number is exist or not.
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('phonenumber',$phone);
                $num_rows = $this->db->get(db_prefix().'leads')->num_rows();
                
                if($num_rows > 0)
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'Error! Phonenumber is already there.'
                    ]);
                    exit;
                }
            }
            elseif($phone != "" && $contact_id > 0)
            {
                // need to check the number is exist or not.
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('id!=',$contact_id);
                $this->db->where('phonenumber',$phone);
                $num_rows = $this->db->get(db_prefix().'leads')->num_rows();
                
                if($num_rows > 0)
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'Error! Phonenumber is already there.'
                    ]);
                    exit;
                }
            }
            
            // find the staff name.
            $this->db->reset_query(); $this->db->cache_off();
            $this->db->where('staffid',$staffid);
            $staff_data = $this->db->get(db_prefix().'staff')->row();
            
            if($contact_id == 0)
            {
                //need to create a new contact
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->insert(db_prefix().'leads',array(
                    'name'  => $name,
                    'company'  => $company,
                    'email'  => $email,
                    'phonenumber'  => $phone,
                    'lead_value'  => $value,
                    'status'  => $status,
                    'source'  => $source,
                    'assigned'  => $assigned,
                    'dateadded'  => date('Y-m-d H:i:s'),
                    'addedfrom'  => $staffid,
                ));
                
                $insert_id = $this->db->insert_id();
                
                if($insert_id  > 0)
                {
                    $log = [
                        'date'            => date('Y-m-d H:i:s'),
                        'description'     => "not_lead_activity_created",
                        'leadid'          => $insert_id,
                        'staffid'         => $staffid,
                        'additional_data' => '',
                        'full_name'       => $staff_data->firstname.' '.$staff_data->lastname,
                    ];
            
                    $this->db->insert(db_prefix() . 'lead_activity_log', $log);
                    
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Contact Added.'
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'Error Occured!'
                    ]);
                    exit;
                }
            }
            else
            {
                //need to update the contact
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('id',$contact_id);
                $this->db->update(db_prefix().'leads',array(
                    'name'  => $name,
                    'company'  => $company,
                    'email'  => $email,
                    'phonenumber'  => $phone,
                    'lead_value'  => $value,
                    'status'  => $status,
                    'source'  => $source,
                    'assigned'  => $assigned,
                    'lastcontact'            => date('Y-m-d H:i:s'),
                ));
                
                $affected_rows = $this->db->affected_rows();
                
                if($affected_rows  > 0)
                {
                    $log = [
                        'date'            => date('Y-m-d H:i:s'),
                        'description'     => "not_lead_activity_updated",
                        'leadid'          => $contact_id,
                        'staffid'         => $staffid,
                        'additional_data' => '',
                        'full_name'       => $staff_data->firstname.' '.$staff_data->lastname,
                    ];
            
                    $this->db->insert(db_prefix() . 'lead_activity_log', $log);
                    
                    
                    echo json_encode([
                        'code'    => 200,
                        'success' => 1,
                        'message' => 'Contact Updated.'
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Contact Updated.'
                    ]);
                    exit;
                }
            }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function manage_event()
    {
        if ($this->input->post()) {
                
            $headers = apache_request_headers();
            $this->validateAuthtoken($headers['Authorization']);
                
            $event_id = intval($this->input->post('event_id'));
            $event_name = $this->input->post('event_name');
            $event_desc = $this->input->post('event_desc');
            $start_date = $this->input->post('start_date');
            $end_date = $this->input->post('end_date');
            $notificaction = $this->input->post('notificaction');
            $event_color = $this->input->post('event_color');
            $is_public = $this->input->post('is_public');
            $staffid = $this->input->post('staffid');
            
            if($event_id == 0)
            {
                //need to create a new event
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->insert(db_prefix().'events',array(
                    'title'            => $event_name,
                    'description'      => $event_desc,
                    'userid'           => $staffid,
                    'start'            => date('Y-m-d H:i:s',strtotime($start_date)),
                    'end'              => date('Y-m-d H:i:s',strtotime($end_date)),
                    'public'           => $is_public,
                    'color'            => $event_color,
                    'isstartnotified'  => $notificaction,
                    'reminder_before'  => 30,
                    'reminder_before_type' => 'minutes'
                ));
                
                $insert_id = $this->db->insert_id();
                
                if($insert_id  > 0)
                {
                    echo json_encode([
                        'code' => 200,
                        'success' => 1,
                        'message' => 'Event Added.'
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'Error Occured!'
                    ]);
                    exit;
                }
            }
            else
            {
                //need to update the contact
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('eventid',$event_id);
                $this->db->update(db_prefix().'events',array(
                    'title'            => $event_name,
                    'description'      => $event_desc,
                    'userid'           => $staffid,
                    'start'            => date('Y-m-d H:i:s',strtotime($start_date)),
                    'end'              => date('Y-m-d H:i:s',strtotime($end_date)),
                    'public'           => $is_public,
                    'color'            => $event_color,
                    'isstartnotified'  => $notificaction,
                    'reminder_before'  => 30,
                    'reminder_before_type' => 'minutes'
                ));
                
                $affected_rows = $this->db->affected_rows();
                
                if($affected_rows  > 0)
                {   
                    echo json_encode([
                        'code'    => 200,
                        'success' => 1,
                        'message' => 'Event Updated.'
                    ]);
                    exit;
                }
                else
                {
                    echo json_encode([
                        'code' => 400,
                        'success' => 0,
                        'message' => 'Please Change the value of any fields!'
                    ]);
                    exit;
                }
            }
                
        }
        
        echo json_encode([
            'code' =>400,
            'success' => 0,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }
    
    public function validateAuthtoken($token)
    {
        if(isset($token))
        {
            $this->db->reset_query(); $this->db->cache_off();
            $this->db->where('token',$token);
            $query = $this->db->get(db_prefix().'user_api');
            
            if($query->num_rows() > 0)
            {
                return true;
            }
            else
            {
                echo json_encode([
                    'code' =>400,
                    'success' => 0,
                    'message' => 'Invalid Auth Token.'
                ]);
                exit;
            }
        }
        else
        {
           echo json_encode([
                'code' =>400,
                'success' => 0,
                'message' => 'Auth Token is missing.'
            ]);
            exit;
        }
    }
    
    //new methods with SQL DB for access token of yeastar Calling api
    public function getAccessToken()
    {
        error_reporting(null);

        // hit the sql query first.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id',1);
        $token_data = $this->db->get(db_prefix().'api_accesstoken')->row();
        $currentTime = date('Y-m-d H:i:s');

        if( date($currentTime) > date('Y-m-d H:i:s',strtotime($token_data->access_expiry)) )
        {
            if(date($currentTime) > date('Y-m-d H:i:s',strtotime($token_data->refresh_token)))
            {
                //get token
                $token_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/get_token';
                $login_data = '{
                    "username": "swsB5sVa9Mx9CTsJMz7jdIRJWKTRqu1C",
                    "password": "dTQS5ppqcNVxSaDnlhF2YEL3mEjVmTwR"
                }';
                
                $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
                $curl = curl_init($token_url);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
                curl_setopt($curl, CURLOPT_HEADER, false);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $login_data);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                
                $json_response = curl_exec($curl);
                curl_close($curl);
                $json_response = json_decode($json_response);

                //update the token in db
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('id',1);
                $this->db->update(db_prefix().'api_accesstoken',array( 'access_token'=>$json_response->access_token,'access_expiry'=> date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token'=>$json_response->refresh_token, 'refresh_expiry'=> date('Y-m-d H:i:s', strtotime(' +24 hours '))));

                $this->session->set_userdata('access_token',$json_response->access_token);
                $this->session->set_userdata('refresh_token',$json_response->refresh_token);
            }
            else
            {
                // refresh token
                $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
                $token_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/refresh_token';
                $token_data = '{
                    "refresh_token": "'.$this->session->userdata('refresh_token').'"
                }';
                
                $curl = curl_init($token_url);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
                curl_setopt($curl, CURLOPT_HEADER, false);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $token_data);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                
                $json_response = curl_exec($curl);
                curl_close($curl);
                $json_response = json_decode($json_response);

                //update the token in db
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('id',1);
                $this->db->update(db_prefix().'api_accesstoken',array( 'access_token'=>$json_response->access_token,'access_expiry'=> date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token'=>$json_response->refresh_token, 'refresh_expiry'=> date('Y-m-d H:i:s', strtotime(' +24 hours '))));

                $this->session->set_userdata('access_token',$json_response->access_token);
                $this->session->set_userdata('refresh_token',$json_response->refresh_token);
            }
        }
        else
        {
            $this->session->set_userdata('access_token',$token_data->access_token);
            $this->session->set_userdata('refresh_token',$token_data->refresh_token);
        }

        // $this->refreshAccessToken();

        return true;
    }
    
    //new methods with SQL DB for access token of yeastar Calling api
    public function get_access_token()
    {
        error_reporting(null);

        // hit the sql query first.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id',2);
        $token_data = $this->db->get(db_prefix().'api_accesstoken')->row();
        $currentTime = date('Y-m-d H:i:s');

        if( date($currentTime) > date('Y-m-d H:i:s',strtotime($token_data->access_expiry)) )
        {
            if(date($currentTime) > date('Y-m-d H:i:s',strtotime($token_data->refresh_token)))
            {
                //get token
                $token_url = 'https://cmedia.ras.yeastar.com/openapi/v1.0/get_token';
                $login_data = '{
                    "username": "5RtvBHtumNDCawauIn9bstm8dlByPufP",
                    "password": "8iVco0cqOzUAZCvBVZ8jwLJgW7SHY1eI"
                }';
                
                $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
                $curl = curl_init($token_url);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
                curl_setopt($curl, CURLOPT_HEADER, false);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $login_data);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                
                $json_response = curl_exec($curl);
                curl_close($curl);
                $json_response = json_decode($json_response);

                //update the token in db
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('id',2);
                $this->db->update(db_prefix().'api_accesstoken',array( 'access_token'=>$json_response->access_token,'access_expiry'=> date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token'=>$json_response->refresh_token, 'refresh_expiry'=> date('Y-m-d H:i:s', strtotime(' +24 hours '))));

                $this->session->set_userdata('access_token',$json_response->access_token);
                $this->session->set_userdata('refresh_token',$json_response->refresh_token);
            }
            else
            {
                // refresh token
                $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
                $token_url = 'https://cmedia.ras.yeastar.com/openapi/v1.0/refresh_token';
                $token_data = '{
                    "refresh_token": "'.$this->session->userdata('refresh_token').'"
                }';
                
                $curl = curl_init($token_url);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
                curl_setopt($curl, CURLOPT_HEADER, false);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $token_data);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                
                $json_response = curl_exec($curl);
                curl_close($curl);
                $json_response = json_decode($json_response);

                //update the token in db
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('id',2);
                $this->db->update(db_prefix().'api_accesstoken',array( 'access_token'=>$json_response->access_token,'access_expiry'=> date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token'=>$json_response->refresh_token, 'refresh_expiry'=> date('Y-m-d H:i:s', strtotime(' +24 hours '))));

                $this->session->set_userdata('access_token',$json_response->access_token);
                $this->session->set_userdata('refresh_token',$json_response->refresh_token);
            }
        }
        else
        {
            $this->session->set_userdata('access_token',$token_data->access_token);
            $this->session->set_userdata('refresh_token',$token_data->refresh_token);
        }

        // $this->refreshAccessToken();

        echo json_encode([
            'code' => 200,
            'success' => 1,
            'message' => 'Data Found.',
            'data' => array(
                'access_token' => $this->session->userdata('access_token')
            )
        ]);
    }
}

?>