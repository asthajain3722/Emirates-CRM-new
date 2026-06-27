<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__.'/REST_Controller.php';

/**
 * Lead Reminders API Controller
 *
 * Handles CRUD operations for reminders attached to leads.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Lead_reminders extends REST_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        $this->load->model('misc_model');
        $this->load->model('leads_model');
    }

    private function assert_lead_access($lead_id)
    {
        if (!$this->leads_model->staff_can_access_lead($lead_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'You do not have permission to access this lead.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }
    }

    /**
     * @api {get} api/lead_reminders/data/:lead_id Get Lead Reminders
     * @apiName GetLeadReminders
     * @apiGroup Lead Reminders
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam  {Number} [lead_id] Optional lead unique ID. When omitted,
     *                              returns every lead reminder assigned to
     *                              the current staff member.
     *
     * @apiSuccess {Array} reminders Array of reminder objects.
     */
    public function data_get($lead_id = '')
    {
        // Run all access / permission checks first — those helpers fire
        // their own queries and would otherwise inherit the in-progress
        // join/where state and cause "Not unique table/alias" errors.
        $scoped_to_current_user = false;

        if ($lead_id !== '' && $lead_id !== null) {
            if (!is_numeric($lead_id)) {
                $this->response([
                    'status'  => FALSE,
                    'message' => 'Invalid Lead ID'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
            $this->assert_lead_access($lead_id);
            $empty_message = 'No reminders found for this lead';
        } else {
            $scoped_to_current_user = true;
            $empty_message = 'No reminders found for this user';
        }

        $staff_id = (int) get_staff_user_id();

        // Now build the data query in a fresh QB slate.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid = ' . db_prefix() . 'reminders.staff', 'left');
        $this->db->where('rel_type', 'lead');

        if ($scoped_to_current_user) {
            $this->db->where(db_prefix() . 'reminders.staff', $staff_id);
        } else {
            $this->db->where('rel_id', $lead_id);
        }

        // Keep latest reminders first.
        $this->db->order_by(db_prefix() . 'reminders.date', 'DESC');
        $reminders = $this->db->get(db_prefix() . 'reminders')->result_array();

        if ($reminders && count($reminders) > 0) {
            $this->response($reminders, REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => $empty_message
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {post} api/lead_reminders/data Add a Reminder to a Lead
     * @apiName PostLeadReminder
     * @apiGroup Lead Reminders
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} lead_id              Mandatory Lead unique ID.
     * @apiParam {String} date                 Mandatory Reminder date and time in Y-m-d H:i:s format.
     * @apiParam {Number} staff                Mandatory Staff ID to whom the reminder is assigned.
     * @apiParam {String} description          Mandatory Reminder description.
     * @apiParam {String} [notify_by_email]    Optional Set to "1" to send email notification.
     */
    public function data_post()
    {
        $this->form_validation->set_rules('lead_id', 'Lead ID', 'trim|required|numeric');
        $this->form_validation->set_rules('date', 'Date', 'trim|required');
        $this->form_validation->set_rules('staff', 'Staff', 'trim|required|numeric');
        $this->form_validation->set_rules('description', 'Description', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => FALSE,
                'error'   => $this->form_validation->error_array(),
                'message' => validation_errors()
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_lead_access($this->input->post('lead_id', TRUE));

        $data = [
            'rel_id'          => $this->input->post('lead_id', TRUE),
            'rel_type'        => 'lead',
            'date'            => $this->input->post('date', TRUE),
            'staff'           => $this->input->post('staff', TRUE),
            'description'     => $this->input->post('description', TRUE),
            'notify_by_email' => $this->input->post('notify_by_email', TRUE) ? 1 : 0,
        ];

        
        $output = $this->misc_model->add_reminder($data, $data['rel_id']);

        if ($output) {
          
            $this->response([
                'status'  => TRUE,
                'message' => 'Reminder added successfully.'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'Reminder add fail.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {delete} api/lead_reminders/data/:reminder_id Delete a Lead Reminder
     * @apiName DeleteLeadReminder
     * @apiGroup Lead Reminders
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam  {Number} reminder_id Reminder unique ID.
     */
    public function data_delete($reminder_id = '')
    {
        $reminder_id = $this->security->xss_clean($reminder_id);
        if (empty($reminder_id) || !is_numeric($reminder_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Reminder ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->db->select('rel_id, rel_type');
        $this->db->where('id', $reminder_id);
        $reminder = $this->db->get(db_prefix() . 'reminders')->row();
        if (!$reminder || $reminder->rel_type !== 'lead') {
            $this->response([
                'status'  => FALSE,
                'message' => 'Reminder not found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
        $this->assert_lead_access($reminder->rel_id);

        $output = $this->misc_model->delete_reminder($reminder_id);

        if ($output === TRUE) {
            $this->response([
                'status'  => TRUE,
                'message' => 'Reminder deleted successfully.'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'Reminder delete fail.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }
}
