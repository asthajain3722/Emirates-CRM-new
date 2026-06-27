<?php 
defined('BASEPATH') or exit('No direct script access allowed');

class Call_counters extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $this->load->view('admin/callogs/call_counters',$data); 
    }
    
    public function get_call_data()
    {
        $type = 'extcallstatistics';
        $strStart = date('m/d/Y 00:00:00');
        $strEnd   = date('m/d/Y 23:59:59');
        
        $data['start_date'] = $strStart;
        $data['end_date'] = $strEnd;
        
        $ext_parms = '&type='.$type;
        $ext_parms .='&start_time='.$strStart.'&end_time='.$strEnd;
        
        $this->getAccessToken();
        $menuoption_url = 'https://agre.ras.yeastar.com/openapi/v1.0/system/get_menuoptions?access_token='.$this->session->userdata('access_token').'&menu=ext_group';
        $curl = curl_init($menuoption_url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $curl_response = curl_exec($curl);
        curl_close($curl);
        $curl_jason = json_decode($curl_response, true);
        $ext_id = $curl_jason['data'][0]['value'];
        $ext_parms .= '&ext_id_list='.$ext_id;
        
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
        
        if($curl_jason['errcode'] == 0){
            $call_report_data = $curl_jason['ext_call_statistics_list'];
            
            $data['staff'] = $this->staff_model->get('', ['active' => 1]);
            
            $staff_name = array();
            foreach($data['staff'] as $staff)
            {
                $staff_name[$staff['extension']] = $staff['firstname'].' '.$staff['lastname'];
            }
            
            $users_array = array(); $total_calls_array = array();
            
            $keys = array_column($call_report_data, 'total_call_count');
            array_multisort($keys, SORT_DESC, $call_report_data);
            
            foreach($call_report_data as $call_report)
            {
                if(array_key_exists($call_report['ext_num'],$staff_name))
                {
                    $users_array[]     = $staff_name[$call_report['ext_num']];
                    $total_calls_array[] = $call_report['total_call_count'];
                }
            }
            
            echo json_encode([
                'errcode' => 0,
                'users'   => $users_array,
                'calls'   => $total_calls_array
            ]);
        }
        else
        {
            echo json_encode([
                    'errcode' => 1
                ]);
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
                $token_url = 'https://agre.ras.yeastar.com/openapi/v1.0/refresh_token';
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
}

?>