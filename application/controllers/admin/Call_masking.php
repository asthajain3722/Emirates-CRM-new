<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Call_masking extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('leads_model');
    }

    /* List all announcements */
    public function index()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('Call Masking Access.');
        }

        // echo date('Y-m-d H:i:s', strtotime(' +25 minutes ')).' ';
        // echo date('Y-m-d H:i:s', strtotime(' +24 hours ')); die;

        if($this->session->userdata('start_calling'))
        {
            // $this->start_calling();
            redirect(admin_url().'call_masking/start_calling/');
        }

        $data['title'] = _l('call_masking');

        $data['lead_data'] = array();

        // get the timer for hang up button.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id',452);
        $hangup_timer = $this->db->get(db_prefix().'options')->row();

        $hangup_time = $hangup_timer->value;

        $data['hangup_time'] = $hangup_time;

        $this->load->view('admin/call_masking/manage', $data);
    }

    public function start_calling()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('Call Masking Access.');
        }

        //set the session for start calling.
        $this->session->set_userdata('start_calling',true);

        $this->load_lead_data();
    }

    public function stop_calling()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('Call Masking Access.');
        }

        //set the session for start calling.
        $this->session->set_userdata('start_calling',false);
        $this->session->set_userdata('show_script',false);

        redirect(admin_url().'call_masking');
    }
    
    public function showScript()
    {
        if($this->session->userdata('show_script'))
        {
            $this->session->set_userdata('show_script',false);
        }
        else
        {
            $this->session->set_userdata('show_script',true);
        }

        echo json_encode(array(
            'success' => $this->session->userdata('show_script')
        ));
    }

    public function load_lead_data()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('Call Masking Access.');
        }

        $staffid = get_staff_user_id();

        // get all leads sources.
        $this->db->reset_query(); $this->db->cache_off();
        $query = $this->db->get(db_prefix().'leads_sources');

        $sources = array();
        foreach($query->result() as $source)
        {
            $sources[$source->id] = $source->name;
        }

        $data['sources'] = $sources;

        // need to load the data of lead.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where(array('campaign_assigned' => $staffid, 'status' => 2, 'lead_call' => 0 ,'phonenumber!=' => ''));
        $this->db->order_by('campaign_id','DESC'); 
        $lead_data = $this->db->get(db_prefix().'leads');

        if($lead_data->num_rows() > 0)
        {
            $data['lead_data'] = $lead_data->row_array();
            $l_data = $lead_data->row_array();
            
            // get latest call feedback
            $this->db->reset_query(); $this->db->cache_off();
            $this->db->where('lead_id',$l_data['id']);
            $this->db->order_by('feedback_id','DESC');
            $feed_back = $this->db->get(db_prefix().'call_feedback')->row_array();
            $data['feed_back'] = $feed_back;
        }
        else
        {
            $data['lead_data'] = array();
            $data['feed_back'] = array();
        }

        // get the timer for hang up button.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id',452);
        $hangup_timer = $this->db->get(db_prefix().'options')->row();

        $hangup_time = $hangup_timer->value;

        $data['hangup_time'] = $hangup_time;

        $this->load->view('admin/call_masking/manage', $data);
    }


    // new methods for call
    public function makeCall()
    {
        $contact_num = $this->input->get('contact');
        $lead_id     = $this->input->get('id');
        $ext_num = get_staff_extension_number();
        
        $contact_num = '00'.$contact_num;
        
        // if($ext_num == 1022 || $ext_num == 1026 || $ext_num == 1025 || $ext_num == 1028 || $ext_num == 1023 || $ext_num == 1016)
        // {
        //     $contact_num = '00'.$contact_num;
        // }
        
        // if($ext_num == 1035 || $ext_num == 1038 || $ext_num == 1001)
        // {
        //     if($contact_num[0] == "7")
        //     {
        //       $contact_num = '00'.$contact_num; 
        //     }
        // }
        
        // if($ext_num == 1010)
        // {
        //     if($contact_num[0] != "9" && $contact_num[1] != "7" && $contact_num[2] != "1")
        //     {
        //       $contact_num = '00'.$contact_num; 
        //     }
        // }
        
        error_reporting(null);
        $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
        
        //get the access toekn
        $this->getAccessToken();

        //make call
        $makecall_url = 'https://agre.ras.yeastar.com/openapi/v1.0/call/dial?access_token='.$this->session->userdata('access_token');
        $calling_data = '{
            "caller": "'.get_staff_extension_number().'",
            "callee": "'.$contact_num.'",
            "auto_answer": "yes"
        }';
        
        $curl = curl_init($makecall_url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $calling_data);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        
        $call_json_response = curl_exec($curl);
        curl_close($curl);
        $call_json_response = json_decode($call_json_response);

        if($call_json_response->errcode == 0){
            //get the call status from call id.
            $callstatus_url = 'https://agre.ras.yeastar.com/openapi/v1.0/call/query?access_token='.$this->session->userdata('access_token').'&call_id='.$call_json_response->call_id;
            $curl = curl_init($callstatus_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $curl_response = curl_exec($curl);
            curl_close($curl);
            $curl_json = json_decode($curl_response, true);

            $channel_id = $curl_json['data'][0]['members'][0]['extension']['channel_id'];

            if($channel_id != "")
            {
                $this->session->set_userdata('channel_id',$channel_id);
            }
            else
            {
                $this->session->set_userdata('channel_id','');
            }

            $this->db->reset_query(); $this->db->cache_off();
            $this->db->where('id',$lead_id);
            $this->db->update(db_prefix().'leads',array('lead_feedback' => 1));
        }
        
        echo json_encode($call_json_response);
        exit();
    }

    //hangup call method
    public function hangupCall()
    {
        $channel_id = $this->session->userdata('channel_id');

        if($channel_id != "")
        {
            error_reporting(null);
            $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
            
            //get the access toekn
            $this->getAccessToken();

            //make call
            $callhangup_url = 'https://agre.ras.yeastar.com/openapi/v1.0/call/hangup?access_token='.$this->session->userdata('access_token');
            $call_data = '{
                "channel_id": "'.$channel_id.'"
            }';
            // "auto_answer": "yes"
            
            $curl = curl_init($callhangup_url);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
            curl_setopt($curl, CURLOPT_HEADER, false);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $call_data);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
            
            $json_response = curl_exec($curl);
            curl_close($curl);
            $json_response = json_decode($json_response);

            $this->session->set_userdata('channel_id','');

            echo json_encode($json_response);
            exit();
        }
        else
        {
            $this->session->set_userdata('channel_id','');
        }
    }

    //store the call feedback
    public function store_callmasking_feedback()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('Call Masking Access.');
        }

        $success = false;
        if($this->input->post('lead_id') > 0 ) {

            $lead_desc = $this->input->post('lead_desc');
            if($lead_desc == "")
            {
                $lead_desc = '';
            }

            $no_ans_count = $this->input->post('no_answer_count');
            if($this->input->post('lead_status') == 16)
            {
                $no_ans_count += $no_ans_count;   
            }

            // store the call feedback on table
            $this->db->reset_query(); $this->db->cache_off();
            $this->db->insert(db_prefix() . 'call_feedback',array(
                'lead_id'          => $this->input->post('lead_id'),
                'feedback_status'  => $this->input->post('lead_status'),
                'feedback_notes'   => $this->input->post('feedback_notes'),
                'addedfrom'        => get_staff_user_id(),
                'created_datetime' => date('Y-m-d H:i:s')
            ));

            $affected_rows = $this->db->insert_id();

            // it will store the activity for call
            $not_additional_data = [
                '<a href="' . admin_url('profile/' . get_staff_user_id()) . '" target="_blank">' . get_staff_full_name(get_staff_user_id()) . '</a>',
            ];
            $not_additional_data = serialize($not_additional_data);
            $not_desc = 'not_lead_activity_made_call';
            $this->leads_model->log_lead_activity($this->input->post('lead_id'), $not_desc, '', $not_additional_data);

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
                        'staff'        => get_staff_user_id(),
                        'description'  => $description,
                        'notify_by_email' => 0,
                        'creator'      => get_staff_user_id()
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
                        'dateadded'   => to_sql_date($this->input->post('followback_date'), true),
                        'finished'    => 0,
                        'lead_id'     => $this->input->post('lead_id')
                    ));

                    $reminder_data = array(
                        'rel_id'       => $this->input->post('lead_id'),
                        'rel_type'     => 'lead',
                        'date'         => to_sql_date($this->input->post('followback_date'), true),
                        'staff'        => get_staff_user_id(),
                        'description'  => $description,
                        'notify_by_email' => 0,
                        'creator'      => get_staff_user_id()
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
                        'staff'        => get_staff_user_id(),
                        'description'  => $description,
                        'notify_by_email' => 0,
                        'creator'      => get_staff_user_id()
                    );
                }
                
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->insert(db_prefix() . 'reminders', $reminder_data);
                $insert_id = $this->db->insert_id();
                if ($insert_id) {
                    if ($reminder_data['rel_type'] == 'lead') {
                        $this->leads_model->log_lead_activity($reminder_data['rel_id'], 'not_activity_new_reminder_created', false, serialize([
                            get_staff_full_name($reminder_data['staff']),
                            _dt($reminder_data['date']),
                            ]));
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
                    $this->db->update(db_prefix() . 'leads', array('assigned' => $this->input->post('campaign_assigned'), 'status'=>$this->input->post('lead_status'),'lead_call' => 1 , 'lead_feedback' => 0,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s'),'last_calldate' => date('Y-m-d H:i:s'),'last_callstatus'=>$this->input->post('lead_status'),'is_approved'=>$is_approved,'no_answer_count'=>$no_ans_count,'lead_points'=>$lead_points),array('id'=>$this->input->post('lead_id')));

                    $old_status     = $this->leads_model->get_status_name($this->input->post('lead_old_status'))->name;
                    $current_status = $this->leads_model->get_status_name($this->input->post('lead_status'))->name;

                    $_log_message    = 'not_lead_activity_status_updated';
                    $additional_data = serialize([
                        get_staff_full_name(get_staff_user_id()),
                        $old_status,
                        $current_status,
                    ]);

                    $this->leads_model->log_lead_activity($this->input->post('lead_id'), $_log_message, false, $additional_data);

                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->insert(db_prefix().'campaign_report',array(
                        'campaign_id'     => $this->input->post('campaign_id'),
                        'assigned'        => $this->input->post('campaign_assigned'),
                        'lead_id'         => $this->input->post('lead_id'),
                        'call_id'         => $this->input->post('call_id'),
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
                    $this->db->update(db_prefix() . 'leads', array('status'=>$this->input->post('lead_status') ,'junk' => 1 ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s'),'last_calldate' => date('Y-m-d H:i:s'),'last_callstatus'=>$this->input->post('lead_status'),'campaign_id' => 0,'campaign_assigned' => 0,'no_answer_count'=>$no_ans_count),array('id'=>$this->input->post('lead_id')));
                    $this->leads_model->log_lead_activity($this->input->post('lead_id'), 'not_lead_activity_marked_junk');
                    
                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->insert(db_prefix().'campaign_report',array(
                        'campaign_id'     => $this->input->post('campaign_id'),
                        'assigned'        => $this->input->post('campaign_assigned'),
                        'lead_id'         => $this->input->post('lead_id'),
                        'call_id'         => $this->input->post('call_id'),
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
                    $this->db->update(db_prefix() . 'leads', array('assigned' => $this->input->post('campaign_assigned'),'status'=>$this->input->post('lead_status') ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s'),'last_calldate' => date('Y-m-d H:i:s'),'last_callstatus'=>$this->input->post('lead_status'),'is_approved'=>1,'campaign_id' => 0,'campaign_assigned' => 0,'no_answer_count'=>$no_ans_count),array('id'=>$this->input->post('lead_id')));

                    $old_status     = $this->leads_model->get_status_name($this->input->post('lead_old_status'))->name;
                    $current_status = $this->leads_model->get_status_name($this->input->post('lead_status'))->name;

                    $_log_message    = 'not_lead_activity_status_updated';
                    $additional_data = serialize([
                        get_staff_full_name(get_staff_user_id()),
                        $old_status,
                        $current_status,
                    ]);

                    $this->leads_model->log_lead_activity($this->input->post('lead_id'), $_log_message, false, $additional_data);

                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->insert(db_prefix().'campaign_report',array(
                        'campaign_id'     => $this->input->post('campaign_id'),
                        'assigned'        => $this->input->post('campaign_assigned'),
                        'lead_id'         => $this->input->post('lead_id'),
                        'call_id'         => $this->input->post('call_id'),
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
                    $this->db->update(db_prefix() . 'leads', array('status'=>$this->input->post('lead_status') ,'lead_call' => 0, 'lead_feedback' => 0 ,'description' => $lead_desc,'lastcontact' => date('Y-m-d H:i:s'),'last_calldate' => date('Y-m-d H:i:s'),'last_callstatus'=>$this->input->post('lead_status'),'campaign_id' => 0,'campaign_assigned' => 0,'no_answer_count'=>$no_ans_count),array('id'=>$this->input->post('lead_id')));

                    $old_status     = $this->leads_model->get_status_name($this->input->post('lead_old_status'))->name;
                    $current_status = $this->leads_model->get_status_name($this->input->post('lead_status'))->name;

                    $_log_message    = 'not_lead_activity_status_updated';
                    $additional_data = serialize([
                        get_staff_full_name(get_staff_user_id()),
                        $old_status,
                        $current_status,
                    ]);

                    $this->leads_model->log_lead_activity($this->input->post('lead_id'), $_log_message, false, $additional_data);

                    $this->db->reset_query(); $this->db->cache_off();
                    $this->db->insert(db_prefix().'campaign_report',array(
                        'campaign_id'     => $this->input->post('campaign_id'),
                        'assigned'        => $this->input->post('campaign_assigned'),
                        'lead_id'         => $this->input->post('lead_id'),
                        'call_id'         => $this->input->post('call_id'),
                        'last_callstatus' => $this->input->post('lead_status'),
                        'last_calldate'   => date('Y-m-d H:i:s'),
                        'dateadded'       => date('Y-m-d H:i:s')
                    ));
                }

                $success = true;
                // set_alert('success', _l('updated_successfully', _l('call_feedback_popup')));

                echo json_encode([
                    'success' => $success,
                    'message' => _l('updated_successfully', _l('call_feedback_popup')),
                ]);
            }
            else
            {
                // set_alert('warning', _l('update_failed', _l('call_feedback_popup')));
                echo json_encode([
                    'success' => $success,
                    'message' => _l('update_failed', _l('call_feedback_popup')),
                ]);
            }
        }
        else{
            echo json_encode([
                'success' => $success,
                'message' => _l('update_failed', _l('call_feedback_popup')),
            ]);
        }
    }

    public function check_call_followup()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('Call Follow up.');
        }

        // need to get the time for follow up call.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id',454);
        $timeline_data = $this->db->get(db_prefix().'options')->row();

        $timeline = $timeline_data->value;

        $startDate = date('Y-m-d H:i:s');
        $endDate = date('Y-m-d H:i:s', strtotime(' +'.$timeline.' minutes '));

        // need to join the two table for follow back call and reminder.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->select(db_prefix().'todos.*,'.db_prefix().'call_feedback.*,'.db_prefix().'leads.id,'.db_prefix().'leads.name,'.db_prefix().'leads.description as lead_description');
        $this->db->from(db_prefix().'todos');
        $this->db->join(db_prefix().'call_feedback',db_prefix().'todos.lead_id = '.db_prefix().'call_feedback.lead_id');
        $this->db->join(db_prefix().'leads',db_prefix().'todos.lead_id = '.db_prefix().'leads.id');
        // $this->db->where(db_prefix().'call_feedback.feedback_status !=',4);
        $this->db->where('('.db_prefix().'todos.dateadded >="'.$startDate.'" AND '.db_prefix().'todos.dateadded <= "'.$endDate.'" OR '.db_prefix().'todos.dateadded <= "'.$startDate.'" )');
        // $this->db->where(db_prefix().'todos.dateadded >=',$startDate);
        // $this->db->where(db_prefix().'todos.dateadded <=',$endDate);
        // $this->db->or_where(db_prefix().'todos.dateadded <=',$startDate);
        $this->db->where(db_prefix().'todos.staffid',get_staff_user_id());
        $this->db->where(db_prefix().'todos.finished',0);
        $this->db->where(db_prefix().'todos.is_shown',0);
        $this->db->where(db_prefix().'todos.lead_id >',0);
        $data = $this->db->get();

        // Old Code -> need to find the todo for the follow ups for leads.
        // $this->db->reset_query(); $this->db->cache_off();
        // $this->db->where('dateadded >=',$startDate);
        // $this->db->where('dateadded <=',$endDate);
        // $this->db->or_where('dateadded <=',$startDate);
        // $this->db->where('staffid',get_staff_user_id());
        // $this->db->where('finished',0);
        // $this->db->where('is_shown',0);
        // $this->db->where('lead_id >',0);
        // $data = $this->db->get(db_prefix().'todos');

        if($data->num_rows() > 0)
        {
            $row_data = $data->row();

            echo json_encode([
                'success' => true,
                'todoid'  => $row_data->todoid,
                'description' => $row_data->description,
                'lead_id'     => $row_data->lead_id,
                'lead_name'   => $row_data->name,
                'lead_desc'   => $row_data->lead_description,
            ]);

        }
        else
        {
            echo json_encode([
                'success' => false
            ]);
        }

    }

    public function check_meeting_followup()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('Call Meeting up.');
        }

        // need to get the time for follow up call.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id',451);
        $timeline_data = $this->db->get(db_prefix().'options')->row();

        $timeline = $timeline_data->value;

        $startDate = date('Y-m-d H:i:s');
        $timeline = date('Y-m-d H:i:s', strtotime(' +'.$timeline.' minutes '));

        // need to join the two table for follow back call and reminder.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->select(db_prefix().'todos.*,'.db_prefix().'call_feedback.*,'.db_prefix().'leads.id,'.db_prefix().'leads.name,'.db_prefix().'leads.description as lead_description');
        $this->db->from(db_prefix().'todos');
        $this->db->join(db_prefix().'call_feedback',db_prefix().'todos.lead_id = '.db_prefix().'call_feedback.lead_id');
        $this->db->join(db_prefix().'leads',db_prefix().'todos.lead_id = '.db_prefix().'leads.id');
        $this->db->where(db_prefix().'call_feedback.feedback_status =',4);
        $this->db->where('('.db_prefix().'todos.dateadded >="'.$startDate.'" AND '.db_prefix().'todos.dateadded <= "'.$endDate.'" OR '.db_prefix().'todos.dateadded <= "'.$startDate.'" )');
        // $this->db->where(db_prefix().'todos.dateadded >=',$timeline);
        // $this->db->where(db_prefix().'todos.dateadded <=',$endDate);
        $this->db->where(db_prefix().'todos.staffid',get_staff_user_id());
        $this->db->where(db_prefix().'todos.finished',0);
        $this->db->where(db_prefix().'todos.is_shown',0);
        $this->db->where(db_prefix().'todos.lead_id >',0);
        $data = $this->db->get();
        
        if($data->num_rows() > 0)
        {
            $row_data = $data->row();

            echo json_encode([
                'success' => true,
                'todoid'  => $row_data->todoid,
                'description' => $row_data->description,
                'lead_id'     => $row_data->lead_id,
                'lead_name'   => $row_data->name,
                'lead_desc'   => $row_data->lead_description,
            ]);

        }
        else
        {
            echo json_encode([
                'success' => false
            ]);
        }
        

    }

    public function mark_todo_finshed()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('Todo Access.');
        }
        $success = false;

        $id = $this->input->get('id')?intval($this->input->get('id')):0;

        if($id > 0)
        {
            // need to update the todo as finished.
            $this->db->reset_query(); $this->db->cache_off();
            $this->db->where('todoid',$id);
            $this->db->update(db_prefix().'todos',array(
                'datefinished' => date('Y-m-d H:i:s'),
                'finished'     => 1
            ));

            $success = true;

            echo json_encode([
                'success' => $success
            ]);
        }
        else
        {
            echo json_encode([
                'success' => $success
            ]);
        }
    }
    
    public function get_sdk_auth_sign()
    {
        if(!is_admin() && !is_staff_member())
        {
            access_denied('SDK Auth Sign Access.');
        }
        
        $ext_num = get_staff_extension_number();
        
        //get the access toekn
        $this->get_sdk_access_token();
        
        // echo $this->session->userdata('sdk_access_token');die;
        
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where(array('extension'=>$ext_num,'userid'=>get_staff_user_id()));
        $auth_data = $this->db->get(db_prefix().'access_auth_keys');
        
        if($auth_data->num_rows() > 0)
        {
            $auth_data = $auth_data->row();
            
            echo json_encode(array(
                'errcode'   => 0,
                'success'   => true,
                'auth_sign' => $auth_data->auth_key,
                'ext_num'   => get_staff_extension_number()
            ));
        }
        else
        {
            error_reporting(null);
            $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
            
            $auth_api_url = 'https://agre.ras.yeastar.com/openapi/v1.0/sign/create?access_token='.$this->session->userdata('sdk_access_token');
            $auth_data = '{
                "username": "'.get_staff_extension_number().'",
                "sign_type": "sdk",
                "expire_time": 0
            }';
            
            $curl = curl_init($auth_api_url);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
            curl_setopt($curl, CURLOPT_HEADER, false);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $auth_data);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
            
            $api_response = curl_exec($curl);
            curl_close($curl);
            $api_response = json_decode($api_response,true);
            
            if($api_response->errcode == 0){
                
                $auth_key = $api_response['data']['sign'];
                
                // add the auth key into the DB.
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->insert(db_prefix().'access_auth_keys',array(
                    'userid'      => get_staff_user_id(),
                    'extension'   => get_staff_extension_number(),
                    'auth_key'    => $auth_key,
                    'exipry_time' => 0,
                    'dateadded'   => date('Y-m-d H:i:s')
                ));
                
                echo json_encode(array(
                    'errcode'   => 0,
                    'success'   => true,
                    'auth_sign' => $auth_key,
                    'ext_num'   => get_staff_extension_number()
                ));
            }
        }
    }

}
