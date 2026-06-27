<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Properties extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('properties_model');
    }

    /* List all properties */
    public function index($id = '')
    {
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('Properties');
        } else if (is_staff_member() && !is_admin()) {
            redirect(admin_url() . 'properties_staff');
        }


        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        $data['title'] = _l('properties');
        $data['propertyid'] = $id;

        // Fetch Bayut properties for testing
        require_once(APPPATH . 'services/PropertyFinderAPI.php');
        $api = new PropertyFinderAPI();
        // $data['bayut_test_data'] = $api->fetchBayutProperties();

        $this->load->view('admin/properties/manage_properties', $data);
    }



    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('properties');
    }

    /* Add or update property */
    public function property($id = '')
    {
        if (!is_staff_member() || ($id != '' && !$this->properties_model->staff_can_access_property($id))) {
            ajax_access_denied();
        }

        if ($this->input->post()) {
            $data = $this->input->post();

            // Get id from POST data if not in URL
            if ($id == '' && isset($data['id']) && !empty($data['id'])) {
                $id = $data['id'];
            }

            // Handle rich text fields (get raw HTML)
            $data['description'] = html_purify($this->input->post('description', false));
            $data['near_by_locations'] = html_purify($this->input->post('near_by_locations', false));

            // Handle parking_availability checkbox (unchecked checkboxes don't submit)
            $data['parking_availability'] = isset($data['parking_availability']) ? 1 : 0;

            // Handle bayut_amenities multi-select (JSON encode array for TEXT column)
            if (isset($data['bayut_amenities']) && is_array($data['bayut_amenities'])) {
                $data['bayut_amenities'] = json_encode(array_values($data['bayut_amenities']));
            } else {
                $data['bayut_amenities'] = null;
            }

            // Handle reelly_amenities tags input (already comes as comma-separated string)
            if (!isset($data['reelly_amenities'])) {
                $data['reelly_amenities'] = '';
            }

            // Process amenity images if any (pass id for updates to handle image deletion)
            $data = $this->_process_amenity_images($data, $id != '' ? $id : null);

            // Check for duplicate property_reference
            $this->db->where('property_reference', $data['property_reference']);
            if ($id != '') {
                $this->db->where('id !=', $id);
            }
            $existing_prop = $this->db->get(db_prefix() . 'properties')->row();

            if ($existing_prop) {
                echo json_encode([
                    'success' => false,
                    'message' => _l('property_reference_already_exists')
                ]);
                die;
            }

            if ($id == '') {
                // Adding new property
                if (!has_permission('properties', '', 'create')) {
                    set_alert('danger', _l('access_denied'));
                    echo json_encode([
                        'success' => false,
                        'message' => _l('access_denied')
                    ]);
                    die;
                }

                $id = $this->properties_model->add($data);
                if ($id) {
                    // Handle image uploads
                    $upload_result = handle_property_images($id);
                    if ($upload_result && isset($upload_result['error'])) {
                        // WebP or other format error detected
                        $this->properties_model->delete($id); // Rollback the property creation
                        echo json_encode([
                            'success' => false,
                            'message' => $upload_result['error']
                        ]);
                        die;
                    }
                    if ($upload_result) {
                        $this->properties_model->update($upload_result, $id);
                    }

                    set_alert('success', _l('added_successfully', _l('property')));

                    echo json_encode([
                        'success' => true,
                        'propertyid' => $id,
                        'message' => _l('added_successfully', _l('property')),
                        'url' => admin_url('properties/index/' . $id)
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => _l('something_went_wrong')
                    ]);
                }
            } else {
                // Updating existing property
                if (!has_permission('properties', '', 'edit')) {
                    set_alert('danger', _l('access_denied'));
                    echo json_encode([
                        'success' => false,
                        'message' => _l('access_denied')
                    ]);
                    die;
                }

                // Handle image uploads first
                $upload_result = handle_property_images($id);
                if ($upload_result && isset($upload_result['error'])) {
                    // WebP or other format error detected
                    echo json_encode([
                        'success' => false,
                        'message' => $upload_result['error']
                    ]);
                    die;
                }
                if ($upload_result) {
                    $data = array_merge($data, $upload_result);
                }

                $success = $this->properties_model->update($data, $id);

                // Even if no DB fields changed, if images were uploaded, consider it a success
                if ($success || $upload_result) {
                    set_alert('success', _l('updated_successfully', _l('property')));

                    echo json_encode([
                        'success' => true,
                        'propertyid' => $id,
                        'message' => _l('updated_successfully', _l('property')),
                        'url' => admin_url('properties/index/' . $id)
                    ]);
                } else {
                    // Check if update failed because of duplicate reference or other db error
                    // We check if the data submitted actually differs from db
                    // But first, let's explicitly check if the reference exists if it's being changed
                    echo json_encode([
                        'success' => false,
                        'message' => _l('problem_updating', _l('property'))
                    ]);
                }
            }
            die;
        }

        echo json_encode([
            'propertyView' => $this->_get_property_data($id),
        ]);
    }

    private function _get_property_data($id = '')
    {
        $data['openEdit'] = $this->input->get('edit') ? true : false;
        $data['members'] = $this->staff_model->get('', ['is_not_staff' => 0, 'active' => 1]);

        if (is_numeric($id)) {
            $data['property'] = $this->properties_model->get($id);

            if (!$data['property']) {
                header('HTTP/1.0 404 Not Found');
                echo _l('not_found');
                die;
            }
        }

        $data['property_types'] = $this->properties_model->get_property_types();
        $data['unit_types'] = $this->properties_model->get_unit_types();
        $data['property_statuses'] = $this->properties_model->get_property_statuses();
        $data['purposes'] = $this->properties_model->get_purposes();
        $data['categories'] = $this->properties_model->get_categories();
        $data['listing_types'] = $this->properties_model->get_listing_types();
        $data['controller_name'] = 'properties';

        // Fetch Bayut categories and amenities server-side for select options
        $data['bayut_categories'] = [];
        $data['bayut_amenities_list'] = [];
        require_once(APPPATH . 'services/BayutAPI.php');
        $bayutApi = new BayutAPI();
        $bayutToken = $bayutApi->getToken('dubai');
        if ($bayutToken) {
            $data['bayut_categories'] = $bayutApi->getCategories($bayutToken);
            $rawAmenities = $bayutApi->getAmenities($bayutToken);
            foreach ($rawAmenities as $am) {
                $amId = isset($am['id']) ? strval($am['id']) : '';
                $amTitle = isset($am['title']['en']) ? $am['title']['en'] : (isset($am['title']) && is_string($am['title']) ? $am['title'] : $amId);
                $data['bayut_amenities_list'][] = ['id' => $amId, 'title' => $amTitle];
            }
        }

        // Resolve location names if editing property
        if (isset($data['property'])) {
            // Resolve Property Finder location name
            if (!empty($data['property']->location)) {
                require_once(APPPATH . 'services/PropertyFinderAPI.php');
                $pfApi = new PropertyFinderAPI();
                $pfAccessToken = $pfApi->getAccessToken('prope_api_key_1');
                if (!$pfAccessToken) {
                    $pfAccessToken = $pfApi->getAccessToken('prope_api_key_2');
                }
                if ($pfAccessToken) {
                    $data['pf_location_name'] = $pfApi->getLocationNameById($pfAccessToken, $data['property']->location);
                }
            }

            // Use stored Bayut location name from database
            if (!empty($data['property']->bayut_location_name)) {
                $data['bayut_location_name'] = $data['property']->bayut_location_name;
            }
        }

        // Fetch Reelly unit types from API
        $data['reelly_unit_types'] = [
            "Apartments",
            "Villa",
            "Duplex",
            "Townhouse",
            "Penthouse"
        ];
        // $reellyApiKey = get_option('reelly_api_key_1');
        // if (!empty($reellyApiKey)) {
        //     $ch = curl_init();
        //     curl_setopt_array($ch, [
        //         CURLOPT_URL => 'https://search-listings-production.up.railway.app/v1/unit-types',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_HTTPHEADER => [
        //             'X-API-Key: ' . $reellyApiKey,
        //             'Accept: application/json',
        //         ],
        //         CURLOPT_TIMEOUT => 15,
        //         CURLOPT_SSL_VERIFYPEER => true,
        //     ]);
        //     $reellyResp = curl_exec($ch);
        //     $reellyHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        //     curl_close($ch);
        //     if ($reellyHttpCode === 200) {
        //         $reellyTypes = json_decode($reellyResp, true);
        //         if (is_array($reellyTypes)) {
        //             $data['reelly_unit_types'] = $reellyTypes;
        //         }
        //     }
        // }

        return [
            'data' => $this->load->view('admin/properties/property', $data, true),
        ];
    }

    /* Delete property from database */
    public function delete($id)
    {
        if (!has_permission('properties', '', 'delete')) {
            access_denied('properties');
        }

        // Delete amenity images
        $property = $this->properties_model->get($id);
        if ($property && !empty($property->amenities)) {
            $amenities = json_decode($property->amenities, true);
            if (is_array($amenities)) {
                foreach ($amenities as $amenity) {
                    if (!empty($amenity['image_url'])) {
                        $imagePath = str_replace(base_url(), '', $amenity['image_url']);
                        // Remove leading slash if present
                        $imagePath = ltrim($imagePath, '/');
                        $uploadPath = FCPATH . $imagePath;
                        if (file_exists($uploadPath) && !is_dir($uploadPath)) {
                            unlink($uploadPath);
                        }
                    }
                }
            }
        }

        $response = $this->properties_model->delete($id);
        if ($response) {
            set_alert('success', _l('deleted', _l('property')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('property')));
        }
        redirect(admin_url('properties'));
    }

    public function bulk_action()
    {
        hooks()->do_action('before_do_bulk_action_for_properties');
        $total_deleted = 0;
        $total_updated = 0;

        if ($this->input->post()) {
            $ids = $this->input->post('ids');
            $mass_delete = $this->input->post('mass_delete');

            if (is_array($ids)) {
                foreach ($ids as $id) {
                    if ($this->input->post('mass_delete')) {
                        if (has_permission('properties', '', 'delete')) {
                            // Delete amenity images
                            $property = $this->properties_model->get($id);
                            if ($property && !empty($property->amenities)) {
                                $amenities = json_decode($property->amenities, true);
                                if (is_array($amenities)) {
                                    foreach ($amenities as $amenity) {
                                        if (!empty($amenity['image_url'])) {
                                            $imagePath = str_replace(base_url(), '', $amenity['image_url']);
                                            // Remove leading slash if present
                                            $imagePath = ltrim($imagePath, '/');
                                            $uploadPath = FCPATH . $imagePath;
                                            if (file_exists($uploadPath) && !is_dir($uploadPath)) {
                                                unlink($uploadPath);
                                            }
                                        }
                                    }
                                }
                            }

                            if ($this->properties_model->delete($id)) {
                                $total_deleted++;
                            }
                        }
                    } else {
                        // Handle bulk updates
                        $update_data = [];

                        if ($this->input->post('property_status')) {
                            $update_data['property_status'] = $this->input->post('property_status');
                        }

                        if ($this->input->post('assigned_agent')) {
                            $update_data['assigned_agent'] = $this->input->post('assigned_agent');
                        }

                        if (!empty($update_data)) {
                            if ($this->properties_model->update($update_data, $id)) {
                                $total_updated++;
                            }
                        }
                    }
                }
            }
        }

        if ($mass_delete) {
            set_alert('success', _l('total_properties_deleted', $total_deleted));
        } else {
            set_alert('success', _l('total_properties_updated', $total_updated));
        }
    }

    /* AJAX validation for property_id */
    public function validate_property_id()
    {
        if ($this->input->is_ajax_request()) {
            $property_id = $this->input->post('property_id');
            $id = $this->input->post('id'); // Current property ID when editing

            if (empty($property_id)) {
                echo json_encode(['valid' => false, 'message' => _l('property_id_required')]);
                return;
            }

            $existing = $this->properties_model->get_property_by_property_id($property_id);

            if ($existing && (!$id || $existing->id != $id)) {
                echo json_encode(['valid' => false, 'message' => _l('property_id_already_exists')]);
            } else {
                echo json_encode(['valid' => true]);
            }
        }
    }

    /* AJAX validation for property_reference */
    public function check_property_reference_exists()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->input->post()) {
                $property_reference = $this->input->post('property_reference');
                $property_id = $this->input->post('id'); // Current property ID if editing

                $this->db->where('property_reference', $property_reference);
                if (!empty($property_id)) {
                    $this->db->where('id !=', $property_id);
                }
                $prop = $this->db->get(db_prefix() . 'properties')->row();

                if ($prop) {
                    echo json_encode(_l('property_reference_already_exists'));
                } else {
                    echo json_encode(true);
                }
            }
        }
    }

    /* Import Properties */
    public function import()
    {


        $dbFields = $this->db->list_fields(db_prefix() . 'properties');

        $this->load->library('import/import_properties', [], 'import');
        $this->import->setDatabaseFields($dbFields)
            ->setCustomFields(get_custom_fields('properties'));

        if ($this->input->post('download_sample') === 'true') {
            $this->import->downloadSample();
        }

        if (
            $this->input->post()
            && isset($_FILES['file_csv']['name']) && $_FILES['file_csv']['name'] != ''
        ) {
            $this->import->setSimulation($this->input->post('simulate'))
                ->setTemporaryFileLocation($_FILES['file_csv']['tmp_name'])
                ->setFilename($_FILES['file_csv']['name'])
                ->perform();

            $total_imported = $this->import->totalImported();

            if (!$this->import->isSimulation()) {
                set_alert('success', _l('import_total_imported', $total_imported));
                redirect(admin_url('properties/import'));
            }
        }

        $data['title'] = _l('import');
        $this->load->view('admin/properties/import', $data);
    }

    /**
     * Add property attachment via Dropzone
     */
    public function add_property_attachment($id)
    {
        handle_property_attachments($id);
        echo json_encode([
            'url' => admin_url('properties/index/' . $id)
        ]);
    }

    /**
     * Delete property attachment
     */
    public function delete_attachment($id, $property_id)
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        $success = $this->properties_model->delete_property_attachment($id);

        echo json_encode([
            'success' => $success,
            'message' => $success ? _l('deleted', _l('property_attachment')) : _l('problem_deleting', _l('property_attachment'))
        ]);
    }

    /**
     * Delete a specific gallery image
     */
    public function delete_gallery_image($id)
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        if ($this->input->post()) {
            $image_src = $this->input->post('image_src');
            $type = $this->input->post('type'); // architecture_images, lobby_images, etc.

            if (!$id || !$image_src || !$type) {
                echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
                die;
            }

            // Get property
            $property = $this->properties_model->get($id);
            if (!$property) {
                echo json_encode(['success' => false, 'message' => 'Property not found']);
                die;
            }

            // Get current images
            $images = [];
            if (!empty($property->$type)) {
                $images = json_decode($property->$type, true);
            }

            if (is_array($images)) {
                // Find and remove the image
                $key = array_search($image_src, $images);
                if ($key !== false) {
                    unset($images[$key]);

                    // Delete file physically
                    $imagePath = str_replace(site_url(), FCPATH, $image_src);
                    if (file_exists($imagePath)) {
                        @unlink($imagePath);
                    }

                    // Re-index array
                    $images = array_values($images);

                    // Update DB
                    $this->properties_model->update([$type => json_encode($images)], $id);

                    echo json_encode(['success' => true, 'message' => _l('deleted', _l('image'))]);
                    die;
                }
            }

            echo json_encode(['success' => false, 'message' => 'Image not found']);
            die;
        }
    }

    /**
     * Delete a single image field (thumbnail, master_plan_image)
     */
    public function delete_single_image($id)
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        if ($this->input->post()) {
            $image_src = $this->input->post('image_src');
            $type = $this->input->post('type');

            // Only allow specific single-image columns
            $allowed_types = ['thumbnail', 'master_plan_image'];
            if (!$id || !$image_src || !$type || !in_array($type, $allowed_types)) {
                echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
                die;
            }

            $property = $this->properties_model->get($id);
            if (!$property) {
                echo json_encode(['success' => false, 'message' => 'Property not found']);
                die;
            }

            if (!empty($property->$type) && $property->$type === $image_src) {
                // Delete file physically
                $imagePath = str_replace(site_url(), FCPATH, $image_src);
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }

                // Clear the DB column
                $this->properties_model->update([$type => ''], $id);

                echo json_encode(['success' => true, 'message' => _l('deleted', _l('image'))]);
                die;
            }

            echo json_encode(['success' => false, 'message' => 'Image not found']);
            die;
        }
    }

    /**
     * Reorder architecture images via drag and drop
     */
    public function reorder_architecture_images($id)
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        if ($this->input->post()) {
            $images_json = $this->input->post('images');
            $images = json_decode($images_json, true);

            if (!$id || !is_array($images)) {
                echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
                die;
            }

            $property = $this->properties_model->get($id);
            if (!$property) {
                echo json_encode(['success' => false, 'message' => 'Property not found']);
                die;
            }

            // Update the architecture_images with the new order
            $this->properties_model->update(['architecture_images' => json_encode(array_values($images))], $id);

            echo json_encode(['success' => true, 'message' => 'Images reordered successfully']);
            die;
        }
    }

    /**
     * Process amenity images
     * Upload amenity images and update the amenities JSON with image URLs
     * Also handles deletion of old images when replaced or when amenities are removed
     */
    private function _process_amenity_images($data, $property_id = null)
    {
        if (!isset($data['amenities']) || empty($data['amenities'])) {
            // If amenities is empty but property exists, delete all old amenity images
            if ($property_id) {
                $this->_delete_old_amenity_images($property_id, []);
            }
            return $data;
        }

        $amenities = json_decode($data['amenities'], true);
        if (!is_array($amenities)) {
            return $data;
        }

        // Get old amenities to compare and delete removed images
        if ($property_id) {
            $this->_delete_old_amenity_images($property_id, $amenities);
        }

        // Check if there are any amenity images uploaded
        if (isset($_FILES['amenity_images']) && is_array($_FILES['amenity_images']['name'])) {
            // Store amenity images at uploads/amenities/ (side by side with property folder)
            $path = FCPATH . 'uploads/amenities/';
            _maybe_create_upload_path($path);

            foreach ($_FILES['amenity_images']['name'] as $index => $name) {
                if ($_FILES['amenity_images']['error'][$index] === UPLOAD_ERR_OK && !empty($name)) {
                    // Delete old image if being replaced
                    if (isset($amenities[$index]) && !empty($amenities[$index]['image_url'])) {
                        $oldImagePath = str_replace(site_url(), FCPATH, $amenities[$index]['image_url']);
                        if (file_exists($oldImagePath)) {
                            @unlink($oldImagePath);
                        }
                    }

                    $filename = 'amenity_' . time() . '_' . $index . '_' . unique_filename($path, $name);
                    $newFilePath = $path . $filename;

                    if (move_uploaded_file($_FILES['amenity_images']['tmp_name'][$index], $newFilePath)) {
                        // Update the amenity image_url at this index
                        if (isset($amenities[$index])) {
                            $amenities[$index]['image_url'] = site_url('uploads/amenities/' . $filename);
                        }
                    }
                }
            }

            $data['amenities'] = json_encode($amenities);
        }

        return $data;
    }

    /**
     * Delete old amenity images that are no longer in use
     */
    private function _delete_old_amenity_images($property_id, $new_amenities)
    {
        $existing_property = $this->properties_model->get($property_id);
        if (!$existing_property || empty($existing_property->amenities)) {
            return;
        }

        $old_amenities = json_decode($existing_property->amenities, true);
        if (!is_array($old_amenities)) {
            return;
        }

        // Collect new image URLs
        $new_image_urls = [];
        foreach ($new_amenities as $amenity) {
            if (!empty($amenity['image_url'])) {
                $new_image_urls[] = $amenity['image_url'];
            }
        }

        // Delete old images that are not in the new list
        foreach ($old_amenities as $old_amenity) {
            if (!empty($old_amenity['image_url']) && !in_array($old_amenity['image_url'], $new_image_urls)) {
                $oldImagePath = str_replace(site_url(), FCPATH, $old_amenity['image_url']);
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }
        }
    }

    /**     * Load project details page
     * Display comprehensive property details in a dedicated page
     * 
     * @param int $id Property ID (optional via GET)
     */
    public function load_project($id = '')
    {
        if (!is_staff_member()) {
            access_denied('properties');
        }

        // Get property ID from URL parameter or GET
        if (!$id && $this->input->get('id')) {
            $id = $this->input->get('id');
        }

        if (!$id) {
            show_404();
        }

        // Get property from database
        $property = $this->properties_model->get($id);

        if (!$property) {
            show_404();
        }

        // Check if staff can access this property
        // if (!$this->properties_model->staff_can_access_property($id)) {
        //     access_denied('properties');
        // }

        // Resolve location names
        $pf_location_name = '';
        $bayut_location_name = '';

        if (!empty($property->location)) {
            require_once(APPPATH . 'services/PropertyFinderAPI.php');
            $pfApi = new PropertyFinderAPI();
            $pfAccessToken = $pfApi->getAccessToken('prope_api_key_1');
            if (!$pfAccessToken) {
                $pfAccessToken = $pfApi->getAccessToken('prope_api_key_2');
            }
            if ($pfAccessToken) {
                $pf_location_name = $pfApi->getLocationNameById($pfAccessToken, $property->location);
            }
        }

        // Use stored Bayut location name from database
        $bayut_location_name = !empty($property->bayut_location_name) ? $property->bayut_location_name : '';

        // Prepare data for the view
        $data['project'] = [
            'id' => $property->id,
            'name' => $property->project_name,
            'project_name' => $property->project_name,
            'property_reference' => $property->property_reference,
            'area' => !empty($pf_location_name) ? $pf_location_name : $property->location,
            'developer' => $property->developer,
            'property_type' => $property->property_type,
            'unit_type' => $property->unit_type,
            'price' => $property->price,
            'area_sqft' => $property->area,
            'handover_date' => $property->handover_date,
            'property_status' => $property->property_status,
            'purpose' => $property->purpose,
            'description' => $property->description,
            'near_by_locations' => $property->near_by_locations,
            'latitude' => $property->latitude,
            'longitude' => $property->longitude,
            'thumbnail' => $property->thumbnail,
            'architecture_images' => $property->architecture_images,
            'lobby_images' => $property->lobby_images,
            'interior_images' => $property->interior_images,
            'master_plan_image' => $property->master_plan_image,
            'youtube_video_link' => $property->youtube_video_link,
            'payment_plans' => $property->payment_plans,
            'amenities' => $property->amenities,
            'furnishing' => $property->furnishing,
            'parking_availability' => $property->parking_availability,
            'bathrooms' => $property->bathrooms,
            'bayut_location' => $property->bayut_location,
            'location' => !empty($pf_location_name) ? $pf_location_name : $property->location,
            'bayut_location_name' => $bayut_location_name,
            'bedrooms' => $property->bedrooms,
            'trakheesi_permit_number' => $property->trakheesi_permit_number,
            'rent_duration' => $property->rent_duration,
            'dateadded' => $property->dateadded,
            'last_updated' => $property->last_updated,
        ];

        // Prepare coordinates for map
        $data['latitude'] = !empty($property->latitude) ? $property->latitude : '';
        $data['longitude'] = !empty($property->longitude) ? $property->longitude : '';
        $data['image_url'] = !empty($property->thumbnail) ? $property->thumbnail : '';

        $data['title'] = $property->project_name;

        $this->load->view('admin/properties/property_details', $data);
    }

    /**
     * Generate Property Sales Offer PDF
     * Similar to Invoices::pdf() - supports view, download, and print
     * 
     * @param int $id Property ID
     */
    public function pdf($id)
    {
        if (!$id) {
            redirect(admin_url('properties'));
        }

        if (!is_staff_member()) {
            access_denied('Properties');
        }

        // Get property from database
        $property = $this->properties_model->get($id);

        if (!$property) {
            set_alert('danger', _l('not_found'));
            redirect(admin_url('properties'));
        }

        // Get current staff (agent) details
        $this->db->reset_query();
        $this->db->cache_off();
        log_activity(json_encode($property));
        if (!empty(intval($property->assigned_agent))) {
            $this->db->where('staffid', intval($property->assigned_agent));
        } else {
            $this->db->where('staffid', 1);
        }
        $staff_details = $this->db->get(db_prefix() . 'staff')->row();

        // Default company email/phone if staff doesn't have them
        $email = !empty($staff_details->email) ? $staff_details->email : get_option('company_email');
        $phone = !empty($staff_details->phonenumber) ? $staff_details->phonenumber : get_option('company_phone');

        if (empty($email)) {
            $email = 'info@company.com';
        }
        if (empty($phone)) {
            $phone = '+971000000000';
        }
        require_once(APPPATH . 'services/PropertyFinderAPI.php');

        $pfApi = new PropertyFinderAPI();
        $pfAccessToken = $pfApi->getAccessToken('prope_api_key_1');
        // Build project array mapping property fields to template expectations
        $project = [
            // Basic info
            'id' => $property->id,
            'project_name' => $property->project_name,
            'property_reference' => $property->property_reference,
            'property_type' => $property->property_type,
            'developer' => $property->developer,
            'unit_type' => $property->unit_type,
            'purpose' => $property->purpose,
            'price' => $property->price,
            'area' => $property->area,
            'location' => $property->location,
            'bayut_location_name' => $property->bayut_location_name,
            'pf_location' => $pfApi->getLocationNameById($pfAccessToken, $property->location),
            'property_status' => $property->property_status,
            // 'owner_name' => $property->owner_name,

            // Coordinates
            'latitude' => $property->latitude,
            'longitude' => $property->longitude,

            // Dates
            'handover_date' => $property->handover_date,

            // New fields
            'bedrooms' => $property->bedrooms,
            'bathrooms' => $property->bathrooms,
            'furnishing' => $property->furnishing,
            'parking_availability' => $property->parking_availability,
            'trakheesi_permit_number' => $property->trakheesi_permit_number,
            'rent_duration' => $property->rent_duration,

            // Property contact info
            // 'email' => $property->email,
            // 'phone' => $property->phone,

            // Rich text content
            'description' => $property->description,
            'near_by_locations' => $property->near_by_locations,

            // JSON fields
            'payment_plans' => $property->payment_plans,
            'amenities' => $property->amenities,

            // Images
            'thumbnail' => $property->thumbnail,
            'architecture_images' => $property->architecture_images,
            'lobby_images' => $property->lobby_images,
            'interior_images' => $property->interior_images,
            'master_plan_image' => $property->master_plan_image,

            // Agent info
            'agent_name' => $staff_details->firstname . ' ' . $staff_details->lastname,
            'agent_phone' => $phone,
            'agent_email' => $email,
        ];

        try {
            $pdf = sales_offfer_pdf($project);
        } catch (Exception $e) {
            $message = $e->getMessage();
            echo $message;
            if (strpos($message, 'Unable to get the size of the image') !== false) {
                echo '<br><br>One or more images could not be loaded. Please check that all property images are accessible.';
            }
            die;
        }

        // Output type: D = Download, I = Inline (view/print)
        $type = 'D'; // Default: download

        if ($this->input->get('output_type')) {
            $type = $this->input->get('output_type');
        }

        if ($this->input->get('print')) {
            $type = 'I';
        }

        $filename = slug_it($property->project_name ?: 'property-' . $id);
        $pdf->Output(mb_strtoupper($filename) . '.pdf', $type);
    }

    /* Get property email modal */
    public function get_property_email_modal($id)
    {
        // if (!is_staff_member() || !$this->properties_model->staff_can_access_property($id)) {
        //     ajax_access_denied();
        // }

        $property = $this->properties_model->get($id);
        if (!$property) {
            ajax_access_denied();
        }

        // Use any email for template preparation (we'll send to leads)
        $dummy_email = 'dummy@example.com';

        // Prepare mail template data (similar to invoices)
        $template_name = 'property_send_to_client';
        $this->load->model('emails_model');

        // Get template with system name and disabled status
        $template_result = $this->emails_model->get(['slug' => $template_name, 'language' => 'english'], 'row');

        if ($template_result) {
            $data['template_disabled'] = $template_result->active == 0;
            $data['template_id'] = $template_result->emailtemplateid;
            $data['template_system_name'] = $template_result->name;
            $data['template'] = $template_result;

            // Parse merge fields for property
            $this->load->library('merge_fields/properties_merge_fields');
            $this->load->library('merge_fields/other_merge_fields');

            $merge_fields = $this->properties_merge_fields->format($property->id);
            $merge_fields = array_merge($merge_fields, $this->other_merge_fields->format());

            // Keep {client_name} as placeholder initially
            $merge_fields['{client_name}'] = '{client_name}';

            // Parse the template message with merge fields
            $template = clone $template_result;
            $template->message = parse_email_template_merge_fields($template, $merge_fields)->message;
            $data['template'] = $template;
        } else {
            $data['template_disabled'] = true;
            $data['template_id'] = '';
            $data['template_system_name'] = '';
            $data['template'] = null;
        }

        $data['property'] = $property;
        $data['template_name'] = $template_name;

        $this->load->view('admin/properties/property_send_to_client', $data);
    }

    /* Get property phone number for WhatsApp */
    public function get_property_phone($id)
    {
        if (!is_staff_member() || !$this->properties_model->staff_can_access_property($id)) {
            ajax_access_denied();
        }

        $property = $this->properties_model->get($id);

        $phone = '';
        // Try to get phone from assigned agent
        if ($property && $property->assigned_agent != 0) {
            $this->db->select('phonenumber');
            $this->db->where('staffid', $property->assigned_agent);
            $staff = $this->db->get(db_prefix() . 'staff')->row();
            if ($staff && !empty($staff->phonenumber)) {
                $phone = $staff->phonenumber;
            }
        }

        echo json_encode(['phone' => $phone]);
    }

    /**
     * AJAX: Search PropertyFinder locations
     */
    public function search_pf_locations()
    {
        if (!is_staff_member()) {
            echo json_encode(['success' => false, 'data' => []]);
            die;
        }

        $search = $this->input->get('search');
        if (empty($search)) {
            echo json_encode(['success' => true, 'data' => []]);
            die;
        }

        require_once(APPPATH . 'services/PropertyFinderAPI.php');
        $api = new PropertyFinderAPI();

        // Try Dubai key first, then Abu Dhabi
        $accessToken = $api->getAccessToken('prope_api_key_1');
        if (!$accessToken) {
            $accessToken = $api->getAccessToken('prope_api_key_2');
        }

        if (!$accessToken) {
            echo json_encode(['success' => false, 'data' => []]);
            die;
        }

        $locations = $api->searchLocations($accessToken, $search);
        echo json_encode(['success' => true, 'data' => $locations]);
    }

    /**
     * AJAX: Search Bayut locations
     */
    public function search_bayut_locations()
    {
        if (!is_staff_member()) {
            echo json_encode(['success' => false, 'data' => []]);
            die;
        }

        $search = $this->input->get('search');
        if (empty($search)) {
            echo json_encode(['success' => true, 'data' => []]);
            die;
        }

        require_once(APPPATH . 'services/BayutAPI.php');
        $api = new BayutAPI();

        $token = $api->getToken('dubai');
        if (!$token) {
            echo json_encode(['success' => false, 'data' => []]);
            die;
        }

        $locations = $api->searchLocations($token, $search);
        echo json_encode(['success' => true, 'data' => $locations]);
    }

    /* Get portal modal (Bayut or Property Finder) */
    public function get_portal_modal($id)
    {
        if (!is_staff_member() || !$this->properties_model->staff_can_access_property($id)) {
            ajax_access_denied();
        }

        $property = $this->properties_model->get($id);

        if (!$property) {
            echo 'Property not found';
            return;
        }

        // Get portal type and city from query params
        $portal = $this->input->get('portal'); // 'bayut' or 'property_finder'
        $city = $this->input->get('city'); // 'Dubai' or 'Abu Dhabi'

        $data['property'] = $property;
        $data['portal'] = $portal;
        $data['city'] = $city;
        $data['portal_name'] = ($portal == 'bayut') ? 'Bayut' : 'Property Finder';
        $data['controller_name'] = 'properties';

        // Get property types, unit types, statuses for display
        $data['property_types'] = $this->properties_model->get_property_types();
        $data['unit_types'] = $this->properties_model->get_unit_types();
        $data['property_statuses'] = $this->properties_model->get_property_statuses();
        $data['purposes'] = $this->properties_model->get_purposes();

        // Get assigned agent info
        if ($property->assigned_agent != 0) {
            $data['assigned_agent'] = get_staff_full_name($property->assigned_agent);
        } else {
            $data['assigned_agent'] = '-';
        }

        // Resolve location names
        $data['pf_location_name'] = '';
        $data['bayut_location_name'] = '';

        // Resolve Property Finder location
        if (!empty($property->location)) {
            require_once(APPPATH . 'services/PropertyFinderAPI.php');
            $pfApi = new PropertyFinderAPI();
            $pfAccessToken = $pfApi->getAccessToken('prope_api_key_1');
            if (!$pfAccessToken) {
                $pfAccessToken = $pfApi->getAccessToken('prope_api_key_2');
            }
            if ($pfAccessToken) {
                $data['pf_location_name'] = $pfApi->getLocationNameById($pfAccessToken, $property->location);
            }
        }

        // Use stored Bayut location name from database
        if (!empty($property->bayut_location_name)) {
            $data['bayut_location_name'] = $property->bayut_location_name;
        }

        // If Bayut portal, resolve amenity IDs to titles
        $data['bayut_amenity_map'] = [];
        $data['category_name'] = '';
        if ($portal === 'bayut') {
            require_once(APPPATH . 'services/BayutAPI.php');
            $api = new BayutAPI();
            $token = $api->getToken('dubai'); // or $city, but user code hardcoded 'dubai' for token in snippet. I'll stick to snippet but maybe use $city if safer? The snippet had 'dubai'. I will use $city if valid, but fallback to 'dubai'. Actually the snippet used 'dubai'. I will use logic to pick based on city if possible, but for now stick to snippet or improve?
            // User snippet: $token = $api->getToken('dubai');
            // But properties_staff might be Abu Dhabi.
            // Let's use $city default to dubai.
            $tokenCity = !empty($city) ? $city : 'dubai';
            $token = $api->getToken($tokenCity);

            if ($token) {
                // Amenity Map
                if (!empty($property->bayut_amenities)) {
                    $allAmenities = $api->getAmenities($token);
                    foreach ($allAmenities as $am) {
                        $amId = isset($am['id']) ? strval($am['id']) : '';
                        $amTitle = isset($am['title']['en']) ? $am['title']['en'] : (isset($am['title']) && is_string($am['title']) ? $am['title'] : $amId);
                        $data['bayut_amenity_map'][$amId] = $amTitle;
                    }
                }

                // Category Name
                if (!empty($property->bayut_property_type)) {
                    $categories = $api->getCategories($token);
                    $targetId = $property->bayut_property_type;

                    foreach ($categories as $cat) {
                        // Check main category
                        if (isset($cat['id']) && $cat['id'] == $targetId) {
                            $data['category_name'] = isset($cat['name']['en']) ? $cat['name']['en'] : '';
                            break;
                        }

                        // Check subcategories
                        $subCats = isset($cat['subCategories']) ? $cat['subCategories'] : (isset($cat['children']) ? $cat['children'] : []);
                        if (!empty($subCats)) {
                            foreach ($subCats as $sub) {
                                if (isset($sub['id']) && $sub['id'] == $targetId) {
                                    $parentName = isset($cat['name']['en']) ? $cat['name']['en'] : '';
                                    $childName = isset($sub['name']['en']) ? $sub['name']['en'] : '';
                                    $data['category_name'] = $childName . ($parentName ? ' (' . $parentName . ')' : '');
                                    break 2;
                                }
                            }
                        }
                    }
                }
            }
        }

        $this->load->view('admin/properties/portal_modal', $data);
    }

    /* Send property to email */
    public function send_to_email($id)
    {
        // if (!is_staff_member() || !$this->properties_model->staff_can_access_property($id)) {
        //     echo json_encode([
        //         'success' => false,
        //         'message' => 'Access denied'
        //     ]);
        //     die;
        // }

        $property = $this->properties_model->get($id);
        if (!$property) {
            echo json_encode([
                'success' => false,
                'message' => 'Property not found'
            ]);
            die;
        }

        $sent_to = $this->input->post('sent_to');
        $attach_pdf = $this->input->post('attach_pdf');
        $message = $this->input->post('email_template_custom');

        if (empty($sent_to)) {
            echo json_encode([
                'success' => false,
                'message' => 'Please select at least one recipient'
            ]);
            die;
        }

        // Generate PDF if attachment is requested
        $pdf_path = null;
        if ($attach_pdf == 'on' || $attach_pdf == '1') {
            try {
                // Get staff details for PDF generation
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where('staffid', get_staff_user_id());
                $staff_details = $this->db->get(db_prefix() . 'staff')->row();

                $email_addr = !empty($staff_details->email) ? $staff_details->email : get_option('company_email');
                $phone = !empty($staff_details->phonenumber) ? $staff_details->phonenumber : get_option('company_phone');

                if (empty($email_addr)) {
                    $email_addr = 'info@company.com';
                }
                if (empty($phone)) {
                    $phone = '+971000000000';
                }
                require_once(APPPATH . 'services/PropertyFinderAPI.php');
                $pfApi = new PropertyFinderAPI();
                $pfAccessToken = $pfApi->getAccessToken('prope_api_key_1');

                // Build project array for PDF
                $project = [
                    'id' => $property->id,
                    'project_name' => $property->project_name,
                    'property_reference' => $property->property_reference,
                    'property_type' => $property->property_type,
                    'developer' => $property->developer,
                    'unit_type' => $property->unit_type,
                    'purpose' => $property->purpose,
                    'price' => $property->price,
                    'area' => $property->area,
                    'location' => $property->location,
                    'bayut_location_name' => $property->bayut_location_name,
                    'pf_location' => $pfApi->getLocationNameById($pfAccessToken, $property->location),
                    'property_status' => $property->property_status,
                    'owner_name' => $property->owner_name,
                    'latitude' => $property->latitude,
                    'longitude' => $property->longitude,
                    'handover_date' => $property->handover_date,
                    'bedrooms' => $property->bedrooms,
                    'bathrooms' => $property->bathrooms,
                    'furnishing' => $property->furnishing,
                    'parking_availability' => $property->parking_availability,
                    'trakheesi_permit_number' => $property->trakheesi_permit_number,
                    'rent_duration' => $property->rent_duration,
                    'email' => $property->email,
                    'owner_phone_1' => $property->owner_phone_1,
                    'owner_phone_2' => $property->owner_phone_2,
                    'description' => $property->description,
                    'near_by_locations' => $property->near_by_locations,
                    'payment_plans' => $property->payment_plans,
                    'amenities' => $property->amenities,
                    'thumbnail' => $property->thumbnail,
                    'architecture_images' => $property->architecture_images,
                    'lobby_images' => $property->lobby_images,
                    'interior_images' => $property->interior_images,
                    'master_plan_image' => $property->master_plan_image,
                    'agent_name' => $staff_details->firstname . ' ' . $staff_details->lastname,
                    'agent_phone' => $phone,
                    'agent_email' => $email_addr,
                ];

                // Generate PDF
                $pdf = sales_offfer_pdf($project);

                // Save PDF to temporary file
                $temp_path = get_temp_dir();
                $filename = slug_it($property->project_name ?: 'property-' . $id) . '_' . time() . '.pdf';
                $pdf_path = $temp_path . $filename;

                $pdf->Output($pdf_path, 'F'); // F = save to file
            } catch (Exception $e) {
                // Continue without attachment if PDF generation fails
                $pdf_path = null;
            }
        }

        $this->load->library('email');

        $success = true;
        foreach ($sent_to as $email) {
            // Get lead's name for this email
            $this->db->reset_query();
            $this->db->select('name');
            $this->db->from(db_prefix() . 'leads');
            $this->db->where('email', $email);
            $lead_data = $this->db->get()->row();

            $lead_name = ($lead_data && !empty($lead_data->name)) ? $lead_data->name : 'Client';

            // Replace {client_name} placeholder with actual lead name
            $personalized_message = str_replace('{client_name}', $lead_name, $message);

            $this->email->clear();
            $this->email->from(get_option('smtp_email'), get_option('companyname'));
            $this->email->to($email);

            $this->email->subject('Property Details: ' . ($property->project_name ?: 'Property #' . $id));
            $this->email->message(nl2br($personalized_message));

            // Attach PDF if generated
            if ($pdf_path && file_exists($pdf_path)) {
                $this->email->attach($pdf_path);
            }

            if (!$this->email->send()) {
                $success = false;
            }
        }

        // Clean up temporary PDF file
        if ($pdf_path && file_exists($pdf_path)) {
            @unlink($pdf_path);
        }

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Property sent successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to send email. Please check your email configuration.'
            ]);
        }
    }

    /**
     * Publish property to PropertyFinder
     * 
     * @param int $id Property ID
     */
    public function publish_to_propertyfinder($id)
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        $portal = $this->input->post('portal');
        $city = $this->input->post('city');

        if (empty($portal) || empty($city)) {
            echo json_encode([
                'success' => false,
                'message' => 'Portal and city are required'
            ]);
            die;
        }

        // Get property data
        $property = $this->properties_model->get($id);
        if (!$property) {
            echo json_encode([
                'success' => false,
                'message' => 'Property not found'
            ]);
            die;
        }

        // Validate required fields for PropertyFinder
        $errors = $this->_validate_property_for_propertyfinder($property, $city);
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Missing required fields: ' . implode(', ', $errors)
            ]);
            die;
        }

        // Validate property type and amenities by category
        $categoryValidation = $this->_validate_property_type_and_amenities($property);
        if (!empty($categoryValidation)) {
            echo json_encode([
                'success' => false,
                'message' => $categoryValidation
            ]);
            die;
        }

        // Load PropertyFinder API service
        require_once(APPPATH . 'services/PropertyFinderAPI.php');
        $api = new PropertyFinderAPI();

        // Determine API key based on city
        $apiKeyOption = (strtolower($city) === 'dubai') ? 'prope_api_key_1' : 'prope_api_key_2';

        // Get access token
        $accessToken = $api->getAccessToken($apiKeyOption);
        if (!$accessToken) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to authenticate with ' . ucfirst($portal) . ' API. Please check API credentials.'
            ]);
            die;
        }

        // Retrieve official DLD compliance data for Dubai/Abu Dhabi (REQUIRED for these cities)
        $complianceData = null;
        if (in_array(strtolower($city), ['dubai', 'abu dhabi'])) {
            if (empty($property->permit_number)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Compliance data is required for ' . ucfirst($city) . '. Missing permit number.'
                ]);
                die;
            }
            /// get compliance for Dubai property to verifiy  DLD listing type
            // for Abu Dhabi we will use only the permit number, and it will be used in the mapping function, non need to fetch compliance data
            if (strtolower($city) === 'dubai') {
                $complianceData = $api->getComplianceDetails($accessToken, "rera", $property->permit_number, $property->license_number);

                log_activity('complianceData for permit ' . $property->permit_number . ' and license ' . $property->license_number . ' is ' . json_encode($complianceData));

                // support both objects and arrays
                $propertyData = is_array($complianceData) ? ($complianceData['property'] ?? null) : ($complianceData->property ?? null);

                if (!$complianceData || !$propertyData || empty($propertyData['listingType'] ?? $propertyData->listingType) || empty($property->license_number)) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Could not determine DLD listing type for verification of permit ' . $property->permit_number . '. Please verify the permit and license numbers.'
                    ]);
                    die;
                }
                $listingType = $propertyData['listingType'] ?? $propertyData->listingType;

                // DLD listing type: $complianceData->property->listingType
                // property listing type: $property->listing_type (normalize to kebab-case)
                $dldListingType = trim($listingType);
                $propertyType = strtolower($property->property_type);
                // log_activity(json_encode(['dldListingType' => $dldListingType, 'propertyType' => $propertyType]));

                // Allowed mapping between DLD listingType and our property listing types
                $allowedTypesMap = [
                    'Unit' => ['apartment', 'duplex', 'full-floor', 'half-floor', 'penthouse', 'hotel-apartment'],
                    'Villa' => ['villa', 'townhouse', 'bungalow'],
                    'Building' => ['compound', 'whole-building', 'bulk-rent-unit', 'bulk-sale-unit', 'labor-camp', 'office-space', 'retail', 'shop', 'showroom', 'warehouse', 'factory', 'business-center', 'co-working-space', 'staff-accommodation'],
                    'Land' => ['land', 'farm', 'villa', 'townhouse', 'bungalow', 'whole-building']
                ];

                $allowed = $allowedTypesMap[$dldListingType] ?? [];
                if (!empty($allowed) && !in_array($propertyType, $allowed)) {
                    echo json_encode([
                        'success' => false,
                        'message' => "Property listing type '{$propertyType}' is not allowed for DLD listingType '{$dldListingType}'. Allowed types: " . implode(', ', $allowed)
                    ]);
                    die;
                }
            }

            // $permitType = !empty($property->permit_type) ? $property->permit_type : 'broker';
            // $complianceData = $api->getComplianceDetails($accessToken, $permitType, $property->permit_number, $property->license_number);

            // if (!$complianceData) {
            //     echo json_encode([
            //         'success' => false,
            //         'message' => 'Failed to retrieve official DLD compliance data for permit ' . $property->permit_number . '. Cannot proceed without valid compliance verification.'
            //     ]);
            //     die;
            // }
        }

        // Map property to listing format (pass city and compliance data)
        $listingData = $api->mapPropertyToListing($property, $portal, $city, $complianceData);

        // Use location ID stored from dropdown selection
        if (empty($property->location)) {
            echo json_encode([
                'success' => false,
                'message' => 'Location is required for Property Finder listing'
            ]);
            die;
        }
        $listingData['location'] = ['id' => intval($property->location)];

        // Lookup agent user ID from PropertyFinder API by email
        if (!empty($property->assigned_agent)) {
            $CI =& get_instance();
            $CI->load->model('staff_model');
            $agent = $CI->staff_model->get($property->assigned_agent);
            if ($agent && !empty($agent->email)) {
                $userId = $api->searchUserByEmail($accessToken, $agent->email);
                if ($userId) {
                    $listingData['assignedTo'] = ['id' => $userId];
                    $listingData['createdBy'] = ['id' => $userId];
                    $listingData['publicProfile'] = ['id' => $userId];
                }
            }
        }

        // Validate all required fields before submission
        $validationErrors = [];

        // Required fields for all listings
        if (empty($listingData['category']))
            $validationErrors[] = 'category';
        if (empty($listingData['type']))
            $validationErrors[] = 'type';
        if (empty($listingData['furnishingType']))
            $validationErrors[] = 'furnishingType';
        if (empty($listingData['media']['images']) || !isset($listingData['media']['images'][0]['original'])) {
            $validationErrors[] = 'media.images.original (at least one image required)';
        }
        if (empty($listingData['price']['type']))
            $validationErrors[] = 'price.type';
        if (empty($listingData['price']['amounts']))
            $validationErrors[] = 'price.amounts';
        if (empty($listingData['location']))
            $validationErrors[] = 'location';
        if (empty($listingData['uaeEmirate']))
            $validationErrors[] = 'uaeEmirate';
        if (empty($listingData['reference']))
            $validationErrors[] = 'reference';
        if (empty($listingData['title']['en']))
            $validationErrors[] = 'title.en';
        if (empty($listingData['description']['en']))
            $validationErrors[] = 'description.en';
        if (empty($listingData['size']) || $listingData['size'] <= 0)
            $validationErrors[] = 'size';

        // Bathrooms required unless Land or Farm
        if (!in_array($listingData['type'], ['land', 'farm']) && !isset($listingData['bathrooms'])) {
            $validationErrors[] = 'bathrooms';
        }

        // Down payment required for sale listings
        if ($listingData['price']['type'] === 'sale' && !isset($listingData['price']['downpayment'])) {
            $validationErrors[] = 'price.downpayment';
        }

        // Compliance required for Dubai/Abu Dhabi
        if (in_array($listingData['uaeEmirate'], ['dubai', 'abu_dhabi'])) {
            if (empty($listingData['compliance'])) {
                $validationErrors[] = 'compliance (required for Dubai/Abu Dhabi)';
            } else {
                if (empty($listingData['compliance']['type']))
                    $validationErrors[] = 'compliance.type';
                if (empty($listingData['compliance']['listingAdvertisementNumber']))
                    $validationErrors[] = 'compliance.listingAdvertisementNumber';
            }
        }

        if (!empty($validationErrors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Missing required fields for Property Finder listing: ' . implode(', ', $validationErrors)
            ]);
            die;
        }

        // Log the complete payload before submission
        // Note: Full description will be sent in actual API call; log may truncate long strings
        log_activity('PropertyFinder API Payload [Property ID: ' . $id . ', Portal: ' . $portal . ', City: ' . $city . ']: ' . json_encode($listingData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        // TODO: Uncomment when ready to go live with PropertyFinder API

        // Create new listing (no update logic - always create new)
        $result = $api->createListing($accessToken, $listingData);

        if (!$result['success']) {
            echo json_encode([
                'success' => false,
                'message' => $result['error'] ?? 'Unknown error',
                'details' => isset($result['details']) ? $result['details'] : null
            ]);
            die;
        }

        // Get listing ID from response
        $listingId = null;
        if (isset($result['data']['id'])) {
            $listingId = $result['data']['id'];
        } elseif (isset($result['data']['listingId'])) {
            $listingId = $result['data']['listingId'];
        }

        // Publish the listing to make it live
        // if ($listingId) {
        //     $publishResult = $api->publishListing($accessToken, $listingId);

        //     if (!$publishResult['success']) {
        //         // Listing created but not published - still a partial success
        //         log_activity('Property Portal: Listing created but publish failed for property #' . $id . ' on ' . $portal);
        //     }

        //     // Store the listing ID in property record
        // }

        $this->_save_portal_listing_id($id, $portal, $listingId);
        // Log the activity
        log_activity('Property Published to Portal [ID: ' . $id . ', Portal: ' . ucfirst($portal) . ', City: ' . $city . ']');

        echo json_encode([
            'success' => true,
            'message' => 'Property successfully published to ' . ($portal == "property_finder" ? "Property Finder" : "Bayut") . ' in ' . (strtolower($city) === 'dubai' ? "Dubai" : "Abu Dhabi"),
            'listing_id' => $listingId
        ]);



    }

    /**
     * Validate property has all required fields for PropertyFinder submission
     * 
     * @param object $property Property data
     * @param string $city City name
     * @return array List of missing fields
     */
    private function _validate_property_for_propertyfinder($property, $city)
    {
        $errors = [];

        // Required fields for PropertyFinder
        $requiredFields = [
            'project_name' => 'Property Name',
            'property_type' => 'Property Type',
            'price' => 'Price',
            'area' => 'Area',
            'purpose' => 'Purpose',
        ];

        foreach ($requiredFields as $field => $label) {
            if (empty($property->$field)) {
                $errors[] = $label;
            }
        }

        // Dubai requires DLD compliance
        if (strtolower($city) === 'dubai') {
            if (empty($property->permit_number)) {
                $errors[] = 'Permit Number (required for Dubai)';
            }
        }

        return $errors;
    }

    /**
     * Validate property type and amenities are valid for the property's category
     *
     * @param object $property Property data
     * @return string|null Error message or null if valid
     */
    private function _validate_property_type_and_amenities($property)
    {
        $category = strtolower($property->category ?? '');
        $propertyType = strtolower($property->property_type ?? '');

        $commercialNoAmenity = ['farm', 'land'];
        $commercialWithAmenity = [
            'bulk-rent-unit',
            'bulk-sale-unit',
            'business-center',
            'co-working-space',
            'factory',
            'full-floor',
            'half-floor',
            'labor-camp',
            'office-space',
            'retail',
            'shop',
            'show-room',
            'staff-accommodation',
            'villa',
            'warehouse',
            'whole-building'
        ];
        $commercialAllowedAmenities = [
            'shared-gym',
            'covered-parking',
            'networked',
            'shared-pool',
            'dining-in-building',
            'conference-room',
            'lobby-in-building',
            'vastu-compliant'
        ];

        $residentialNoAmenity = ['land'];
        $residentialWithAmenity = [
            'apartment',
            'bulk-rent-unit',
            'bulk-sale-unit',
            'bungalow',
            'compound',
            'duplex',
            'full-floor',
            'half-floor',
            'hotel-apartment',
            'penthouse',
            'townhouse',
            'villa',
            'whole-building'
        ];
        $residentialAllowedAmenities = [
            'central-ac',
            'built-in-wardrobes',
            'kitchen-appliances',
            'security',
            'concierge',
            'maid-service',
            'balcony',
            'private-gym',
            'shared-gym',
            'private-jacuzzi',
            'shared-spa',
            'covered-parking',
            'maids-room',
            'study',
            'childrens-play-area',
            'pets-allowed',
            'barbecue-area',
            'shared-pool',
            'childrens-pool',
            'private-garden',
            'private-pool',
            'view-of-water',
            'view-of-landmark',
            'walk-in-closet',
            'lobby-in-building',
            'vastu-compliant'
        ];

        $categoryLabel = ucfirst($category);
        $typeLabel = ucwords(str_replace('-', ' ', $propertyType));

        if ($category === 'commercial') {
            $allCommercialTypes = array_merge($commercialNoAmenity, $commercialWithAmenity);
            if (!in_array($propertyType, $allCommercialTypes)) {
                return "The property type '{$typeLabel}' is not a valid type for the Commercial category.";
            }
            $rawAmenities = !empty($property->amenities) ? json_decode($property->amenities, true) : [];
            $amenityNames = array_filter(array_map(function ($a) {
                return is_array($a) ? ($a['name'] ?? null) : (is_string($a) ? $a : null);
            }, $rawAmenities));
            if (in_array($propertyType, $commercialNoAmenity)) {
                if (!empty($amenityNames)) {
                    return "The property type '{$typeLabel}' under the Commercial category does not allow any amenities, but the following are set: " . implode(', ', $amenityNames) . '.';
                }
            } else {
                if (!empty($amenityNames)) {
                    $invalid = array_values(array_diff($amenityNames, $commercialAllowedAmenities));
                    if (!empty($invalid)) {
                        return "The following amenities are not permitted for the '{$typeLabel}' property type under the Commercial category: " . implode(', ', $invalid) . '. Allowed amenities: ' . implode(', ', $commercialAllowedAmenities) . '.';
                    }
                }
            }
        } elseif ($category === 'residential') {
            $allResidentialTypes = array_merge($residentialNoAmenity, $residentialWithAmenity);
            if (!in_array($propertyType, $allResidentialTypes)) {
                return "The property type '{$typeLabel}' is not a valid type for the Residential category.";
            }
            $rawAmenities = !empty($property->amenities) ? json_decode($property->amenities, true) : [];
            $amenityNames = array_filter(array_map(function ($a) {
                return is_array($a) ? ($a['name'] ?? null) : (is_string($a) ? $a : null);
            }, $rawAmenities));
            if (in_array($propertyType, $residentialNoAmenity)) {
                if (!empty($amenityNames)) {
                    return "The property type '{$typeLabel}' under the Residential category does not allow any amenities, but the following are set: " . implode(', ', $amenityNames) . '.';
                }
            } else {
                if (!empty($amenityNames)) {
                    $invalid = array_values(array_diff($amenityNames, $residentialAllowedAmenities));
                    if (!empty($invalid)) {
                        return "The following amenities are not permitted for the '{$typeLabel}' property type under the Residential category: " . implode(', ', $invalid) . '. Allowed amenities: ' . implode(', ', $residentialAllowedAmenities) . '.';
                    }
                }
            }
        }

        return null;
    }

    /**
     * Save portal listing ID to property record
     * 
     * @param int $propertyId Property ID
     * @param string $portal Portal name
     * @param string $listingId Portal listing ID
     */
    private function _save_portal_listing_id($propertyId, $portal, $listingId)
    {
        $field = $portal === 'bayut' ? 'bayut_listing_id' : 'propertyfinder_listing_id';

        // Check if field exists in table
        if (!$this->db->field_exists($field, db_prefix() . 'properties')) {
            // Field doesn't exist, skip saving
            log_activity('Property Portal: Field ' . $field . ' does not exist in properties table');
            return;
        }

        $this->db->where('id', $propertyId);
        $this->db->update(db_prefix() . 'properties', [$field => $listingId]);
    }

    /**
     * Publish property to Bayut
     * 
     * @param int $id Property ID
     */
    public function publish_to_bayut($id)
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        $portal = $this->input->post('portal');
        $city = $this->input->post('city');

        if (empty($portal) || empty($city)) {
            echo json_encode([
                'success' => false,
                'message' => 'Portal and city are required'
            ]);
            die;
        }

        // Get property data
        $property = $this->properties_model->get($id);
        if (!$property) {
            echo json_encode([
                'success' => false,
                'message' => 'Property not found'
            ]);
            die;
        }

        // Validate required fields for Bayut
        $errors = $this->_validate_property_for_bayut($property);
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Missing required fields: ' . implode(', ', $errors)
            ]);
            die;
        }

        // Load Bayut API service
        require_once(APPPATH . 'services/BayutAPI.php');
        $api = new BayutAPI();

        // Get API token based on city
        $token = $api->getToken($city);
        if (!$token) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to authenticate with Bayut API. Please check API credentials in Settings.'
            ]);
            die;
        }

        // Map property to Bayut listing format
        $listingData = $api->mapPropertyToListing($property, $token);

        // Use bayut_location ID stored from dropdown selection
        if (!empty($property->bayut_location)) {
            $listingData['location_id'] = $property->bayut_location;
        }

        // Validate mapped payload before submission
        $validationErrors = [];

        if (empty($listingData['reference']))
            $validationErrors[] = 'reference';
        if (empty($listingData['title']['en']))
            $validationErrors[] = 'title.en';
        if (empty($listingData['description']['en']))
            $validationErrors[] = 'description.en';
        if (empty($listingData['category']))
            $validationErrors[] = 'category';
        if (empty($listingData['purpose']))
            $validationErrors[] = 'purpose';
        if (empty($listingData['price']) || $listingData['price'] <= 0)
            $validationErrors[] = 'price';
        if (empty($listingData['images']))
            $validationErrors[] = 'images (at least one image required)';

        if (!empty($validationErrors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Missing required fields for Bayut listing: ' . implode(', ', $validationErrors)
            ]);
            die;
        }

        // Log the complete payload before submission
        log_activity('Bayut API Payload [Property ID: ' . $id . ', City: ' . $city . ']: ' . json_encode($listingData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        // echo json_encode([
        //     'success' => false,
        //     'message' => 'All good'
        // ]);
        // die;
        // Create listing on Bayut
        $result = $api->createListing($token, $listingData);

        if (!$result['success']) {
            echo json_encode([
                'success' => false,
                'message' => $result['error'] ?? 'Unknown error',
                'details' => isset($result['details']) ? $result['details'] : null
            ]);
            die;
        }

        // Extract listing ID from response
        $listingId = null;
        if (isset($result['data']['data']['id'])) {
            $listingId = $result['data']['data']['id'];
        } elseif (isset($result['data']['id'])) {
            $listingId = $result['data']['id'];
        }

        // Publish the listing (attach products)
        if ($listingId) {
            $publishResult = $api->publishListing($token, $listingId);
            if (!$publishResult['success']) {
                log_activity('Bayut API: Created listing ' . $listingId . ' but failed to publish: ' . ($publishResult['error'] ?? 'Unknown'));
            }

        }
        log_activity(json_encode(['publishResult' => $publishResult, 'listingId' => $listingId]));

        // Reuse existing method to save portal listing ID
        $this->_save_portal_listing_id($id, 'bayut', $listingId);

        // Log the activity
        log_activity('Property Published to Bayut [ID: ' . $id . ', City: ' . $city . ', Staff: ' . get_staff_user_id() . ', email: ' . get_staff(get_staff_user_id())->email . ']');

        echo json_encode([
            'success' => true,
            'message' => 'Property successfully published to Bayut in ' . (strtolower($city) === 'dubai' ? 'Dubai' : 'Abu Dhabi'),
            'listing_id' => $listingId
        ]);
    }

    /**
     * Update property listing on Bayut
     * 
     * @param int $id Property ID
     */
    public function update_bayut_listing($id)
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        $city = $this->input->post('city');

        if (empty($city)) {
            echo json_encode([
                'success' => false,
                'message' => 'City is required'
            ]);
            die;
        }

        // Get property data
        $property = $this->properties_model->get($id);
        if (!$property) {
            echo json_encode([
                'success' => false,
                'message' => 'Property not found'
            ]);
            die;
        }

        // Check if listing ID exists
        if (empty($property->bayut_listing_id)) {
            echo json_encode([
                'success' => false,
                'message' => 'No Bayut listing ID found for this property. Please publish first.'
            ]);
            die;
        }

        // Validate required fields for Bayut
        $errors = $this->_validate_property_for_bayut($property);
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Missing required fields: ' . implode(', ', $errors)
            ]);
            die;
        }

        // Load Bayut API service
        require_once(APPPATH . 'services/BayutAPI.php');
        $api = new BayutAPI();

        // Get API token based on city
        $token = $api->getToken($city);
        if (!$token) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to authenticate with Bayut API. Please check API credentials in Settings.'
            ]);
            die;
        }

        // Build update payload with all required fields
        $updateData = $api->mapPropertyToUpdatePayload($property, $token);

        // Log the complete payload before submission
        log_activity('Bayut API Update Payload [Property ID: ' . $id . ', Listing ID: ' . $property->bayut_listing_id . ', City: ' . $city . ']: ' . json_encode($updateData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        // Update listing on Bayut
        $result = $api->updateListing($token, $property->bayut_listing_id, $updateData);

        if (!$result['success']) {
            echo json_encode([
                'success' => false,
                'message' => $result['error'] ?? 'Unknown error',
                'details' => isset($result['details']) ? $result['details'] : null
            ]);
            die;
        }

        // Log the activity
        log_activity('Bayut Listing Updated [Property ID: ' . $id . ', Listing ID: ' . $property->bayut_listing_id . ', City: ' . $city . ', Staff: ' . get_staff_user_id() . ']');

        echo json_encode([
            'success' => true,
            'message' => 'Property listing successfully updated on Bayut'
        ]);
    }

    /**
     * Delete property listing from Bayut
     * 
     * @param int $id Property ID
     */
    public function delete_bayut_listing($id)
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        $city = $this->input->post('city');

        if (empty($city)) {
            echo json_encode([
                'success' => false,
                'message' => 'City is required'
            ]);
            die;
        }

        // Get property data
        $property = $this->properties_model->get($id);
        if (!$property) {
            echo json_encode([
                'success' => false,
                'message' => 'Property not found'
            ]);
            die;
        }

        // Check if listing ID exists
        if (empty($property->bayut_listing_id)) {
            echo json_encode([
                'success' => false,
                'message' => 'No Bayut listing ID found for this property.'
            ]);
            die;
        }

        // Load Bayut API service
        require_once(APPPATH . 'services/BayutAPI.php');
        $api = new BayutAPI();

        // Get API token based on city
        $token = $api->getToken($city);
        if (!$token) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to authenticate with Bayut API. Please check API credentials in Settings.'
            ]);
            die;
        }

        // Delete listing from Bayut
        $result = $api->deleteListing($token, $property->bayut_listing_id);

        if (!$result['success']) {
            echo json_encode([
                'success' => false,
                'message' => $result['error'] ?? 'Unknown error',
                'details' => isset($result['details']) ? $result['details'] : null
            ]);
            die;
        }

        // Clear the stored listing ID
        $this->_save_portal_listing_id($id, 'bayut', null);

        // Log the activity
        log_activity('Bayut Listing Deleted [Property ID: ' . $id . ', Listing ID: ' . $property->bayut_listing_id . ', City: ' . $city . ', Staff: ' . get_staff_user_id() . ']');

        echo json_encode([
            'success' => true,
            'message' => 'Property listing successfully deleted from Bayut'
        ]);
    }

    /**
     * Validate property has all required fields for Bayut submission
     * 
     * @param object $property Property data
     * @return array List of missing fields
     */
    private function _validate_property_for_bayut($property)
    {
        $errors = [];

        $requiredFields = [
            'project_name' => 'Property Name',
            'property_type' => 'Property Type',
            'price' => 'Price',
            'purpose' => 'Purpose',
            'bayut_property_type' => 'Bayut Category', // Added validation for Bayut Category
            'permit_number' => 'Permit Number (required for Bayut)',
        ];

        foreach ($requiredFields as $field => $label) {
            if (empty($property->$field)) {
                $errors[] = $label;
            }
        }

        // At least one image is required
        if (empty($property->thumbnail) && empty($property->architecture_images)) {
            $errors[] = 'Images (at least one image required)';
        }

        return $errors;
    }

    /**
     * Get Bayut categories from API
     */
    public function get_bayut_categories()
    {
        if (!is_staff_member()) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            die;
        }

        require_once(APPPATH . 'services/BayutAPI.php');
        $api = new BayutAPI();

        // Use Dubai API key by default for fetching categories
        $token = $api->getToken('dubai');
        if (!$token) {
            echo json_encode(['success' => false, 'message' => 'Bayut API key not configured']);
            die;
        }

        $categories = $api->getCategories($token);
        echo json_encode(['success' => true, 'data' => $categories]);
    }

    /**
     * Get Bayut amenities from API
     */
    public function get_bayut_amenities()
    {
        if (!is_staff_member()) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            die;
        }

        require_once(APPPATH . 'services/BayutAPI.php');
        $api = new BayutAPI();

        // Use Dubai API key by default for fetching amenities
        $token = $api->getToken('dubai');
        if (!$token) {
            echo json_encode(['success' => false, 'message' => 'Bayut API key not configured']);
            die;
        }

        $amenities = $api->getAmenities($token);
        echo json_encode(['success' => true, 'data' => $amenities]);
    }

    /**
     * Get all PropertyFinder listings
     */
    public function get_propertyfinder_listings()
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        $city = $this->input->get('city');

        if (empty($city)) {
            echo json_encode([
                'success' => false,
                'message' => 'City is required (Dubai or Abu Dhabi)'
            ]);
            die;
        }

        // Load PropertyFinder API service
        require_once(APPPATH . 'services/PropertyFinderAPI.php');
        $api = new PropertyFinderAPI();

        // Determine API key based on city
        $apiKeyOption = (strtolower($city) === 'dubai') ? 'prope_api_key_1' : 'prope_api_key_2';

        // Get access token
        $accessToken = $api->getAccessToken($apiKeyOption);
        if (!$accessToken) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to authenticate with Property Finder API.'
            ]);
            die;
        }

        // Get all listings
        $result = $api->getAllListings($accessToken);

        echo json_encode($result);
    }

    /**
     * Delete PropertyFinder listing by ID
     */
    public function delete_propertyfinder_listing()
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        $listingId = $this->input->post('listing_id');
        $city = $this->input->post('city');

        if (empty($listingId)) {
            echo json_encode([
                'success' => false,
                'message' => 'Listing ID is required'
            ]);
            die;
        }

        if (empty($city)) {
            echo json_encode([
                'success' => false,
                'message' => 'City is required (Dubai or Abu Dhabi)'
            ]);
            die;
        }

        // Load PropertyFinder API service
        require_once(APPPATH . 'services/PropertyFinderAPI.php');
        $api = new PropertyFinderAPI();

        // Determine API key based on city
        $apiKeyOption = (strtolower($city) === 'dubai') ? 'prope_api_key_1' : 'prope_api_key_2';

        // Get access token
        $accessToken = $api->getAccessToken($apiKeyOption);
        if (!$accessToken) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to authenticate with Property Finder API. Please check API credentials.'
            ]);
            die;
        }

        // Delete the listing
        $result = $api->deleteListing($accessToken, $listingId);

        if (!$result['success']) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to delete listing: ' . ($result['error'] ?? 'Unknown error'),
                'details' => isset($result['details']) ? $result['details'] : null
            ]);
            die;
        }

        // Log the activity
        log_activity('PropertyFinder Listing Deleted [Listing ID: ' . $listingId . ', City: ' . $city . ']');

        echo json_encode([
            'success' => true,
            'message' => 'Listing deleted successfully from Property Finder',
            'data' => $result['data']
        ]);
    }
}

