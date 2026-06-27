<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__.'/REST_Controller.php';

/**
 * Lead Attachments API Controller
 *
 * Handles CRUD operations for file attachments on leads.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Lead_attachments extends REST_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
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
     * @api {get} api/lead_attachments/data/:lead_id Get Lead Attachments
     * @apiName GetLeadAttachments
     * @apiGroup Lead Attachments
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam  {Number} lead_id Lead unique ID.
     *
     * @apiSuccess {Array} attachments Array of attachment objects for the given lead.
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

        $attachments = $this->leads_model->get_lead_attachments($lead_id);

        if ($attachments && count($attachments) > 0) {
            // Mirror admin/leads/leads_attachments_template.php — construct
            // a download URL per attachment so API consumers can fetch the
            // file without needing to know the internal route.
            foreach ($attachments as &$att) {
                $att['attachment_url'] = !empty($att['external'])
                    ? $att['external_link']
                    : site_url('download/file/lead_attachment/' . $att['id']);
            }
            unset($att);

            $this->response($attachments, REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'No attachments found for this lead'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    /**
     * @api {post} api/lead_attachments/data Upload Attachment to a Lead
     * @apiName PostLeadAttachment
     * @apiGroup Lead Attachments
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} lead_id      Mandatory Lead unique ID (sent as form field).
     * @apiParam {File}   file         Mandatory File(s) to upload (multipart form data).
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

        if (!isset($_FILES['file']) || empty($_FILES['file']['name'])) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No file provided.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->handle_lead_attachments_array($lead_id);

        $this->response([
            'status'  => TRUE,
            'message' => 'Attachment uploaded successfully.'
        ], REST_Controller::HTTP_OK);
    }

    /**
     * @api {delete} api/lead_attachments/data/:attachment_id Delete a Lead Attachment
     * @apiName DeleteLeadAttachment
     * @apiGroup Lead Attachments
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam  {Number} attachment_id Attachment unique ID.
     */
    public function data_delete($attachment_id = '')
    {
        $attachment_id = $this->security->xss_clean($attachment_id);
        if (empty($attachment_id) || !is_numeric($attachment_id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Attachment ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->db->select('rel_id, rel_type');
        $this->db->where('id', $attachment_id);
        $file = $this->db->get(db_prefix() . 'files')->row();
        if (!$file || $file->rel_type !== 'lead') {
            $this->response([
                'status'  => FALSE,
                'message' => 'Attachment not found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
        $this->assert_lead_access($file->rel_id);

        $output = $this->leads_model->delete_lead_attachment($attachment_id);

        if ($output === TRUE) {
            $this->response([
                'status'  => TRUE,
                'message' => 'Attachment deleted successfully.'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'Attachment delete fail.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    private function handle_lead_attachments_array($leadid, $index_name = 'file')
    {
        $path = get_upload_path_by_type('lead') . $leadid . '/';
        $CI   = &get_instance();

        if (isset($_FILES[$index_name]['name'])
            && ($_FILES[$index_name]['name'] != '' || is_array($_FILES[$index_name]['name']) && count($_FILES[$index_name]['name']) > 0)) {
            if (!is_array($_FILES[$index_name]['name'])) {
                $_FILES[$index_name]['name']     = [$_FILES[$index_name]['name']];
                $_FILES[$index_name]['type']     = [$_FILES[$index_name]['type']];
                $_FILES[$index_name]['tmp_name'] = [$_FILES[$index_name]['tmp_name']];
                $_FILES[$index_name]['error']    = [$_FILES[$index_name]['error']];
                $_FILES[$index_name]['size']     = [$_FILES[$index_name]['size']];
            }

            _file_attachments_index_fix($index_name);
            for ($i = 0; $i < count($_FILES[$index_name]['name']); $i++) {
                $tmpFilePath = $_FILES[$index_name]['tmp_name'][$i];

                if (!empty($tmpFilePath) && $tmpFilePath != '') {
                    if (_perfex_upload_error($_FILES[$index_name]['error'][$i])
                        || !_upload_extension_allowed($_FILES[$index_name]['name'][$i])) {
                        continue;
                    }

                    _maybe_create_upload_path($path);
                    $filename    = unique_filename($path, $_FILES[$index_name]['name'][$i]);
                    $newFilePath = $path . $filename;

                    if (move_uploaded_file($tmpFilePath, $newFilePath)) {
                        $CI = & get_instance();
                        $CI->load->model('leads_model');
                        $data   = [];
                        $data[] = [
                            'file_name' => $filename,
                            'filetype'  => $_FILES[$index_name]['type'][$i],
                        ];
                        $CI->leads_model->add_attachment_to_database($leadid, $data, false);
                    }
                }
            }
        }
        return true;
    }
}
