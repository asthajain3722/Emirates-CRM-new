<?php 
defined('BASEPATH') or exit('No direct script access allowed');

class Call_masking_cron extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        echo 1;   
    }
    // public function send_call_masking_report()
    // {
    //     $type = 'extcallstatistics';
    //     $strStart = date('m/d/Y 00:00:00');
    //     $strEnd   = date('m/d/Y 23:59:59');
        
    //     $ext_parms = '&type='.$type;
    //     $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
        
    //     $this->getAccessToken();

    //     $tbl_data = [];
        
    //     // get staff details.
    //     $this->db->reset_query(); $this->db->cache_off();
    //     $this->db->where('active',1);
    //     $staffs = $this->db->get(db_prefix().'staff')->result_array();

    //     foreach($staffs as $staff)
    //     {
    //         if($staff['extension'] > 0)
    //         {
    //             $nestedData = [];

    //             $nestedData['username'] = $staff['firstname'].' '.$staff['lastname'];

    //             // need to find the total calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $this->db->where('assigned',$staff['staffid']);
    //             $t_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['t_calls'] = $t_calls;

    //             // need to find the interested calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',3);
    //             $i_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['i_calls'] = $i_calls;

    //             // need to find the not interested calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',17);
    //             $ni_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['ni_calls'] = $ni_calls;

    //             // need to find the meeting calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',4);
    //             $m_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['m_calls'] = $m_calls;

    //             // need to find the reminder calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',13);
    //             $r_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['r_calls'] = $r_calls;


    //             // need to find the no answer calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',16);
    //             $no_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['no_calls'] = $no_calls;

    //             // need to find the wrong calls.
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('last_calldate >=',$strStart);
    //             $this->db->where('last_calldate <=',$strEnd);
    //             $this->db->where('assigned',$staff['staffid']);
    //             $this->db->where('last_callstatus',0);
    //             $w_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
    //             $nestedData['w_calls'] = $w_calls;

    //             $tbl_data[] = $nestedData;
    //         }
    //     }

    //     // need to check email
        
    //     // $subject = 'Invesq CRM Call Masking Report- '.date('d F, Y');
    //     // $data_admin['subject']=$subject;
    //     // $data_admin['tbl_data']=$tbl_data;
    //     // $mesg = $this->load->view('admin/callogs/call_masking_report_email',$data_admin,true);
    //     // $config = array(
    //     //     'protocol' => 'smtp', // 'mail', 'sendmail', or 'smtp'
    //     //     'smtp_host' => 'smtp.hostinger.com', 
    //     //     'smtp_port' => 465,
    //     //     'smtp_user' => 'no-reply@crm.invesq.com',
    //     //     'smtp_pass' => '@N12cm%pass',
    //     //     'smtp_crypto' => 'ssl', //can be 'ssl' or 'tls' for example
    //     //     'mailtype' => 'html', //plaintext 'text' mails or 'html'
    //     //     'smtp_timeout' => '4', //in seconds
    //     //     'charset' => 'utf-8',
    //     //     'wordwrap' => TRUE
    //     // );
    //     // $this->load->library('email', $config);
    //     // $this->email->set_newline("\r\n");
    //     // $this->email->to('dimitri.parhofer@invesq.com');
    //     // $this->email->cc('rohail@invesq.com');
    //     // $this->email->from('no-reply@crm.invesq.com','Invesq CRM');
    //     // $this->email->subject($subject);
    //     // $this->email->message($mesg);
    //     // $result = $this->email->send();
    //     // $this->email->clear();
    // }
    
    // public function send_call_masking_report()
    // {
    //     $type = 'extcallstatistics';
    //     $strStart = date('m/d/Y 00:00:00');
    //     $strEnd   = date('m/d/Y 23:59:59');
        
    //     $data['start_date'] = $strStart;
    //     $data['end_date'] = $strEnd;
        
    //     $ext_parms = '&type='.$type;
    //     $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
        
    //     $this->getAccessToken();
    //     $menuoption_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token='.$this->session->userdata('access_token').'&menu=ext_group';
    //     $curl = curl_init($menuoption_url);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    //     $curl_response = curl_exec($curl);
    //     curl_close($curl);
    //     $curl_jason = json_decode($curl_response, true);
    //     $ext_id = $curl_jason['data'][0]['value'];
    //     $ext_parms .= '&ext_id_list='.$ext_id;
        
    //     //hit call reports api
    //     $call_report_list = 'https://invesq.ras.yeastar.com/openapi/v1.0/call_report/list?access_token='.$this->session->userdata('access_token').$ext_parms;
    //     $call_report_list = str_replace(" ", '%20', $call_report_list);
    //     $curl = curl_init($call_report_list);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    //     //execute the session
    //     $curl_response = curl_exec($curl);
    //     curl_close($curl);
    //     $curl_jason = json_decode($curl_response, true);

    //     $data['call_report_data'] = $curl_jason['ext_call_statistics_list'];
        
    //     $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        
    //     $staff_name = array();
    //     foreach($data['staff'] as $staff)
    //     {
    //         $staff_name[$staff['extension']] = $staff['firstname'].' '.$staff['lastname'];
    //     }
    //     $data['staff_name'] = $staff_name;
        
    //     $staff_id = array();
    //     foreach($data['staff'] as $staff)
    //     { 
    //         $staff_id[$staff['extension']] = $staff['staffid'];
    //     }
    //     $data['staff_id'] = $staff_id;
        
    //     // need to find the team call report as well as.
    //     $this->db->reset_query(); $this->db->cache_off();
    //     $teams = $this->db->get(db_prefix().'teams');
        
    //     $team_result = [];
        
    //     foreach($teams->result() as $team)
    //     {
    //         $ext_parms = '&type='.$type;
    //         $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
    //         $menuoption_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token='.$this->session->userdata('access_token').'&menu=extension';
    //         $curl = curl_init($menuoption_url);
    //         curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //         curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    //         curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
    //         $curl_response = curl_exec($curl);
    //         curl_close($curl);
    //         $curl_jason = json_decode($curl_response, true);
            
    //         $team_arr = explode(',',$team->team_members.','.$team->team_manager);
    //         $team_ext = array();
    //         foreach($team_arr as $t)
    //         {
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('staffid',$t);
    //             $staff_extension = $this->db->get(db_prefix().'staff ')->row()->extension;
    //             $team_ext[] = $staff_extension;
    //         }
            
    //         $ext_id = array();
            
    //         // print_r($curl_jason['data']);print_r($team_ext);die;
    //         foreach($curl_jason['data'] as $d)
    //         {
    //             if(in_array($d['text'], $team_ext))
    //             {
    //               $ext_id[] = $d['value'];
    //             }
    //         }
    //         $ext_parms .= '&ext_id_list='.implode(',',$ext_id);
            
    //         $call_report_list = 'https://invesq.ras.yeastar.com/openapi/v1.0/call_report/list?access_token='.$this->session->userdata('access_token').$ext_parms;
    //         $call_report_list = str_replace(" ", '%20', $call_report_list);
    //         $curl = curl_init($call_report_list);
    //         curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //         curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    //         curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
    //         //execute the session
    //         $curl_response = curl_exec($curl);
    //         curl_close($curl);
    //         $curl_jason = json_decode($curl_response, true);
            
    //         $total_team_calls      = 0;
    //         $total_team_calls_data = $curl_jason['ext_call_statistics_list'];
            
    //         foreach($total_team_calls_data as $calls)
    //         {
    //             $total_team_calls += $calls['total_call_count'];
    //         }
            
    //         $temp_array = array();
            
    //         $temp_array['team_name']  = $team->team_name;
    //         $temp_array['team_calls'] = $total_team_calls;
            
    //         $this->db->reset_query(); $this->db->cache_off();
    //         $this->db->where(array('lastcontact >=' => date('Y-m-d 00:00:00'), 'lastcontact <= ' => date('Y-m-d 23:59:59'),'status'=>3));
    //         $this->db->where_in('assigned',$team_arr);
    //         $co_count = $this->db->get(db_prefix().'leads')->num_rows();
    //         $temp_array['co_count'] = $co_count;
            
    //         $this->db->reset_query(); $this->db->cache_off();
    //         $this->db->where(array('lastcontact >=' => date('Y-m-d 00:00:00'), 'lastcontact <= ' => date('Y-m-d 23:59:59'),'status'=>4));
    //         $this->db->where_in('assigned',$team_arr);
    //         $me_count = $this->db->get(db_prefix().'leads')->num_rows();
    //         $temp_array['me_count'] = $me_count;
            
    //         $team_result[] = $temp_array;
            
    //     }
    //     $keys = array_column($team_result, 'team_calls');
    //     array_multisort($keys, SORT_DESC, $team_result);
        
    //     $data['team_result'] = $team_result;
    //     // need to check email
        
    //     $subject = 'Invesq CRM Call Masking Report- '.date('d F, Y');
    //     $data['subject']=$subject;
    //     $mesg = $this->load->view('admin/callogs/call_masking_report_email',$data,true);
    //     $config = array(
    //         'protocol' => 'smtp', // 'mail', 'sendmail', or 'smtp'
    //         'smtp_host' => 'smtp.hostinger.com', 
    //         'smtp_port' => 465,
    //         'smtp_user' => 'noreply@crm.invesq.com',
    //         'smtp_pass' => '@N12cm%pass',
    //         'smtp_crypto' => 'ssl', //can be 'ssl' or 'tls' for example
    //         'mailtype' => 'html', //plaintext 'text' mails or 'html'
    //         'smtp_timeout' => '4', //in seconds
    //         'charset' => 'utf-8',
    //         'wordwrap' => TRUE
    //     );
    //     $this->load->library('email', $config);
    //     $this->email->set_newline("\r\n");
    //     // $this->email->to('developer@californiamediauae.com');
    //     $this->email->to('dimitri.parhofer@invesq.com');
    //     $this->email->cc('rohail@invesq.com');
    //     $this->email->from('noreply@crm.invesq.com','Invesq CRM');
    //     $this->email->subject($subject);
    //     $this->email->message($mesg);
    //     $result = $this->email->send();
        
    //     echo $result;
    //     $this->email->clear();
    // }
    
    // //new methods with SQL DB for access token of yeastar Calling api
    // public function getAccessToken()
    // {
    //     error_reporting(null);

    //     // hit the sql query first.
    //     $this->db->reset_query(); $this->db->cache_off();
    //     $this->db->where('id',1);
    //     $token_data = $this->db->get(db_prefix().'api_accesstoken')->row();
    //     $currentTime = date('Y-m-d H:i:s');

    //     if( date($currentTime) > date('Y-m-d H:i:s',strtotime($token_data->access_expiry)) )
    //     {
    //         if(date($currentTime) > date('Y-m-d H:i:s',strtotime($token_data->refresh_token)))
    //         {
    //             //get token
    //             $token_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/get_token';
    //             $login_data = '{
    //                 "username": "swsB5sVa9Mx9CTsJMz7jdIRJWKTRqu1C",
    //                 "password": "dTQS5ppqcNVxSaDnlhF2YEL3mEjVmTwR"
    //             }';
                
    //             $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
    //             $curl = curl_init($token_url);
    //             curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    //             curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    //             curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
    //             curl_setopt($curl, CURLOPT_HEADER, false);
    //             curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //             curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
    //             curl_setopt($curl, CURLOPT_POST, true);
    //             curl_setopt($curl, CURLOPT_POSTFIELDS, $login_data);
    //             curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                
    //             $json_response = curl_exec($curl);
    //             curl_close($curl);
    //             $json_response = json_decode($json_response);

    //             //update the token in db
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('id',1);
    //             $this->db->update(db_prefix().'api_accesstoken',array( 'access_token'=>$json_response->access_token,'access_expiry'=> date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token'=>$json_response->refresh_token, 'refresh_expiry'=> date('Y-m-d H:i:s', strtotime(' +24 hours '))));

    //             $this->session->set_userdata('access_token',$json_response->access_token);
    //             $this->session->set_userdata('refresh_token',$json_response->refresh_token);
    //         }
    //         else
    //         {
    //             // refresh token
    //             $user_agent = 'Mozilla/5.0 (Windows NT 10.0; WOW64)';
    //             $token_url = 'https://invesq.ras.yeastar.com/openapi/v1.0/refresh_token';
    //             $token_data = '{
    //                 "refresh_token": "'.$this->session->userdata('refresh_token').'"
    //             }';
                
    //             $curl = curl_init($token_url);
    //             curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    //             curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    //             curl_setopt($curl, CURLOPT_USERAGENT, $user_agent);
    //             curl_setopt($curl, CURLOPT_HEADER, false);
    //             curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //             curl_setopt($curl, CURLOPT_HTTPHEADER,array("Content-type: application/json"));
    //             curl_setopt($curl, CURLOPT_POST, true);
    //             curl_setopt($curl, CURLOPT_POSTFIELDS, $token_data);
    //             curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                
    //             $json_response = curl_exec($curl);
    //             curl_close($curl);
    //             $json_response = json_decode($json_response);

    //             //update the token in db
    //             $this->db->reset_query(); $this->db->cache_off();
    //             $this->db->where('id',1);
    //             $this->db->update(db_prefix().'api_accesstoken',array( 'access_token'=>$json_response->access_token,'access_expiry'=> date('Y-m-d H:i:s', strtotime(' +25 minutes ')), 'refresh_token'=>$json_response->refresh_token, 'refresh_expiry'=> date('Y-m-d H:i:s', strtotime(' +24 hours '))));

    //             $this->session->set_userdata('access_token',$json_response->access_token);
    //             $this->session->set_userdata('refresh_token',$json_response->refresh_token);
    //         }
    //     }
    //     else
    //     {
    //         $this->session->set_userdata('access_token',$token_data->access_token);
    //         $this->session->set_userdata('refresh_token',$token_data->refresh_token);
    //     }

    //     // $this->refreshAccessToken();

    //     return true;
    // }
}

?>