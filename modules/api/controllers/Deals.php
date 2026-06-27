<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

class Deals extends REST_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('deals_model');
    }

    /**
     * @api {get} api/deals/:id Request deal information
     * @apiName GetDeal
     * @apiGroup Deal
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam {Number} [id] Optional deal ID.
     *
     * @apiSuccess {Object|Object[]} Deal data with resolved status/type/source names.
     *
     * @apiError {Boolean} status Request status.
     * @apiError {String} message No data found or access denied.
     */
    public function data_get($id = '')
    {
        // Validate optional ID early for safer query construction.
        if ($id !== '' && !is_numeric($id)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid Deal ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $deals_t = db_prefix() . 'deals';
        $status_t = db_prefix() . 'deals_statuses';
        $type_t = db_prefix() . 'deals_types';
        $source_t = db_prefix() . 'deals_sources';

        // Build a single base query shape and branch for single vs collection response.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->select(
            $deals_t . '.*, ' .
            $status_t . '.name as status_name, ' .
            $type_t . '.name as type_name, ' .
            $source_t . '.name as source_name'
        );
        $this->db->from($deals_t);
        $this->db->join($status_t, $status_t . '.id = ' . $deals_t . '.deal_status', 'left');
        $this->db->join($type_t, $type_t . '.id = ' . $deals_t . '.deal_type', 'left');
        $this->db->join($source_t, $source_t . '.id = ' . $deals_t . '.deal_source', 'left');

        // Single-record mode includes access validation for non-admin staff.
        if ($id !== '') {
            $this->db->where($deals_t . '.id', (int) $id);
            $deal = $this->db->get()->row();

            if (!$deal) {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No data were found'
                ], REST_Controller::HTTP_NOT_FOUND);
            }

            if (!$this->can_access_deal_by_addedfrom($deal)) {
                $this->response([
                    'status' => FALSE,
                    'message' => 'You do not have permission to view this deal.'
                ], REST_Controller::HTTP_FORBIDDEN);
            }

            $deal->addedfrom_name = !empty($deal->addedfrom) ? get_staff_full_name($deal->addedfrom) : '';

            // Strip client_phone for non-admin / non-agent / non-permission staff.
            $this->redact_deal_contact($deal);

            $this->response($deal, REST_Controller::HTTP_OK);
        }

        // Collection mode: own-or-view-permission scoping. Admins and
        // holders of 'deals' view permission see every row; otherwise
        // the list is limited to deals the current staff created.
        if (!is_admin() && !has_permission('deals', '', 'view')) {
            $this->db->where($deals_t . '.addedfrom', (int) get_staff_user_id());
        }

        $this->db->order_by($deals_t . '.id', 'DESC');
        $deals = $this->db->get()->result_array();

        foreach ($deals as &$deal) {
            $deal['addedfrom_name'] = !empty($deal['addedfrom']) ? get_staff_full_name($deal['addedfrom']) : '';
            $this->redact_deal_contact($deal);
        }
        unset($deal);

        if (!empty($deals)) {
            $this->response($deals, REST_Controller::HTTP_OK);
        }

        $this->response([
            'status' => FALSE,
            'message' => 'No data were found'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {post} api/deals Add New Deal
     * @apiName PostDeal
     * @apiGroup Deal
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {String} deal_name Mandatory deal name.
     * @apiParam {Number} [deal_status] Optional deal status ID.
     * @apiParam {Number} [deal_type] Optional deal type ID.
     * @apiParam {Number} [deal_source] Optional deal source ID.
     * @apiParam {Number} [addedfrom] Optional creator staff ID (admin only).
     * @apiParam {String} [client_name] Optional client name.
     * @apiParam {String} [client_phone] Optional client phone.
     * @apiParam {String} [client_email] Optional client email.
     * @apiParam {String} [agent] Optional JSON array of agent split details.
     *
     * @apiSuccess {Boolean} status Request status.
     * @apiSuccess {String} message Deal add successful.
     * @apiSuccess {Number} dealid New deal ID.
     */
    public function data_post()
    {
        \modules\api\core\Apiinit::check_url('api');

        $this->form_validation->set_rules('deal_name', 'Deal Name', 'trim|required|max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status' => FALSE,
                'error' => $this->form_validation->error_array(),
                'message' => validation_errors()
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        // Keep the payload-to-DB mapping centralized to avoid field drift.
        $payload = $this->input->post(NULL, TRUE);
        $insert_data = $this->extract_deal_data(is_array($payload) ? $payload : []);

        if (empty($insert_data['deal_name'])) {
            $this->response([
                'status' => FALSE,
                'message' => 'Deal name is required.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $insert_id = $this->deals_model->add($insert_data);

        if ($insert_id) {
            $this->response([
                'status' => TRUE,
                'message' => 'Deal add successful.',
                'dealid' => (int) $insert_id
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status' => FALSE,
            'message' => 'Deal add fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {put} api/deals/:id Update a deal
     * @apiName PutDeal
     * @apiGroup Deal
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     * @apiParam {Number} id Deal ID.
     *
     * @apiSuccess {Boolean} status Request status.
     * @apiSuccess {String} message Deal update successful.
     */
    public function data_put($id = '')
    {
        if ($id === '' || !is_numeric($id)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid Deal ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $deal = $this->deals_model->get($id);

        if (!$deal) {
            $this->response([
                'status' => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        if (!$this->can_edit_deal($deal)) {
            $this->response([
                'status' => FALSE,
                'message' => 'You do not have permission to update this deal.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        // Support JSON, urlencoded, and multipart PUT payloads.
        $parsed = $this->parse_request_body();

        if (empty($parsed)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Data Not Acceptable OR Not Provided'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $update_data = $this->extract_deal_data($parsed);

        if (empty($update_data)) {
            $this->response([
                'status' => FALSE,
                'message' => 'No valid fields provided for update.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        $success = $this->deals_model->update($update_data, $id);
        $db_error = $this->db->error();

        if ($success || (int) $db_error['code'] === 0) {
            $this->response([
                'status' => TRUE,
                'message' => 'Deal Update Successful.'
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status' => FALSE,
            'message' => 'Deal Update Fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {delete} api/deals/:id Delete a deal
     * @apiName DeleteDeal
     * @apiGroup Deal
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {Number} id Deal ID.
     *
     * @apiDescription Non-admin staff may only delete their own deals
     *                 (addedfrom = X-User-Id). Mirrors the MVC delete():
     *                 physical attachment files are cleaned up before the
     *                 row is removed.
     *
     * @apiSuccess {Boolean} status  Request status.
     * @apiSuccess {String}  message Deal delete successful.
     */
    public function data_delete($id = '')
    {
        $id = $this->security->xss_clean($id);

        if ($id === '' || !is_numeric($id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Deal ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $deal = $this->deals_model->get($id);
        if (!$deal) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No data were found'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        // Same contract as admin/Deals::delete — admin or the staff who
        // created the deal may delete it.
        if (!$this->can_edit_deal($deal)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'You do not have permission to delete this deal.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        // Remove physical attachment files before deleting the row, so
        // orphaned uploads don't pile up on disk.
        $doc_fields = ['attachments', 'personal_documents', 'finance_documents', 'property_documents'];
        foreach ($doc_fields as $df) {
            if (empty($deal->{$df})) {
                continue;
            }
            $file_list = json_decode($deal->{$df}, true);
            if (!is_array($file_list)) {
                continue;
            }
            foreach ($file_list as $file_url) {
                $file_path = str_replace(site_url(), FCPATH, $file_url);
                if (file_exists($file_path) && !is_dir($file_path)) {
                    @unlink($file_path);
                }
            }
        }

        $success = $this->deals_model->delete($id);

        if ($success === TRUE || $success === 1 || (is_bool($success) === false && $success)) {
            $this->response([
                'status'  => TRUE,
                'message' => 'Deal Delete Successful.'
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'  => FALSE,
            'message' => 'Deal Delete Fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {get} api/deals/listing Get all deals (paginated and filtered)
     * @apiName GetDealsListing
     * @apiGroup Deal
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} [page=1] Page number.
     * @apiParam {Number} [limit=20] Page size (max 100).
     * @apiParam {String} [search] Search by deal/client fields.
     * @apiParam {Number|Number[]} [deal_status] Filter by status ID(s).
     * @apiParam {Number} [deal_type] Filter by type ID.
     * @apiParam {Number} [deal_source] Filter by source ID.
     * @apiParam {Number} [addedfrom] Filter by deal creator staff ID.
     * @apiParam {String} [date_from] Filter by created date from (Y-m-d).
     * @apiParam {String} [date_to] Filter by created date to (Y-m-d).
     * @apiParam {String} [sort_by=datecreated] Sort column.
     * @apiParam {String} [sort_order=DESC] Sort direction.
     *
     * @apiSuccess {Array} data Paginated deals.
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

        $deals_t = db_prefix() . 'deals';
        $status_t = db_prefix() . 'deals_statuses';
        $type_t = db_prefix() . 'deals_types';
        $source_t = db_prefix() . 'deals_sources';
        $input = $this->input;

        // Own-or-view-permission scope: non-admin staff without the
        // 'deals' view permission see only their own deals.
        $current_staff_id = (int) get_staff_user_id();
        $apply_scope      = (!is_admin() && !has_permission('deals', '', 'view'));

        // Apply scoped access + request filters consistently to count and data queries.
        $apply_wheres = function () use ($deals_t, $input, $apply_scope, $current_staff_id) {
            if ($apply_scope) {
                $this->db->where($deals_t . '.addedfrom', $current_staff_id);
            }

            $search = $input->get('search', TRUE);
            if (!empty($search)) {
                $this->db->group_start();
                $this->db->like($deals_t . '.deal_name', $search);
                $this->db->or_like($deals_t . '.client_name', $search);
                $this->db->or_like($deals_t . '.client_phone', $search);
                $this->db->or_like($deals_t . '.client_email', $search);
                $this->db->or_like($deals_t . '.unit_number', $search);
                $this->db->group_end();
            }

            $status_param = $input->get('deal_status', TRUE);
            if ($status_param === NULL || $status_param === '') {
                $status_param = $input->get('status', TRUE);
            }
            $status_ids = $this->parse_int_list($status_param);
            if (!empty($status_ids)) {
                $this->db->where_in($deals_t . '.deal_status', $status_ids);
            }

            $type_param = $input->get('deal_type', TRUE);
            if ($type_param === NULL || $type_param === '') {
                $type_param = $input->get('type', TRUE);
            }
            if ($type_param !== NULL && $type_param !== '') {
                $this->db->where($deals_t . '.deal_type', (int) $type_param);
            }

            $source_param = $input->get('deal_source', TRUE);
            if ($source_param === NULL || $source_param === '') {
                $source_param = $input->get('source', TRUE);
            }
            if ($source_param !== NULL && $source_param !== '') {
                $this->db->where($deals_t . '.deal_source', (int) $source_param);
            }

            $addedfrom = $input->get('addedfrom', TRUE);
            if ($addedfrom !== NULL && $addedfrom !== '') {
                $addedfrom = (int) $addedfrom;
                // When scoping is active the WHERE on own addedfrom is
                // already applied; only honour an explicit filter if the
                // caller has broader visibility or is requesting their own.
                if (!$apply_scope || $addedfrom === $current_staff_id) {
                    $this->db->where($deals_t . '.addedfrom', $addedfrom);
                }
            }

            $date_from = $input->get('date_from', TRUE);
            if (empty($date_from)) {
                $date_from = $input->get('view_date_created_from', TRUE);
            }
            if (!empty($date_from)) {
                $this->db->where('DATE(' . $deals_t . '.datecreated) >=', $date_from);
            }

            $date_to = $input->get('date_to', TRUE);
            if (empty($date_to)) {
                $date_to = $input->get('view_date_created_to', TRUE);
            }
            if (!empty($date_to)) {
                $this->db->where('DATE(' . $deals_t . '.datecreated) <=', $date_to);
            }
        };

        // Count query for pagination metadata.
        $this->db->reset_query();
        $this->db->cache_off();
        $apply_wheres();
        $total = $this->db->count_all_results($deals_t);

        // Data query for current page payload.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->join($status_t, $status_t . '.id = ' . $deals_t . '.deal_status', 'left');
        $this->db->join($type_t, $type_t . '.id = ' . $deals_t . '.deal_type', 'left');
        $this->db->join($source_t, $source_t . '.id = ' . $deals_t . '.deal_source', 'left');
        $apply_wheres();

        $allowed_sort = ['id', 'deal_name', 'deal_value', 'unit_price', 'total_commission', 'close_date', 'datecreated'];
        $sort_by = $this->input->get('sort_by', TRUE);
        if (empty($sort_by) || !in_array($sort_by, $allowed_sort, TRUE)) {
            $sort_by = 'datecreated';
        }

        $sort_order = strtoupper((string) $this->input->get('sort_order', TRUE));
        if ($sort_order !== 'ASC') {
            $sort_order = 'DESC';
        }

        $this->db->order_by($deals_t . '.' . $sort_by, $sort_order);
        $this->db->limit($limit, $offset);

        $this->db->select(
            $deals_t . '.*, ' .
            $status_t . '.name as status_name, ' .
            $type_t . '.name as type_name, ' .
            $source_t . '.name as source_name'
        );

        $deals = $this->db->get($deals_t)->result_array();

        foreach ($deals as &$deal) {
            $deal['addedfrom_name'] = !empty($deal['addedfrom']) ? get_staff_full_name($deal['addedfrom']) : '';
            $this->redact_deal_contact($deal);
        }
        unset($deal);

        if (!empty($deals)) {
            $this->response([
                'data' => $deals,
                'total' => (int) $total,
                'page' => $page,
                'limit' => $limit,
                'hasMore' => ($offset + $limit) < $total,
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status' => FALSE,
            'message' => 'No deals found.',
            'total' => 0,
            'page' => $page,
            'limit' => $limit,
            'hasMore' => FALSE,
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    private function extract_deal_data($payload)
    {
        $allowed_fields = [
            'deal_name',
            'close_date',
            'deal_status',
            'deal_type',
            'deal_source',
            'addedfrom',
            'client_name',
            'client_phone',
            'client_email',
            'client_classification',
            'client_activity',
            'client_country',
            'unit_number',
            'unit_type',
            'unit_price',
            'building_number',
            'floor_number',
            'project',
            'developers',
            'down_payment',
            'dld_fee',
            'total_commission',
            'company_commission',
            'outside_commission',
            'resolved_amount',
            'deal_value',
            'admin_fee',
            'paid_amount',
            'unpaid_amount',
        ];

        $data = [];
        foreach ($allowed_fields as $field) {
            if (array_key_exists($field, $payload)) {
                $data[$field] = $payload[$field];
            }
        }

        if (!is_admin()) {
            unset($data['addedfrom']);
        }

        $numeric_fields = [
            'unit_price',
            'down_payment',
            'dld_fee',
            'total_commission',
            'company_commission',
            'outside_commission',
            'resolved_amount',
            'deal_value',
            'admin_fee',
            'paid_amount',
            'unpaid_amount',
        ];

        foreach ($numeric_fields as $field) {
            if (array_key_exists($field, $data) && $data[$field] === '') {
                $data[$field] = NULL;
            }
        }

        if (array_key_exists('agent', $payload)) {
            $data['agent'] = $this->normalize_agents_from_agent_payload($payload['agent']);
        } elseif (array_key_exists('agent_staffid', $payload)) {
            $staffids = is_array($payload['agent_staffid']) ? $payload['agent_staffid'] : [$payload['agent_staffid']];
            $commissions = [];
            if (array_key_exists('agent_commission', $payload)) {
                $commissions = is_array($payload['agent_commission']) ? $payload['agent_commission'] : [$payload['agent_commission']];
            }
            $data['agent'] = $this->normalize_agents_from_staff_lists($staffids, $commissions);
        }

        return $data;
    }

    private function normalize_agents_from_agent_payload($agent_payload)
    {
        if (is_string($agent_payload)) {
            $decoded = json_decode($agent_payload, TRUE);
            if (json_last_error() === JSON_ERROR_NONE) {
                $agent_payload = $decoded;
            }
        }

        if (!is_array($agent_payload)) {
            return NULL;
        }

        $agents = [];
        foreach ($agent_payload as $agent) {
            if (!is_array($agent) || !isset($agent['staffid'])) {
                continue;
            }

            $staffid = (int) $agent['staffid'];
            if ($staffid <= 0) {
                continue;
            }

            $commission = '';
            if (isset($agent['commission']) && is_numeric($agent['commission'])) {
                $commission = (string) $agent['commission'];
            }

            $agents[] = [
                'staffid' => (string) $staffid,
                'commission' => $commission,
            ];
        }

        return !empty($agents) ? json_encode($agents) : NULL;
    }

    private function normalize_agents_from_staff_lists($staffids, $commissions)
    {
        $agents = [];

        foreach ($staffids as $idx => $sid) {
            $sid = trim((string) $sid);
            if ($sid === '' || !is_numeric($sid)) {
                continue;
            }

            $commission = '';
            if (isset($commissions[$idx]) && is_numeric($commissions[$idx])) {
                $commission = (string) $commissions[$idx];
            }

            $agents[] = [
                'staffid' => (string) (int) $sid,
                'commission' => $commission,
            ];
        }

        return !empty($agents) ? json_encode($agents) : NULL;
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

    private function get_team_staff_ids_for_access($staff_id = NULL)
    {
        $staff_id = $staff_id !== NULL ? (int) $staff_id : (int) get_staff_user_id();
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

    /**
     * View rule: admin → yes; own deal (addedfrom = staff) → yes; otherwise
     * must hold has_permission('deals', '', 'view'). Mirrors the policy
     * "if own then can view, if not own then check for view permission".
     */
    private function can_access_deal_by_addedfrom($deal, $staff_id = NULL)
    {
        if (is_admin()) {
            return TRUE;
        }

        if (empty($deal) || !isset($deal->addedfrom)) {
            return FALSE;
        }

        $staff_id = $staff_id !== NULL ? (int) $staff_id : (int) get_staff_user_id();

        if ((int) $deal->addedfrom === $staff_id) {
            return TRUE;
        }

        return has_permission('deals', '', 'view');
    }

    /**
     * Hide `client_phone` for staff who don't have permission to see deal
     * contact info. Mirrors admin/deals/deal_view.php:
     *   admin
     *   OR has_permission('deals_contact', '', 'view')
     *   OR (has_permission('deals_contact', '', 'view_manager')
     *       AND current staff manages a team that contains the deal owner).
     */
    private function redact_deal_contact(&$deal)
    {
        if (is_admin() || has_permission('deals_contact', '', 'view')) {
            return;
        }

        $addedfrom = is_object($deal)
            ? (isset($deal->addedfrom) ? (int) $deal->addedfrom : 0)
            : (isset($deal['addedfrom']) ? (int) $deal['addedfrom'] : 0);
        $current_staff_id = (int) get_staff_user_id();

        // Owner of the deal always sees client contact, regardless of
        // the `deals_contact` permission flags.
        if ($addedfrom > 0 && $addedfrom === $current_staff_id) {
            return;
        }

        if ($addedfrom > 0
            && has_permission('deals_contact', '', 'view_manager')
            && $this->is_team_manager_of($addedfrom, $current_staff_id)) {
            return;
        }

        if (is_object($deal)) {
            if (property_exists($deal, 'client_phone')) {
                $deal->client_phone = NULL;
            }
        } elseif (is_array($deal) && array_key_exists('client_phone', $deal)) {
            $deal['client_phone'] = NULL;
        }
    }

    /**
     * True when $manager_staff_id is listed as team_manager on a team
     * whose team_members CSV contains $target_staff_id. Used to gate the
     * `view_manager` deals_contact permission.
     */
    private function is_team_manager_of($target_staff_id, $manager_staff_id = NULL)
    {
        $target_staff_id  = (int) $target_staff_id;
        $manager_staff_id = $manager_staff_id !== NULL ? (int) $manager_staff_id : (int) get_staff_user_id();

        if ($target_staff_id <= 0 || $manager_staff_id <= 0) {
            return FALSE;
        }

        $teams = $this->db
            ->select('team_members')
            ->where('team_manager', $manager_staff_id)
            ->get(db_prefix() . 'teams')
            ->result();

        foreach ($teams as $team) {
            if (empty($team->team_members)) {
                continue;
            }
            foreach (explode(',', $team->team_members) as $member_id) {
                if ((int) trim($member_id) === $target_staff_id) {
                    return TRUE;
                }
            }
        }
        return FALSE;
    }

    private function can_edit_deal($deal, $staff_id = NULL)
    {
        if (is_admin()) {
            return TRUE;
        }

        if (empty($deal) || !isset($deal->addedfrom)) {
            return FALSE;
        }

        $staff_id = $staff_id !== NULL ? (int) $staff_id : (int) get_staff_user_id();
        return (int) $deal->addedfrom === $staff_id;
    }
}
