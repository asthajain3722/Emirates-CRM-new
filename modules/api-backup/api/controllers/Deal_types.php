<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Deal Types API Controller
 *
 * Read-only lookup endpoint that returns available deal types from
 * tbldeals_types — used to populate type dropdowns on deal forms.
 */
class Deal_types extends REST_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('deals_model');
    }

    /**
     * @api {get} api/deal_types/data Get Deal Type Options
     * @apiName GetDealTypes
     * @apiGroup Deal Type
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiSuccess {Array} types Array of deal type rows.
     */
    public function data_get()
    {
        $types = $this->deals_model->get_type();

        if (empty($types)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->response($types, REST_Controller::HTTP_OK);
    }
}
