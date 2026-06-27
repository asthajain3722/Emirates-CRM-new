<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

class Db_leads extends REST_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('db_leads_model');
    }

    /**
     * @api {get} api/db_leads/:id Request DB lead information
     * @apiName GetDbLead
     * @apiGroup DB Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam {Number} [id] Optional DB lead ID.
     *
     * @apiSuccess {Object|Object[]} DB lead data with status/source names.
     * @apiError {Boolean} status Request status.
     * @apiError {String} message No data found or access denied.
     */
    public function data_get($id = '')
    {
        // Validate optional ID early to keep query paths strict.
        if ($id !== '' && !is_numeric($id)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid DB Lead ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        // Single-record mode enforces staff-level lead access checks.
        if ($id !== '') {
            if (!$this->db_leads_model->staff_can_access_lead($id)) {
                $this->response([
                    'status' => FALSE,
                    'message' => 'You do not have permission to view this DB lead.'
                ], REST_Controller::HTTP_FORBIDDEN);
            }

            $lead = $this->db_leads_model->get($id);

            if ($lead) {
                $lead->assigned_name = !empty($lead->assigned) ? get_staff_full_name($lead->assigned) : '';
                $this->response($lead, REST_Controller::HTTP_OK);
            }

            $this->response([
                'status' => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $db_leads_t = db_prefix() . 'db_leads';
        $status_t = db_prefix() . 'db_leads_status';
        $source_t = db_prefix() . 'db_leads_sources';

        // Resolve the team-manager scope once, before any QB state exists.
        // Looking it up after joins are added would inherit them and blow
        // up on the unrelated tblteams lookup.
        $team_staff_ids = (is_admin() || has_permission('db_leads', '', 'view'))
            ? []
            : $this->get_managed_team_staff_ids((int) get_staff_user_id());

        // Collection mode includes scoped visibility for admin/non-admin/team manager.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->select(
            $db_leads_t . '.*, ' .
            $status_t . '.name as status_name, ' .
            $source_t . '.name as source_name'
        );
        $this->db->from($db_leads_t);
        $this->db->join($status_t, $status_t . '.id = ' . $db_leads_t . '.status', 'left');
        $this->db->join($source_t, $source_t . '.id = ' . $db_leads_t . '.source', 'left');
        $this->apply_db_lead_access_scope($db_leads_t, $team_staff_ids);
        $this->db->order_by($db_leads_t . '.id', 'DESC');

        $leads = $this->db->get()->result_array();

        foreach ($leads as &$lead) {
            $lead['assigned_name'] = !empty($lead['assigned']) ? get_staff_full_name($lead['assigned']) : '';
        }

        if (!empty($leads)) {
            $this->response($leads, REST_Controller::HTTP_OK);
        }

        $this->response([
            'status' => FALSE,
            'message' => 'No data were found'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {post} api/db_leads Add New DB Lead
     * @apiName PostDbLead
     * @apiGroup DB Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {String} full_name Mandatory lead name.
     * @apiParam {Number} source Mandatory source ID.
     * @apiParam {Number} status Mandatory status ID.
     * @apiParam {String} [mobile_number] Optional phone number.
     * @apiParam {String} [email] Optional email.
     * @apiParam {Number} [assigned] Optional assigned staff ID (admin or valid manager scope).
     *
     * @apiSuccess {Boolean} status Request status.
     * @apiSuccess {String} message DB lead add successful.
     * @apiSuccess {Number} db_lead_id New DB lead ID.
     */
    public function data_post()
    {
        \modules\api\core\Apiinit::check_url('api');

        $this->form_validation->set_rules('full_name', 'DB Lead Name', 'trim|required|max_length[600]');
        $this->form_validation->set_rules('source', 'Source', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status' => FALSE,
                'error' => $this->form_validation->error_array(),
                'message' => validation_errors()
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        // Normalize request payload into an allowed DB field set.
        $payload = $this->input->post(NULL, TRUE);
        $payload = is_array($payload) ? $payload : [];

        $insert_data = $this->extract_db_lead_data($payload, FALSE);

        if (empty($insert_data['notes'])) {
            $insert_data['notes'] = '';
        }

        // Preserve existing behavior: non-admin creates are self-assigned and non-campaign.
        if (!is_admin()) {
            $insert_data['assigned'] = get_staff_user_id();
            $insert_data['campaign_id'] = 0;
        } elseif (!isset($insert_data['assigned'])) {
            $insert_data['assigned'] = 0;
        }

        // Duplicate checks are controlled by db_lead_unique_validation option.
        if ($this->is_duplicate_db_lead_by_validation_rules($insert_data)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Duplicate lead found based on validation rules.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        if (!empty($insert_data['project_id']) && !empty($insert_data['developer_id'])) {
            $project = $this->db_leads_model->get_project($insert_data['project_id']);
            if ($project && (int) $project->developer_id !== (int) $insert_data['developer_id']) {
                $insert_data['project_id'] = NULL;
            }
        }

        $insert_id = $this->db_leads_model->add($insert_data);

        if ($insert_id) {
            $this->response([
                'status' => TRUE,
                'message' => 'DB Lead add successful.',
                'db_lead_id' => (int) $insert_id
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status' => FALSE,
            'message' => 'DB Lead add fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {put} api/db_leads/:id Update DB Lead
     * @apiName PutDbLead
     * @apiGroup DB Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam {Number} id DB lead ID.
     *
     * @apiSuccess {Boolean} status Request status.
     * @apiSuccess {String} message DB lead update successful.
     */
    public function data_put($id = '')
    {
        if ($id === '' || !is_numeric($id)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid DB Lead ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        if (!$this->db_leads_model->staff_can_access_lead($id)) {
            $this->response([
                'status' => FALSE,
                'message' => 'You do not have permission to update this DB lead.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        $lead = $this->db_leads_model->get($id);
        if (!$lead) {
            $this->response([
                'status' => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        // Support JSON/urlencoded/multipart payloads for parity with existing clients.
        $parsed = $this->parse_request_body();
        if (empty($parsed)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Data Not Acceptable OR Not Provided'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $update_data = $this->extract_db_lead_data($parsed, TRUE);

        if (empty($update_data)) {
            $this->response([
                'status' => FALSE,
                'message' => 'No valid fields provided for update.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        // Non-admin assignment rules:
        // - self-assignment is always allowed
        // - team managers can assign only to members they manage
        // - when manager assigns, keep behavior limited to assignment field only
        $current_staff_id = (int) get_staff_user_id();
        if (!is_admin() && isset($update_data['assigned'])) {
            $requested_assigned = (int) $update_data['assigned'];

            if ($requested_assigned !== $current_staff_id) {
                if (!$this->is_team_manager($current_staff_id)) {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'You can only assign leads to yourself.'
                    ], REST_Controller::HTTP_FORBIDDEN);
                }

                if (!$this->is_member_of_managed_team($requested_assigned, $current_staff_id)) {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'You can only assign leads to members of your team.'
                    ], REST_Controller::HTTP_FORBIDDEN);
                }

                // Match existing non-admin manager behavior: only assignment changes.
                $update_data = ['assigned' => $requested_assigned];
            }
        }

        if (!empty($update_data['project_id']) && !empty($update_data['developer_id'])) {
            $project = $this->db_leads_model->get_project($update_data['project_id']);
            if ($project && (int) $project->developer_id !== (int) $update_data['developer_id']) {
                $update_data['project_id'] = NULL;
            }
        }

        $success = $this->db_leads_model->update($update_data, $id);
        $db_error = $this->db->error();

        if ($success || (int) $db_error['code'] === 0) {
            $payload = [
                'status'  => TRUE,
                'message' => 'DB Lead Update Successful.'
            ];

            // Mirror admin/Db_leads::update_db_lead_status — when the new
            // status is "Interested to buy", auto-convert the DB lead into
            // a regular lead and surface the result in the response.
            if (isset($update_data['status']) && $update_data['status'] !== NULL && $update_data['status'] !== '') {
                $status = $this->db_leads_model->get_status((int) $update_data['status']);
                if ($status && isset($status->name) && strtolower($status->name) === 'interested to buy') {
                    $conversion_result = $this->db_leads_model->convert_to_lead($id);
                    if (!empty($conversion_result['success'])) {
                        $payload['converted']     = TRUE;
                        $payload['new_lead_id']   = isset($conversion_result['lead_id']) ? (int) $conversion_result['lead_id'] : NULL;
                        $payload['message']       = 'DB Lead status updated and converted to lead successfully.';
                    } else {
                        $payload['converted']         = FALSE;
                        $payload['conversion_error']  = isset($conversion_result['message']) ? $conversion_result['message'] : 'Conversion failed.';
                    }
                }
            }

            $this->response($payload, REST_Controller::HTTP_OK);
        }

        $this->response([
            'status' => FALSE,
            'message' => 'DB Lead Update Fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {delete} api/db_leads/:id Delete a DB lead
     * @apiName DeleteDbLead
     * @apiGroup DB Lead
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {Number} id DB lead ID.
     *
     * @apiSuccess {Boolean} status  Request status.
     * @apiSuccess {String}  message DB lead delete successful.
     */
    public function data_delete($id = '')
    {
        $id = $this->security->xss_clean($id);

        if ($id === '' || !is_numeric($id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid DB Lead ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        // Non-admin staff must explicitly hold the 'leads' delete
        // capability before any access-scope check.
        if (!is_admin() && !has_permission('leads', '', 'delete')) {
            $this->response([
                'status'  => FALSE,
                'message' => 'You do not have permission to delete DB leads.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        // Same access contract as Leads::data_delete — only staff who can
        // access the lead (admin / view permission / owner / assignee /
        // public / team-manager scope) are allowed to delete it.
        if (!$this->db_leads_model->staff_can_access_lead($id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'You do not have permission to delete this DB lead.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        $lead = $this->db_leads_model->get($id);
        if (!$lead) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $output = method_exists($this->db_leads_model, 'delete')
            ? $this->db_leads_model->delete($id)
            : $this->db->where('id', (int) $id)->delete(db_prefix() . 'db_leads');

        if ($output === TRUE || $output === 1 || (is_bool($output) === false && $output)) {
            $this->response([
                'status'  => TRUE,
                'message' => 'DB Lead Delete Successful.'
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'  => FALSE,
            'message' => 'DB Lead Delete Fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {get} api/db_leads/listing Get all DB leads (paginated and filtered)
     * @apiName GetDbLeadsListing
     * @apiGroup DB Lead
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} [page=1] Page number.
     * @apiParam {Number} [limit=20] Page size (max 100).
     * @apiParam {String} [search] Search by name/contact/location fields.
     * @apiParam {Number|Number[]} [status] Filter by status ID(s).
     * @apiParam {Number} [source] Filter by source ID.
     * @apiParam {Number} [campaign_id] Filter by campaign ID.
     * @apiParam {Number} [assigned] Filter by assigned staff ID.
     * @apiParam {String} [start_date] Filter by dateadded from (Y-m-d).
     * @apiParam {String} [end_date] Filter by dateadded to (Y-m-d).
     * @apiParam {String} [sort_by=dateadded] Sort column.
     * @apiParam {String} [sort_order=DESC] Sort direction.
     *
     * @apiSuccess {Array} data Paginated DB leads.
     * @apiSuccess {Number} total Total matching rows.
     * @apiSuccess {Number} page Current page.
     * @apiSuccess {Number} limit Page size.
     * @apiSuccess {Boolean} hasMore Whether another page exists.
     */
    public function listing_get()
    {
        $page = (int) $this->input->get('page', TRUE);
        if ($page < 1) {
            $page = 1;
        }

        $limit = (int) $this->input->get('limit', TRUE);
        if ($limit < 1) {
            $limit = 20;
        }
        if ($limit > 100) {
            $limit = 100;
        }

        $offset = ($page - 1) * $limit;

        $db_leads_t = db_prefix() . 'db_leads';
        $status_t = db_prefix() . 'db_leads_status';
        $source_t = db_prefix() . 'db_leads_sources';
        $staff_t = db_prefix() . 'staff';
        $input = $this->input;

        // Resolve the team-manager scope once, before any QB state exists.
        // Looking it up inside apply_wheres would inherit the data query's
        // joins and break on the unrelated tblteams lookup.
        $team_staff_ids = (is_admin() || has_permission('db_leads', '', 'view'))
            ? []
            : $this->get_managed_team_staff_ids((int) get_staff_user_id());

        // Apply access rules and request filters once, then reuse for count and data queries.
        $apply_wheres = function () use ($db_leads_t, $input, $team_staff_ids) {
            $this->apply_db_lead_access_scope($db_leads_t, $team_staff_ids);

            $search = $input->get('search', TRUE);
            if (!empty($search)) {
                $this->db->group_start();
                $this->db->like($db_leads_t . '.full_name', $search);
                $this->db->or_like($db_leads_t . '.mobile_number', $search);
                $this->db->or_like($db_leads_t . '.email', $search);
                $this->db->or_like($db_leads_t . '.area', $search);
                $this->db->or_like($db_leads_t . '.city', $search);
                $this->db->or_like($db_leads_t . '.property_status', $search);
                $this->db->group_end();
            }

            $status_param = $input->get('status', TRUE);
            $status_ids = $this->parse_int_list($status_param);
            if (!empty($status_ids)) {
                $this->db->where_in($db_leads_t . '.status', $status_ids);
            }

            $source_param = $input->get('source', TRUE);
            if ($source_param !== NULL && $source_param !== '') {
                $this->db->where($db_leads_t . '.source', (int) $source_param);
            }

            $campaign_param = $input->get('campaign', TRUE);
            if ($campaign_param === NULL || $campaign_param === '') {
                $campaign_param = $input->get('campaign_id', TRUE);
            }
            if ($campaign_param !== NULL && $campaign_param !== '') {
                $this->db->where($db_leads_t . '.campaign_id', (int) $campaign_param);
            }

            $assigned_param = $input->get('assigned', TRUE);
            if ($assigned_param !== NULL && $assigned_param !== '') {
                $this->db->where($db_leads_t . '.assigned', (int) $assigned_param);
            }

            $area = $input->get('area', TRUE);
            if (!empty($area)) {
                $this->db->like($db_leads_t . '.area', $area);
            }

            $date_from = $input->get('start_date', TRUE);
            if (empty($date_from)) {
                $date_from = $input->get('periodfrom', TRUE);
            }
            if (!empty($date_from)) {
                $this->db->where('DATE(' . $db_leads_t . '.dateadded) >=', $date_from);
            }

            $date_to = $input->get('end_date', TRUE);
            if (empty($date_to)) {
                $date_to = $input->get('periodto', TRUE);
            }
            if (!empty($date_to)) {
                $this->db->where('DATE(' . $db_leads_t . '.dateadded) <=', $date_to);
            }

            $country = $input->get('country', TRUE);
            if ($country !== NULL && $country !== '') {
                $this->db->where($db_leads_t . '.country', (int) $country);
            }

            $language = $input->get('language', TRUE);
            if (!empty($language)) {
                $this->db->where($db_leads_t . '.language', $language);
            }

            $developer = $input->get('developer_id', TRUE);
            if ($developer !== NULL && $developer !== '') {
                $this->db->where($db_leads_t . '.developer_id', (int) $developer);
            }

            $project = $input->get('project_id', TRUE);
            if ($project !== NULL && $project !== '') {
                $this->db->where($db_leads_t . '.project_id', (int) $project);
            }

            $unit_type = $input->get('unit_type', TRUE);
            if (!empty($unit_type)) {
                $this->db->where($db_leads_t . '.unit_type', $unit_type);
            }
        };

        // Count query for pagination metadata.
        $this->db->reset_query();
        $this->db->cache_off();
        $apply_wheres();
        $total = $this->db->count_all_results($db_leads_t);

        // Data query for paginated listing payload.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->join($status_t, $status_t . '.id = ' . $db_leads_t . '.status', 'left');
        $this->db->join($source_t, $source_t . '.id = ' . $db_leads_t . '.source', 'left');
        $this->db->join($staff_t, $staff_t . '.staffid = ' . $db_leads_t . '.assigned', 'left');
        $apply_wheres();

        $allowed_sort = ['id', 'full_name', 'budget', 'dateadded', 'last_status_change'];
        $sort_by = $this->input->get('sort_by', TRUE);
        if (empty($sort_by) || !in_array($sort_by, $allowed_sort, TRUE)) {
            $sort_by = 'dateadded';
        }

        $sort_order = strtoupper((string) $this->input->get('sort_order', TRUE));
        if ($sort_order !== 'ASC') {
            $sort_order = 'DESC';
        }

        $this->db->order_by($db_leads_t . '.' . $sort_by, $sort_order);
        $this->db->limit($limit, $offset);

        $this->db->select(
            $db_leads_t . '.*, ' .
            $status_t . '.name as status_name, ' .
            $source_t . '.name as source_name, ' .
            $staff_t . '.firstname as assigned_firstname, ' .
            $staff_t . '.lastname as assigned_lastname'
        );

        $leads = $this->db->get($db_leads_t)->result_array();

        foreach ($leads as &$lead) {
            $first = isset($lead['assigned_firstname']) ? trim($lead['assigned_firstname']) : '';
            $last = isset($lead['assigned_lastname']) ? trim($lead['assigned_lastname']) : '';
            $lead['assigned_name'] = trim($first . ' ' . $last);
        }

        if (!empty($leads)) {
            $this->response([
                'data' => $leads,
                'total' => (int) $total,
                'page' => $page,
                'limit' => $limit,
                'hasMore' => ($offset + $limit) < $total,
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status' => FALSE,
            'message' => 'No DB leads found.',
            'total' => 0,
            'page' => $page,
            'limit' => $limit,
            'hasMore' => FALSE,
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {post} api/db_leads/bulk_assign Bulk-assign DB leads to a staff member
     * @apiName BulkAssignDbLeads
     * @apiGroup DB Lead
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID (must be admin).
     *
     * @apiParam {Number}   assigned       Mandatory. Staff ID to assign the leads to.
     * @apiParam {Number[]} db_lead_ids    Mandatory. Array of DB lead IDs (or comma-separated string).
     *
     * @apiSuccess {Boolean} status        Request status.
     * @apiSuccess {Number}  total_updated Number of DB leads whose `assigned` was actually changed.
     */
    public function bulk_assign_post()
    {
        if (!is_admin()) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Only admin staff may bulk-assign DB leads.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        $assigned = $this->input->post('assigned', TRUE);
        $lead_ids = $this->input->post('db_lead_ids', TRUE);
        if ($lead_ids === NULL || $lead_ids === '') {
            // Allow `lead_ids` as an alias for parity with /api/leads.
            $lead_ids = $this->input->post('lead_ids', TRUE);
        }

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
                'message' => '`db_lead_ids` is required (array or comma-separated list).'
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
                'message' => 'No valid DB lead IDs provided.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $this->db->where('staffid', $assigned);
        $this->db->where('active', 1);
        $assignee = $this->db->get(db_prefix() . 'staff')->row();
        if (!$assignee) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Target staff is not an active user.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        // Mirror admin/Db_leads::bulk_action — when assigning we also clear
        // the campaign link and stamp last_status_change.
        $this->db->where_in('id', $valid_ids);
        $this->db->update(db_prefix() . 'db_leads', [
            'assigned'           => $assigned,
            'campaign_id'        => 0,
            'last_status_change' => date('Y-m-d H:i:s'),
        ]);
        $total_updated = (int) $this->db->affected_rows();

        $this->response([
            'status'        => TRUE,
            'message'       => $total_updated . ' DB lead(s) reassigned to ' . $assignee->firstname . ' ' . $assignee->lastname . '.',
            'total_updated' => $total_updated,
            'assigned'      => $assigned,
        ], REST_Controller::HTTP_OK);
    }

    private function extract_db_lead_data($payload, $is_update)
    {
        $allowed_fields = [
            'full_name',
            'mobile_number',
            'email',
            'country',
            'language',
            'area',
            'city',
            'observer',
            'bedroom',
            'unit_number',
            'source',
            'status',
            'assigned',
            'property_status',
            'unit_type',
            'budget',
            'location_preference',
            'notes',
            'developer_id',
            'project_id',
            'campaign_id',
            'is_public',
            'custom_fields',
        ];

        $data = [];
        foreach ($allowed_fields as $field) {
            if (array_key_exists($field, $payload)) {
                $data[$field] = $payload[$field];
            }
        }

        $numeric_fields = ['country', 'bedroom', 'source', 'status', 'assigned', 'budget', 'developer_id', 'project_id', 'campaign_id'];
        foreach ($numeric_fields as $field) {
            if (array_key_exists($field, $data) && $data[$field] === '') {
                $data[$field] = NULL;
            }
        }

        if (isset($data['custom_fields']) && is_array($data['custom_fields'])) {
            $data['custom_fields'] = json_encode($data['custom_fields']);
        }

        if (!isset($data['custom_fields']) && isset($payload['custom_field_key']) && isset($payload['custom_field_value'])) {
            $keys = is_array($payload['custom_field_key']) ? $payload['custom_field_key'] : [];
            $values = is_array($payload['custom_field_value']) ? $payload['custom_field_value'] : [];
            $custom_fields = [];

            for ($i = 0; $i < count($keys); $i++) {
                if (!empty($keys[$i])) {
                    $custom_fields[] = [
                        'key' => $keys[$i],
                        'value' => isset($values[$i]) ? $values[$i] : ''
                    ];
                }
            }

            $data['custom_fields'] = !empty($custom_fields) ? json_encode($custom_fields) : '';
        }

        if (!$is_update && !isset($data['notes'])) {
            $data['notes'] = '';
        }

        return $data;
    }

    private function is_duplicate_db_lead_by_validation_rules($data)
    {
        $validation_fields = json_decode(get_option('db_lead_unique_validation'), TRUE);
        if (!$validation_fields || !is_array($validation_fields)) {
            return FALSE;
        }

        if (in_array('mobile_number', $validation_fields, TRUE) && !empty($data['mobile_number'])) {
            if ($this->db_leads_model->get_lead_by_mobile($data['mobile_number'])) {
                return TRUE;
            }
        }

        if (in_array('email', $validation_fields, TRUE) && !empty($data['email'])) {
            if ($this->db_leads_model->get_lead_by_email($data['email'])) {
                return TRUE;
            }
        }

        if (in_array('full_name', $validation_fields, TRUE) && !empty($data['full_name'])) {
            if ($this->db_leads_model->get_lead_by_name($data['full_name'])) {
                return TRUE;
            }
        }

        return FALSE;
    }

    private function parse_request_body()
    {
        $content_type = (string) $this->input->server('CONTENT_TYPE', TRUE);
        $raw = file_get_contents('php://input');
        $parsed = [];

        if (stripos($content_type, 'application/json') !== FALSE) {
            $decoded = json_decode($this->security->xss_clean($raw), TRUE);
            $parsed = is_array($decoded) ? $decoded : [];
        } elseif (stripos($content_type, 'multipart/form-data') !== FALSE) {
            $parsed = $this->parse_multipart_body($raw, $content_type);
        } else {
            parse_str($raw, $parsed);
        }

        if (!is_array($parsed)) {
            $parsed = [];
        }

        if (!empty($_POST) && is_array($_POST)) {
            $parsed = array_merge($parsed, $_POST);
        }

        return $parsed;
    }

    private function parse_multipart_body($body, $content_type)
    {
        if (!preg_match('/boundary="?([^";\\s]+)"?/', $content_type, $matches)) {
            return [];
        }

        $boundary = $matches[1];
        $parts = preg_split('/--' . preg_quote($boundary, '/') . '(--)?/', $body);

        array_shift($parts);
        array_pop($parts);

        $data = [];
        foreach ($parts as $part) {
            $part = ltrim($part, "\r\n");
            if (!preg_match('/name="([^"]+)"/', $part, $name_match)) {
                continue;
            }

            if (preg_match('/filename="/', $part)) {
                continue;
            }

            $chunks = preg_split("/\r?\n\r?\n/", $part, 2);
            if (count($chunks) !== 2) {
                continue;
            }

            $value = rtrim($chunks[1], "\r\n");
            $field_name = $name_match[1];

            if (substr($field_name, -2) === '[]') {
                $base_name = substr($field_name, 0, -2);
                if (!isset($data[$base_name]) || !is_array($data[$base_name])) {
                    $data[$base_name] = [];
                }
                $data[$base_name][] = $value;
            } else {
                $data[$field_name] = $value;
            }
        }

        return $data;
    }

    private function parse_int_list($value)
    {
        $raw = [];

        if (is_array($value)) {
            $raw = $value;
        } elseif (is_string($value) && $value !== '') {
            $raw = explode(',', $value);
        } elseif ($value !== NULL && $value !== '') {
            $raw = [$value];
        }

        $result = [];
        foreach ($raw as $item) {
            $item = (int) trim((string) $item);
            if ($item > 0) {
                $result[] = $item;
            }
        }

        return array_values(array_unique($result));
    }

    /**
     * Restrict a tbldb_leads query to the rows the current staff can see.
     *
     * `$team_staff_ids` must be precomputed by the caller before any other
     * QB state is built — looking it up here would inherit the outer
     * query's joins and break on tblteams.
     */
    private function apply_db_lead_access_scope($db_leads_table, array $team_staff_ids = [])
    {
        if (is_admin() || has_permission('db_leads', '', 'view')) {
            return;
        }

        $staff_id = (int) get_staff_user_id();

        $this->db->group_start();
        $this->db->where($db_leads_table . '.assigned', $staff_id);
        // $this->db->or_where($db_leads_table . '.addedfrom', $staff_id);
        // $this->db->or_where($db_leads_table . '.is_public', 1);

        if (!empty($team_staff_ids)) {
            $this->db->or_where_in($db_leads_table . '.assigned', $team_staff_ids);
        }
        $this->db->group_end();
    }

    private function is_team_manager($staff_id)
    {
        $count = $this->db
            ->where('team_manager', (int) $staff_id)
            ->count_all_results(db_prefix() . 'teams');

        return $count > 0;
    }

    private function get_managed_team_staff_ids($staff_id)
    {
        $staff_id = (int) $staff_id;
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

            $member_ids = explode(',', $team->team_members);
            foreach ($member_ids as $member_id) {
                $member_id = (int) trim($member_id);
                if ($member_id > 0 && !in_array($member_id, $team_staff_ids, TRUE)) {
                    $team_staff_ids[] = $member_id;
                }
            }
        }

        return $team_staff_ids;
    }

    private function is_member_of_managed_team($target_staff_id, $manager_staff_id)
    {
        $team_staff_ids = $this->get_managed_team_staff_ids($manager_staff_id);
        return in_array((int) $target_staff_id, $team_staff_ids, TRUE);
    }
}
