<?php
 
defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__.'/REST_Controller.php';
 
/**
* Staff API Login Controller
*
* The shared API access token (Authorization header) is validated by
* REST_Controller against tbluser_api on every request, including this
* one. On successful email/password check against tblstaff, this endpoint
* returns the staffid; clients must then echo it back as the X-User-Id
* header on subsequent API calls so staff context is resolved.
*
* @package         CodeIgniter
* @subpackage      Rest Server
* @category        Controller
*/
class Login extends REST_Controller {
 
    function __construct()
    {
        parent::__construct();
    }
 
    /**
     * @api {post} api/login/data Staff Login
     * @apiName StaffLogin
     * @apiGroup Auth
     *
     * @apiHeader {String} Authorization Shared API access token (from tbluser_api).
     *
     * @apiParam {String} email    Staff email address.
     * @apiParam {String} password Staff password.
     *
     * @apiSuccess {Boolean} status  Request status.
     * @apiSuccess {Number}  user_id Resolved tblstaff.staffid to send back as X-User-Id.
     * @apiSuccess {Object}  staff   Authenticated staff record (without password).
     */
    public function data_post()
    {
        // Accept JSON bodies in addition to form-encoded POST.
        $raw  = file_get_contents('php://input');
        $json = json_decode($raw, true);
        if (is_array($json)) {
            $_POST = array_merge($_POST, $json);
            $this->form_validation->set_data($_POST);
        }
 
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');
 
        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => FALSE,
                'error'   => $this->form_validation->error_array(),
                'message' => validation_errors()
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
 
        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);
 
        $this->db->where('email', $email);
        $staff = $this->db->get(db_prefix() . 'staff')->row();
 
        if (!$staff) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid credentials.'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
 
        if (!app_hasher()->CheckPassword($password, $staff->password)) {
            hooks()->do_action('failed_login_attempt', [
                'user'            => $staff,
                'is_staff_member' => true,
            ]);
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid credentials.'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
 
        if ((int) $staff->active !== 1) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Account is inactive.'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
 
        $this->db->where('staffid', $staff->staffid);
        $this->db->update(db_prefix() . 'staff', ['last_login' => date('Y-m-d H:i:s')]);
 
        unset($staff->password, $staff->new_pass_key, $staff->new_pass_key_requested);
 
        $this->response([
            'status'  => TRUE,
            'user_id' => (int) $staff->staffid,
            'staff'   => $staff,
        ], REST_Controller::HTTP_OK);
    }
 
    /**
     * @api {delete} api/login/data Staff Logout
     * @apiName StaffLogout
     * @apiGroup Auth
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiDescription The shared API token cannot be invalidated per-staff
     *                 server-side, so logout is effectively a client-side
     *                 action (discard the token + user_id). This endpoint
     *                 simply acknowledges the logout intent.
     */
    public function data_delete()
    {
        $this->session->unset_userdata(['staff_user_id', 'staff_logged_in', 'staff_user_name']);
 
        $this->response([
            'status'  => TRUE,
            'message' => 'Logged out. Discard the token and user_id client-side.'
        ], REST_Controller::HTTP_OK);
    }
}