<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Lead Call Logs API Controller
 *
 * Reads the local tblcall_log table for a given lead. Each row carries
 * `id`, `leadid`, `staffid`, `date`, `duration`, `rel_type`, `recording_link`.
 * Joined to tblstaff so the response includes the calling staff's full name.
 *
 * Access is gated on lead access — admin / view permission / owner /
 * assignee / public — via leads_model::staff_can_access_lead().
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Lead_call_logs extends REST_Controller
{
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
     * @api {get} api/lead_call_logs/data/:lead_id Get Local Call Logs for a Lead
     * @apiName GetLeadCallLogs
     * @apiGroup Lead Call Logs
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam  {Number} lead_id Lead unique ID.
     *
     * @apiSuccess {Array} call_logs Array of `tblcall_log` rows joined to staff.
     *                                Fields: `id`, `leadid`, `staffid`, `date`,
     *                                `duration`, `rel_type`, `recording_link`,
     *                                `staff_name`.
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

        $log_t   = db_prefix() . 'call_log';
        $staff_t = db_prefix() . 'staff';

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->select(
            $log_t . '.*, ' .
            $staff_t . '.firstname AS staff_firstname, ' .
            $staff_t . '.lastname AS staff_lastname'
        );
        $this->db->from($log_t);
        $this->db->join($staff_t, $staff_t . '.staffid = ' . $log_t . '.staffid', 'left');
        $this->db->where($log_t . '.leadid', (int) $lead_id);
        $this->db->where($log_t . '.rel_type', 'lead');
        $this->db->order_by($log_t . '.date', 'DESC');

        $rows = $this->db->get()->result_array();

        foreach ($rows as &$row) {
            $first = isset($row['staff_firstname']) ? trim($row['staff_firstname']) : '';
            $last  = isset($row['staff_lastname'])  ? trim($row['staff_lastname'])  : '';
            $row['staff_name'] = trim($first . ' ' . $last);
            unset($row['staff_firstname'], $row['staff_lastname']);
        }
        unset($row);

        if ($rows && count($rows) > 0) {
            $this->response([
                'call_logs' => $rows,
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'    => FALSE,
            'message'   => 'No call logs found for this lead.',
            'call_logs' => [],
        ], REST_Controller::HTTP_NOT_FOUND);
    }
}
