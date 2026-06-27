<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

class Assigned_agents extends REST_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('staff_model');
    }

    /**
     * @api {get} api/assigned_agents/:id Get Active Assigned Agent Options
     * @apiName GetAssignedAgents
     * @apiGroup Assigned Agents
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} [id] Optional staff ID.
     *
     * @apiSuccess {Array|Object} Active non-admin staff options for dropdown use.
     */
    public function data_get($id = '')
    {
        if ($id !== '' && !is_numeric($id)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid Staff ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $all_staff = $this->staff_model->get('', ['active' => 1]);
        $staff_options = [];

        foreach ($all_staff as $staff) {
            $staff_id = (int) $staff['staffid'];

            if ($staff_id === 1) {
                continue;
            }

            if ($id !== '' && $staff_id !== (int) $id) {
                continue;
            }

            $staff_options[] = [
                'staffid' => $staff_id,
                'firstname' => $staff['firstname'],
                'lastname' => $staff['lastname'],
                'email' => $staff['email'],
            ];
        }

        if (empty($staff_options)) {
            $this->response([
                'status' => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        if ($id !== '') {
            $this->response($staff_options[0], REST_Controller::HTTP_OK);
        }

        $this->response($staff_options, REST_Controller::HTTP_OK);
    }
}
