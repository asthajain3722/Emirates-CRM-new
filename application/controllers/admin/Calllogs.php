<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Calllogs extends AdminController
{
    public function __construct()
    {
        parent::__construct();
    }

    /* List all call logs */
    public function index()
    {

        if(!is_admin())
        {
            access_denied('Call Logs.');
        }
        $extension = $this->input->get('ext')?$this->input->get('ext'):0;
        $sdate = $this->input->get('sdate')?$this->input->get('sdate'):date('Y-m-d');
        $edate = $this->input->get('edate')?$this->input->get('edate'):date('Y-m-d');
        $status = $this->input->get('status')?$this->input->get('status'):'';

        
        $this->getAccessToken();

        error_reporting(null);

        if($extension == 0 && $sdate == "" && $edate == "" && $status == "" ){
            //get call logs
            $calllogs_url = 'https://agre.ras.yeastar.com/openapi/v1.0/cdr/list?access_token='.$this->session->userdata('access_token').'&sort_by=id&order_by=desc';
        }
        else
        {
            // extra perms string
            $ext_parms = '';
            if( $extension > 0 )
            {
                $ext_parms .='&call_from='.$extension;
            }
            if( $sdate != "" && $edate != "" )
            {
                $strStart = date('m/d/Y H:i:s',strtotime($sdate.' 00:00:00'));
                $strEnd   = date('m/d/Y H:i:s',strtotime($edate.' 23:59:59'));

                $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
            }
            if( $status != "" ){
                $ext_parms .='&status='.$status;
            }
            if( $ext_parms != "" ){
                //get call logs search
                $calllogs_url = 'https://agre.ras.yeastar.com/openapi/v1.0/cdr/search?access_token='.$this->session->userdata('access_token').$ext_parms;   
            }
            else{
                //get call logs
                $calllogs_url = 'https://agre.ras.yeastar.com/openapi/v1.0/cdr/list?access_token='.$this->session->userdata('access_token').'&sort_by=id&order_by=desc';
            }
        }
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
        // echo '<pre>'
        // print_r($curl_response);die;

        $data['call_logs_data'] = $curl_jason['data'];
        $data['total_calls'] = $curl_jason['total_number'];
        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        
        $staff_name = array();
        foreach($data['staff'] as $staff)
        {
            $staff_name[$staff['extension']] = $staff['firstname'].' '.$staff['lastname'];
        }
        $data['staff_name'] = $staff_name;

        $data['title'] = _l('call_logs_report');

        $this->load->view('admin/callogs/manage', $data);
    }

    /* List all call logs for staff */
    public function staff_call_logs_reports()
    {
        $extension = get_staff_extension_number(); 
        $sdate     = $this->input->get('sdate')?$this->input->get('sdate'):date('Y-m-d');
        $edate     = $this->input->get('edate')?$this->input->get('edate'):date('Y-m-d');
        
        $this->getAccessToken();

        error_reporting(null);

        if($extension > 0){
            $ext_parms = '';
            
            $ext_parms .='&call_from='.$extension;
            
            if( $sdate != "" && $edate != "" )
            {
                $strStart = date('m/d/Y H:i:s',strtotime($sdate.' 00:00:00'));
                $strEnd   = date('m/d/Y H:i:s',strtotime($edate.' 23:59:59'));

                $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
            }
            //get call logs search
            $calllogs_url = 'https://agre.ras.yeastar.com/openapi/v1.0/cdr/search?access_token='.$this->session->userdata('access_token').$ext_parms;
        }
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
        // echo '<pre>'
        // print_r($curl_response);die;

        $data['call_logs_data'] = $curl_jason['data'];
        $data['total_calls'] = $curl_jason['total_number'];
        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        
        $staff_name = array();
        foreach($data['staff'] as $staff)
        {
            $staff_name[$staff['extension']] = $staff['firstname'].' '.$staff['lastname'];
        }
        $data['staff_name'] = $staff_name;

        $data['title'] = _l('call_logs_report');

        $this->load->view('admin/callogs/staff_call_manage', $data);
    }
    
    /* Load call recording file or download the file */
    public function load_callrecording()
    {
        $success = false;
        if ($this->input->post('id') > 0 ) {

            $this->getAccessToken();

            error_reporting(null);
            
            //get call recording URL
            $curl_url = 'https://agre.ras.yeastar.com/openapi/v1.0/recording/download?access_token='.$this->session->userdata('access_token').'&id='.$this->input->post('id');

            $curl = curl_init($curl_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            //execute the session
            $curl_response = curl_exec($curl);
            //finish off the session
            curl_close($curl);

            $curl_json = json_decode($curl_response, true);

            if($curl_json['errcode'] == 0){
                echo json_encode([
                    'success' => true,
                    'download_resource_url'=>$curl_json['download_resource_url'],
                    'access_token'=>$this->session->userdata('access_token')
                ]);
            }
            else
            {
                echo json_encode([
                    'success' => $success,
                ]);
            } 
        }
        else
        {
            echo json_encode([
                'success' => $success,
            ]);
        }        
    }
    
    /* List all Call Reports */
    public function call_reports()
    {
        $type = 'extcallstatistics';
        $sdate = $this->input->get('sdate')?$this->input->get('sdate'):'';
        $edate = $this->input->get('edate')?$this->input->get('edate'):'';
        $status = $this->input->get('ctype')?$this->input->get('ctype'):'';
        $extension = $this->input->get('ext')?$this->input->get('ext'):0;
        $team = $this->input->get('team')?$this->input->get('team'):'';
        
        $ext_parms = '&type='.$type;
        
        if( $sdate !="" && $edate != "" )
        {
            $strStart = date('m/d/Y H:i:s',strtotime($sdate.' 00:00:00'));
            $strEnd   = date('m/d/Y H:i:s',strtotime($edate.' 23:59:59'));
            $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
            
            
        }
        else
        {
            $strStart = date('m/d/Y 00:00:00');
            $strEnd   = date('m/d/Y 23:59:59');
            $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
        }
        
        $this->getAccessToken();
        error_reporting(null);
        
        // hit API to get Menu Option
        $ext_id = 1;
        if($extension == 0 && $team == "")
        {
            $menuoption_url = 'https://agre.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token='.$this->session->userdata('access_token').'&menu=ext_group';
            $curl = curl_init($menuoption_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
            $curl_response = curl_exec($curl);
            curl_close($curl);
            $curl_jason = json_decode($curl_response, true);
            // print_r($curl_jason);die;
            $ext_id = $curl_jason['data'][0]['value'];
            $ext_parms .= '&ext_id_list='.$ext_id;
            
        }
        elseif($team != "")
        {
            $menuoption_url = 'https://agre.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token='.$this->session->userdata('access_token').'&menu=extension';
            $curl = curl_init($menuoption_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
            $curl_response = curl_exec($curl);
            curl_close($curl);
            $curl_jason = json_decode($curl_response, true);
            
            $team_arr = explode(',',$team);
            $team_ext = [];
            foreach($team_arr as $t)
            {
                $team_ext[] = get_staff_extension_number_by_id($t);
            }
            
            $ext_id = [];
            
            // print_r($curl_jason['data']);print_r($team_ext);die;
            foreach($curl_jason['data'] as $d)
            {
                if(in_array($d['text'], $team_ext))
                {
                  $ext_id[] = $d['value'];
                }
            }
            $ext_parms .= '&ext_id_list='.implode(',',$ext_id);
        }
        else
        {
            $menuoption_url = 'https://agre.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token='.$this->session->userdata('access_token').'&menu=extension';
            $curl = curl_init($menuoption_url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
            $curl_response = curl_exec($curl);
            curl_close($curl);
            $curl_jason = json_decode($curl_response, true);
            
            foreach($curl_jason['data'] as $data)
            {
                if($data['text'] == $extension)
                {
                  $ext_id = $data['value'];
                }
            }
            $ext_parms .= '&ext_id_list='.$ext_id;
        }
        
        // echo $ext_parms;die;
        
        if($status != "")
        {
            $ext_parms .= '&communication_type='.$status;
        }
        
        //hit call reports api
        $call_report_list = 'https://agre.ras.yeastar.com/openapi/v1.0/call_report/list?access_token='.$this->session->userdata('access_token').$ext_parms;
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
        
        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        
        $staff_name = array();
        foreach($data['staff'] as $staff)
        {
            $staff_name[$staff['extension']] = $staff['firstname'].' '.$staff['lastname'];
        }
        $data['staff_name'] = $staff_name;
        
        $staff_id = array();
        foreach($data['staff'] as $staff)
        { 
            $staff_id[$staff['extension']] = $staff['staffid'];
        }
        $data['staff_id'] = $staff_id;
        
        // get the all teams
        $this->db->reset_query(); $this->db->cache_off();
        $data['teams'] =  $this->db->get(db_prefix().'teams')->result_array();
        $data['title'] = _l('als_call_reports_submenu');

        $this->load->view('admin/callogs/call_reports', $data);
    }

    // old method for call masking report without camapaign
    // public function contacts_call_reports()
    // {
    //     if(!is_admin())
    //     {
    //         access_denied('Contact Call Report.');
    //     }
        
    //     $dt_tbl = [];
        
    //     $sdate = $this->input->get('sdate')?$this->input->get('sdate'):'';
    //     $edate = $this->input->get('edate')?$this->input->get('edate'):'';
    //     $extension = $this->input->get('extension')?$this->input->get('extension'):0;
        
    //     if( $sdate !="" && $edate != "" )
    //     {
    //         $strStart = date('Y-m-d H:i:s',strtotime($sdate.' 00:00:00'));
    //         $strEnd   = date('Y-m-d H:i:s',strtotime($edate.' 23:59:59'));
    //     }
    //     else
    //     {
    //         $strStart = date('Y-m-d 00:00:00');
    //         $strEnd   = date('Y-m-d 23:59:59');
    //     }
    //     $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        
    //     if($extension > 0)
    //     {
    //          $staffs = $this->staff_model->get('', ['staffid'=>$extension,'active' => 1]);
    //     }
    //     else
    //     {
    //         $staffs = $this->staff_model->get('', ['active' => 1]);
    //     }
    //     foreach($staffs as $staff)
    //     {
    //         if($staff['extension'] > 0)
    //         {
    //             $nestedData = array();
    //             $nestedData['staff_name'] = $staff['firstname'].' '.$staff['lastname'];
                
    //             //find the total calls
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $t_calls = $this->db->get(db_prefix().'leads')->num_rows();
    //             $nestedData['total_calls'] = $t_calls;
                
    //             //find the intrested calls
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',3);
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $i_calls = $this->db->get(db_prefix().'leads')->num_rows();
    //             $nestedData['i_calls'] = $i_calls;
                
    //             //find the not intrested calls
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',17);
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $ni_calls = $this->db->get(db_prefix().'leads')->num_rows();
    //             $nestedData['ni_calls'] = $ni_calls;
                
    //             //find the meeting calls
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',4);
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $m_calls = $this->db->get(db_prefix().'leads')->num_rows();
    //             $nestedData['m_calls'] = $m_calls;
                
    //             //find the reminder calls
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',13);
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $r_calls = $this->db->get(db_prefix().'leads')->num_rows();
    //             $nestedData['r_calls'] = $r_calls;
                
    //             //find the no ans calls
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',16);
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $no_calls = $this->db->get(db_prefix().'leads')->num_rows();
    //             $nestedData['no_calls'] = $no_calls;
                
    //             //find the wrong num calls
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',0);
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $w_calls = $this->db->get(db_prefix().'leads')->num_rows();
    //             $nestedData['w_calls'] = $w_calls;
                
    //             $dt_tbl[] = $nestedData;
    //         }
    //     }
        
    //     $data['title'] = _l('call_logs_report');
    //     $data['report_data'] = $dt_tbl;

    //     $this->load->view('admin/callogs/contact_call_report', $data);
    // }


    // new method for call masking report with campaign
    public function contacts_call_reports()
    {
        if(!is_admin())
        {
            access_denied('Contact Call Report.');
        }
        
        $dt_tbl = [];
        
        $campaign_id = $this->input->get('camapaign_id')?intval($this->input->get('camapaign_id')):0; 
        $sdate       = $this->input->get('sdate')?$this->input->get('sdate'):'';
        $edate       = $this->input->get('edate')?$this->input->get('edate'):'';
        $extension   = $this->input->get('extension')?$this->input->get('extension'):0;
        
        if( $sdate !="" && $edate != "" )
        {
            $strStart = date('Y-m-d H:i:s',strtotime($sdate.' 00:00:00'));
            $strEnd   = date('Y-m-d H:i:s',strtotime($edate.' 23:59:59'));
        }
        else
        {
            $sdate = date('Y-m-d 00:00:00');
            $edate = date('Y-m-d 23:59:59');

            $strStart = date('Y-m-d 00:00:00');
            $strEnd   = date('Y-m-d 23:59:59');
        }
        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        
        // need to get campaign list.
        $this->db->reset_query(); $this->db->cache_off();
        $campaign_list = $this->db->get(db_prefix().'campaigns')->result();
        $data['campaign_list'] = $campaign_list;

        if($extension > 0)
        {
             $staffs = $this->staff_model->get('', ['staffid'=>$extension,'active' => 1]);
        }
        else
        {
            $staffs = $this->staff_model->get('', ['active' => 1]);
        }
        foreach($staffs as $staff)
        {
            if($staff['extension'] > 0)
            {
                $nestedData = [];

                $nestedData['username'] = $staff['firstname'].' '.$staff['lastname'];

                // need to find the total calls.
                $this->db->reset_query(); $this->db->cache_off();
                if($sdate != "" && $edate != "")
                {
                    $this->db->where('last_calldate >=',$strStart);
                    $this->db->where('last_calldate <=',$strEnd);
                }
                $this->db->where('assigned',$staff['staffid']);
                if($campaign_id > 0){
                    $this->db->where('campaign_id',$campaign_id);
                }
                $t_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
                $nestedData['t_calls'] = $t_calls;

                // need to find the interested calls.
                $this->db->reset_query(); $this->db->cache_off();
                if($sdate != "" && $edate != "")
                {
                    $this->db->where('last_calldate >=',$strStart);
                    $this->db->where('last_calldate <=',$strEnd);
                }
                $this->db->where('assigned',$staff['staffid']);
                if($campaign_id > 0){
                    $this->db->where('campaign_id',$campaign_id);
                }
                $this->db->where('last_callstatus',3);
                $i_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
                $nestedData['i_calls'] = $i_calls;

                // need to find the not interested calls.
                $this->db->reset_query(); $this->db->cache_off();
                if($sdate != "" && $edate != "")
                {
                    $this->db->where('last_calldate >=',$strStart);
                    $this->db->where('last_calldate <=',$strEnd);
                }
                $this->db->where('assigned',$staff['staffid']);
                if($campaign_id > 0){
                    $this->db->where('campaign_id',$campaign_id);
                }
                $this->db->where('last_callstatus',17);
                $ni_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
                $nestedData['ni_calls'] = $ni_calls;

                // need to find the meeting calls.
                $this->db->reset_query(); $this->db->cache_off();
                if($sdate != "" && $edate != "")
                {
                    $this->db->where('last_calldate >=',$strStart);
                    $this->db->where('last_calldate <=',$strEnd);
                }
                $this->db->where('assigned',$staff['staffid']);
                if($campaign_id > 0){
                    $this->db->where('campaign_id',$campaign_id);
                }
                $this->db->where('last_callstatus',4);
                $m_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
                $nestedData['m_calls'] = $m_calls;

                // need to find the reminder calls.
                $this->db->reset_query(); $this->db->cache_off();
                if($sdate != "" && $edate != "")
                {
                    $this->db->where('last_calldate >=',$strStart);
                    $this->db->where('last_calldate <=',$strEnd);
                }
                $this->db->where('assigned',$staff['staffid']);
                if($campaign_id > 0){
                    $this->db->where('campaign_id',$campaign_id);
                }
                $this->db->where('last_callstatus',13);
                $r_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
                $nestedData['r_calls'] = $r_calls;


                // need to find the no answer calls.
                $this->db->reset_query(); $this->db->cache_off();
                if($sdate != "" && $edate != "")
                {
                    $this->db->where('last_calldate >=',$strStart);
                    $this->db->where('last_calldate <=',$strEnd);
                }
                $this->db->where('assigned',$staff['staffid']);
                if($campaign_id > 0){
                    $this->db->where('campaign_id',$campaign_id);
                }
                $this->db->where('last_callstatus',16);
                $no_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
                $nestedData['no_calls'] = $no_calls;

                // need to find the wrong calls.
                $this->db->reset_query(); $this->db->cache_off();
                if($sdate != "" && $edate != "")
                {
                    $this->db->where('last_calldate >=',$strStart);
                    $this->db->where('last_calldate <=',$strEnd);
                }
                $this->db->where('assigned',$staff['staffid']);
                if($campaign_id > 0){
                    $this->db->where('campaign_id',$campaign_id);
                }
                $this->db->where('last_callstatus',0);
                $w_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
                $nestedData['w_calls'] = $w_calls;

                $tbl_data[] = $nestedData;
            }
        }
        
        $data['title'] = _l('call_masking_report');
        $data['tbl_data'] = $tbl_data;

        $this->load->view('admin/callogs/contact_call_report', $data);
    }



}
