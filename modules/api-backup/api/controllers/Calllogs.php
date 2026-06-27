<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Call Logs API Controller
 *
 * Returns Yeastar CDR rows. Admins see every call; non-admin staff are
 * automatically scoped to their own extension number — the `ext` query
 * filter is ignored for staff. Mirrors the data shape that
 * admin/Calllogs::index() and ::staff_call_logs_reports() pass to the
 * call-log views.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Calllogs extends REST_Controller
{
    /** Yeastar OpenAPI base URL — same host the admin controller targets. */
    const YEASTAR_BASE = 'https://agre.ras.yeastar.com/openapi/v1.0';

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        $this->load->model('staff_model');
        @error_reporting(0);
    }

    /**
     * @api {get} api/calllogs/data Get Call Logs (Yeastar CDR)
     * @apiName GetCallLogs
     * @apiGroup Call Logs
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {Number} [ext]    Admin-only: filter by `call_from` extension.
     * @apiParam {String} [sdate]  Optional start date Y-m-d.
     * @apiParam {String} [edate]  Optional end date Y-m-d.
     * @apiParam {String} [status] Optional Yeastar call status.
     *
     * @apiSuccess {Array}  call_logs_data Yeastar CDR rows (`call_type`, `disposition`, `dod_number`, `time`, `call_from`, `call_to`, `duration`, `talk_duration`, ...).
     * @apiSuccess {Number} total_calls    Total number of calls reported by Yeastar.
     * @apiSuccess {Object} staff_name     Map of extension → "First Last".
     */
    public function data_get()
    {
        $sdate  = (string) $this->input->get('sdate', TRUE);
        $edate  = (string) $this->input->get('edate', TRUE);
        $status = (string) $this->input->get('status', TRUE);

        // Admin can filter by any extension. Staff are force-scoped to
        // their own extension, no exception.
        if (is_admin()) {
            $extension = (int) $this->input->get('ext', TRUE);
        } else {
            $extension = (int) get_staff_extension_number();
            if ($extension <= 0) {
                $this->response([
                    'status'  => FALSE,
                    'message' => 'You do not have an extension number assigned.'
                ], REST_Controller::HTTP_FORBIDDEN);
            }
        }

        $token = $this->_get_yeastar_access_token();
        if ($token === '') {
            $this->response([
                'status'  => FALSE,
                'message' => 'Unable to acquire Yeastar access token.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }

        $base = self::YEASTAR_BASE;

        // No filters at all → use cdr/list. Otherwise → cdr/search with the
        // composed query string. Same branching as admin/Calllogs::index().
        if ($extension === 0 && $sdate === '' && $edate === '' && $status === '') {
            $url = $base . '/cdr/list?access_token=' . $token . '&sort_by=id&order_by=desc';
        } else {
            $params = '';
            if ($extension > 0) {
                $params .= '&call_from=' . $extension;
            }
            if ($sdate !== '' && $edate !== '') {
                $start  = date('m/d/Y H:i:s', strtotime($sdate . ' 00:00:00'));
                $end    = date('m/d/Y H:i:s', strtotime($edate . ' 23:59:59'));
                $params .= '&start_time=' . $start . '&end_time=' . $end;
            }
            if ($status !== '') {
                $params .= '&status=' . $status;
            }

            $url = $params !== ''
                ? $base . '/cdr/search?access_token=' . $token . $params
                : $base . '/cdr/list?access_token=' . $token . '&sort_by=id&order_by=desc';
        }

        $decoded = $this->_yeastar_get(str_replace(' ', '%20', $url));
        $decoded = is_array($decoded) ? $decoded : [];

        $this->response([
            'call_logs_data' => isset($decoded['data']) ? $decoded['data'] : [],
            'total_calls'    => isset($decoded['total_number']) ? (int) $decoded['total_number'] : 0,
            'staff_name'     => $this->_build_extension_name_map(),
        ], REST_Controller::HTTP_OK);
    }

    // ────────────────────────────────────────────────────────────
    // Yeastar access-token + cURL helpers (replicated from
    // AdminController::getAccessToken so REST_Controller can use them
    // without depending on the admin session).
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

        // Refresh first.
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

        // Full login.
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

    private function _build_extension_name_map()
    {
        $staff = $this->staff_model->get('', ['active' => 1]);
        $name  = [];
        foreach ($staff as $s) {
            $name[$s['extension']] = $s['firstname'] . ' ' . $s['lastname'];
        }
        return $name;
    }
}
