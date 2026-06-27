<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

class Db_lead_sources extends REST_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('db_leads_model');
    }

    /**
     * @api {get} api/db_lead_sources/:id Get DB Lead Source Options
     * @apiName GetDbLeadSources
     * @apiGroup DB Lead Source
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} [id] Optional source ID.
     *
     * @apiSuccess {Array|Object} DB lead source option list (or single source).
     */
    public function data_get($id = '')
    {
        if ($id !== '' && !is_numeric($id)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid DB Lead Source ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $sources = $this->db_leads_model->get_source($id === '' ? false : (int) $id);

        if (empty($sources)) {
            $this->response([
                'status' => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        if (is_object($sources)) {
            $this->response([
                'id' => (int) $sources->id,
                'name' => $sources->name,
            ], REST_Controller::HTTP_OK);
        }

        $data = [];
        foreach ($sources as $source) {
            $data[] = [
                'id' => (int) $source['id'],
                'name' => $source['name'],
            ];
        }

        $this->response($data, REST_Controller::HTTP_OK);
    }
}
