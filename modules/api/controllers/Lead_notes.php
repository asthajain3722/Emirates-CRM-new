<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__.'/REST_Controller.php';

/**
 * Lead Notes API Controller
 *
 * Handles CRUD operations for notes attached to leads.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Lead_notes extends REST_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        $this->load->model('misc_model');
        $this->load->model('leads_model');
    }

    private function assert_lead_access($lead_id)
    {
        if (!$this->leads_model->staff_can_access_lead($lead_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'You do not have permission to access this lead.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }
    }

    /**
     * @api {get} api/lead_notes/data/:lead_id Get Lead Notes
     * @apiName GetLeadNotes
     * @apiGroup Lead Notes
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam  {Number} lead_id Lead unique ID.
     *
     * @apiSuccess {Array} notes Array of note objects for the given lead.
     */
    public function data_get($lead_id = '')
    {
        if (empty($lead_id) || !is_numeric($lead_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Lead ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_lead_access($lead_id);

        $notes = $this->misc_model->get_notes($lead_id, 'lead');

        if ($notes && count($notes) > 0) {
            $this->response($notes, REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'No notes found for this lead'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {post} api/lead_notes/data Add a Note to a Lead
     * @apiName PostLeadNote
     * @apiGroup Lead Notes
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} lead_id                   Mandatory Lead unique ID.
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
                'message' => 'Invalid Lead ID'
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
            if (!empty($contacted_date)) {
                $data['date_contacted'] = $contacted_date;
            } else {
                $data['date_contacted'] = date('Y-m-d H:i:s');
            }
        }

        $note_id = $this->misc_model->add_note($data, 'lead', $lead_id);

        if ($note_id) {
            if (isset($data['date_contacted'])) {
                $this->db->where('id', $lead_id);
                $this->db->update(db_prefix() . 'leads', [
                    'lastcontact' => $data['date_contacted'],
                ]);
                 $note_summary = mb_substr(strip_tags((string) $data['description']), 0, 200);
                $note_activity_id = $this->leads_model->log_lead_activity(
                    $lead_id,
                    'Note added'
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
     * @api {delete} api/lead_notes/data/:note_id Delete a Lead Note
     * @apiName DeleteLeadNote
     * @apiGroup Lead Notes
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam  {Number} note_id Note unique ID.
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
        if (!$note || $note->rel_type !== 'lead') {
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
