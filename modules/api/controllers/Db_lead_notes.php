<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * DB Lead Notes API Controller
 *
 * Handles CRUD operations for notes attached to DB leads (rel_type = 'db_lead').
 * Mirrors Lead_notes but uses db_leads_model for access checks and stamps the
 * `not_db_lead_activity_contacted` activity.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Db_lead_notes extends REST_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        $this->load->model('misc_model');
        $this->load->model('db_leads_model');
    }

    private function assert_lead_access($lead_id)
    {
        if (!$this->db_leads_model->staff_can_access_lead($lead_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'You do not have permission to access this DB lead.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }
    }

    /**
     * @api {get} api/db_lead_notes/data/:lead_id Get DB Lead Notes
     * @apiName GetDbLeadNotes
     * @apiGroup DB Lead Notes
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     * @apiParam  {Number} lead_id       DB Lead unique ID.
     *
     * @apiSuccess {Array} notes Array of note objects for the given DB lead.
     */
    public function data_get($lead_id = '')
    {
        if (empty($lead_id) || !is_numeric($lead_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid DB Lead ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_lead_access($lead_id);

        $notes = $this->misc_model->get_notes($lead_id, 'db_lead');

        if ($notes && count($notes) > 0) {
            $this->response($notes, REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'No notes found for this DB lead'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {post} api/db_lead_notes/data Add a Note to a DB Lead
     * @apiName PostDbLeadNote
     * @apiGroup DB Lead Notes
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {Number} lead_id                   Mandatory DB Lead unique ID.
     * @apiParam {String} description               Mandatory Note description/content.
     * @apiParam {String} [contacted_indicator]      Optional "yes" or "no".
     * @apiParam {String} [custom_contact_date]      Optional Contact date (Y-m-d H:i:s).
     */
    public function data_post()
    {
        $lead_id = $this->input->post('lead_id', TRUE);
        if (empty($lead_id) || !is_numeric($lead_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid DB Lead ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_lead_access($lead_id);

        $this->form_validation->set_rules('description', 'Description', 'trim|required');
        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => FALSE,
                'error'   => $this->form_validation->error_array(),
                'message' => validation_errors()
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $data = [];
        $data['description'] = $this->input->post('description', TRUE);

        $contacted_indicator = $this->input->post('contacted_indicator', TRUE);
        if ($contacted_indicator == 'yes') {
            $contacted_date = $this->input->post('custom_contact_date', TRUE);
            $data['date_contacted'] = !empty($contacted_date) ? $contacted_date : date('Y-m-d H:i:s');
        }

        $note_id = $this->misc_model->add_note($data, 'db_lead', $lead_id);

        if ($note_id) {
            // Mirror admin/Db_leads::add_note — log the contact activity
            // when a contact date was set.
            if (isset($data['date_contacted'])) {
                $this->db_leads_model->log_lead_activity(
                    $lead_id,
                    'not_db_lead_activity_contacted',
                    false,
                    serialize([
                        get_staff_full_name(get_staff_user_id()),
                        $data['date_contacted'],
                    ])
                );
            }

            $this->response([
                'status'  => TRUE,
                'message' => 'Note added successfully.',
                'note_id' => $note_id
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'Note add fail.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {delete} api/db_lead_notes/data/:note_id Delete a DB Lead Note
     * @apiName DeleteDbLeadNote
     * @apiGroup DB Lead Notes
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     * @apiParam  {Number} note_id       Note unique ID.
     */
    public function data_delete($note_id = '')
    {
        $note_id = $this->security->xss_clean($note_id);
        if (empty($note_id) || !is_numeric($note_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Note ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->db->select('rel_id, rel_type');
        $this->db->where('id', $note_id);
        $note = $this->db->get(db_prefix() . 'notes')->row();
        if (!$note || $note->rel_type !== 'db_lead') {
            $this->response([
                'status'  => FALSE,
                'message' => 'Note not found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
        $this->assert_lead_access($note->rel_id);

        $output = $this->misc_model->delete_note($note_id);

        if ($output === TRUE) {
            $this->response([
                'status'  => TRUE,
                'message' => 'Note deleted successfully.'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'Note delete fail.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }
}
