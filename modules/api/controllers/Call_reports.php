<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Call Reports API Controller
 *
 * Returns Yeastar `ext_call_statistics` rows. Admins may filter by any
 * extension or team; non-admin staff are auto-scoped to their own
 * extension. Mirrors admin/Calllogs::call_reports().
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Call_reports extends REST_Controller
{
    const YEASTAR_BASE = 'https://agre.ras.yeastar.com/openapi/v1.0';

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        $this->load->model('staff_model');
        @error_reporting(0);
    }

    /**
     * @api {get} api/call_reports/data Get Call Reports
     * @apiName GetCallReports
     * @apiGroup Call Reports
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {String} [sdate] Optional start date Y-m-d (defaults to today).
     * @apiParam {String} [edate] Optional end date Y-m-d (defaults to today).
     * @apiParam {String} [ctype] Optional Yeastar communication_type filter.
     * @apiParam {Number} [ext]   Admin-only: filter by single extension.
     * @apiParam {String} [team]  Admin-only: comma-separated staff IDs.
     *
     * @apiSuccess {Array}  call_report_data ext_call_statistics rows
     *                      (`answered_calls`, `no_answer_calls`,
     *                      `busy_calls`, `failed_calls`, ...).
     * @apiSuccess {Object} staff_name       Map of extension → name.
     * @apiSuccess {Object} staff_id         Map of extension → staff ID.
     */
    public function data_get()
    {
        $sdate = (string) $this->input->get('sdate', TRUE);
        $edate = (string) $this->input->get('edate', TRUE);
        $ctype = (string) $this->input->get('ctype', TRUE);

        // Admin can filter by any ext / team. Staff can't override scope —
        // their own extension is forced.
        if (is_admin()) {
            $extension = (int) $this->input->get('ext', TRUE);
            $team      = (string) $this->input->get('team', TRUE);
        } else {
            $extension = (int) get_staff_extension_number();
            $team      = '';
            if ($extension <= 0) {
                $this->response([
                    'status'  => FALSE,
                    'message' => 'You do not have an extension number assigned.'
                ], REST_Controller::HTTP_FORBIDDEN);
            }
        }

        $params = '&type=extcallstatistics';

        if ($sdate !== '' && $edate !== '') {
            $start = date('m/d/Y H:i:s', strtotime($sdate . ' 00:00:00'));
            $end   = date('m/d/Y H:i:s', strtotime($edate . ' 23:59:59'));
        } else {
            $start = date('m/d/Y 00:00:00');
            $end   = date('m/d/Y 23:59:59');
        }
        $params .= '&start_time=' . $start . '&end_time=' . $end;

        $token = $this->_get_yeastar_access_token();
        if ($token === '') {
            $this->response([
                'status'  => FALSE,
                'message' => 'Unable to acquire Yeastar access token.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }

        // Resolve ext_id_list — same fall-throughs as admin/Calllogs::call_reports().
        if ($extension === 0 && $team === '') {
            $menu   = $this->_yeastar_get(self::YEASTAR_BASE . '/system/get_menuoptions?access_token=' . $token . '&menu=ext_group');
            $ext_id = isset($menu['data'][0]['value']) ? $menu['data'][0]['value'] : 1;
            $params .= '&ext_id_list=' . $ext_id;
        } elseif ($team !== '') {
            $menu = $this->_yeastar_get(self::YEASTAR_BASE . '/system/get_menuoptions?access_token=' . $token . '&menu=extension');

            $team_arr = explode(',', $team);
            $team_ext = [];
            foreach ($team_arr as $t) {
                $team_ext[] = get_staff_extension_number_by_id($t);
            }

            $ext_id_list = [];
            if (!empty($menu['data']) && is_array($menu['data'])) {
                foreach ($menu['data'] as $d) {
                    if (in_array($d['text'], $team_ext, TRUE)) {
                        $ext_id_list[] = $d['value'];
                    }
                }
            }
            $params .= '&ext_id_list=' . implode(',', $ext_id_list);
        } else {
            $menu   = $this->_yeastar_get(self::YEASTAR_BASE . '/system/get_menuoptions?access_token=' . $token . '&menu=extension');
            $ext_id = 1;
            if (!empty($menu['data']) && is_array($menu['data'])) {
                foreach ($menu['data'] as $d) {
                    if ((string) $d['text'] === (string) $extension) {
                        $ext_id = $d['value'];
                        break;
                    }
                }
            }
            $params .= '&ext_id_list=' . $ext_id;
        }

        if ($ctype !== '') {
            $params .= '&communication_type=' . $ctype;
        }

        $url  = str_replace(' ', '%20', self::YEASTAR_BASE . '/call_report/list?access_token=' . $token . $params);
        $resp = $this->_yeastar_get($url);
        $maps = $this->_build_extension_maps();

        $this->response([
            'call_report_data' => isset($resp['ext_call_statistics_list']) ? $resp['ext_call_statistics_list'] : [],
            'staff_name'       => $maps['name'],
            'staff_id'         => $maps['staffid'],
        ], REST_Controller::HTTP_OK);
    }

    // ────────────────────────────────────────────────────────────
    // Yeastar token + cURL helpers (private, replicated from
    // AdminController::getAccessToken so REST_Controller doesn't depend
    // on the admin session).
    // ────────────────────────────────────────────────────────────

    private function _get_yeastar_access_token()
    {
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('id', 1);
        $row = $this->db->get(db_prefix() . 'api_accesstoken')->row();
        if (!$row) {
            return '';
        }

        $now = date('Y-m-d H:i:s');
        if ($now <= date('Y-m-d H:i:s', strtotime($row->access_expiry))) {
            return $row->access_token;
        }

        if ($now <= date('Y-m-d H:i:s', strtotime($row->refresh_token))) {
            $resp = $this->_yeastar_post(
                self::YEASTAR_BASE . '/refresh_token',
                json_encode(['refresh_token' => $row->refresh_token])
            );
            if (is_array($resp) && !empty($resp['access_token'])) {
                $this->_persist_token($resp);
                return $resp['access_token'];
            }
        }

        $resp = $this->_yeastar_post(
            self::YEASTAR_BASE . '/get_token',
            json_encode([
                'username' => 'WpFB1nl3cVSF1hGtCd4NEmN3ivnKtw3t',
                'password' => '6griP5FpzSQyxdIV2h2pf0ksGs9Hqmts',
            ])
        );
        if (!is_array($resp) || empty($resp['access_token'])) {
            return '';
        }
        $this->_persist_token($resp);
        return $resp['access_token'];
    }

    private function _persist_token(array $resp)
    {
        $this->db->where('id', 1);
        $this->db->update(db_prefix() . 'api_accesstoken', [
            'access_token'   => $resp['access_token'],
            'access_expiry'  => date('Y-m-d H:i:s', strtotime('+25 minutes')),
            'refresh_token'  => $resp['refresh_token'],
            'refresh_expiry' => date('Y-m-d H:i:s', strtotime('+24 hours')),
        ]);
    }

    private function _yeastar_get($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        $body = curl_exec($ch);
        curl_close($ch);
        return json_decode($body, TRUE);
    }

    private function _yeastar_post($url, $json_body)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_body);
        $body = curl_exec($ch);
        curl_close($ch);
        return json_decode($body, TRUE);
    }

    private function _build_extension_maps()
    {
        $staff = $this->staff_model->get('', ['active' => 1]);
        $name  = [];
        $sid   = [];
        foreach ($staff as $s) {
            $ext        = $s['extension'];
            $name[$ext] = $s['firstname'] . ' ' . $s['lastname'];
            $sid[$ext]  = $s['staffid'];
        }
        return ['name' => $name, 'staffid' => $sid];
    }
}
