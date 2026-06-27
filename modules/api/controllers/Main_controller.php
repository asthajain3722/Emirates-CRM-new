<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Main_controller extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        // echo 1;die;
        
        $this->load->model('Authentication_model');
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
                $email    = $this->input->post('email');
                $password = $this->input->post('password', false);
                $remember = $this->input->post('remember');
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
                            'success' => 1,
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
                            'success' => 1,
                            'message' => 'Invalid Username'
                        ]);
                        exit;
                }
                
                if ($data->active == 0) {
                    log_activity('Inactive User Tried to Login [Email: ' . $email . ', Is Staff Member: Yes, IP: ' . $ip . ']');
                    
                    echo json_encode([
                        'code' => 400,
                        'success' => 1,
                        'message' => _l('admin_auth_inactive_account')
                    ]);
                    exit;
                }

                // is logged in
                // maybe_redirect_to_previous_url();
                log_activity('User Successfully Logged In [User Id: ' . $data->staffid . ', Is Staff Member: Yes, IP: ' . $ip . ']');
                
                echo json_encode([
                    'code' => 200,
                    'success' => 0,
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
            'success' => 1,
            'message' => 'Invalid Data.'
        ]);
        exit;
    }

}

?>