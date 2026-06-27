<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

class Db_leads_bulk_assign extends REST_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('db_leads_model');
    }

    /**
     * @api {post} api/db_leads/bulk_assign Bulk-assign DB leads to a staff member
     * @apiName BulkAssignDbLeads
     * @apiGroup DB Lead
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID (must be admin).
     *
     * @apiParam {Number}   assigned       Mandatory. Staff ID to assign the leads to.
     * @apiParam {Number[]} db_lead_ids    Mandatory. Array of DB lead IDs (or comma-separated string).
     *
     * @apiSuccess {Boolean} status        Request status.
     * @apiSuccess {Number}  total_updated Number of DB leads whose `assigned` was actually changed.
     */
    public function data_post()
    {
        if (!is_admin()) {
            $this->response([
                'status' => FALSE,
                'message' => 'Only admin staff may bulk-assign DB leads.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        $assigned = $this->input->post('assigned', TRUE);
        $lead_ids = $this->input->post('db_lead_ids', TRUE);
        if ($lead_ids === NULL || $lead_ids === '') {
            // Allow `lead_ids` as an alias for parity with /api/leads.
            $lead_ids = $this->input->post('lead_ids', TRUE);
        }

        if ($assigned === NULL || $assigned === '' || !is_numeric($assigned) || (int) $assigned <= 0) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid `assigned` staff ID.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }
        $assigned = (int) $assigned;

        if (is_string($lead_ids)) {
            $lead_ids = array_filter(array_map('trim', explode(',', $lead_ids)));
        }
        if (!is_array($lead_ids) || empty($lead_ids)) {
            $this->response([
                'status' => FALSE,
                'message' => '`db_lead_ids` is required (array or comma-separated list).'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $valid_ids = [];
        foreach ($lead_ids as $lid) {
            $lid = (int) $lid;
            if ($lid > 0) {
                $valid_ids[] = $lid;
            }
        }
        $valid_ids = array_values(array_unique($valid_ids));
        if (empty($valid_ids)) {
            $this->response([
                'status' => FALSE,
                'message' => 'No valid DB lead IDs provided.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $this->db->where('staffid', $assigned);
        $this->db->where('active', 1);
        $assignee = $this->db->get(db_prefix() . 'staff')->row();
        if (!$assignee) {
            $this->response([
                'status' => FALSE,
                'message' => 'Target staff is not an active user.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        // Mirror admin/Db_leads::bulk_action — when assigning we also clear
        // the campaign link and stamp last_status_change.
        $this->db->where_in('id', $valid_ids);
        $this->db->update(db_prefix() . 'db_leads', [
            'assigned' => $assigned,
            'campaign_id' => 0,
            'last_status_change' => date('Y-m-d H:i:s'),
        ]);
        $total_updated = (int) $this->db->affected_rows();

        $this->response([
            'status' => TRUE,
            'message' => $total_updated . ' DB lead(s) reassigned to ' . $assignee->firstname . ' ' . $assignee->lastname . '.',
            'total_updated' => $total_updated,
            'assigned' => $assigned,
        ], REST_Controller::HTTP_OK);
    }
}
