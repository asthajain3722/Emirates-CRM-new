<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Call Recordings API Controller
 *
 * Fetches a Yeastar-signed download URL for a given CDR row id. Mirrors
 * admin/Calllogs::load_callrecording(). Open to any authenticated staff —
 * the recording id itself is the access secret (callers can only have
 * obtained one from /api/calllogs/data, which is staff-scoped already).
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Call_recordings extends REST_Controller
{
    const YEASTAR_BASE = 'https://agre.ras.yeastar.com/openapi/v1.0';

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        @error_reporting(0);
    }

    /**
     * @api {post} api/call_recordings/data Get a Call Recording Download URL
     * @apiName GetCallRecording
     * @apiGroup Call Recording
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {Number} id Yeastar CDR row ID.
     *
     * @apiSuccess {String} download_resource_url Yeastar-signed download URL.
     * @apiSuccess {String} access_token          The current Yeastar access token (the URL needs it).
     */
    public function data_post()
    {
        $id = (int) $this->input->post('id', TRUE);
        if ($id <= 0) {
            $this->response([
                'status'  => FALSE,
                'message' => '`id` is required.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $token = $this->_get_yeastar_access_token();
        if ($token === '') {
            $this->response([
                'status'  => FALSE,
                'message' => 'Unable to acquire Yeastar access token.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }

        $url  = self::YEASTAR_BASE . '/recording/download?access_token=' . $token . '&id=' . $id;
        $resp = $this->_yeastar_get($url);

        if (is_array($resp) && isset($resp['errcode']) && (int) $resp['errcode'] === 0) {
            $this->response([
                'status'                => TRUE,
                'download_resource_url' => $resp['download_resource_url'],
                'access_token'          => $token,
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'  => FALSE,
            'message' => isset($resp['errmsg']) ? $resp['errmsg'] : 'Unable to fetch recording.',
        ], REST_Controller::HTTP_NOT_FOUND);
    }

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
}
