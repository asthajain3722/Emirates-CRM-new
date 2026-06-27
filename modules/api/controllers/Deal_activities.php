<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Deal Activities API Controller
 *
 * Read-only lookup endpoint that returns available deal activities from
 * tbldeals_activities — used to populate activity dropdowns on deal forms.
 */
class Deal_activities extends REST_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('deals_model');
    }

    /**
     * @api {get} api/deal_activities/data Get Deal Activity Options
     * @apiName GetDealActivities
     * @apiGroup Deal Activity
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiSuccess {Array} activities Array of deal activity rows.
     */
    public function data_get()
    {
        $activities = $this->deals_model->get_activity();

        if (empty($activities)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->response($activities, REST_Controller::HTTP_OK);
    }
}
