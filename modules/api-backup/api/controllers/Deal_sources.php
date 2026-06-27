<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Deal Sources API Controller
 *
 * Read-only lookup endpoint that returns available deal sources from
 * tbldeals_sources — used to populate source dropdowns on deal forms.
 */
class Deal_sources extends REST_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('deals_model');
    }

    /**
     * @api {get} api/deal_sources/data Get Deal Source Options
     * @apiName GetDealSources
     * @apiGroup Deal Source
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiSuccess {Array} sources Array of deal source rows.
     */
    public function data_get()
    {
        $sources = $this->deals_model->get_source();

        if (empty($sources)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->response($sources, REST_Controller::HTTP_OK);
    }
}
