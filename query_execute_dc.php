<?php 

	class Query_exec extends API_Controller
	{
		public function __construct()
	    {
	        parent::__construct();
	        $this->load->model('leads_model');
	    }

	    public function get_pbx_api_access_token()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('API Access Token.');
	    	}

	    	$api_access_toekn  = hit_pbx_api_access_token($this->input->post('username'),$this->input->post('secret_key'));

	    	if($api_access_toekn['errcode'] == 0)
	    	{
	    		$this->session->set_userdata($api_access_toekn['data']);

	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_refresh_token()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('API Access Token.');
	    	}

	    	$api_refresh_token = hit_pbx_api_refresh_token($this->session->userdata('access_token'));

	    	if($api_refresh_token['errcode'] === 0)
	    	{
	    		$this->session->set_userdata($api_refresh_token['data']);

	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.'
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_revoke_token()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Revoke Access Token.');
	    	}

	    	$revoke_token_api = hit_pbx_api_revoke_token($this->session->userdata('access_token'));

	    	if($revoke_token_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Token Revoked.'
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_query_calls()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Query Calls.');	
	    	}

	    	$call_id = isset($this->input->post('call_id'))?floatval($this->input->post('call_id')):0;

	    	if($call_id > 0)
	    	{
	    		$call_details_api = hit_pbx_api_query_calls($this->session->userdata('access_token'),$call_id);

	    		if($call_details_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data' 	  => $call_details_api['data']
 	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }


	    public function get_pbx_api_make_calls()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Make Calls.');
	    	}

	    	$callee_number = isset($this->input->post('callee'))?$this->input->post('callee'):'';

	    	if($callee_number != "")
	    	{
	    		$make_call_api = hit_pbx_api_make_call($this->session->userdata('access_token'),$this->session->userdata('extension'),$callee_number);

	    		if($make_call_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Call success.'
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_call_logs()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Call Logs');
	    	}

	    	$sort_by 	= $this->input->get('sort_by');
	    	$order_by	= $this->input->get('order_by');

	    	$call_logs_api = hit_pbx_api_call_logs($this->session->userdata('access_token'),$sort_by,$order_by);

	    	if($call_logs_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' 		=> true,
	    			'message' 		=> 'Data Found',
	    			'data'    		=> $call_logs_api['data'],
	    			'total_rows'	=> $call_logs_api['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_call_logs_search()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Calls Logs Search.');
	    	}

	    	$start_time 	= isset($this->input->post('start_time'))?date('m/d/Y H:i:s',strtotime($this->input->post('start_time'))):'';
	    	$end_time 		= isset($this->input->post('end_time'))?date('m/d/Y H:i:s',strtotime($this->input->post('end_time'))):'';
	    	$call_from 		= isset($this->input->post('call_from'))?$this->input->post('call_from'):'';
	    	$call_to 		= isset($this->input->post('call_to'))?$this->input->post('call_to'):'';
	    	$status 		= isset($this->input->post('status'))?$this->input->post('status'):'';

	    	$call_logs_search_api = hit_pbx_api_call_logs_search($this->session->userdata('access_token'),$start_time,$end_time,$call_from,$call_to,$status);

	    	if($call_logs_search_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' 	 => true,
	    			'message' 	 => 'Data Found.',
	    			'data' 	  	 => $call_logs_search_api['data'],
	    			'total_rows' => $call_logs_search_api['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_call_report_list()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Call Report List.');
	    	}

	    	$type 			= isset($this->input->post('type'))?$this->input->post('type'):'';
	    	$start_time 	= isset($this->input->post('start_time'))?date('m/d/Y H:i:s',strtotime($this->input->post('start_time'))):'';
	    	$end_time 		= isset($this->input->post('end_time'))?date('m/d/Y H:i:s',strtotime($this->input->post('end_time'))):'';
	    	$extension_ids  = isset($this->input->post('ext_ids'))?$this->input->post('ext_ids'):'';

	    	$call_report_list_api = hit_pbx_api_call_report_list_api($this->session->userdata('access_token'),$type,$start_time,$end_time,$extension_ids);

	    	if($call_report_list_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' 	 => true,
	    			'message' 	 => 'Data Found.',
	    			'data'    	 => $call_report_list_api['data'],
	    			'total_rows' => $call_report_list_api['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_scheduled_calls_report()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Schedule Calls Report.');
	    	}

	    	$scheduled_calls_report = hit_pbx_api_scheduled_calls_report($this->session->userdata('access_token'));

	    	if($scheduled_calls_report['errcode'] == 0)
	    	{	
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.', 
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400); 
	    	}

	    }

	    public function get_pbx_api_cdr_list()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('CDR List.');
	    	}

	    	$cdr_list_api = hit_pbx_api_cdr_list($this->session->userdata('access_token'));

	    	if($cdr_list_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data' 	  => $cdr_list_api['data'],
	    			'total'   => $cdr_list_api['total_number'] 
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_cdr_download()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('CDR Download.');
	    	}

	    	$cdr_download_api = hit_pbx_api_cdr_download($this->session->userdata('access_token'));

	    	if($cdr_download_api['errcode'] == 0)
	    	{
 				$download_file = hit_download_url($cdr_download_api['data']['download_url']);

 				if($download_file['success'] == true)
 				{
 					$this->response([
 						'success' => true,
 						'message' => 'File Downloaded.'
 					],200);
 				}
 				else
 				{
 					$this->response([
 						'success' => false,
 						'message' => $download_file['error']
 					],400);
 				}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_contact_list()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Contact List.');
	    	}

	    	$contact_list_api = hit_pbx_api_contact_list($this->session->userdata('access_token'));

	    	if($contact_list_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $contact_list_api['data'],
	    			'total'   => $contact_list_api['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_search_contact()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Contact List.');
	    	}

	    	$search_value = $this->input->get('search_value');

	    	if($search_value != "")
	    	{
	    		$contact_list_api = hit_pbx_api_contact_search($this->session->userdata('access_token'),$search_value);

	    		if($contact_list_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $contact_list_api['data'],
	    				'total'   => $contact_list_api['total']
	    			],200); 
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
 	    			],400); 
	    		}
	    	}
	    	else
	    	{
	    		$this->get_pbx_api_contact_list();
	    	}
	    }

	    public function get_pbx_api_contact_info()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Contact Information.');
	    	}

	    	$contact_id = isset($this->input->post('contact_id'))?intval($this->input->post('contact_id')):0;

	    	if($contact_id > 0)
	    	{
	    		$contact_info_api = hit_pbx_api_contact_info($this->session->userdata('access_token'),$contact_id);

	    		if($contact_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data' 	  => $contact_info_api['data'],
	    				'total'   => $contact_info_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_contacts_info()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Contacts Information.');
	    	}

	    	$contacts_ids = isset($this->input->post('contacts_ids'))?$this->input->post('contacts_ids'):'';

	    	if($contacts_ids != "")
	    	{
	    		$contacts_info_api = hit_pbx_api_contacts_info($this->session->userdata('access_token'),$contacts_ids);

	    		if($contacts_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $contacts_info_api['data'],
	    				'total'   => $contacts_info_api['total_number']
 	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_extension_list()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Extension List.');
	    	}

	    	$extension_list_api = hit_pbx_api_extension_list($this->session->userdata('access_token'));

	    	if($extension_list_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $extension_list_api['data'],
	    			'total'   => $extension_list_api['total_number']	
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_search_extension()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Search Extension.');
	    	}

	    	$search_value = $this->input->get('search_value');

	    	if($search_value != "")
	    	{
	    		$extension_search_api  = hit_pbx_api_extension_search($this->session->userdata('access_token'),$search_value);

	    		if($extension_search_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $extension_search_api['data'],
	    				'total'   => $extension_search_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->get_pbx_api_extension_list();
	    	}
	    }

	    public function get_pbx_api_extension_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Extension Information.');
	    	}

	    	$ext_id = isset($this->input->post('ext_id'))?intval($this->input->post('ext_id')):0;

	    	if($ext_id > 0)
	    	{
	    		$ext_info_api = hit_pbx_api_extension_info($this->session->userdata('access_token'),$ext_id);

	    		if($ext_info_api['errcode'] == 0)
	    		{
					$this->response([
						'success' => true,
						'message' => 'Data Found.',
						'data'    => $ext_info_api['data'],
						'total'   => $ext_info_api['total_number']
					],200);	
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_extensions_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Extensions Information.');
	    	}

	    	$ext_ids = isset($this->input->post('ext_ids'))?$this->input->post('ext_ids'):'';

	    	if($ext_ids != "")
	    	{
	    		$ext_info_api = hit_pbx_api_extensions_info($this->session->userdata('access_token'),$ext_ids);

	    		if($ext_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $ext_info_api['data'],
	    				'total'   => $ext_info_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_add_extension()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Add Extension.');
	    	}

	    	$ext_data = $this->input->post();

	    	if(!empty($ext_data))
	    	{
	    		$ext_add_api = hit_pbx_api_ext_add($this->session->userdata('access_token'),$ext_data);

	    		if($ext_add_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Extension added successfully.'
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Extension add failed.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }


	    public function get_pbx_api_inbound_routes()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Inbound Routes.');
	    	}

	    	$inbound_routes_api = hit_pbx_api_inbound_routes($this->session->userdata('access_token'));

	    	if($inbound_routes_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $inbound_routes_api['data'],
	    			'total'   => $inbound_routes_api['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_search_inbound_routes()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Inbound Routes.');
	    	}

	    	$search_value = $this->input->get('search_value');

	    	if(!empty($search_value))
	    	{
	    		$inbound_routes_search_api = hit_pbx_api_search_inbound_routes($this->session->userdata('access_token'),$search_value);

	    		if($inbound_routes_search_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $inbound_routes_search_api['data'],
	    				'total'   => $inbound_routes_search_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->get_pbx_api_inbound_routes();
	    	}
	    }

	    public function get_pbx_api_inbound_route_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Inbound Routes Information.');
	    	}

	    	$route_id 	= isset($this->input->post('route_id'))?intval($this->input->post('route_id')):0;

	    	if($route_id > 0)
	    	{
	    		$route_info_api  = hit_pbx_api_inbound_route_info($this->session->userdata('access_token'),$route_id);

	    		if($route_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $route_info_api['data'],
	    				'total'   => $route_info_api['total_number']
	    			],200); 
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_inbound_routes_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Inbound Routes Information.');
	    	}

	    	$routes_ids = isset($this->input->post('routes_ids'))?$this->input->post('routes_ids'):'';

	    	if($routes_ids != "")
	    	{
	    		$routes_info_api = hit_pbx_api_routes_info($this->session->userdata('access_token'),$routes_ids);

	    		if($routes_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $routes_info_api['data'],
	    				'total'   => $routes_info_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_organization_list()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Organization List');
	    	}

	    	$org_list = hit_pbx_api_organization_list($this->session->userdata('access_token'));

	    	if($org_list['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $org_list['data'],
	    			'total'   => $org_list['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_organization_search()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Organization List.');
	    	}

	    	$search_value = $this->input->get('search_value');

	    	if($search_value != "")
	    	{
	    		$org_list = hit_pbx_api_organization_search($this->session->userdata('access_token'),$search_value);

	    		if($org_list['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $org_list['data'],
	    				'total'   => $org_list['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->get_pbx_api_organization_list();
	    	}
	    }

	    public  function get_pbx_api_outbound_routes()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Outbound Routes.');
	    	}

	    	$outbound_routes = hit_pbx_api_outbound_routes($this->session->userdata('access_token'));

	    	if($outbound_routes['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $outbound_routes['data'],
	    			'total'   => $outbound_routes['total']
	    		],200); 
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }


	    public function get_pbx_api_search_outbound_routes()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Outbound Routes.');
	    	}

	    	$search_value = $this->input->get('search_value');

	    	if($search_value != "")
	    	{
	    		$search_outbound_api = hit_pbx_api_outbound_routes_search($this->session->userdata('access_token'),$search_value);

	    		if($search_outbound_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $search_outbound_api['data'],
	    				'total'   => $search_outbound_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->get_pbx_api_outbound_routes();
	    	}
	    }


	    public function get_pbx_api_outbound_route_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Outbound Routes.');
	    	}

		    $route_id = isset($this->input->post('route_id'))?intval($this->input->post('route_id')):0;

		    if($route_id > 0)
		    {
		    	$route_info_api = hit_pbx_api_outbound_route_info($this->session->userdata('access_token'),$route_id);

		    	if($route_info_api['errcode'] == 0)
		    	{
		    		$this->response([
		    			'success' => true,
		    			'message' => 'Data Found.',
		    			'data'    => $route_info_api['data'],
		    			'total'   => $route_info_api['total_number']
		    		],200);
		    	}
		    	else
		    	{
		    		$this->response([
		    			'success' => false,
		    			'message' => 'Data not Found.'
		    		],400);
		    	}
		    }
		    else
		    {
		    	$this->response([
		    		'success' => false,
		    		'message' => 'Invalid Details.'
		    	],400);
		    }
		}

		public function get_pbx_api_outbound_routes_info()
		{
			if(!is_admin())
			{
				access_denied('Outbound Routes Information.');
			}

			$routes_ids = isset($this->input->post('routes_ids'))?$this->input->post('routes_ids'):'';

			if($routes_ids != "")
			{
				$routes_info = hit_pbx_api_outbound_routes_info($this->session->userdata('access_token'),$routes_ids);

				if($routes_info['errcode'] == 0)
				{
					$this->response([
						'success' => true,
						'message' => 'Data Found.',
						'data'    => $routes_info['data'],
						'total'   => $routes_info['total_number']
					],200);
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Data not Found.'
					],400);
				}
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => 'Invalid Details.'
				],400);
			}
		}
	    

	    public function get_pbx_api_phonebook_list()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Phonebook List.');
	    	}

	    	$phonebook_list = hit_pbx_api_phonebook_list($this->session->userdata('access_token'));

	    	if($phonebook_list['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $phonebook_list['data'],
	    			'total'   => $phonebook_list['total_number']
	    		],200); 
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_phonebook_search()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Phonebook List.');
	    	}

	    	$search_value = $this->input->get('search_value');

	    	if($search_value != "")
	    	{
	    		$phonebook_search_api = hit_pbx_api_phonebook_search($this->session->userdata('access_token'),$search_value);
	    		
	    		if($phonebook_search_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $phonebook_search_api['data'],
	    				'total'   => $phonebook_search_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->get_pbx_api_phonebook_list();
	    	}
	    }

	    public function get_pbx_api_phonebook_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Phonebook Information.');
	    	}

	    	$phonebook_id   = isset($this->input->post('phonebook_id'))?intval($this->input->post('phonebook_id')):0;

	    	if($phonebook_id > 0){
		    	$phonebook_info = hit_pbx_api_phonebook_info($this->session->userdata('access_token'),$phonebook_id);
		   		
		   		if($phonebook_info)
		   		{
		   			$this->response([
		   				'success' => true,
		   				'message' => 'Data Found.',
		   				'data'    => $phonebook_info['data'],
		   				'total'   => $phonebook_info['total_number'] 
		   			],400);
		   		}
		   		else
		   		{
		   			$this->response([
		   				'success' => false,
		   				'message' => 'Data not Found.'
		   			],400);
		   		}
		    }
		    else
		    {
		    	$this->response([
		    		'success' => false,
		    		'message' => 'Invalid Details.'
		    	],400);
		    }
	    }

	    public function get_pbx_api_phonebooks_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Phonebooks Information.');
	    	}

	    	$phonebooks_ids = isset($this->input->post('phonebooks_ids'))?$this->input->post('phonebooks_ids'):'';

	    	if($phonebooks_ids != "")
	    	{
	    		$phonebooks_info = hit_pbx_api_phonebooks_info($this->session->userdata('access_token'),$phonebooks_ids);

	    		if($phonebooks_info['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $phonebooks_info['data'],
	    				'total'   => $phonebooks_info['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}

	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_pin_list()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Pin List.');
	    	}

	    	$pin_list_api = hit_pbx_api_pin_list($this->session->userdata('access_token'));

	    	if($pin_list_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data' 	  => $pin_list_api['data'],
	    			'total'   => $pin_list_api['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_search_pin()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Pin List.');
	    	}

	    	$search_value = $this->input->get('search_value');

	    	if($search_value != "")
	    	{
	    		$pin_search_api = hit_pbx_api_pin_search($this->session->userdata('access_token'),$search_value);
	    		
	    		if($pin_search_api['errcode'] == 0)
	    		{
		    		$this->response([
		    			'success' => true,
		    			'message' => 'Data Found.',
		    			'data'    => $pin_search_api['data'],
		    			'total'   => $pin_search_api['total_number']
		    		]);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			]);
	    		}
	    	}
	    	else
	    	{
	    		$this->get_pbx_api_pin_list();
	    	}
	    }
	    public function get_pbx_api_pin_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Pin Information.');
	    	}

	    	$pin_id = isset($this->input->post('pin_id'))?$this->input->post('pin_id'):0;

	    	if($pin_id > 0)
	    	{
	    		$pin_info_api = hit_pbx_api_pin_info($this->session->userdata('access_token'),$pin_id);

	    		if($pin_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $pin_info_api['data'],
	    				'total'   => $pin_info_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}	
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_pins_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Pins Information.');
	    	}

	    	$pins_ids = isset($this->input->post('pins_ids'))?$this->input->post('pins_ids'):'';

	    	if($pins_ids != "")
	    	{
	    		$pins_ids_api = hit_pbx_api_pins_info($this->session->userdata('access_token'),$pins_ids);

	    		if($pins_ids_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $pins_ids_api['data'],
	    				'total'   => $pins_ids_api['total_number']
	    			],200);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }


	    public function get_pbx_api_recording_list()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Recording List.');
	    	}

	    	$recording_list_api = hit_pbx_api_recording_list($this->session->userdata('access_token'));

	    	if($recording_list_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $recording_list_api['data'],
	    			'total'   => $recording_list_api['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_download_recording_file()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Recording File.');
	    	}

	    	$recording_id = isset($this->input->post('recording_id'))?intval($this->input->post('recording_id')):0;

	    	if($recording_id > 0)
	    	{
	    		$recording_files = hit_pbx_api_recording_file($this->session->userdata('access_token'),$recording_id);

	    		if($recording_files['errcode'] == 0)
	    		{
	    			hit_download_url($recording_files['recording_file']);

	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.'
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_system_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('System Information.');
	    	}

	    	$sn_num = isset($this->input->post('sn_num'))?$this->input->post('sn_num'):'';
	    	
	    	if($sn_num != "")
	    	{
	    		$system_info_api = hit_pbx_api_system_info($this->session->userdata('access_token'),$sn_num);

	    		if($system_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $system_info_api['data'],
	    				'total'   => $system_info_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_system_capacity()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('System Capacity.');
	    	}

	    	$firm_ware = isset($this->input->post('firm_ware'))?$this->input->post('firm_ware'):'';

	    	if($firm_ware != "")
	    	{
	    		$system_capacity = hit_pbx_api_system_capacity($this->session->userdata('access_token'),$firm_ware);

	    		if($system_capacity['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $system_capacity['data'],
	    				'total'   => $system_capacity['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_menu_options_list()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Menu Options.');
	    	}

	    	$menuoptions_list = hit_pbx_api_menu_options($this->session->userdata('access_token'));

	    	if($menuoptions_list['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $menuoptions_list['data'],
	    			'total'   => $menuoptions_list['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_menu_option_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Menu Option Information.');
	    	}

	    	$menuoption_id = isset($this->input->post('menuoptions_id'))?$this->input->post('menuoptions_id'):'';

	    	if($menuoption_id > 0)
	    	{
	    		$menuoption_info = hit_pbx_api_menu_option_info($this->session->userdata('access_token'),$menuoption_id);

	    		if($menuoption_info['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $menuoption_info['data'],
	    				'total'   => $menuoption_info['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_call_status()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Call Status.');
	    	}

	    	$call_id = isset($this->input->post('call_id'))?intval($this->input->post('call_id')):0;

	    	if($call_id > 0)
	    	{
	    		$call_status = hit_pbx_api_call_status($this->session->userdata('access_token'),$call_id);

	    		if($call_status['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $call_status['data'],
	    				'total'   => $call_status['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_hang_up_call()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Hangup Calls.');
	    	}

	    	$channel_id = isset($this->input->post('channel_id'))?$this->input->post('channel_id'):'';

	    	if($channel_id != "")
	    	{
	    		$hang_up_call_api = hit_pbx_api_hangup_call($this->session->userdata('access_token'),$channel_id);

	    		if($hang_up_call_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $hang_up_call_api['data']
	    			],200);
	    		} 
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    //trunk list api use dinstar gateway here to pass the query call.

	    public function get_pbx_api_trunk_list()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Trunk Listing.');
	    	}

	    	$trunk_list_api = hit_pb_api_trunk_list($this->session->userdata('access_token'));

	    	if($trunk_list_api['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $trunk_list_api['data'],
	    			'total'   => $trunk_list_api['total_number']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.' 
	    		],400);
	    	}
	    }

	    public function get_pbx_api_trunk_search()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Trunk Listing.');
	    	}

	    	$search_value = $this->input->get('search_value');

	    	if($search_value != "")
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $search_value['search_value'],
	    			'total'   => $search_value['total']
	    		],200);
	    	}
	    	else
	    	{
	    		$this->get_pbx_api_trunk_list();
	    	}
	    }

	    public function get_pbx_api_trunk_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Trunk Information.');
	    	}

	    	$trunk_id = isset($this->input->post('trunk_id'))?intval($this->input->post('trunk_id')):0;

	    	if($trunk_id > 0)
	    	{
	    		$trunk_info_api = hit_pbx_api_trunk_info($this->session->userdata('access_token'),$trunk_id);

	    		if($trunk_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $trunk_info_api['data'],
	    				'total'   => $trunk_info_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400)
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_trunks_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Trunks Information.');
	    	}

	    	$trunks_ids = isset($this->input->post('trunks_ids'))?$this->input->post('trunks_ids'):'';

	    	if($trunks_ids != "") 
	    	{
	    		$trunks_info_api = hit_pbx_api_trunks_info($this->session->userdata('access_token'),$trunks_ids);

	    		if($trunks_info_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $trunks_info_api['data'],
	    				'total'   => $trunks_info_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }


	    public function get_pbx_api_sip_trunk_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Sip Trunk Information.');
	    	}

	    	$sip_id = isset($this->input->post('sip_id'))?intval($this->input->post('sip_id')):0;

	    	if($sip_id > 0)
	    	{
	    		$sip_trunk_info = hit_pbx_api_sip_trunk_info($this->session->userdata('access_token'),$sip_id);

	    		if($sip_trunk_info['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $sip_trunk_info['data'],
	    				'total'   => $sip_trunk_info['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_accept_call()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Accept Calls.');
	    	}

	    	$channel_id = isset($this->input->post('channel_id'))?$this->input->post('channel_id'):'';

	    	if($channel_id != "")
	    	{
	    		$acceptcall_api = hit_pbx_api_accept_call($this->session->userdata('access_token'),$channel_id);

	    		if($acceptcall_api['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $acceptcall_api['data'],
	    				'total'   => $acceptcall_api['total_number']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_refuse_call()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Refuse Call.');
	    	}

	    	$call_id = isset($this->input->post('call_id'))?intval($this->input->post('call_id')):0;

	    	if($call_id > 0)
	    	{
	    		$refuse_call = hit_pbx_api_refuse_call($this->session->userdata('access_token'),$call_id);

	    		if($refuse_call['errcode'] == 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $refuse_call['data']
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function store_campaign_data()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Campaign Data.');
	    	}

	    	$contacts_filter = $this->input->post('contacts_filter');

	    	if($contacts_filter['data'] != "")
	    	{
	    		// hit the filters for contacts.
	    		$contacts_data = hit_contacts_filters($this->session->userdata('access_token'),$contacts_filter);

	    		if($contacts_data['errcode'] == 0)
	    		{
	    			$this->response([
		    			'success' => true,
		    			'message' => 'Data Found.',
		    			'data'    => $contacts_data['data']
		    		],200);
	    		}
	    		else
	    		{
	    			$this->response([
		    			'success' => false,
		    			'message' => 'Data Found.'
		    		],200);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }


	    public function get_list_campaigns()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Campaigns List.');
	    	}

	    	$sdate = $this->input->get('sdate')?$this->input->get('sdate'):'';
	    	$edate = $this->input->get('edate')?$this->input->get('edate'):'';

	    	$this->db->reset_query(); $this->db->cache_off();
	    	if($sdate != "" && $edate != "")
	    	{
	    		$startDate = date('Y-m-d H:i:s',strtotime($sdate.' 00:00:00'));
	    		$endDate   = date('Y-m-d H:i:s',strtotime($edate.' 23:59:59')); 
	    		
	    		$this->db->where('dateadded >=',$startDate);
	    		$this->db->where('dateadded <=',$endDate);
	    	}

	    	$this->db->order_by('campaign_id','DESC');
	    	$campaigns = $this->db->get(db_prefix().'campaigns');

	    	if($campaigns->num_rows() > 0)
	    	{	
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.'
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_call_masking_report()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Call Masking Report.');
	    	}

	    	$this->db->reset_query(); $this->db->cache_off();
	    	$this->db->where(array('last_calldate'=>date('Y-m-d',strtotime($this->input->get('last_calldate'))), 'last_callstatus'=>$this->input->get('last_callstatus')));
	    	$call_masking_report = $this->input->get(db_prefix().'leads');

	    	if($call_masking_report->num_rows() > 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.'
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_pbx_api_for_camapign_report()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Camapaign Call Report.');
	    	}

	    	$this->db->reset_query(); $this->db->cache_off();
	    	$this->db->where('id',$this->input->get('camapaign_id'));
	    	$campaign_report = $this->db->get(db_prefix().'camapaign_report');

	    	if($campaign_report['errcode'] == 0)
	    	{
	    		$this->response([
	    			'success' => true,
	    			'data'    => $campaign_report['data'], 
	    			'message' => 'Data Found.' 
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_contact_sources()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Contact Sources.');
	    	}

	    	$id = $this->input->get('id')?intval($this->input->get('id')):'';


	    	$this->db->reset_query(); $this->db->cache_off();
	    	if($id > 0)
	    	{
	    		$this->db->where('id',$id);
	    		$source_details = $this->db->get(db_prefix().'sources');
	    		
	    		if($source_details->num_rows() > 0)
	    		{
		    		$this->response([
		    			'success' => true,
		    			'message' => 'Data Found',
		    			'data'    => $source_details->result(),
		    			'total'   => $source_details->num_rows()
		    		],200);
	    		}
	    		else
	    		{
	    			$this->response([
		    			'success' => true,
		    			'message' => 'Data not Found'
		    		],400);
	    		}
	    	}
	    	else
	    	{
	    		$sourc_details = $this->db->get(db_prefix().'sources');

	    		if($source_details->num_rows() > 0)
	    		{
		    		$this->response([
		    			'success' => true,
		    			'message' => 'Data Found',
		    			'data'    => $source_details->result(),
		    			'total'   => $source_details->num_rows()
		    		],200);
	    		}
	    		else
	    		{
	    			$this->response([
		    			'success' => true,
		    			'message' => 'Data not Found'
		    		],400);
	    		}
	    	}
	    }

	    public function get_campaign_info()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Camapaign Information.');
	    	}

	    	$campaign_id = $this->input->get('camapaign_id')?intval($this->input->get('camapaign_id')):0;

	    	if($campaign_id > 0)
	    	{
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('camapaign_id',$campaign_id);
	    		$campaign_info = $this->db->get(db_prefix().'campaign_info');

	    		if($campaign_info->num_rows() > 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $campaign_info->result(),
	    				'total'   => $campaign_info->num_rows()
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'No Data Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_campaign_report()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Camapaign Information.');
	    	}

	    	$campaign_id = $this->input->get('camapaign_id')?intval($this->input->get('camapaign_id')):0;

	    	if($campaign_id > 0)
	    	{
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('camapaign_id' , $campaign_id);
	    		$campaign_data = $this->db->get(db_prefix().'camapaign_report');

	    		if($campaign_data->num_rows() > 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $campaign_data->result(),
    		     		'total'   => $campaign_data->num_rows()
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_campaign_funnels()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Camapaign Funnels.');
	    	}

	    	$campaign_id = $this->input->get('camapaign_id')?intval($this->input->get('camapaign_id')):0;

	    	$staff_names = get_staff_names_by_ids();

	    	if($campaign_id > 0)
	    	{
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('campaign_id',$campaign_id);
	    		$campaign_info = $this->db->get(db_prefix().'campaigns');

	    		if($campaign_info->num_rows() > 0)
	    		{
	    			$campaign_info  = $campaign_info->row();
	    			$assigned_users = $campaign_info->assigned;

	    			$tbl_data = []; 

	    			foreach($assigned_users as $user)
	    			{
	    				$nestedData = [];

	    				$nestedData['staff_name'] = $staff_names[$user];

	    				// need to find the total calls
	    				$this->db->reset_query(); $this->db->cache_off();
	    				$this->db->where('assigned',$campaign_info->id);
	    				$this->db->where('camapaign_assigned',$user);
	    				$total_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
	    				$nestedData['t_calls'] = $total_calls;

	    				// need to find the confirmation intrest.
	    				$this->db->reset_query(); $this->db->cache_off();
	    				$this->db->where('assigned',$user);
	    				$this->db->where('camapaign_id',$campaign_id);
	    				$this->db->where('last_callstatus',3);
	    				$i_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
	    				$nestedData['i_calls'] = $i_calls;

	    				// need to find the meeting
	    				$this->db->reset_query(); $this->db->cache_off();
	    				$this->db->where('assigned',$user);
	    				$this->db->where('camapaign_id',$campaign_id);
	    				$this->db->where('last_callstatus',4);
	    				$m_calls = $this->db->get(db_prefix().'campaign_report')->num_rows();
	    				$nestedData['m_calls'] = $m_calls;

	    				// need to find the reminder
	    				$this->db->reset_query(); $this->db->cache_off();
	    				$this->db->where('assigned',$user);
	    				$this->db->where('camapaign_id',$campaign_id);
	    				$this->db->where('last_callstatus',13);
	    				$r_calls = $this->db->get(db_prefix().'campaign_report');

	    				$nestedData['r_calls'] = $r_calls;
	    			}
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
	    }

	    public function get_campaign_data()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Camapaign Data.');
	    	}

	    	$campaign_id = $this->input->get('camapaign_id')?intval($this->input->get('camapaign_id')):0;
	    	
	    	if($campaign_id > 0)
	    	{
		    	$this->db->reset_query(); $this->db->cache_off();
		    	$this->db->where('camapaign_id',$campaign_id);
		    	$campaign_data = $this->db->get(db_prefix().'camapaigns');

		    	if(!empty($campaign_data->result())){
		    		$this->response([
		    			'success' => true,
		    			'message' => 'Data Found.',
		    			'data'    => $campaign_data->result(),
		    			'total'   => $campaign_data->num_rows()
		    		],200);
		    	}
		    	else
		    	{
		    		$this->response([
		    			'success' => false,
		    			'message' => 'Data not Found.'
		    		],400);
		    	}
	    	}
	    }

	    public function get_campaign_records()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Camapaign Records.');
	    	}

	    	// get the url parms.
	    	$assigned = $this->input->get('assigned')?intval($this->input->get('assigned')):0;
	    	$status   = $this->input->get('status')?intval($this->input->get('status')):0;
	    	$source   = $this->input->get('source')?intval($this->input->get('source')):0;
	    	$country  = $this->input->get('country')?intval($this->input->get('country')):0;
	    	$language = $this->input->get('default_language')?$this->input->get('default_language'):'';
	    	$dtype    = $this->input->get('dtype')?$this->input->get('dtype'):'';
	    	$sdate    = $this->input->get('sdate')?$this->input->get('sdate'):'';
	    	$edate    = $this->input->get('edate')?$this->input->get('edate'):'';
	    	$c_value  = $this->input->get('c_value')?$this->input->get('c_value'):'';

	    	 // need to hit the query
	    	$this->db->reset_query(); $this->db->cache_off();

	    	if($assigned > 0)
	    	{
	    		$this->db->where('assigned',$assigned);
	    	}

	    	if($status > 0)
	    	{
	    		$this->db->where('status',$status);
	    	}
	    	if($source > 0)
	    	{
	    		$this->db->where('source',$source);
	    	}
	    	if($country > 0)
	    	{
	    		$this->db->where('country',$country);
	    	}
	    	if($language != "")
	    	{
	    		$this->db->like('language',$language);
	    	}
	    	if($dtype != "" && $sdate != "" && $edate != "")
	    	{
	    		$this->db->where($dtype.' >=',$sdate);
	    		$this->db->where($dtype.' <=',$edate);
	    	}
	    	if($c_value != "")
	    	{
	    		if($c_value == 'lost')
	    		{
	    			$this->db->where('is_lost',1);
	    		}
	    		if($c_value == 'junk')
	    		{
	    			$this->db->where('is_junk',1);
	    		}
	    		if($c_value == 'not_assigned')
	    		{
	    			$this->db->where('assigned',0);
	    		}
	    		if($c_value == 'public')
	    		{
	    			$this->db->where('is_public',1);
	    		}
	    	}

	    	$contact_data = $this->db->get(db_prefix().'leads');

	    	if($contacts_data->num_rows() > 0)
	    	{
	    		$data['title'] 			= _l('camapaigns');
	    		$data['contacts_data']  = $contacts_data->result();
	    		$data['user']           = get_staff_user_id();

	    		$this->load->view('admin/campaigns_data'); 
	    	}
	    	else
	    	{
	    		set_alert('error_message','Data not Found.');
	    		redirect(admin_url().'campaigns');
	    	}
	    }

	    public function get_source($id = '')
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Source List.');
	    	}

	    	//  need to hit the query to the source table.

	    	$this->db->reset_query(); $this->db->cache_off();
	    	if($id != "")
	    	{
	    		$this->db->where('id',$id);
	    		return $this->db->get(db_prefix().'sources')->row_array();

	    	}
	    	else
	    	{
	    		return $this->db->get(db_prefix().'sources')->result_array();
	    	}
	    }

	    public function get_funnel_statuses()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Status List.');
	    	}

	    	// need to hit the query.
	    	$funnel_id = $this->input->get('funnel_id')?intval($this->input->get('funnel_id')):0;

	    	if($funnel_id > 0)
	    	{
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('funnel_id',$funnel_id);
	    		$tbl_funneldata = $this->db->get(db_prefix().'funnel_status');

	    		if($tbl_funneldata->num_rows() > 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $tbl_funneldata->result(),
	    				'total'   => $tbl_funneldata->num_rows()
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.',
	    		],400)
	    	}
	    }

	    public function get_funnel_data_based_status()
	    {
	    	if(!is_admin() && !is_staff_member())
	    	{
	    		access_denied('Funnels Data.');
	    	}

	    	$funnel_id 		 = $this->input->get('funnel_id')?intval($this->input->get('funnel_id')):0;
	    	$funnel_status 	 = $this->input->get('funnel_status')?$this->input->get('funnel_status'):'';
	    	$assigned        = $this->input->get('assigned')?intval($this->input->get('assigned')):0;
	    	$source          = $this->input->get('source')?intval($this->input->get('source')):'';
	    	$country    	 = $this->input->get('country')?intval($this->input->get('country')):0;
	    	$language        = $this->input->get('default_language')?$this->input->get('default_language'):'';
	    	$dtype           = $this->input->get('dtype')?$this->input->get('dtype'):'';
	    	$sdate           = $this->input->get('sdate')$this->input->get('sdate'):'';
	    	$edate           = $this->input->get('edate')?$this->input->get('edate'):'';
	    	$c_view          = $this->input->get('c_view')?$this->input->get('c_view'):'';

	    	$ext_whr = '';
	    	if($funnel_id > 0)
	    	{
	    		$ext_whr .= ' AND funnel_id = '.$funnel_id;
	    	}
	    	if($funnel_status != "")
	    	{
	    		$ext_whr .= ' AND funnel_status LIKE %'.$funnel_status.'%';
	    	}
	    	if($assigned > 0)
	    	{
	    		 $ext_whr .= ' AND assigned = '.$assigned;
	    	}
	    	if($source > 0)
	    	{
	    		$ext_whr .= ' AND source = '.$source;
	    	}
	    	if($country > 0)
	    	{
	    		$ext_whr .= ' AND country = '.$country;
	    	}
	    	if($language != "")
	    	{
	    		$ext_whr .= ' AND default_language LIKE %'.$language.'%';
	    	}
	    	if($dtype != "" && $sdate != "" && $edate != "")
	    	{
	    		$ext_whr .= ' AND '.$dtype.' >= '.$sdate;
	    		$ext_whr .= ' AND '.$dtype.' <= '.$edate;
	    	}
	    	if($c_view != "")
	    	{
	    		
	    		if($c_view == 'lost')
	    		{
	    			$ext_whr .= ' AND is_lost = 1';
	    		}
	    		if($c_view == 'public')
	    		{
	    			$ext_whr .= ' AND is_public = 1';
	    		}
	    		if($c_view == 'not_assigned')
	    		{
	    			$ext_whr .= ' AND assigned = 0';
	    		}
	    		if($c_view == 'junk')
	    		{
	    			$ext_whr .= ' AND is_junk = 1';
	    		}
	    	}

	    	$this->db->reset_query(); $this->db->cache_off();
	    	$this->db->where($ext_whr);
	    	$this->db->join(db_prefix().'funnel_status as fs','fs.id = f_status','left');
	    	$data = $this->db->get(db_prefix().'funnel_data');

	    	if($data->num_rows() > 0)
	    	{
	    		// status names based on id for the front end.
	    		$status_names = [];
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$statuses = $this->db->get(db_prefix().'status');

	    		foreach($statuses->result() as $st)
	    		{
	    			$status_names[$st->id] = $st->name;
 	    		}

 	    		// staff names based on id for the array.
 	    		$staff_names = [];
 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$staffs = $this->db->get(db_prefix().'staff');

 	    		foreach($staffs->result() as $st)
 	    		{
 	    			$staff_names[$st->staffid] = $st->firstname.' '.$st->lastname;
 	    		}

 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$this->db->where('source_id',$this->input->get('source_ids'));
 	    		$sources = $this->db->get(db_prefix().'sources')->result();

	    		$this->response([
	    			'success' => true,
	    			'message' => 'Data Found.',
	    			'data'    => $data->result(),
	    			'total'   => $data->num_rows(),
	    			'source'  => $sources
	    		],200);
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }


	    public function get_campaign_report_data()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Camapaign Data.');
	    	}

	    	$campaign_id = $this->input->get()?intval($this->input->get()):0;

	    	if($campaign_id > 0)
	    	{
	    		$assigned = $this->input->get('assigned')?intval($this->input->get('assigned')):0;
	    		$sdate    = $this->input->get('sdate')?$this->input->get('sdate'):'';
	    		$edate    = $this->input->get('edate')?$this->input->get('edate'):'';

	    		$this->db->reset_query(); $this->db->cache_off();
	    		if($assigned > 0)
	    		{	
	    			$this->db->where('assigned',$assigned);
	    		}
	    		if($sdate != "" && $edate != "")
	    		{
	    			$startDate = date('Y-m-d H:i:s',strtotime($sdate.'00:00:00'));
	    			$endDate   = date('Y-m-d H:i:s',strtotime($edate.'23:59:59'));

	    			$this->db->where('last_calldate >=',$startDate);
	    			$this->db->where('last_calldate <=',$endDate);
	    		}

	    		$campaigns_report = $this->db->get(db_prefix().'campaign_report');

	    		if($campaign_report->num_rows() > 0)
	    		{
	    			$users_data  = $this->staff_model->get(['active'=>1]);
	    			$staff_names = [];

	    			foreach($users_data as $user)
	    			{
	    				$staff_names[$user->staffid] = $user->firstname.' '.$user->lastname;
	    			}

	    			$this->db->reset_query(); $this->db->cache_off();
	    			$sources = $this->db->get(db_prefix().'sources');
	    			$sources_name = [];
	    			foreach($sources->result() as $source)
	    			{
	    				$sources_name[$source->id] = $source->name;
	    			}

	    			$statuses     = $this->leads_model->get_status();
	    			$status_names = []; 
	    			foreach($statuses as $status)
	    			{
	    				$status_names[$status->id]  = $status->name;
	    			}

	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $campaign_report->result(),
	    				'total'   => $campaign_report->num_rows()
	    				'pageurl' => 'admin/camapaigns/report_files'
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false 
	    			'message' => 'Data not Found.'
	    		],400);
	    	}
	    }

	    public function get_campaign_call_chart()
	    {
	    	if(!is_admin())
	    	{
	    		access_denied('Camapaign Call Report.');
	    	}

	    	$campaign_id = $this->input->get('campaign_id')?intval($this->input->get('camapaign_id')):0;

	    	if($campaign_id > 0)
	    	{
	    		$assigned = $this->input->get('assigned')?intval($this->input->get('assigned')):0;

	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('is_active',1);
	    		$statuses = $this->db->get(db_prefix().'status');

	    		$tbl_call_data = [];
	    		foreach($statuses->result() as $status)
	    		{
	    			$this->db->reset_query(); $this->db->cache_off();
	    			$this->db->where('id',$status->id);
	    			if($assigned > 0)
	    			{
	    				$this->db->where('assignedid',$assigned);
	    			}
	    			$totla_calls = $this->db->get(db_prefix().'contracts')->num_rows();
	    			
	    			$tbl_call_data[$status->name] = $total_calls;
	    		}

	    		// staff names 
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('is_active',1);
	    		$staffs = $this->db->get(db_prefix().'staff')->result();
	    		$staff_names = [];
	    		foreach($staffs as $st)
	    		{
	    			$staff_names[$st->id] = $st->firstname.' '.$st->lastname;
	    		}
	    		$data['staff_names'] = $staff_names;

	    		// get the sources for data.
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('is_active',1);
	    		$sources = $this->db->get(db_prefix().'sources')->result();
	    		$sources_name = [];
	    		foreach($sources as $so)
	    		{
	    			$sources_name[$so->id] = $so->name;
	    		}
	    		$data['sources_name'] = $sources_name;

	    		// get the status for contact call reports
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('is_active',1);
	    		$this->db->where('is_public',1);
	    		$statuses = $this->db->get(db_prefix().'status')->result();
	    		$status_names = [];
	    		foreach($statuses as $st)
	    		{
	    			$status_names[$st->id] = $st->name;
	    		}

	    		$data['status_names'] = $status_names;

	    		if($this->input->get('camapaign_id') > 0)
	    		{
	    			$campaign_id = $this->input->get('camapaign_id');
	    			// get the campaign details based on the id
	    			$this->db->reset_query(); $this->db->cache_off();
	    			$this->db->where('camapaign_id',$campaign_id);
	    			$campaign_data = $this->db->get(db_prefix().'campaigns');
	    			$data['campaign_data'] = $campaign_data->row();

	    			// need to get the capaign report based on campaign data.
	    			$this->db->reset_query(); $this->db->cache_off();
	    			$this->db->where('camapaign_id',$campaign_id);
	    			if($this->input->get('sdate') != "" && $this->input->get('edate') != "")
	    			{
	    				$startDate = date('Y-m-d H:i:s',strtotime($this->input->get('sdate').' 00:00:00'));
	    				$endDate = date('Y-m-d H:i:s',strtotime($this->input->get('edate').' 23:59:59'));

	    				$this->db->where('last_calldate >= ',$startDate);
	    				$this->db->where('last_calldate <=',$endDate);
	    			}

	    			$data['campaign_report_info'] = $this->db->get(db_prefix().'campaign_report');

	    			$this->response([
	    				'success'  => true,
	    				'message'  => 'Data Found.',
	    				'redirect' => 'campaigns/call_reports',
	    				'data'     => $data
 	    			],200);

	    		}
	    		else
	    		{
	    			$this->response([
	    				'success'  => false,
	    				'message'  => 'Data not Found.',
	    				'redirect' => 'campaigns/call_reports'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success'  => false,
	    			'message'  => 'Invalid Details.',
	    			'redirect' => 'campaigns/call_reports'
	    		],400);
	    	}
	    }
	    
	    // need to add rules for contact call masking and funnels setup.

    	public function add_rule_contact_meeeting_feedback()
    	{
    		if(!is_admin())
    		{
    			access_denied('Add Rule for Contacts.');
    		}

			$feedback_delay = isset($this->input->post('minutes'))?$this->input->post('minutes'):'';
			
			if($feedback_delay != "" && $feedback_delay > 0)
			{
				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('id',1);
				$this->db->update(db_prefix().'contacts_settings',array(
					'contact_feedback_time' =>  $feedback_delay
				));

				set_alert('success','Details updated.');
				redirect(admin_url().'contacts/settings');
			}
			else
			{
				set_alert('error','Invalid Details.');
				$this->load->view('admin/contacts/settings_tab/');
			}
    	}

    	public function add_rule_contact_noanswer_call()
    	{
    		if(!is_admin())
    		{
    			access_denied('Add Rule for Contacts.');
    		}

    		$noanswer_count = isset($this->input->post('noanswer_count'))?$this->input->post('noanswer_count'):'';

    		if($noanswer_count != "")
    		{
    			$this->db->reset_query(); $this->db->cache_off();
    			$this->db->where('id',1);
    			$this->db->update(db_prefix().'contacts_settings',array(
    				'contacts_no_answer_count' => $noanswer_count
    			));

    			set_alert('success','Details updated.');
    			redirect(admin_url().'contacts/settings');
    		}
    		else
    		{
    			set_alert('error','Invalid Details.');
				$this->load->view('admin/contacts/settings_tab/');
    		}
    	}

    	public function add_rule_contact_hangup_btn_delay()
    	{
    		if(!is_admin())
    		{
    			access_denied('Add Rule for Contacts.');
    		}

    		$hangup_btn_delay = isset($this->input->post('hangup_btn_delay'))?$this->input->post('hangup_btn_delay'):'';

    		if($hangup_btn_delay > 0 && $hangup_btn_delay != "")
    		{
    			$this->db->reset_query(); $this->db->cache_off();
    			$this->db->where('id',1);
    			$this->db->update(db_prefix().'contacts_settings',array(
    				'hangup_delay' => $hangup_btn_delay
    			));

    			set_alert('success','Details updated.');
    			redirect(admin_url().'contacts/settings');
    		}
    		else
    		{
    			set_alert('error','Invalid Details.');
    			$this->load->view('admin/contacts/settings_tab');
    		}
    	}

    	public function get_contacts_settings()
    	{
    		if(!is_admin())
    		{
    			access_denied('Contacts Settings.');
    		}
    		$id = isset($this->input->post('id'))?$this->input->post('id'):1;
    		if(isset($id) && $id > 0)
    		{
    			$this->db->reset_query(); $this->db->cache_off();
    			$this->db->where('id',$id);
    			$contacts_settings = $this->db->get(db_prefix().'contacts_settings');

    			$this->response([
    				'success' => true,
    				'message' => 'Data Found.' 
    			]);
    		}
    		else
    		{
    			$this->response([
    				'success' => false,
    				'message' => 'Invalid Details.'
    			],400);
    		}
    	}

    	// need to send data for approval process after the confirmation process.
 		// add only for confirmation interest.
 		// need to load the recording files for that data as well as.
 		public function get_confirmation_data()
 		{
 			if(!is_admin())
 			{
 				access_denied('Confirmation Approval.');
 			}

 			$assigned = $this->input->get('assigned')?$this->input->get('assigned'):0;
 			$sdate    = $this->input->get('sdate')?$this->input->get('sdate'):date('Y-m-d');
 			$edate    = $this->input->get('edate')?$this->input->get('edate'):date('Y-m-d');

 			$ext_whr = '';
 			if(isset($assigned) && $assigned > 0)
 			{
 				$ext_whr .= ' AND assigned = '.$assigned;
 			}
 			if(isset($sdate) && $sdate != "" && isset($edate) && $edate)
 			{
 				$startDate = date('Y-m-d H:i:s',strtotime($sdate.' 00:00:00'));
 				$endDate   = date('Y-m-d H:i:s',strtotime($edate.' 23:59:59'));

 				$ext_whr .= ' AND lastcontact >= '.$startDate;
 				$ext_whr .= ' AND lastcontact <= '.$endDate;
 			}

 			$this->db->reset_query(); $this->db->cache_off();
 			$this->db->where('is_active',1);
 			$this->db->where($ext_whr);
 			$confirmation_data = $this->db->get(db_prefix().'contracts')->result();
 			$data['confirmation_data'] = $confirmation_data;

 			// need to get the status.
 			$this->db->reset_query(); $this->db->cache_off();
 			$this->db->where('is_active',1);
 			$statuses = $this->db->get(db_prefix().'status')->result();
 			$statuses_name = [];
 			foreach($statuses as $status)
 			{
 				$statuses_name[$status->id] = $status->name;
 			}
 			$data['statuses_name'] = $statuses_name;

 			// need to get the sources.
 			$this->db->reset_query(); $this->db->cache_off();
 			$this->db->where('is_active',1);
 			$sources_data = $this->db->get(db_prefix().'sources')->result();
 			$sources_name = [];
 			foreach($sources_data as $source)
 			{
 				$sources_name[$source->id] = $source->name;
 			}
 			$data['sources_name'] = $sources_name;

 			// need to get the staff names
 			$this->db->reset_query(); $this->db->cache_off();
 			$this->db->where('is_active',1);
 			$staffs = $this->db->get(db_prefix().'staff');
 			$staff_names = [];
 			foreach($staffs as $st)
 			{
 				$staff_names[$st->id] = $st->name;
 			}
 			$data['staff_names'] = $staff_names;

 			// get the tags that is in contacts table.
 			$this->db->reset_query(); $this->db->cache_off();
 			$this->db->select('*');
 			$this->db->from(db_prefix().'tags');
 			$this->db->join(db_prefix().'leads',db_prefix().'tags.id = '.db_prefix().'leads.id',true);
 			$this->db->where(db_prefix().'tags.is_active',1);
 			$tags_data = $this->db->get()->result();

 			if(!empty($tags_data))
 			{
 				$data['tags_data'] = $tags_data;
 			}
 			else
 			{
 				$this->db->reset_query(); $this->db->cache_off();
 				$this->db->where('is_active',1);
 				$tags_data = $this->db->get(db_prefix().'tags');
 				$data['tags_data'] = $tags_data->result();
 			}

 			// get the feedbacks
 			$contact_id = isset($this->input->post('contact_id'))?intval($this->input->post('contact_id')):0;
 			$this->db->reset_query(); $this->db->cache_off();
 			$this->db->where('contact_id',$contact_id);
 			$contact_feedbacks = $this->db->get(db_prefix().'feedbacks')->result();

 			$data['contact_feedbacks'] = $contact_feedbacks;

 			$data['title'] = _l('contact_approval');
 			$this->load->view('admin/contacts/approval',$data);

 		}

 		public function get_staff_details()
 		{
 			if(!is_admin())
 			{
 				access_denied('need_to_load_theaccess_file.');
 			}

 			$this->db->reset_query();$this->db->cache_off();
 			$this->db->where('id',$this->input->get('id'));
 			$staff_details = $this->db->get(db_prefix().'staff');

 			if($staff_details->num_rows() > 0)
 			{
 				$this->response([
 					'success'  => true,
 					'message'  => 'Data Found.',
 					'data'     => $staff_details
 				],200);
 			}
 			else
 			{
 				$this->response([
 					'success'  => false,
 					'message'  => 'Data not Found.'
 				],400);
 			}
 		}

 		public function get_marketing_dashboard()
 		{
 			if(!is_admin() && !is_staff_member())
 			{
 				access_denied('marketing_dashboard');
 			}

 			$user_id = $this->get_staff_id();

 			if($user_id > 0)
 			{
 				$user_details = $this->get_staff_details();

 				$user_details = $user_details['data'];

 				if($user_details->success)
 				{
 					//need to get the details for marketing dashboard.
 					$this->db->reset_query(); $this->db->cache_off();
 					$this->db->where(array('userid' => $user_details->id, 'marketing_dashboard' => 'y'));
 					$marketing_dashboard = $this->db->get(db_prefix().'marketing_dashboard');

 					if($marketing_dashboard->num_rows() > 0)
 					{
 						$this->response([
 							'success' => true,
 							'message' => 'Data Found.',
 							'data'    => $marketing_dashboard['data']
 						],200);
 					}
 					else
 					{
 						$this->response([
 							'success' => false,
 							'message' => 'Data not Found.'
 						],400);
 					}
 				}
 			}
 		}

 		public function get_marketing_segment()
 		{
 			if(!is_admin() && !is_staff_member())
 			{
 				access_denied('Marketing Segment');
 			}

 			// need to get the marketing segment.
 			$this->db->reset_query(); $this->db->cache_off();
 			$marketing_segment =  $this->db->get(db_prefix().'ma_segments');

 			if($marketing_segment->num_rows() > 0)
 			{
 				$this->response([
 					'success' => true,
 					'message' => 'Data Found.',
 					'data'    => $marketing_segment->result()
 				],200);
 			}
 			else
 			{
 				$this->response([
 					'success' => false,
 					'message' => 'Data not Found.'
 				],400);
 			}
 		}

 		public function add_marketing_segment()
 		{
 			if(!is_admin() && !is_staff_member())
 			{
 				access_denied('Marketing Segment.');
 			}

 			$post_vars = $this->input->post();

 			if($this->request_validations($post_vars))
 			{
 				$this->db->reset_query(); $this->db->cache_off();
 				$this->db->insert(db_prefix().'ma_segments',$post_vars);

 				$insert_id = $this->db->insert_id();
 				
 				if($insert_id > 0)
 				{
 					$this->response([
 						'success' => true,
 						'message' => 'Data Found.',
 						'data'    => $insert_id
 					],200);
 				}
 				else
 				{
 					$this->response([
 						'success' => false,
 						'message' => 'Data not Found.'
 					],400);
 				}
 			}
 		}

 		public function edit_marketing_segment()
 		{
 			if(!is_admin() && !is_staff_member())
 			{
 				access_denied('Marketing Segment.');
 			}

 			$edit_id = $this->input->get('editid')?intval($this->input->get('editid')):0;

 			if($edit_id > 0)
 			{
 				$this->db->reset_query(); $this->db->cache_off();
 				$this->db->where('id',$edit_id);
 				$this->db->update(db_prefix().'ma_segments',$this->input->post());
 			}
 			else
 			{
 				$this->response([
 					'success' => false,
 					'message' => 'Invalid Details.'
 				],400);
 			}
 		}

 		public function delete_marketing_segment()
 		{
 			if(!is_admin() && !is_staff_member())
 			{
 				access_denied('Marketing Segment.');
 			}

 			$delete_id = $this->input->get('delete_id')?intval($this->input->get('delete_id')):0;

 			if($delete_id > 0)
 			{
 				$this->db->reset_query(); $this->db->cache_off();
 				$this->db->where('id',$delete_id);
 				$this->db->delete(db_prefix().'ma_segments');

 				$affectedRows = $this->db->affected_rows();

 				if($affectedRows > 0)
 				{
 					$this->response([
 						'success' => true,
 						'message' => 'Row Deleted',
 						'data'    => $affectedRows
 					],200);
 				}
 				else
 				{
 					$this->response([
 						'success' => false,
 						'message' => 'Internal error.'
 					],400);
 				}
 			}	
 			else
 			{
 				$this->response([
 					'success' => false,
 					'message' => 'Invalid Details.'
 				],400);
 			}
 		}

 	    public function get_email_templates()
 	    {
 	    	if(!is_admin())
 	    	{
 	    		access_denied('Email Templates');
 	    	}

 	    	$this->db->reset_query(); $this->db->cache_off();
 	    	$email_templates = $this->db->get(db_prefix().'emailtemplates');

 	    	if($email_templates->num_rows() > 0)
 	    	{
 	    		$this->response([
 	    			'success' => true,
 	    			'message' => 'Data Found.',
 	    			'data'    => $email_templates->result()
 	    		],200);
 	    	}
 	    	else
 	    	{
 	    		$this->response([
 	    			'success' => false,
 	    			'message' => 'Data not Found'
 	    		],400);
 	    	}
 	    }

 	    public function get_email_template_info()
 	    {
 	    	if(!is_admin())
 	    	{
 	    		access_denied('Email Templates.');
	    	}

	    	$t_id = $this->input->get('t_id')?intval($this->input->get('t_id')):0;

	    	if($t_id > 0)
	    	{
	    		$this->db->reset_query(); $this->db->cache_off();
	    		$this->db->where('id',$t_id);
	    		$t_info = $this->db->get(db_prefix().'emailtemplates');

	    		if($t_info->num_rows() > 0)
	    		{
	    			$this->response([
	    				'success' => true,
	    				'message' => 'Data Found.',
	    				'data'    => $t_info->row()
	    			],200);
	    		}
	    		else
	    		{
	    			$this->response([
	    				'success' => false,
	    				'message' => 'Data not Found.'
	    			],400);
	    		}
	    	}
	    	else
	    	{
	    		$this->response([
	    			'success' => false,
	    			'message' => 'Invalid Details.'
	    		],400);
	    	}
 	    }

 	    public function add_email_template()
 	    {
 	    	if(!is_admin()) 
 	    	{
 	    		access_denied('Email Templates.');
 	    	}

 	    	$t_posts = $this->input->post();

 	    	if($t_posts && $this->request_validations($t_posts))
 	    	{
 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$this->db->insert(db_prefix().'emailtemplates',$t_posts);
 	    		
 	    		$insert_id = $this->db->insert_id();

 	    		if($insert_id > 0)
 	    		{
 	    			$this->response([
 	    				'success' => true,
 	    				'message' => 'Data added.',
 	    				'data'    => $insert_id
 	    			],200);
 	    		}
 	    		else
 	    		{
 	    			$this->response([
 	    				'success' => false,
 	    				'message' => 'Internal error.'
 	    			],400);
 	    		}
 	    	}
 	    	else
 	    	{
 	    		$this->response([
 	    			'success' => false,
 	    			'message' => 'Invalid Details.'
 	    		],400);
 	    	}
 	    }

 	    public function edit_email_template()
 	    {
 	    	if(!is_admin() && !is_staff_member())
 	    	{
 	    		access_denied('Edit Templates.');
 	    	}

 	    	$edit_id = $this->input->get('edit_id')?intval($this->input->get('edit_id')):0;

 	    	if($edit_id > 0 && $this->request_validations($this->input->post()))
 	    	{
 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$this->db->where('id',$edit_id);
 	    		$this->db->update(db_prefix().'emailtemplates',$this->input->post());

 	    		$this->response([
 	    			'success' => true,
 	    			'message' => 'Data updated.'
 	    		],200);
 	    	}
 	    	else
 	    	{
 	    		$this->response([
 	    			'success' => false,
 	    			'message' => 'Invalid Details.'
 	    		],400);
 	    	}
 	    }

 	    public function get_all_ma_components()
 	    {
 	    	if(!is_admin() && !is_staff_member())
 	    	{
 	    		access_denied('Marketing Components');
 	    	}

 	    	$this->db->reset_query(); $this->db->cache_off();
 	    	$components = $this->db->get(db_prefix().'ma_components');

 	    	if($components->num_rows() > 0)
 	    	{
 	    		$this->response([
 	    			'success' => true,
 	    			'message' => 'Data Found.'
 	    		],200);
 	    	}
 	    	else
 	    	{
 	    		$this->response([
 	    			'success' => false,
 	    			'message' => 'Data not Found.'
 	    		],400);
 	    	}
 	    }

 	    public function add_ma_components()
 	    {
 	    	if(!is_admin() && !is_staff_member())
 	    	{
 	    		access_denied('Marketing Components.');
 	    	}

 	    	if($this->request_validations($this->input->post()))
 	    	{
 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$this->db->insert(db_prefix().'ma_components',$this->input->post());

 	    		$insert_id = $this->db->insert_id();

 	    		if($insert_id > 0)
 	    		{
 	    			$this->response([
 	    				'success' => true,
 	    				'message' => 'Data added.'
 	    			],200);
 	    		}
 	    		else
 	    		{
 	    			$this->response([
 	    				'success' => false,
 	    				'message' => 'Data not added.'
 	    			],,400);
 	    		}
 	    	}
 	    	else
 	    	{
 	    		$this->response([
 	    			'success' => false,
 	    			'message' => 'Invalid Data.'
 	    		],400);
 	    	}
 	    }


 	    public function edit_ma_components()
 	    {
 	    	if(!is_admin() && !is_staff_member())
 	    	{
 	    		access_denied('Marketing Components.');
 	    	}

 	    	$edit_id = $this->input->get('edit_id')?intval($this->input->get('edit_id')):0;

 	    	if($edit_id > 0 && $this->request_validations($this->input->post()))
 	    	{
 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$this->db->where('id',$edit_id);
 	    		$this->db->update(db_prefix().'ma_components',$this->input->post());

 	    		$affectedRows = $this->db->affected_rows();

 	    		if($affectedRows > 0)
 	    		{
 	    			$this->response([
 	    				'success' => true,
 	    				'message' => 'Data updated.',
 	    				'data'    => $affectedRows
 	    			],200);
 	    		}
 	    		else
 	    		{
 	    			$this->response([
 	    				'success' => false,
 	    				'message' => 'Data not updated.'
 	    			],400);
 	    		}
 	    	}
 	    	else
 	    	{
 	    		$this->response([
 	    			'success' => false,
 	    			'message' => 'Data not Found.'
 	    		],400);
 	    	}
 	    }

 	    public function delete_ma_components()
 	    {
 	    	if(!is_admin() && !is_staff_member())
 	    	{
 	    		access_denied('Marketing Components.');
 	    	}

			$delete_id = $this->input->get('delete_id')?intval($this->input->get('delete_id')):0;

			if($delete_id > 0)
			{
				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('id',$delete_id);
				$this->db->delete(db_prefix().'ma_components');

				$affectedRows = $this->db->affected_rows();

				if($affectedRows > 0)
				{
					$this->response([
						'success' => true,
						'message' => 'Data Deleted.'
					],200);
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Data not Found.'
					],400);
				}
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => ''
				],400);
			}
 	    }

 	    public function load_campaign_report()
 	    {
 	    	if(!is_admin() && !is_staff_member())
 	    	{
 	    		access_denied('Camapaign Report.');
 	    	}

 	    	// need to find the active campaigns.
 	    	$this->db->reset_query(); $this->db->cache_off();
 	    	$this->db->where('is_active',1);
 	    	$active_campaigns = $this->db->get(db_prefix().'ma_campaigns')->result();

 	    	$email_stats = []; 

 	    	foreach($active_campaigns as $camp)
 	    	{
 	    		$temp_data = array();

 	    		$temp_data['camp_name'] = $camp->name;

 	    		// need to find the delivery report.
 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$this->db->where('delivery',1);
 	    		$this->db->where('camapaign_id',$camp->id);
 	    		$temp_data['camp_delivery'] = $this->db->get(db_prefix().'ma_email_logs');

 	    		// need to find the read report.
 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$this->db->where('read',1);
 	    		$this->db->where('camapaign_id',$camp->id);
 	    		$temp_data['camp_read'] = $this->db->get(db_prefix().'ma_email_logs');

 	    		// need to find the click report.
 	    		$this->db->reset_query(); $this->db->cache_off();
 	    		$this->db->where('click',1);
 	    		$this->db->where('camapaign_id',$camp->id);
 	    		$temp_data['camp_click'] = $this->db->get(db_prefix().'ma_email_logs');

 	    		$email_stats[] = $temp_data;
 	    	}

 	    	$data['email_stats'] = $email_stats;
 	    	$data['title']       = _l('campaigns_email_reporting');

 	    	$this->load->view('admin/ma_reports/ma_campaign_report',$data);
 	    }

 	    public function load_asset_report()
 	    {
 	    	if(!is_admin() && !is_staff_member())
 	    	{
 	    		access_denied('Asset Report.');
 	    	}

 	    	// need to check the asset download logs.
 	    	$this->db->reset_query(); $this->db->cache_off();
 	    	$asset_report = $this->db->get(db_prefix().'ma_asset_download_logs');

 	    	if($asset_report->num_rows() > 0)
 	    	{
 	    		$data['asset_report'] = $asset_report->result(); 
 	    	}
 	    	else
 	    	{
 	    		$data['asset_report'] = array();
 	    	}

 	    	$data['title'] = _l('ma_asset_report');

 	    	$this->load->view('admin/ma_reports/ma_asset_report',$data);
 	    }

		public function load_email_report()
		{
			if(!is_admin() && !is_staff_member())
			{
				access_denied('Email Report.');
			}

			$this->db->reset_query(); $this->db->cache_off();
			$this->db->select('*');
			$this->db->from(db_prefix().'ma_email_logs');
			$this->db->join(db_prefix().'campaigns',db_prefix().'campaigns.id ='.db_prefix().'ma_email_logs.campaign_id');
			$this->db->join(db_prefix().'ma_email_templates',db_prefix().'ma_email_templates.id = '.db_prefix().'ma_email_logs.email_template_id');
			$email_report = $this->db->get();

			if($email_report->num_rows() > 0)
			{
				$data['email_report'] = $email_report->result();
			}
			else
			{
				$data['email_report'] = array();
			}

			$data['title'] = _l('ma_email_report');

			$this->load->view('admin/ma_reports/ma_email_report',$data);
		}

		public function load_invoice_payments_by_stripe()
		{
			if(!is_client_logged_in())
			{
				access_denied('Payment Access denied.');
			}

			// need to check is stripe is enable or not.
			$stripe_data = get_payment_gateway('stripe');

			if($stripe_data['status'])
			{
				$stripe_api     = $stripe_data['api_key'];
				$stripe_secret  = $stripe_data['secret_key'];

				$invoice_id = isset($this->input->post('invoiceid'))?intval($this->input->post('invoiceid')):0;

				if($invoiceid > 0)
				{
					// need to get the invoice data
					$this->db->reset_query(); $this->db->cache_off();
					$this->db->where('invoiceid',$invoiceid);
					$invoice_data = $this->db->get(db_prefix().'invoices');
 
					if($invoice_data->num_rows() > 0)
					{
						$invoice_data = $invoice_data->result_array();

						$this->response([
							'success'    	=> true,
							'message'       => 'Data Found.',
							'redirect'      => 'clients/invoice_template/?encinvcode='.$invoice_data['enc_code'],
							'stripe_api'    => $stripe_api,
							'stripe_secret' => $stripe_secret 
						].200);
					}
					else
					{
						$this->response([
							'success' => false,
							'message' => 'Invalid Details.'
						],400);		
					}
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Invalid Details.'
					],400);
				}
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => 'Stripe is disabled.'
				],400);
			}
		}


		public function send_invoice_to_customer()
		{
			if(!is_admin())
			{
				access_denied('Invoice Send.');
			}

			$invoiceid = isset($this->input->post('invoiceid'))?intval($this->input->post('invoiceid')):0;

			if($invoiceid)
			{
				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('invoiceid',$invoiceid);
				$invoice_details = $this->db->get(db_prefix().'invoices');


				if($invoice_details->num_rows() > 0)
				{
					$invoice_details = $invoice_details->row();

					// need to get the customer details based on invoice also check the primary contacts.
					$this->db->reset_query(); $this->db->cache_off();
					$this->db->where('id',$invoice_details->customer);
					$customer_details = $this->db->get(db_prefix().'customers');

					if($customer_details->num_rows() > 0)
					{
						// need to send an email to the customer with attachment of pdf.
						$this->load->emails_model();
						$invoice_template = $this->emails_model->get_template('invoice');

						if($invoice_template != "")
						{
							// need to send template based email to the real customer.
							$this->emails_model->send_email('invoice',$invoice_details,$invoice_template);
						}
					}
				}

			}
			else
			{
				set_alert('Error! Invoice not sent.');
			}
		}

		// need to hit the api's for staff call logs
		public function get_staff_call_logs_reports()
		{
			if(!is_staff_member())
			{
				access_denied('Call logs.');
			}

			// need to get the staff's extension.
			$ext_num = 0;
			$user_id = get_staff_user_id();

			if($user_id > 0)
			{
				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('staffid',$user_id);
				$staff_details = $this->db->get(db_prefix().'staff');

				if($staff_details->num_rows() > 0)
				{
					$staff_details = $staff_details->row();

					if($staff_details->extension > 0)
					{
						$ext_num = $staff_details->extension;
					}
				}
			}

			if($ext_num > 0)
			{
				// need to hit the API for Call Logs.
				$call_logs_data = hit_pbx_api_call_logs_for_staff(getaccesstoken(),$ext_num);

				if($call_logs_data['errcode'] == 0)
				{
					$this->response([
						'success' => true,
						'message' => 'Data Found.',
						'data'    => $call_logs_data['data']
					],200);
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Data not Found.'
					],400);
				}
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => 'Invalid Details.'
				],400);
			}
		}

		public function load_staff_db_call_logs()
		{
			if(!is_admin())
			{
				access_denied('Staff C all Logs Report.');
			}

			$userid = get_staff_user_id();

			if($userid > 0)
			{
				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('assigned',$userid);
				$db_call_logs = $this->db->get(db_prefix().'campaign_report');

				if($db_call_logs->num_rows() > 0)
				{
					// need to pass the data to the views.
					$this->response([
						'success'   => true,
						'message'   => 'Data Found.',
						'data'      => $db_call_logs->result(),
						'redirect'  => 'clients/call_staff_reports/?merge_db=yes'
 					],200);
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Data not Found.'
					],400);
				}
			}
		}

		public function get_team_data()
		{
			if(!is_admin())
			{
				access_denied();
			}

			$this->db->reset_query(); $this->db->cache_off();
			$this->db->where('team_id > ',0);
			$this->db->where('team_active',1);
			$team_data = $this->db->get(db_prefix().'teams');

			if($team_data->num_rows() > 0)
			{
				$this->response([
					'success' => true,
					'message' => 'Data Found.',
					'data'    => $team_data->result(),
					'i_total' => $team_data->num_rows()
 				],200);
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => 'Data not Found.'
				],400);
			}
		}


		public function get_team_details()
		{
			if(!is_admin())
			{
				access_denied('Team Details.');
			}

			$team_id = isset($this->input->post('team_id'))?intval($this->input->post('team_id')):0;

			if($team_id > 0)
			{
				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('team_id',$team_id);
				$team_details = $this->db->get(db_prefix().'teams');

				if($team_details->num_rows() > 0)
				{
					$this->response([
						'success' => true,
						'message' => 'Data Found.',
						'data'    => $team_details->row(),
						'i_total' => $team_details->num_rows()
					],200);
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Data not Found.'
					],400);
				}
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => 'Invalid Team Details.'
				],400);
			}
		}

		public function add_team_details()
		{
			if(!is_admin())
			{
				access_denied('Create Team.');
			}

			$_post_vars  = $this->input->post();

			if($_post_vars && $this->request_validations($_post_vars))
			{
				this->db->reset_query(); $this->db->cache_off();
				$this->db->insert(db_prefix().'teams');

				$insert_id = $this->db->insert_id();

				if($insert_id > 0)
				{

					// Need to update the staff's table for team id.
					$this->db->reset_query(); $this->db->cache_off();
					$this->db->where('staffid',$_post_vars['team_manager']);
					$this->db->update(db_prefix().'staff',array('team_id'=>$insert_id));

					$this->response([
						'success'   => true,
						'message'   => 'Data added.',
						'insert_id' => $insert_id
					],200);
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Error! Data not added.'
					],400);
				}
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => 'Invalid Details.'
				],400);
			}
		}

		public function edit_team_details()
		{
			if(!is_admin())
			{
				access_denied('Team Edit.');
			}

			$edit_id = isset($this->input->post('edit_id'))?intval($this->input->post('edit_id')):0;

			if($edit_id > 0)
			{
				$_post_vars = $this->input->post();

				if($_post_vars && $this->request_validations($_post_vars))
				{	
					// check the old team manager if it's not same than update the id's
					if($_post_vars['old_manager'] != $_post_vars['team_manager'])
					{
						$this->db->reset_query(); $this->db->cache_off();
						$this->db->where('staffid',$_post_vars['old_manager']);
						$this->db->update(db_prefix().'staff',array('team_id'=>0));

						$this->db->reset_query(); $this->db->cache_off();
						$this->db->where('staffid',$_post_vars['team_manager']);
						$this->db->update(db_prefix().'staff',array('team_id'=>$_post_vars['team_manager']));
					}

					$this->db->reset_query(); $this->db->cache_off();
					$this->db->where('team_id',$edit_id);
					$this->db->update(db_prefix().'teams',$_post_vars);
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Data not updated.'
					],400);
				}
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => 'Invalid Details.'
				],400);
			}
		}

		public function delete_team_details()
		{
			if(!is_admin())
			{
				access_denied('Team Details.');
			}

			$delete_id = isset($this->input->post('delete_id'))?intval($this->input->post('delete_id')):0;

			if($delete_id > 0)
			{
				// need to get the team data by id.
				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('team_id',$delete_id);
				$team_data = $this->db->get(db_prefix().'teams');

				if($team_data->num_rows() > 0)
				{
					$team_data = $team_data->row();
					$this->db->reset_query(); $this->db->cache_off();
					$this->db->where('staffid',$team_data['team_manager']);
					$this->db->update(db_prefix().'staff',array('team_id'=>0));
				}

				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('team_id',$delete_id);
				$this->db->delete(db_prefix().'teams');

				$affectedRows = $this->db->affected_rows();

				if($affectedRows > 0){
					$this->response([
						'success'   => true,
						'message'   => 'Data Deleted.',
						'delete_id' => $delete_id
					],200);
				}
				else
				{
					$this->response([
						'success' => false,
						'message' => 'Data not Deleted.'
					],400);
				}
			}
			else
			{
				$this->response([
					'success' => false,
					'message' => 'Invalid Details.'
				],400);
			}
		}

		public function show_team_members()
		{
			if(!is_admin())
			{
				access_denied('Team Members.');
			}

			$team_id = isset($this->input->post('team_id'))?intval($this->input->post('team_id')):0;

			if($team_id > 0)
			{
				$this->db->reset_query(); $this->db->cache_off();
				$this->db->where('team_id',$team_id);
				$team_data = $this->db->get(db_prefix().'teams');

				if($team_data->num_rows() > 0)
				{
					$team_data = $team_data->row();

					$this->db->reset_query(); $this->db->cache_off();
					$this->db->where('is_active', 1);
					$staff_data = $this->db->get(db_prefix().'staff');

					$staff_names = array();
					foreach($staff_data->result() as $staff)
					{
						$staff_names[$staff->staffid] = $staff->firstname.' '.$staff->lastname;
					}

					$this->response([
						'success'  	   => true,
						'message' 	   => 'Data Found.',
						'team_members' => $team_data,
						'staff_names'  => $staff_names
					],200);
				}


				$this->response([
					'success' => true,
					'message' => 'Data Found.'
				],200);
			}
			else
			{
				$this->response([

				],400);
			}
		}

	}
	
?>



























































