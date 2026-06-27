<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__.'/REST_Controller.php';

/**
 * Lead Call Feedback API Controller
 *
 * Handles reading and creating call feedback entries for leads.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Lead_callfeedback extends REST_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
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
     * @api {get} api/lead_callfeedback/data/:lead_id Get Lead Call Feedbacks
     * @apiName GetLeadCallFeedback
     * @apiGroup Lead Call Feedback
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam  {Number} lead_id Lead unique ID.
     *
     * @apiSuccess {Array} call_feedbacks Array of call feedback objects for the given lead.
     */
    public function data_get($lead_id = '')
    {
        if (empty($lead_id) || !is_numeric($lead_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Lead ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_lead_access($lead_id);

        $call_feedbacks = $this->leads_model->get_callfeedbacks($lead_id);

        if ($call_feedbacks && count($call_feedbacks) > 0) {
            $this->response($call_feedbacks, REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'No call feedbacks found for this lead'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {post} api/lead_callfeedback/data Add Call Feedback to a Lead
     * @apiName PostLeadCallFeedback
     * @apiGroup Lead Call Feedback
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} lead_id              Mandatory Lead unique ID.
     * @apiParam {Number} feedback_status      Mandatory Status ID representing the call outcome.
     * @apiParam {String} feedback_notes       Mandatory Feedback notes/description about the call.
     */
    public function data_post()
    {
        $this->form_validation->set_rules('lead_id', 'Lead ID', 'trim|required|numeric');
        $this->form_validation->set_rules('feedback_status', 'Feedback Status', 'trim|required|numeric');
        $this->form_validation->set_rules('feedback_notes', 'Feedback Notes', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => FALSE,
                'error'   => $this->form_validation->error_array(),
                'message' => validation_errors()
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $lead_id       = $this->input->post('lead_id', TRUE);

        $this->assert_lead_access($lead_id);

        $feedback_data = [
            'lead_id'          => $lead_id,
            'feedback_status'  => $this->input->post('feedback_status', TRUE),
            'feedback_notes'   => $this->input->post('feedback_notes', TRUE),
            'addedfrom'        => get_staff_user_id(),
            'created_datetime' => date('Y-m-d H:i:s'),
        ];

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->insert(db_prefix() . 'call_feedback', $feedback_data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            $not_additional_data = serialize([
                get_staff_full_name(get_staff_user_id()),
            ]);
            $this->leads_model->log_lead_activity($lead_id, 'not_lead_activity_made_call', false, $not_additional_data);

            $this->response([
                'status'      => TRUE,
                'message'     => 'Call feedback added successfully.',
                'feedback_id' => $insert_id
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'Call feedback add fail.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }
}
