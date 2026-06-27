<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Deal Classifications API Controller
 *
 * Read-only lookup endpoint that returns available deal classifications
 * from tbldeals_classifications — used to populate classification
 * dropdowns on deal forms.
 */
class Deal_classifications extends REST_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('deals_model');
    }

    /**
     * @api {get} api/deal_classifications/data Get Deal Classification Options
     * @apiName GetDealClassifications
     * @apiGroup Deal Classification
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiSuccess {Array} classifications Array of deal classification rows.
     */
    public function data_get()
    {
        $classifications = $this->deals_model->get_classification();

        if (empty($classifications)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->response($classifications, REST_Controller::HTTP_OK);
    }
}
