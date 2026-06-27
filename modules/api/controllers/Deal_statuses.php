<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Deal Statuses API Controller
 *
 * Read-only lookup endpoint that returns available deal statuses from
 * tbldeals_statuses — used to populate status dropdowns on deal forms.
 */
class Deal_statuses extends REST_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('deals_model');
    }

    /**
     * @api {get} api/deal_statuses/data Get Deal Status Options
     * @apiName GetDealStatuses
     * @apiGroup Deal Status
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiSuccess {Array} statuses Array of deal status rows.
     */
    public function data_get()
    {
        $statuses = $this->deals_model->get_status();

        if (empty($statuses)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->response($statuses, REST_Controller::HTTP_OK);
    }
}
