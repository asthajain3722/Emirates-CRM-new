<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__.'/REST_Controller.php';

/**
 * Lead Activity Log API Controller
 *
 * Handles reading and appending to a lead's activity log.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Lead_activity extends REST_Controller {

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
     * @api {get} api/lead_activity/data/:lead_id Get Lead Activity Log
     * @apiName GetLeadActivityLog
     * @apiGroup Lead Activity
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam  {Number} lead_id Lead unique ID.
     *
     * @apiSuccess {Array} activity_log Array of activity log entries for the given lead.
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

        // Return latest activity first for API consumers.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('leadid', (int) $lead_id);
        $this->db->order_by('date', 'DESC');
        $activity_log = $this->db->get(db_prefix() . 'lead_activity_log')->result_array();

        if ($activity_log && count($activity_log) > 0) {
            $this->response($activity_log, REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'No activity log found for this lead'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {post} api/lead_activity/data Add a Custom Activity Log Entry to a Lead
     * @apiName PostLeadActivity
     * @apiGroup Lead Activity
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} lead_id      Mandatory Lead unique ID.
     * @apiParam {String} activity     Mandatory Custom activity description/message to log.
     */
    public function data_post()
    {
        $this->form_validation->set_rules('lead_id', 'Lead ID', 'trim|required|numeric');
        $this->form_validation->set_rules('activity', 'Activity', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => FALSE,
                'error'   => $this->form_validation->error_array(),
                'message' => validation_errors()
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $lead_id  = $this->input->post('lead_id', TRUE);
        $activity = $this->input->post('activity', TRUE);

        $this->assert_lead_access($lead_id);

        $aId = $this->leads_model->log_lead_activity($lead_id, $activity);

        if ($aId) {
            $this->db->where('id', $aId);
            $this->db->update(db_prefix() . 'lead_activity_log', ['custom_activity' => 1]);

            $this->response([
                'status'  => TRUE,
                'message' => 'Activity logged successfully.'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'Activity log fail.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {put} api/lead_activity/data/:activity_id Edit a Custom Lead Activity Entry
     * @apiName PutLeadActivity
     * @apiGroup Lead Activity
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {Number} activity_id Activity log row ID.
     * @apiParam {String} description New description (also accepts `activity`).
     *
     * @apiDescription Only entries flagged `custom_activity = 1` (user-entered)
     *                 may be edited; system-generated events are immutable.
     */
    public function data_put($activity_id = '')
    {
        if (empty($activity_id) || !is_numeric($activity_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Activity ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->db->where('id', (int) $activity_id);
        $activity = $this->db->get(db_prefix() . 'lead_activity_log')->row();
        if (!$activity) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Activity not found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_lead_access($activity->leadid);

        // Parse JSON / urlencoded / multipart PUT body. PHP doesn't populate
        // $_POST for PUT multipart, so handle that case explicitly.
        $content_type = (string) $this->input->server('CONTENT_TYPE', TRUE);
        $raw          = file_get_contents("php://input");
        $parsed       = [];

        if (stripos($content_type, 'application/json') !== false) {
            $decoded = json_decode($this->security->xss_clean($raw), true);
            $parsed  = is_array($decoded) ? $decoded : [];
        } elseif (stripos($content_type, 'multipart/form-data') !== false) {
            $parsed = $this->_parse_multipart_body($raw, $content_type);
        } else {
            parse_str($raw, $parsed);
        }

        $description = isset($parsed['description']) ? $parsed['description']
            : (isset($parsed['activity']) ? $parsed['activity'] : '');
        $description = trim((string) $description);

        if ($description === '') {
            $this->response([
                'status'  => FALSE,
                'message' => '`description` is required.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $this->db->where('id', (int) $activity_id);
        $this->db->update(db_prefix() . 'lead_activity_log', [
            'description' => $description,
        ]);

        $this->response([
            'status'  => TRUE,
            'message' => 'Activity updated successfully.'
        ], REST_Controller::HTTP_OK);
    }

    /**
     * @api {delete} api/lead_activity/data/:activity_id Delete a Custom Lead Activity Entry
     * @apiName DeleteLeadActivity
     * @apiGroup Lead Activity
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     * @apiParam  {Number} activity_id Activity log row ID.
     *
     * @apiDescription Only entries flagged `custom_activity = 1` (user-entered)
     *                 may be deleted.
     */
    public function data_delete($activity_id = '')
    {
        if (empty($activity_id) || !is_numeric($activity_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Activity ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->db->where('id', (int) $activity_id);
        $activity = $this->db->get(db_prefix() . 'lead_activity_log')->row();
        if (!$activity) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Activity not found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_lead_access($activity->leadid);

        $this->db->where('id', (int) $activity_id);
        $this->db->delete(db_prefix() . 'lead_activity_log');

        $this->response([
            'status'  => TRUE,
            'message' => 'Activity deleted successfully.'
        ], REST_Controller::HTTP_OK);
    }

    /**
     * Parse a multipart/form-data body into an associative array. PHP
     * doesn't populate $_POST for PUT multipart bodies, so handle the
     * extraction manually. File parts are skipped — this endpoint only
     * needs simple text fields.
     */
    private function _parse_multipart_body($body, $content_type)
    {
        if (!preg_match('/boundary="?([^";\s]+)"?/', $content_type, $bm)) {
            return [];
        }
        $boundary = $bm[1];
        $parts    = preg_split('/--' . preg_quote($boundary, '/') . '(--)?/', $body);

        array_shift($parts);
        array_pop($parts);

        $data = [];
        foreach ($parts as $part) {
            $part = ltrim($part, "\r\n");
            if (!preg_match('/name="([^"]+)"/', $part, $nm)) {
                continue;
            }
            if (preg_match('/filename="/', $part)) {
                continue;
            }
            $pieces = preg_split("/\r?\n\r?\n/", $part, 2);
            if (count($pieces) === 2) {
                $data[$nm[1]] = rtrim($pieces[1], "\r\n");
            }
        }
        return $data;
    }
}
