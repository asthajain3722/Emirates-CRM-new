<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Whatsapp extends AdminController
{
	public function __construct()
    {
        parent::__construct();
    }

    /**
     * Returns the Meta access token issued by the social_media OAuth flow
     * (Settings → Meta API → Connect Facebook). Falls back to the legacy
     * WA_TOKEN constant if defined and non-empty, so existing installs that
     * haven't run the OAuth flow yet keep working.
     */
    private function fb_token()
    {
        $token = get_option('fb_access_token');
        if (!empty($token)) {
            return $token;
        }
        return defined('WA_TOKEN') ? WA_TOKEN : '';
    }

    public function index()
    {
    	if(!is_admin() && !is_staff_member())
    	{
    		access_denied('Whatsapp Channel');
    	}

    	$phone_id = get_staff_phone_id();
    	$url = "https://graph.facebook.com/v19.0/".$phone_id."/whatsapp_business_profile?fields=about,address,description,email,profile_picture_url,websites,vertical";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$headers = array(
		   "Authorization: Bearer ".$this->fb_token(),
		);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
		//for debug only!
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

		$resp = curl_exec($curl);
		curl_close($curl);
		
// 		echo '<pre>';
// 		print_r($resp);die;

		$data['profile_details'] = json_decode($resp, true);

    	$data['title'] = _l('whatsapp');
        $this->load->view('admin/whatsapp/chat_page', $data);
    }

    /* New methods for whatsapp ajax start */
    public function load_all_chat_contacts()
    {
    	$success = false;

    	$waba_id = get_staff_waba_id();
  
    	if($waba_id != "")
    	{
    	    $search_val = $this->input->post('search');
    	    
    		$this->db->reset_query(); $this->db->cache_off();
    		$this->db->where('waba_id',$waba_id);
    		$this->db->like('profile_name', $search_val, 'both');
    		$this->db->order_by('timestamp','DESC');
    		$results = $this->db->get(db_prefix().'whatsapp_chats');
    		
    		if($results->num_rows() > 0)
    		{
    			$results = $results->result_array();

    			echo json_encode([
    				'success' => true,
    				'data'    => array_intersect_key($results, array_unique(array_column($results, 'wa_number'))) 
    			]);
    		}
    		else
    		{
	    		echo json_encode([
	    			'success' => $success
	    		]);
    		}
    	}
    	else
    	{
    		echo json_encode([
    			'success' => $success
    		]);
    	}
    }

    public function load_contact_chats()
    {
    	$success = false;

    	$waba_id     = get_staff_waba_id();
    	$wa_number = $this->input->post('wa_number');

    	if($wa_number != "" && $wa_number > 0)
    	{
    	    //need to update the read status for all incoming messages.
    	    $this->db->reset_query(); $this->db->cache_off();
    	    $this->db->where(array('wa_type' => 'I','wa_number'=>$wa_number));
    	    $this->db->update(db_prefix().'whatsapp_chats',array('is_read'=>1));
    	    
    		// need to find the all conversations based on wa_number.
    		$this->db->reset_query(); $this->db->cache_off();
    		$this->db->where(array('waba_id' => $waba_id,'wa_number' => $wa_number));
    		$this->db->order_by('timestamp','ASC');
    		$all_chats = $this->db->get(db_prefix().'whatsapp_chats');

    		if($all_chats->num_rows() > 0)
    		{
    			$all_chats = $all_chats->result_array();

    			echo json_encode([
    				'success' => true,
    				'data'    => $all_chats
    			]);
    		}
    		else
    		{
    			echo json_encode([
	    			'success' => true,
    				'data'    => array()
	    		]);
    		}
    	}
    	else
    	{
    		echo json_encode([
    			'success' => true,
    				'data'    => array()
    		]);
    	}
    }

    /* New methods for whatsapp ajax end */

    public function send_text_message()
    {
    	if(!is_admin() && !is_staff_member())
    	{
    		access_denied('Send Whatsapp Message.');
    	}

    	$phone_number = $this->input->post('ph_number');
    	$text_message = $this->input->post('text_message');
    	$profile_name = $this->input->post('profile_name');

		// send message API.
    	$url = "https://graph.facebook.com/v19.0/".get_staff_phone_id()."/messages";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$headers = array(
		   "Authorization: Bearer ".$this->fb_token(),
		   "Content-Type: application/json",
		);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

		$data = '{"messaging_product":"whatsapp","recipient_type":"individual","to":"'.$phone_number.'","type":"text","text": {"body":"'.$text_message.'"}}';

		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

		//for debug only!
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

		$resp = curl_exec($curl);
		curl_close($curl);

		$resp = json_decode($resp,true);

		if($resp['messages'][0]['id'] != "")
		{
			$this->db->reset_query(); $this->db->cache_off();
			$this->db->insert(db_prefix().'whatsapp_chats ',array(
				'waba_id' => get_staff_waba_id(),
				'ph_id' => get_staff_phone_id(),
				'wa_type' => 'O',
				'profile_name' => $profile_name,
				'wa_number' => $resp['contacts'][0]['wa_id'],
				'wamid' => $resp['messages'][0]['id'],
				'timestamp' => date('Y-m-d H:i:s'),
				'mess_type' => 'text',
				'text_message' => $text_message,
				'is_send' => 1
			));

			$insert_id = $this->db->insert_id();

			if($insert_id > 0)
			{
				echo json_encode([
					'success' => true
				]);
			}
			else
			{
				echo json_encode([
					'success' => false
				]);
			}
		}
		else
		{
			echo json_encode([
				'success' => false
			]);
		}
    }

    public function send_media_image_message()
    {
    	if(!is_admin() && !is_staff_member())
    	{
    		access_denied('Send Whatsapp Message.');
    	}

    	$url = "https://graph.facebook.com/v18.0/".get_staff_phone_id()."/messages";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$headers = array(
		   "Authorization: Bearer ".$this->fb_token(),
		   "Content-Type: application/json",
		);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

		$data = <<<DATA
		{
		  "messaging_product": "whatsapp",
		  "recipient_type": "individual",
		  "to": "971529578580",
		  "type": "image",
		  "image": {
		    "link" : "https://crm.invesq.com/new-crm/uploads/company/09e588294f5304195ee1f9412c5b2e5f.png"
		  }
		}
		DATA;

		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

		//for debug only!
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

		$resp = curl_exec($curl);
		curl_close($curl);
		var_dump($resp);
    }

    public function send_media_document_message()
    {
    	if(!is_admin() && !is_staff_member())
    	{
    		access_denied('Send Whatsapp Message.');
    	}

    	$url = "https://graph.facebook.com/v18.0/".get_staff_phone_id()."/messages";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$headers = array(
		   "Authorization: Bearer ".$this->fb_token(),
		   "Content-Type: application/json",
		);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

		$data = <<<DATA
		{
		  "messaging_product": "whatsapp",
		  "recipient_type": "individual",
		  "to": "971529578580",
		  "type": "document",
		  "document": {
		    "link" : "https://crm.invesq.com/new-crm/uploads/company/09e588294f5304195ee1f9412c5b2e5f.png"
		  }
		}
		DATA;

		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

		//for debug only!
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

		$resp = curl_exec($curl);
		curl_close($curl);
		var_dump($resp);
    }



}