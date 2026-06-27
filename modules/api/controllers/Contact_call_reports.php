<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Contact Call Reports API Controller
 *
 * Admin-only campaign-masking aggregates from `tblcampaign_report`.
 * Mirrors admin/Calllogs::contacts_call_reports(): per-staff totals
 * bucketed by `last_callstatus` (interested / not-interested / meeting /
 * reminder / no-answer / wrong-number) optionally scoped to a single
 * campaign, date range, or staff member.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Contact_call_reports extends REST_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        $this->load->model('staff_model');
        @error_reporting(0);
    }

    /**
     * @api {get} api/contact_call_reports/data Get Contact Call Reports
     * @apiName GetContactCallReports
     * @apiGroup Call Reports
     * @apiPermission admin
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID (must be admin).
     *
     * @apiParam {Number} [campaign_id] Optional campaign ID filter.
     * @apiParam {Number} [camapaign_id] Legacy typo accepted by admin UI.
     * @apiParam {Number} [extension]   Optional staff ID to scope the report
     *                                  to a single agent (named after the
     *                                  admin form field; not a Yeastar ext).
     * @apiParam {String} [sdate]       Optional start date Y-m-d.
     * @apiParam {String} [edate]       Optional end date Y-m-d.
     *
     * @apiSuccess {Array}  tbl_data       Per-staff aggregate rows.
     * @apiSuccess {String} tbl_data.username  Full staff name.
     * @apiSuccess {Number} tbl_data.t_calls   Total calls.
     * @apiSuccess {Number} tbl_data.i_calls   Interested (last_callstatus=3).
     * @apiSuccess {Number} tbl_data.ni_calls  Not interested (=17).
     * @apiSuccess {Number} tbl_data.m_calls   Meeting (=4).
     * @apiSuccess {Number} tbl_data.r_calls   Reminder (=13).
     * @apiSuccess {Number} tbl_data.no_calls  No answer (=16).
     * @apiSuccess {Number} tbl_data.w_calls   Wrong number (=0).
     * @apiSuccess {Array}  campaign_list  All campaigns (for filter UI).
     */
    public function data_get()
    {
        if (!is_admin()) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Only admin can access contact call reports.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        // Honour both the canonical and the legacy `camapaign_id` typo
        // that the admin form sends.
        $campaign_id = (int) $this->input->get('campaign_id', TRUE);
        if ($campaign_id <= 0) {
            $campaign_id = (int) $this->input->get('camapaign_id', TRUE);
        }
        $sdate     = (string) $this->input->get('sdate', TRUE);
        $edate     = (string) $this->input->get('edate', TRUE);
        $extension = (int) $this->input->get('extension', TRUE);

        if ($sdate !== '' && $edate !== '') {
            $start = date('Y-m-d H:i:s', strtotime($sdate . ' 00:00:00'));
            $end   = date('Y-m-d H:i:s', strtotime($edate . ' 23:59:59'));
        } else {
            $start = date('Y-m-d 00:00:00');
            $end   = date('Y-m-d 23:59:59');
        }

        $this->db->reset_query();
        $this->db->cache_off();
        $campaign_list = $this->db->get(db_prefix() . 'campaigns')->result();

        $staffs = $extension > 0
            ? $this->staff_model->get('', ['staffid' => $extension, 'active' => 1])
            : $this->staff_model->get('', ['active' => 1]);

        $tbl_data = [];
        foreach ($staffs as $staff) {
            if ((int) $staff['extension'] <= 0) {
                continue;
            }

            $tbl_data[] = [
                'username' => $staff['firstname'] . ' ' . $staff['lastname'],
                't_calls'  => $this->_count($staff['staffid'], $campaign_id, $start, $end, NULL),
                'i_calls'  => $this->_count($staff['staffid'], $campaign_id, $start, $end, 3),
                'ni_calls' => $this->_count($staff['staffid'], $campaign_id, $start, $end, 17),
                'm_calls'  => $this->_count($staff['staffid'], $campaign_id, $start, $end, 4),
                'r_calls'  => $this->_count($staff['staffid'], $campaign_id, $start, $end, 13),
                'no_calls' => $this->_count($staff['staffid'], $campaign_id, $start, $end, 16),
                'w_calls'  => $this->_count($staff['staffid'], $campaign_id, $start, $end, 0),
            ];
        }

        $this->response([
            'tbl_data'      => $tbl_data,
            'campaign_list' => $campaign_list,
        ], REST_Controller::HTTP_OK);
    }

    private function _count($staff_id, $campaign_id, $start, $end, $status)
    {
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('last_calldate >=', $start);
        $this->db->where('last_calldate <=', $end);
        $this->db->where('assigned', $staff_id);
        if ($campaign_id > 0) {
            $this->db->where('campaign_id', $campaign_id);
        }
        if ($status !== NULL) {
            $this->db->where('last_callstatus', $status);
        }
        return (int) $this->db->count_all_results(db_prefix() . 'campaign_report');
    }
}
