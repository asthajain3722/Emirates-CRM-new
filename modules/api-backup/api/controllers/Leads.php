<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';
/**
 * This is an example of a few basic user interaction methods you could use
 * all done with a hardcoded array
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Leads extends REST_Controller
{

    function __construct()
    {
        // Construct the parent class
        parent::__construct();
        $this->load->model('Api_model');
    }

    /**
     * @api {get} api/leads/:id Request lead information
     * @apiName GetLead
     * @apiGroup Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} id Lead unique ID.
     *
     * @apiSuccess {Object} Lead information.
     *
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     *     {
     *         "id": "17",
     *         "hash": "c6e938f8b7a40b1bcfd98dc04f6eeee0-60d9c039da373a685fc0f74d4bfae631",
     *         "name": "Lead name",
     *         "contact": "",
     *         "title": "",
     *         "company": "Themesic Interactive",
     *         "description": "",
     *         "country": "243",
     *         "zip": null,
     *         "city": "London",
     *         "state": "London",
     *         "address": "1a The Alexander Suite Silk Point",
     *         "assigned": "5",
     *         "dateadded": "2019-07-18 08:59:28",
     *         "from_form_id": "0",
     *         "status": "0",
     *         "source": "4",
     *         ...
     *     }
     *
     * @apiError {Boolean} status Request status.
     * @apiError {String} message No data were found.
     *
     * @apiErrorExample Error-Response:
     *     HTTP/1.1 404 Not Found
     *     {
     *       "status": false,
     *       "message": "No data were found"
     *     }
     */
    public function data_get($id = '')
    {
        if (!empty($id) && is_numeric($id)) {
            $this->load->model('leads_model');
            if (!$this->leads_model->staff_can_access_lead($id)) {
                $this->response([
                    'status' => FALSE,
                    'message' => 'You do not have permission to view this lead.'
                ], REST_Controller::HTTP_FORBIDDEN);
            }
        }

        // If the id parameter doesn't exist return all the
        $data = $this->Api_model->get_table('leads', $id);

        // Check if the data store contains
        if ($data) {
            $data = $this->Api_model->get_api_custom_data($data, "leads", $id);

            // Match the listing response shape — surface the resolved
            // staff full name as `assigned_name` so the single-record
            // payload includes the same field as the listing rows.
            $data = $this->_enrich_assigned_name($data);

            // Set the response and exit
            $this->response($data, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        } else {
            // Set the response and exit
            $this->response([
                'status' => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
        }
    }

    /**
     * Add `assigned_name` (resolved tblstaff full name) onto a record or
     * list of records returned by Api_model. Handles both the single-record
     * (associative array / object with `assigned`) and list shapes.
     */
    private function _enrich_assigned_name($data)
    {
        if (empty($data)) {
            return $data;
        }

        if (is_object($data) && property_exists($data, 'assigned')) {
            $data->assigned_name = !empty($data->assigned) ? get_staff_full_name($data->assigned) : '';
            return $data;
        }

        if (is_array($data) && array_key_exists('assigned', $data)) {
            $data['assigned_name'] = !empty($data['assigned']) ? get_staff_full_name($data['assigned']) : '';
            return $data;
        }

        if (is_array($data)) {
            foreach ($data as $key => $row) {
                if (is_array($row) && array_key_exists('assigned', $row)) {
                    $data[$key]['assigned_name'] = !empty($row['assigned']) ? get_staff_full_name($row['assigned']) : '';
                } elseif (is_object($row) && property_exists($row, 'assigned')) {
                    $data[$key]->assigned_name = !empty($row->assigned) ? get_staff_full_name($row->assigned) : '';
                }
            }
        }

        return $data;
    }

    /**
     * @api {get} api/leads/search/:keysearch Search Lead Information
     * @apiName GetLeadSearch
     * @apiGroup Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {String} keysearch Search Keywords.
     *
     * @apiSuccess {Object} Lead information.
     *
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     *     {
     *         "id": "17",
     *         "hash": "c6e938f8b7a40b1bcfd98dc04f6eeee0-60d9c039da373a685fc0f74d4bfae631",
     *         "name": "Lead name",
     *         "contact": "",
     *         "title": "",
     *         "company": "Themesic Interactive",
     *         "description": "",
     *         "country": "243",
     *         "zip": null,
     *         "city": "London",
     *         "state": "London",
     *         "address": "1a The Alexander Suite Silk Point",
     *         "assigned": "5",
     *         "dateadded": "2019-07-18 08:59:28",
     *         "from_form_id": "0",
     *         "status": "0",
     *         "source": "4",
     *         ...
     *     }
     *
     * @apiError {Boolean} status Request status.
     * @apiError {String} message No data were found.
     *
     * @apiErrorExample Error-Response:
     *     HTTP/1.1 404 Not Found
     *     {
     *       "status": false,
     *       "message": "No data were found"
     *     }
     */
    public function data_search_get($key = '')
    {
        $data = $this->Api_model->search('lead', $key);
        // Check if the data store contains
        if ($data) {
            $data = $this->Api_model->get_api_custom_data($data, "leads");

            // Set the response and exit
            $this->response($data, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        } else {
            // Set the response and exit
            $this->response([
                'status' => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
        }
    }
    /**
     * @api {post} api/leads Add New Lead
     * @apiName PostLead
     * @apiGroup Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {String} source            Mandatory Lead source.
     * @apiParam {String} status            Mandatory Lead Status.
     * @apiParam {String} name              Mandatory Lead Name.
     * @apiParam {String} [assigned]        Optional Lead assigned.
     * @apiParam {String} [client_id]       Optional Lead From Customer.
     * @apiParam {String} [tags]            Optional Lead tags.
     * @apiParam {String} [contact]         Optional Lead contact.
     * @apiParam {String} [title]           Optional Position.
     * @apiParam {String} [email]           Optional Lead Email Address.
     * @apiParam {String} [website]         Optional Lead Website.
     * @apiParam {String} [phonenumber]     Optional Lead Phone.
     * @apiParam {String} [company]         Optional Lead company.
     * @apiParam {String} [address]         Optional Lead address.
     * @apiParam {String} [city]            Optional Lead City.
     * @apiParam {String} [state]           Optional Lead state.
     * @apiParam {String} [country]         Optional Lead Country.
     * @apiParam {String} [default_language]        Optional Lead Default Language.
     * @apiParam {String} [description]             Optional Lead description.
     * @apiParam {String} [custom_contact_date]     Optional Lead From Customer.
     * @apiParam {String} [contacted_today]         Optional Lead Contacted Today.
     * @apiParam {String} [is_public]               Optional Lead google sheet id.
     *
     * @apiParamExample {Multipart Form} Request-Example:
     *  array (size=20)
     *     'status' => string '2' (length=1)
     *     'source' => string '6' (length=1)
     *     'assigned' => string '1' (length=1)
     *     'client_id' => string '5' (length=1)
     *     'tags' => string '' (length=0)
     *     'name' => string 'Lead Name' (length=9)
     *     'contact' => string 'Contact A' (length=9)
     *     'title' => string 'Position A' (length=10)
     *     'email' => string 'AAA@gmail.com' (length=13)
     *     'website' => string '' (length=0)
     *     'phonenumber' => string '123456789' (length=9)
     *     'company' => string 'Themesic Interactive' (length=20)
     *     'address' => string '710-712 Cách Mạng Tháng Tám, P. 5, Q. Tân Bình' (length=33)
     *     'city' => string 'London' (length=6)
     *     'state' => string '' (length=0)
     *     'default_language' => string 'english' (length=10)
     *     'description' => string 'Description' (length=11)
     *     'custom_contact_date' => string '' (length=0)
     *     'is_public' => string 'on' (length=2)
     *     'contacted_today' => string 'on' (length=2)
     *
     *
     * @apiSuccess {Boolean} status Request status.
     * @apiSuccess {String} message Lead add successful.
     *
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     *     {
     *       "status": true,
     *       "message": "Lead add successful."
     *     }
     *
     * @apiError {Boolean} status Request status.
     * @apiError {String} message add fail.
     *
     * @apiErrorExample Error-Response:
     *     HTTP/1.1 404 Not Found
     *     {
     *       "status": false,
     *       "message": "Lead add fail."
     *     }
     * 
     */
    public function data_post()
    {
        log_activity("post ran lead");
        \modules\api\core\Apiinit::check_url('api');
        // form validation
        $this->form_validation->set_rules('name', 'Lead Name', 'trim|required|max_length[600]', array('is_unique' => 'This %s already exists please enter another Lead Name'));
        $this->form_validation->set_rules('source', 'Source', 'trim|required', array('is_unique' => 'This %s already exists please enter another Lead source'));
        $this->form_validation->set_rules('status', 'Status', 'trim|required', array('is_unique' => 'This %s already exists please enter another Status'));
        if ($this->form_validation->run() == FALSE) {
            // form validation error
            $message = array(
                'status' => FALSE,
                'error' => $this->form_validation->error_array(),
                'message' => validation_errors()
            );
            $this->response($message, REST_Controller::HTTP_NOT_FOUND);
        } else {
            $insert_data = [
                'name' => $this->input->post('name', TRUE),
                'source' => $this->input->post('source', TRUE),
                'status' => $this->input->post('status', TRUE),

                'assigned' => $this->Api_model->value($this->input->post('assigned', TRUE)),
                'tags' => $this->Api_model->value($this->input->post('tags', TRUE)),
                'title' => $this->Api_model->value($this->input->post('title', TRUE)),
                'email' => $this->Api_model->value($this->input->post('email', TRUE)),
                'website' => $this->Api_model->value($this->input->post('website', TRUE)),
                'phonenumber' => $this->Api_model->value($this->input->post('phonenumber', TRUE)),
                'company' => $this->Api_model->value($this->input->post('company', TRUE)),
                'address' => $this->Api_model->value($this->input->post('address', TRUE)),
                'city' => $this->Api_model->value($this->input->post('city', TRUE)),
                'zip' => '',
                'state' => $this->Api_model->value($this->input->post('state', TRUE)),
                'default_language' => $this->Api_model->value($this->input->post('default_language', TRUE)),
                'description' => $this->Api_model->value($this->input->post('description', TRUE)),
                'custom_contact_date' => $this->Api_model->value($this->input->post('custom_contact_date', TRUE)),
                'is_public' => $this->Api_model->value($this->input->post('is_public', TRUE)),
                'contacted_today' => $this->Api_model->value($this->input->post('contacted_today', TRUE)),
                'bedroom' => $this->Api_model->value($this->input->post('bedroom', TRUE)),
                'unit_number' => $this->Api_model->value($this->input->post('unit_number', TRUE)),
            ];
            if (!empty($this->input->post('custom_fields', TRUE))) {
                $insert_data['custom_fields'] = $this->Api_model->value($this->input->post('custom_fields', TRUE));
            }
            // insert data
            $this->load->model('leads_model');
            $output = $this->leads_model->add($insert_data);
            if ($output > 0 && !empty($output)) {
                //need to sent the email to the assigned agent - new code start
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where('staffid', $this->input->post('assigned', TRUE));
                $staff_detail = $this->db->get(db_prefix() . 'staff');

                $email_code = 0;

                if ($staff_detail->num_rows() > 0) {
                    $staff_detail = $staff_detail->row();

                    if ($staff_detail->email != "") {
                        $name = $this->input->post('name');
                        $email = $this->input->post('email');
                        $phone = $this->input->post('phonenumber');

                        // Compose email
                        $to = $staff_detail->email; // Replace with your email address
                        $subject = "New Lead Received from API";
                        $body = "
                            <html>
                            <head>
                              <title>New Lead</title>
                            </head>
                            <body>
                              <p>You have received a new lead from your API:</p>
                              <p><strong>Name:</strong> $name<br>
                              <strong>Email:</strong> $email<br>
                              <strong>Phone:</strong> $phone</p>
                            </body>
                            </html>
                            ";

                        $headers = "From: noreply@crm.agluxuryproperties.com\r\n";
                        $headers .= "Reply-To: $email\r\n";
                        $headers .= "MIME-Version: 1.0\r\n";
                        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

                        // Send email
                        if (mail($to, $subject, $body, $headers)) {
                            // echo json_encode(['status' => 'success', 'message' => 'Lead received and email sent']);
                            $email_code = 1;
                        } else {
                            // http_response_code(500);
                            // echo json_encode(['status' => 'error', 'message' => 'Failed to send email']);
                            $email_code = -1;
                        }
                    }
                }

                //need to sent the email to the assigned agent - new code end

                // success
                $this->handle_lead_attachments_array($output);
                $message = array(
                    'status' => TRUE,
                    'message' => 'Lead add successful. Email code : ' . $email_code
                );
                $this->response($message, REST_Controller::HTTP_OK);
            } else {
                // error
                $message = array(
                    'status' => FALSE,
                    'message' => 'Lead add fail.'
                );
                $this->response($message, REST_Controller::HTTP_NOT_FOUND);
            }
        }
    }


    /**
     * @api {delete} api/delete/leads/:id Delete a Lead
     * @apiName DeleteLead
     * @apiGroup Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} id lead unique ID.
     *
     * @apiSuccess {String} status Request status.
     * @apiSuccess {String} message Lead Delete Successful.
     *
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     *     {
     *       "status": true,
     *       "message": "Lead Delete Successful."
     *     }
     *
     * @apiError {Boolean} status Request status.
     * @apiError {String} message Lead Delete Fail.
     *
     * @apiErrorExample Error-Response:
     *     HTTP/1.1 404 Not Found
     *     {
     *       "status": false,
     *       "message": "Lead Delete Fail."
     *     }
     */
    public function data_delete($id = '')
    {
        $id = $this->security->xss_clean($id);
        if (empty($id) && !is_numeric($id)) {
            $message = array(
                'status' => FALSE,
                'message' => 'Invalid Lead ID'
            );
            $this->response($message, REST_Controller::HTTP_NOT_FOUND);
        } else {
            $this->load->model('leads_model');
            if (!$this->leads_model->staff_can_access_lead($id)) {
                $this->response([
                    'status' => FALSE,
                    'message' => 'You do not have permission to delete this lead.'
                ], REST_Controller::HTTP_FORBIDDEN);
            }
            // delete data
            $output = $this->leads_model->delete($id);
            if ($output === TRUE) {
                // success
                $message = array(
                    'status' => TRUE,
                    'message' => 'Lead Delete Successful.'
                );
                $this->response($message, REST_Controller::HTTP_OK);
            } else {
                // error
                $message = array(
                    'status' => FALSE,
                    'message' => 'Lead Delete Fail.'
                );
                $this->response($message, REST_Controller::HTTP_NOT_FOUND);
            }
        }
    }


    /**
     * @api {put} api/leads/:id Update a lead
     * @apiName PutLead
     * @apiGroup Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {String} source            Mandatory Lead source.
     * @apiParam {String} status            Mandatory Lead Status.
     * @apiParam {String} name              Mandatory Lead Name.
     * @apiParam {String} [assigned]        Optional Lead assigned.
     * @apiParam {String} [client_id]       Optional Lead From Customer.
     * @apiParam {String} [tags]            Optional Lead tags.
     * @apiParam {String} [contact]         Optional Lead contact.
     * @apiParam {String} [title]           Optional Position.
     * @apiParam {String} [email]           Optional Lead Email Address.
     * @apiParam {String} [website]         Optional Lead Website.
     * @apiParam {String} [phonenumber]     Optional Lead Phone.
     * @apiParam {String} [company]         Optional Lead company.
     * @apiParam {String} [address]         Optional Lead address.
     * @apiParam {String} [city]            Optional Lead City.
     * @apiParam {String} [state]           Optional Lead state.
     * @apiParam {String} [country]         Optional Lead Country.
     * @apiParam {String} [default_language]        Optional Lead Default Language.
     * @apiParam {String} [description]             Optional Lead description.
     * @apiParam {String} [lastcontact]             Optional Lead Last Contact.
     * @apiParam {String} [is_public]               Optional Lead google sheet id.
     *
     *
     * @apiParamExample {json} Request-Example:
     *  {
     *       "name": "Lead name",
     *       "contact": "contact",
     *       "title": "title",
     *       "company": "C.TY TNHH TM VẬN TẢI & DU LỊCH ĐẠI BẢO AN",
     *       "description": "description",
     *       "tags": "",
     *       "city": "London",
     *       "state": "London",
     *       "address": "1a The Alexander Suite Silk Point",
     *       "assigned": "5",
     *       "source": "4",
     *       "email": "AA@gmail.com",
     *       "website": "www.themesic.com",
     *       "phonenumber": "123456789",
     *       "is_public": "on",
     *       "default_language": "english",
     *       "client_id": "3",
     *       "lastcontact": "25/07/2019 08:38:04"
     *   }
     *
     * @apiSuccess {Boolean} status Request status.
     * @apiSuccess {String} message Lead Update Successful.
     *
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     *     {
     *       "status": true,
     *       "message": "Lead Update Successful."
     *     }
     *
     * @apiError {Boolean} status Request status.
     * @apiError {String} message Lead Update Fail.
     *
     * @apiErrorExample Error-Response:
     *     HTTP/1.1 404 Not Found
     *     {
     *       "status": false,
     *       "message": "Lead Update Fail."
     *     }
     */
    public function data_put($id = '')
    {
        // PHP auto-populates $_POST only for POST requests with form bodies.
        // For PUT, we have to parse the raw input ourselves. Support JSON,
        // x-www-form-urlencoded, and multipart/form-data so Postman can send
        // any of the three body modes.
        $content_type = (string) $this->input->server('CONTENT_TYPE', TRUE);
        $raw          = file_get_contents("php://input");
        $parsed       = [];

        if (stripos($content_type, 'application/json') !== false) {
            $decoded = json_decode($this->security->xss_clean($raw), true);
            $parsed  = is_array($decoded) ? $decoded : [];
        } elseif (stripos($content_type, 'multipart/form-data') !== false) {
            $parsed = $this->_parse_multipart_body($raw, $content_type);
        } else {
            // x-www-form-urlencoded, or anything else that looks like a querystring
            parse_str($raw, $parsed);
        }

        if (empty($parsed)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Data Not Acceptable OR Not Provided'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $_POST = array_merge($_POST, $parsed);
        $this->form_validation->set_data($_POST);

        if (empty($id) && !is_numeric($id)) {
            $message = array(
                'status' => FALSE,
                'message' => 'Invalid Lead ID'
            );
            $this->response($message, REST_Controller::HTTP_NOT_FOUND);
        } else {
            $this->load->model('leads_model');
            if (!$this->leads_model->staff_can_access_lead($id)) {
                $this->response([
                    'status' => FALSE,
                    'message' => 'You do not have permission to update this lead.'
                ], REST_Controller::HTTP_FORBIDDEN);
            }

            $update_data = $this->input->post();
            // update data
            $this->load->model('leads_model');
            $output = $this->leads_model->update($update_data, $id);
            if ($output > 0 && !empty($output)) {
                // success
                $message = array(
                    'status' => TRUE,
                    'message' => 'Lead Update Successful.'
                );
                $this->response($message, REST_Controller::HTTP_OK);
            } else {
                // error
                $message = array(
                    'status' => FALSE,
                    'message' => 'Lead Update Fail.'
                );
                $this->response($message, REST_Controller::HTTP_NOT_FOUND);
            }
        }
    }

    // ============================================================
    // LEAD LISTING (PAGINATED & FILTERED)
    // ============================================================

    /**
     * @api {get} api/leads/listing Get All Leads (Paginated & Filtered)
     * @apiName GetLeadsListing
     * @apiGroup Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number}  [page=1]                  Page number for pagination. Defaults to 1.
     * @apiParam {Number}  [limit=20]                 Number of results per page. Defaults to 20. Max 100.
     * @apiParam {String}  [search]                   Free-text search across lead name, email, phonenumber,
     *                                                company, and description.
     * @apiParam {Number}  [status]                   Filter by lead status ID (from tblleads_status).
     * @apiParam {Number}  [source]                   Filter by lead source ID (from tblleads_sources).
     * @apiParam {Number}  [assigned]                 Filter by assigned staff member ID.
     * @apiParam {Number}  [country]                  Filter by country ID.
     * @apiParam {String}  [default_language]          Filter by lead language (e.g. "english", "arabic").
     * @apiParam {Number}  [is_public]                Filter by public visibility: 1 for public, 0 for private.
     * @apiParam {Number}  [lost]                     Filter by lost flag: 1 for lost leads only.
     * @apiParam {Number}  [junk]                     Filter by junk flag: 1 for junk leads only.
     * @apiParam {Number}  [campaign_id]              Filter by campaign ID.
     * @apiParam {Number}  [developer_id]             Filter by developer ID.
     * @apiParam {Number}  [project_id]               Filter by project ID.
     * @apiParam {String}  [unit_type]                Filter by unit type (e.g. "Studio", "1BR", "2BR").
     * @apiParam {Number}  [lead_value_min]           Filter by minimum lead value (inclusive).
     * @apiParam {Number}  [lead_value_max]           Filter by maximum lead value (inclusive).
     * @apiParam {String}  [date_from]                Filter by dateadded >= this date (Y-m-d format).
     * @apiParam {String}  [date_to]                  Filter by dateadded <= this date (Y-m-d format).
     * @apiParam {String}  [lastcontact_from]         Filter by lastcontact >= this date (Y-m-d format).
     * @apiParam {String}  [lastcontact_to]           Filter by lastcontact <= this date (Y-m-d format).
     * @apiParam {String}  [sort_by=dateadded]        Column to sort by. Allowed: "dateadded", "name", "lead_value",
     *                                                "lastcontact", "last_status_change". Defaults to "dateadded".
     * @apiParam {String}  [sort_order=DESC]          Sort direction: "ASC" or "DESC". Defaults to "DESC".
     *
     * @apiSuccess {Array}   data     Array of lead objects with status and source names resolved.
     * @apiSuccess {Number}  total    Total number of matching leads.
     * @apiSuccess {Number}  page     Current page number.
     * @apiSuccess {Number}  limit    Results per page.
     * @apiSuccess {Boolean} hasMore  Whether more pages are available.
     *
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     *     {
     *       "data": [
     *         {
     *           "id": "324",
     *           "name": "Victor",
     *           "email": "",
     *           "phonenumber": "33675891664",
     *           "company": "",
     *           "status": "14",
     *           "status_name": "New Lead",
     *           "source": "15",
     *           "source_name": "Property Finder Abu Dhabi",
     *           "assigned": "151",
     *           "assigned_name": "Daaim Staff",
     *           "country": "0",
     *           "city": "",
     *           "lead_value": null,
     *           "dateadded": "2026-01-17 13:45:04",
     *           "lastcontact": null,
     *           "last_status_change": null,
     *           "lost": "0",
     *           "junk": "0"
     *         }
     *       ],
     *       "total": 324,
     *       "page": 1,
     *       "limit": 20,
     *       "hasMore": true
     *     }
     *
     * @apiError {Boolean} status  Request status.
     * @apiError {String}  message No leads found.
     *
     * @apiErrorExample Error-Response:
     *     HTTP/1.1 404 Not Found
     *     {
     *       "status": false,
     *       "message": "No leads found.",
     *       "total": 0,
     *       "page": 1,
     *       "limit": 20,
     *       "hasMore": false
     *     }
     */
    public function listing_get()
    {
        $page = (int) $this->input->get('page', TRUE) ?: 1;
        $limit = (int) $this->input->get('limit', TRUE) ?: 20;
        if ($limit > 100) {
            $limit = 100;
        }
        $offset = ($page - 1) * $limit;

        $leads_t = db_prefix() . 'leads';
        $status_t = db_prefix() . 'leads_status';
        $source_t = db_prefix() . 'leads_sources';
        $input = $this->input;

        // Resolve the team-manager scope once, before any QB state exists.
        // Doing this inside apply_wheres would inherit the data query's joins
        // and blow up on the unrelated tblteams lookup.
        $team_staff_ids = (is_admin() || has_permission('leads', '', 'view'))
            ? []
            : $this->_get_managed_team_staff_ids((int) get_staff_user_id());

        // Apply only WHERE-style clauses. FROM/JOIN are set outside so they
        // stick even when the QB state is fragile across count + data queries.
        $apply_wheres = function () use ($leads_t, $input, $team_staff_ids) {
            $this->_apply_lead_access_scope($leads_t, $team_staff_ids);

            $search = $input->get('search', TRUE);
            if (!empty($search)) {
                $this->db->group_start();
                $this->db->like($leads_t . '.name', $search);
                $this->db->or_like($leads_t . '.email', $search);
                $this->db->or_like($leads_t . '.phonenumber', $search);
                $this->db->or_like($leads_t . '.company', $search);
                $this->db->or_like($leads_t . '.description', $search);
                $this->db->group_end();
            }

            $numeric_filters = [
                'status' => $leads_t . '.status',
                'source' => $leads_t . '.source',
                'assigned' => $leads_t . '.assigned',
                'country' => $leads_t . '.country',
                'campaign_id' => $leads_t . '.campaign_id',
                'developer_id' => $leads_t . '.developer_id',
                'project_id' => $leads_t . '.project_id',
            ];
            foreach ($numeric_filters as $param => $column) {
                $val = $input->get($param, TRUE);
                if ($val !== NULL && $val !== '') {
                    $this->db->where($column, (int) $val);
                }
            }

            $string_filters = [
                'default_language' => $leads_t . '.default_language',
                'unit_type' => $leads_t . '.unit_type',
            ];
            foreach ($string_filters as $param => $column) {
                $val = $input->get($param, TRUE);
                if (!empty($val)) {
                    $this->db->where($column, $val);
                }
            }

            if ($input->get('is_public', TRUE) !== NULL && $input->get('is_public', TRUE) !== '') {
                $this->db->where($leads_t . '.is_public', (int) $input->get('is_public', TRUE));
            }
            if ($input->get('lost', TRUE) !== NULL && $input->get('lost', TRUE) !== '') {
                $this->db->where($leads_t . '.lost', (int) $input->get('lost', TRUE));
            }
            if ($input->get('junk', TRUE) !== NULL && $input->get('junk', TRUE) !== '') {
                $this->db->where($leads_t . '.junk', (int) $input->get('junk', TRUE));
            }

            if ($input->get('lead_value_min', TRUE)) {
                $this->db->where($leads_t . '.lead_value >=', (float) $input->get('lead_value_min', TRUE));
            }
            if ($input->get('lead_value_max', TRUE)) {
                $this->db->where($leads_t . '.lead_value <=', (float) $input->get('lead_value_max', TRUE));
            }

            if ($input->get('date_from', TRUE)) {
                $this->db->where('DATE(' . $leads_t . '.dateadded) >=', $input->get('date_from', TRUE));
            }
            if ($input->get('date_to', TRUE)) {
                $this->db->where('DATE(' . $leads_t . '.dateadded) <=', $input->get('date_to', TRUE));
            }

            if ($input->get('lastcontact_from', TRUE)) {
                $this->db->where('DATE(' . $leads_t . '.lastcontact) >=', $input->get('lastcontact_from', TRUE));
            }
            if ($input->get('lastcontact_to', TRUE)) {
                $this->db->where('DATE(' . $leads_t . '.lastcontact) <=', $input->get('lastcontact_to', TRUE));
            }
        };

        // ── Count query ──
        // Filters reference only tblleads columns so the count can skip joins.
        // Pass the table directly to count_all_results() (matches the pattern
        // used in application/controllers/admin/Leads.php).
        $this->db->reset_query();
        $this->db->cache_off();
        $apply_wheres();
        $total = $this->db->count_all_results($leads_t);

        // ── Data query ──
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->join($status_t, $status_t . '.id = ' . $leads_t . '.status', 'left');
        $this->db->join($source_t, $source_t . '.id = ' . $leads_t . '.source', 'left');
        $apply_wheres();

        $allowed_sort = ['dateadded', 'name', 'lead_value', 'lastcontact', 'last_status_change'];
        $sort_by = $this->input->get('sort_by', TRUE);
        if (empty($sort_by) || !in_array($sort_by, $allowed_sort)) {
            $sort_by = 'dateadded';
        }
        $sort_order = strtoupper($this->input->get('sort_order', TRUE));
        if ($sort_order !== 'ASC') {
            $sort_order = 'DESC';
        }
        $this->db->order_by($leads_t . '.' . $sort_by, $sort_order);
        $this->db->limit($limit, $offset);

        $this->db->select(
            $leads_t . '.*, ' .
            $status_t . '.name as status_name, ' .
            $source_t . '.name as source_name'
        );

        $leads = $this->db->get($leads_t)->result_array();

        // Enrich with assigned staff name
        foreach ($leads as &$lead) {
            $lead['assigned_name'] = '';
            if (!empty($lead['assigned'])) {
                $lead['assigned_name'] = get_staff_full_name($lead['assigned']);
            }
        }

        if ($leads && count($leads) > 0) {
            $this->response([
                'data' => $leads,
                'total' => (int) $total,
                'page' => $page,
                'limit' => $limit,
                'hasMore' => ($offset + $limit) < $total,
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'No leads found.',
                'total' => 0,
                'page' => $page,
                'limit' => $limit,
                'hasMore' => false,
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }


    /**
     * @api {post} api/leads/bulk_assign Bulk-assign leads to a staff member
     * @apiName BulkAssignLeads
     * @apiGroup Lead
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID (must be admin).
     *
     * @apiParam {Number}   assigned     Mandatory. Staff ID to assign the leads to.
     * @apiParam {Number[]} lead_ids     Mandatory. Array of lead IDs (or comma-separated string).
     *
     * @apiSuccess {Boolean} status        Request status.
     * @apiSuccess {Number}  total_updated Number of leads whose `assigned` was actually changed.
     */
    public function data_bulk_assign_post()
    {
        if (!is_admin()) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Only admin staff may bulk-assign leads.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        $assigned = $this->input->post('assigned', TRUE);
        $lead_ids = $this->input->post('lead_ids', TRUE);

        if ($assigned === NULL || $assigned === '' || !is_numeric($assigned) || (int) $assigned <= 0) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid `assigned` staff ID.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }
        $assigned = (int) $assigned;

        if (is_string($lead_ids)) {
            $lead_ids = array_filter(array_map('trim', explode(',', $lead_ids)));
        }
        if (!is_array($lead_ids) || empty($lead_ids)) {
            $this->response([
                'status'  => FALSE,
                'message' => '`lead_ids` is required (array or comma-separated list).'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $valid_ids = [];
        foreach ($lead_ids as $lid) {
            $lid = (int) $lid;
            if ($lid > 0) {
                $valid_ids[] = $lid;
            }
        }
        $valid_ids = array_values(array_unique($valid_ids));
        if (empty($valid_ids)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No valid lead IDs provided.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        // Verify the target staff actually exists and is active.
        $this->db->where('staffid', $assigned);
        $this->db->where('active', 1);
        $assignee = $this->db->get(db_prefix() . 'staff')->row();
        if (!$assignee) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Target staff is not an active user.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $this->db->where_in('id', $valid_ids);
        $this->db->update(db_prefix() . 'leads', ['assigned' => $assigned]);
        $total_updated = (int) $this->db->affected_rows();

        $this->response([
            'status'        => TRUE,
            'message'       => $total_updated . ' lead(s) reassigned to ' . $assignee->firstname . ' ' . $assignee->lastname . '.',
            'total_updated' => $total_updated,
            'assigned'      => $assigned,
        ], REST_Controller::HTTP_OK);
    }

    /**
     * Parse a multipart/form-data body into an associative array. Used for
     * PUT requests where PHP does not populate $_POST automatically. Only
     * extracts simple text fields; uploaded files are ignored.
     */
    private function _parse_multipart_body($body, $content_type)
    {
        if (!preg_match('/boundary="?([^";\s]+)"?/', $content_type, $bm)) {
            return [];
        }
        $boundary = $bm[1];
        $parts    = preg_split('/--' . preg_quote($boundary, '/') . '(--)?/', $body);

        // Strip leading empty chunk and trailing closing chunk
        array_shift($parts);
        array_pop($parts);

        $data = [];
        foreach ($parts as $part) {
            $part = ltrim($part, "\r\n");
            if (!preg_match('/name="([^"]+)"/', $part, $nm)) {
                continue;
            }
            // Skip file parts (they have filename="...")
            if (preg_match('/filename="/', $part)) {
                continue;
            }
            $pieces = preg_split("/\r?\n\r?\n/", $part, 2);
            if (count($pieces) === 2) {
                $data[$nm[1]] = rtrim($pieces[1], "\r\n");
            }
        }
        return $data;
    }

    /**
     * Restrict a tblleads query to the rows the current staff can see —
     * mirrors leads_model::staff_can_access_lead(): admins and staff with
     * the leads/view permission see everything; otherwise visibility is
     * own-assigned plus assigned leads of staff they manage as a team
     * manager (resolved via tblteams.team_manager + team_members CSV).
     */
    private function _apply_lead_access_scope($leads_table, array $team_staff_ids = [])
    {
        if (is_admin() || has_permission('leads', '', 'view')) {
            return;
        }

        $staff_id = (int) get_staff_user_id();

        $this->db->group_start();
        $this->db->where($leads_table . '.assigned', $staff_id);
        $this->db->or_where($leads_table . '.is_public', 1);
        if (!empty($team_staff_ids)) {
            $this->db->or_where_in($leads_table . '.assigned', $team_staff_ids);
        }
        $this->db->group_end();
    }

    /**
     * Return the list of staff IDs the given staff manages as a team
     * manager — i.e. members of any tblteams row where team_manager =
     * $staff_id. Always includes $staff_id itself so the caller can use
     * the result directly in a where_in clause.
     */
    private function _get_managed_team_staff_ids($staff_id)
    {
        $staff_id       = (int) $staff_id;
        $team_staff_ids = [$staff_id];

        $teams = $this->db
            ->select('team_members')
            ->where('team_manager', $staff_id)
            ->get(db_prefix() . 'teams')
            ->result();

        foreach ($teams as $team) {
            if (empty($team->team_members)) {
                continue;
            }

            foreach (explode(',', $team->team_members) as $member_id) {
                $member_id = (int) trim($member_id);
                if ($member_id > 0 && !in_array($member_id, $team_staff_ids, TRUE)) {
                    $team_staff_ids[] = $member_id;
                }
            }
        }

        return $team_staff_ids;
    }

    function handle_lead_attachments_array($leadid, $index_name = 'file')
    {
        $path = get_upload_path_by_type('lead') . $leadid . '/';
        $CI = &get_instance();

        if (
            isset($_FILES[$index_name]['name'])
            && ($_FILES[$index_name]['name'] != '' || is_array($_FILES[$index_name]['name']) && count($_FILES[$index_name]['name']) > 0)
        ) {
            if (!is_array($_FILES[$index_name]['name'])) {
                $_FILES[$index_name]['name'] = [$_FILES[$index_name]['name']];
                $_FILES[$index_name]['type'] = [$_FILES[$index_name]['type']];
                $_FILES[$index_name]['tmp_name'] = [$_FILES[$index_name]['tmp_name']];
                $_FILES[$index_name]['error'] = [$_FILES[$index_name]['error']];
                $_FILES[$index_name]['size'] = [$_FILES[$index_name]['size']];
            }

            _file_attachments_index_fix($index_name);
            for ($i = 0; $i < count($_FILES[$index_name]['name']); $i++) {
                // Get the temp file path
                $tmpFilePath = $_FILES[$index_name]['tmp_name'][$i];

                // Make sure we have a filepath
                if (!empty($tmpFilePath) && $tmpFilePath != '') {
                    if (
                        _perfex_upload_error($_FILES[$index_name]['error'][$i])
                        || !_upload_extension_allowed($_FILES[$index_name]['name'][$i])
                    ) {
                        continue;
                    }

                    _maybe_create_upload_path($path);
                    $filename = unique_filename($path, $_FILES[$index_name]['name'][$i]);
                    $newFilePath = $path . $filename;

                    // Upload the file into the temp dir
                    if (move_uploaded_file($tmpFilePath, $newFilePath)) {
                        $CI = &get_instance();
                        $CI->load->model('leads_model');
                        $data = [];
                        $data[] = [
                            'file_name' => $filename,
                            'filetype' => $_FILES[$index_name]['type'][$i],
                        ];
                        $CI->leads_model->add_attachment_to_database($leadid, $data, false);
                    }
                }
            }
        }
        return true;
    }

}
