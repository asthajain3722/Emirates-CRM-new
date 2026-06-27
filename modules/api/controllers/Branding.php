<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Branding API Controller
 *
 * Read-only company-branding assets configured under Setup → Settings →
 * General. Returns the same `company_logo`, `company_logo_dark`, `favicon`
 * and `companyname` values that admin/settings/includes/general.php
 * renders, with each filename resolved to a fully-qualified URL under
 * `uploads/company/`.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Branding extends REST_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
    }

    /**
     * @api {get} api/branding/data Get Company Branding Assets
     * @apiName GetBranding
     * @apiGroup Branding
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiSuccess {String} companyname        Configured company name.
     * @apiSuccess {String} company_logo       Light logo URL (empty if none).
     * @apiSuccess {String} company_logo_dark  Dark logo URL (empty if none).
     * @apiSuccess {String} favicon            Favicon URL (empty if none).
     */
    public function data_get()
    {
        $this->response([
            'companyname'       => (string) get_option('companyname'),
            'company_logo'      => $this->_uploads_url(get_option('company_logo')),
            'company_logo_dark' => $this->_uploads_url(get_option('company_logo_dark')),
            'favicon'           => $this->_uploads_url(get_option('favicon')),
        ], REST_Controller::HTTP_OK);
    }

    private function _uploads_url($filename)
    {
        $filename = (string) $filename;
        return $filename === '' ? '' : base_url('uploads/company/' . $filename);
    }
}
