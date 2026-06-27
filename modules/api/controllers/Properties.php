<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__.'/REST_Controller.php';
/**
 * Properties API Controller
 *
 * Handles property-related API endpoints including brochure generation,
 * property listing, and property detail retrieval.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Properties extends REST_Controller {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();
        $this->load->model('Api_model');
    }

    /**
     * @api {get} api/properties/offplan_brochure Generate Offplan Property Brochure PDF
     * @apiName GetOffplanBrochure
     * @apiGroup Properties
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiParam {Number} p_id          Mandatory Property/Project unique ID (passed as query parameter).
     * @apiParam {String} [output_type] Optional PDF output type. "I" to display inline in browser (default),
     *                                  "D" to force download. Defaults to "I".
     *
     * @apiDescription Fetches project data from the external property API, merges it with the authenticated
     *                 staff member's agent details (name, phone, email), and generates a branded offplan
     *                 brochure PDF. The PDF includes property description, developer info, location map,
     *                 typical unit layouts, and unit pricing.
     *
     *                 The agent details are automatically populated from the authenticated staff member's
     *                 profile. If the staff email is not a company domain email, a default email is used.
     *                 If no phone number is set, a default placeholder is used.
     *
     * @apiExample {curl} Example usage:
     *     curl -X GET "https://your-domain.com/api/properties/offplan_brochure?p_id=5" \
     *       -H "Authorization: Basic BASE64_TOKEN"
     *
     * @apiExample {curl} Example with download:
     *     curl -X GET "https://your-domain.com/api/properties/offplan_brochure?p_id=5&output_type=D" \
     *       -H "Authorization: Basic BASE64_TOKEN"
     *
     * @apiSuccess {Binary} pdf The generated PDF file (Content-Type: application/pdf).
     *
     * @apiError {Boolean} status  Request status.
     * @apiError {String}  message Error description.
     *
     * @apiErrorExample Error-Response (invalid property ID):
     *     HTTP/1.1 404 Not Found
     *     {
     *       "status": false,
     *       "message": "Invalid Property ID"
     *     }
     *
     * @apiErrorExample Error-Response (external API failure):
     *     HTTP/1.1 500 Internal Server Error
     *     {
     *       "status": false,
     *       "message": "Unable to load project data for brochure generation."
     *     }
     *
     * @apiErrorExample Error-Response (PDF generation failure):
     *     HTTP/1.1 500 Internal Server Error
     *     {
     *       "status": false,
     *       "message": "Failed to generate PDF: <error details>"
     *     }
     */
    public function offplan_brochure_get()
    {
        $property_id = (int) $this->input->get('p_id', TRUE);

        if ($property_id <= 0) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid Property ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        // Fetch project data from external property API
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://royalblue-koala-951719.hostingersite.com/api/projects/' . $property_id);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $project = json_decode($response, true);

        if ($http_code !== 200 || !is_array($project) || empty($project)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Unable to load project data for brochure generation.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }

        // Get authenticated staff member details for agent info on brochure
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('staffid', get_staff_user_id());
        $staff_details = $this->db->get(db_prefix() . 'staff')->row();

        if (strpos($staff_details->email, '@questrealestate.ae') !== false) {
            $email = $staff_details->email;
        } else {
            $email = 'admin@example.com';
        }

        if ($staff_details->phonenumber != "") {
            $phone = $staff_details->phonenumber;
        } else {
            $phone = '+97100000000';
        }

        $temp_array = array(
            'property_id'      => $property_id,
            'pre_currency'     => 1,
            'full_description' => 1,
            'developer_name'   => 1,
            'location_map'     => 1,
            'typical_units'    => 1,
            'units_prices'     => 1,
            'agent_name'       => $staff_details->firstname . ' ' . $staff_details->lastname,
            'agent_phone'      => $phone,
            'agent_email'      => $email,
            'pdf_template'     => 'offplan',
        );

        $project = array_merge($project, $temp_array);

        try {
            $pdf = sales_offfer_pdf($project);
        } catch (Exception $e) {
            $this->response([
                'status' => FALSE,
                'message' => 'Failed to generate PDF: ' . $e->getMessage()
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }

        $output_type = $this->input->get('output_type', TRUE);
        $type = (!empty($output_type) && in_array($output_type, ['I', 'D'])) ? $output_type : 'I';

        $pdf->Output(slug_it($project['name']) . '.pdf', $type);
    }

    /**
     * @api {get} api/properties/pdf Generate Secondary/Normal Property PDF
     * @apiName GetPropertyPdf
     * @apiGroup Properties
     *
     * @apiHeader {String} Authorization Bearer JWT token.
     *
     * @apiParam {Number} id            Mandatory Property ID (query parameter).
     * @apiParam {String} [output_type] Optional "I" to display inline (default) or "D" to force download.
     *
     * @apiDescription Generates the standard (non-offplan) property brochure PDF for an existing
     *                 property in tblproperties. Mirrors admin/Properties::pdf(): loads the property,
     *                 enriches it with the assigned agent's contact details, resolves the Property
     *                 Finder location name, and calls sales_offfer_pdf().
     *
     * @apiSuccess {Binary} pdf The generated PDF file (Content-Type: application/pdf).
     */
    public function pdf_get()
    {
        $id = (int) $this->input->get('id', TRUE);

        if ($id <= 0) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Property ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->load->model('properties_model');

        if (!$this->properties_model->staff_can_access_property($id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'You do not have permission to view this property.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }

        $property = $this->properties_model->get($id);
        if (!$property) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Property not found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        // Resolve assigned agent (fall back to staffid=1)
        $this->db->reset_query();
        $this->db->cache_off();
        if (!empty(intval($property->assigned_agent))) {
            $this->db->where('staffid', intval($property->assigned_agent));
        } else {
            $this->db->where('staffid', 1);
        }
        $staff_details = $this->db->get(db_prefix() . 'staff')->row();

        $email = !empty($staff_details->email) ? $staff_details->email : get_option('company_email');
        $phone = !empty($staff_details->phonenumber) ? $staff_details->phonenumber : get_option('company_phone');
        if (empty($email)) { $email = 'info@company.com'; }
        if (empty($phone)) { $phone = '+971000000000'; }

        require_once(APPPATH . 'services/PropertyFinderAPI.php');
        $pfApi         = new PropertyFinderAPI();
        $pfAccessToken = $pfApi->getAccessToken('prope_api_key_1');

        $project = [
            'id'                      => $property->id,
            'project_name'            => $property->project_name,
            'property_reference'      => $property->property_reference,
            'property_type'           => $property->property_type,
            'developer'               => $property->developer,
            'unit_type'               => $property->unit_type,
            'purpose'                 => $property->purpose,
            'price'                   => $property->price,
            'area'                    => $property->area,
            'location'                => $property->location,
            'bayut_location_name'     => $property->bayut_location_name,
            'pf_location'             => $pfApi->getLocationNameById($pfAccessToken, $property->location),
            'property_status'         => $property->property_status,
            'latitude'                => $property->latitude,
            'longitude'               => $property->longitude,
            'handover_date'           => $property->handover_date,
            'bedrooms'                => $property->bedrooms,
            'bathrooms'               => $property->bathrooms,
            'furnishing'              => $property->furnishing,
            'parking_availability'    => $property->parking_availability,
            'trakheesi_permit_number' => $property->trakheesi_permit_number,
            'rent_duration'           => $property->rent_duration,
            'description'             => $property->description,
            'near_by_locations'       => $property->near_by_locations,
            'payment_plans'           => $property->payment_plans,
            'amenities'               => $property->amenities,
            'thumbnail'               => $property->thumbnail,
            'architecture_images'     => $property->architecture_images,
            'lobby_images'            => $property->lobby_images,
            'interior_images'         => $property->interior_images,
            'master_plan_image'       => $property->master_plan_image,
            'agent_name'              => $staff_details->firstname . ' ' . $staff_details->lastname,
            'agent_phone'             => $phone,
            'agent_email'             => $email,
        ];

        try {
            $pdf = sales_offfer_pdf($project);
        } catch (Exception $e) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Failed to generate PDF: ' . $e->getMessage()
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }

        $output_type = $this->input->get('output_type', TRUE);
        $type        = (!empty($output_type) && in_array($output_type, ['I', 'D'])) ? $output_type : 'I';

        $filename = slug_it($property->project_name ?: 'property-' . $id);
        $pdf->Output(mb_strtoupper($filename) . '.pdf', $type);
    }

    // ============================================================
    // PROPERTY LISTING & DETAIL ENDPOINT
    // ============================================================

    /**
     * @api {get} api/properties/data Get Properties or Single Property Detail
     * @apiName GetProperties
     * @apiGroup Properties
     *
     * @apiHeader {String} Authorization Basic Access Authentication token.
     *
     * @apiDescription When called with an ID (`api/properties/data/:id`), returns the full detail of
     *                 a single property including all fields, images, amenities, payment plans, and
     *                 file attachments. When called without an ID (`api/properties/data`), returns a
     *                 paginated and filterable listing of properties (summary fields only).
     *
     * @apiParam {Number}  [id]                  Optional Property unique ID. If provided, returns full detail.
     *
     * --- Listing params (used when no id is given) ---
     * @apiParam {Number}  [page=1]              Page number. Defaults to 1.
     * @apiParam {Number}  [limit=20]            Results per page. Defaults to 20. Max 100.
     * @apiParam {String}  [search]              Free-text search across reference, project name, developer, location.
     * @apiParam {String}  [property_type]       Filter by type (apartment, villa, townhouse, etc.).
     * @apiParam {String}  [category]            Filter by category: "residential" or "commercial".
     * @apiParam {String}  [listing_type]        Filter by listing type: "Off-plan" or "Secondary".
     * @apiParam {String}  [purpose]             Filter by purpose: "For Sale" or "For Rent".
     * @apiParam {String}  [property_status]     Filter by status: "Available", "Sold", or "Reserved".
     * @apiParam {String}  [unit_type]           Filter by unit type (Studio, 1BR, 2BR, etc.).
     * @apiParam {String}  [furnishing]          Filter: "furnished", "unfurnished", "semi-furnished".
     * @apiParam {Number}  [assigned_agent]      Filter by assigned agent staff ID.
     * @apiParam {Number}  [bedrooms]            Filter by exact number of bedrooms.
     * @apiParam {Number}  [bathrooms]           Filter by exact number of bathrooms.
     * @apiParam {Number}  [price_min]           Filter by minimum price (inclusive).
     * @apiParam {Number}  [price_max]           Filter by maximum price (inclusive).
     * @apiParam {Number}  [area_min]            Filter by minimum area in sqft (inclusive).
     * @apiParam {Number}  [area_max]            Filter by maximum area in sqft (inclusive).
     * @apiParam {String}  [date_from]           Filter by dateadded >= this date (Y-m-d).
     * @apiParam {String}  [date_to]             Filter by dateadded <= this date (Y-m-d).
     * @apiParam {String}  [sort_by=dateadded]   Sort column: dateadded, price, area, bedrooms, project_name.
     * @apiParam {String}  [sort_order=DESC]     Sort direction: ASC or DESC.
     */
    public function data_get($id = '')
    {
        // ── Single property detail ──────────────────────────────
        if (!empty($id)) {
            if (!is_numeric($id)) {
                $this->response([
                    'status'  => FALSE,
                    'message' => 'Invalid Property ID'
                ], REST_Controller::HTTP_NOT_FOUND);
            }

            $this->load->model('properties_model');

            if (!$this->properties_model->staff_can_access_property($id)) {
                $this->response([
                    'status'  => FALSE,
                    'message' => 'You do not have permission to view this property.'
                ], REST_Controller::HTTP_FORBIDDEN);
            }

            $property = $this->properties_model->get($id);

            if (!$property) {
                $this->response([
                    'status'  => FALSE,
                    'message' => 'Property not found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }

            $property = (array) $property;

            $property['agent_name'] = '';
            if (!empty($property['assigned_agent'])) {
                $property['agent_name'] = get_staff_full_name($property['assigned_agent']);
            }

            $property['landlord_name'] = '';
            if (!empty($property['owner_name']) && is_numeric($property['owner_name'])) {
                if ($this->db->table_exists(db_prefix() . 'propertybase_landlords')) {
                    $this->db->reset_query();
                    $this->db->select('name');
                    $this->db->where('id', (int) $property['owner_name']);
                    $landlord = $this->db->get(db_prefix() . 'propertybase_landlords')->row();
                    if ($landlord) {
                        $property['landlord_name'] = $landlord->name;
                    }
                }
            }

            $property['attachments'] = $this->properties_model->get_property_attachments($id);

            $this->response($property, REST_Controller::HTTP_OK);
        }

        // ── Paginated listing ───────────────────────────────────
        $page  = (int) $this->input->get('page', TRUE) ?: 1;
        $limit = (int) $this->input->get('limit', TRUE) ?: 20;
        if ($limit > 100) {
            $limit = 100;
        }
        $offset = ($page - 1) * $limit;

        $table = db_prefix() . 'properties';
        $input = $this->input;

        // Filter closure so we apply the same WHERE/LIKE clauses to both
        // the count and the data query without relying on CI3's fragile
        // count_all_results(reset=false) behaviour (which was silently
        // dropping the FROM clause for the second query).
        $apply_filters = function () use ($table, $input) {
            // Restrict to properties the current staff may view
            if (!is_admin() && !has_permission('properties', '', 'view')) {
                $this->db->where($table . '.assigned_agent', (int) get_staff_user_id());
            }

            $search = $input->get('search', TRUE);
            if (!empty($search)) {
                $this->db->group_start();
                $this->db->like('property_reference', $search);
                $this->db->or_like('project_name', $search);
                $this->db->or_like('developer', $search);
                $this->db->or_like('location', $search);
                $this->db->or_like('description', $search);
                $this->db->group_end();
            }

            foreach (['property_type', 'category', 'listing_type', 'purpose', 'property_status', 'unit_type', 'furnishing'] as $filter) {
                $val = $input->get($filter, TRUE);
                if (!empty($val)) {
                    $this->db->where($filter, $val);
                }
            }

            if ($input->get('assigned_agent', TRUE)) {
                $this->db->where($table . '.assigned_agent', (int) $input->get('assigned_agent', TRUE));
            }
            if ($input->get('bedrooms', TRUE) !== NULL && $input->get('bedrooms', TRUE) !== '') {
                $this->db->where('bedrooms', (int) $input->get('bedrooms', TRUE));
            }
            if ($input->get('bathrooms', TRUE) !== NULL && $input->get('bathrooms', TRUE) !== '') {
                $this->db->where('bathrooms', (int) $input->get('bathrooms', TRUE));
            }

            if ($input->get('price_min', TRUE)) {
                $this->db->where('price >=', (float) $input->get('price_min', TRUE));
            }
            if ($input->get('price_max', TRUE)) {
                $this->db->where('price <=', (float) $input->get('price_max', TRUE));
            }
            if ($input->get('area_min', TRUE)) {
                $this->db->where('area >=', (float) $input->get('area_min', TRUE));
            }
            if ($input->get('area_max', TRUE)) {
                $this->db->where('area <=', (float) $input->get('area_max', TRUE));
            }

            if ($input->get('date_from', TRUE)) {
                $this->db->where('DATE(dateadded) >=', $input->get('date_from', TRUE));
            }
            if ($input->get('date_to', TRUE)) {
                $this->db->where('DATE(dateadded) <=', $input->get('date_to', TRUE));
            }
        };

        // ── Count query ──
        // Pass the table explicitly to count_all_results() — matches the
        // admin controller pattern and avoids the CI3 bug where from() in
        // a separate call doesn't stick to the second query in this stack.
        $this->db->reset_query();
        $this->db->cache_off();
        $apply_filters();
        $total = $this->db->count_all_results($table);

        // ── Data query ──
        $this->db->reset_query();
        $this->db->cache_off();
        $apply_filters();

        $allowed_sort = ['dateadded', 'price', 'area', 'bedrooms', 'project_name'];
        $sort_by      = $this->input->get('sort_by', TRUE);
        if (empty($sort_by) || !in_array($sort_by, $allowed_sort)) {
            $sort_by = 'dateadded';
        }
        $sort_order = strtoupper($this->input->get('sort_order', TRUE));
        if ($sort_order !== 'ASC') {
            $sort_order = 'DESC';
        }
        $this->db->order_by($sort_by, $sort_order);
        $this->db->limit($limit, $offset);

        $this->db->select($table . '.id, ' . $table . '.property_type, ' . $table . '.category, '
            . $table . '.listing_type, ' . $table . '.purpose, ' . $table . '.developer, '
            . $table . '.owner_name, ' . $table . '.project_name, ' . $table . '.property_reference, '
            . $table . '.unit_type, ' . $table . '.furnishing, ' . $table . '.parking_availability, '
            . $table . '.bedrooms, ' . $table . '.bathrooms, ' . $table . '.price, ' . $table . '.area, '
            . $table . '.location, ' . $table . '.bayut_location_name, ' . $table . '.property_status, '
            . $table . '.assigned_agent, ' . $table . '.thumbnail, ' . $table . '.dateadded, '
            . $table . '.last_updated');

        $properties = $this->db->get($table)->result_array();

        foreach ($properties as &$prop) {
            $prop['agent_name'] = !empty($prop['assigned_agent'])
                ? get_staff_full_name($prop['assigned_agent'])
                : '';

            $prop['landlord_name'] = '';
            if (!empty($prop['owner_name']) && is_numeric($prop['owner_name'])) {
                if ($this->db->table_exists(db_prefix() . 'propertybase_landlords')) {
                    $this->db->reset_query();
                    $this->db->select('name');
                    $this->db->where('id', (int) $prop['owner_name']);
                    $landlord = $this->db->get(db_prefix() . 'propertybase_landlords')->row();
                    if ($landlord) {
                        $prop['landlord_name'] = $landlord->name;
                    }
                }
            }
        }

        if ($properties && count($properties) > 0) {
            $this->response([
                'data'    => $properties,
                'total'   => (int) $total,
                'page'    => $page,
                'limit'   => $limit,
                'hasMore' => ($offset + $limit) < $total,
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => FALSE,
                'message' => 'No properties found.',
                'total'   => 0,
                'page'    => $page,
                'limit'   => $limit,
                'hasMore' => false,
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }
}
