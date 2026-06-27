<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

class Db_lead_statuses extends REST_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('db_leads_model');
    }

    /**
     * @api {get} api/db_lead_statuses/:id Get DB Lead Status Options
     * @apiName GetDbLeadStatuses
     * @apiGroup DB Lead Status
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} [id] Optional status ID.
     *
     * @apiSuccess {Array|Object} DB lead status option list (or single status).
     */
    public function data_get($id = '')
    {
        if ($id !== '' && !is_numeric($id)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid DB Lead Status ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $statuses = $this->db_leads_model->get_status($id === '' ? '' : (int) $id);

        if (empty($statuses)) {
            $this->response([
                'status' => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        if (is_object($statuses)) {
            $this->response([
                'id' => (int) $statuses->id,
                'name' => $statuses->name,
                'color' => $statuses->color,
                'statusorder' => (int) $statuses->statusorder,
            ], REST_Controller::HTTP_OK);
        }

        $data = [];
        foreach ($statuses as $status) {
            $data[] = [
                'id' => (int) $status['id'],
                'name' => $status['name'],
                'color' => $status['color'],
                'statusorder' => (int) $status['statusorder'],
            ];
        }

        $this->response($data, REST_Controller::HTTP_OK);
    }
}
