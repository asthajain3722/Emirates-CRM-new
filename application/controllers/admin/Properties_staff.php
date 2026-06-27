<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Properties_staff extends AdminController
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

        if (is_admin()) {
            redirect(admin_url('properties'));
        }

        if (!is_staff_member()) {
            access_denied('Properties');
        }

        // Check if user is team manager and filter staff accordingly
        $current_staff_id = get_staff_user_id();
        $team_members = [];
        $this->db->where("team_manager = {$current_staff_id}");
        $teams = $this->db->get(db_prefix() . 'teams')->result();
        $is_team_manager = count($teams) > 0;

        if ($is_team_manager) {
            $team_members[] = $current_staff_id;
            foreach ($teams as $team) {
                $team_members = array_merge($team_members, explode(',', $team->team_members));
            }
            $team_members = array_unique($team_members);

            // Filter staff to only team members
            $all_staff = $this->staff_model->get('', ['active' => 1]);
            $data['staff'] = array_filter($all_staff, function ($staff_member) use ($team_members) {
                return in_array($staff_member['staffid'], $team_members);
            });
            $data['staff'] = array_values($data['staff']);
        } else {
            $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        }

        $data['is_team_manager'] = $is_team_manager;
        $data['title'] = _l('properties');
        $data['propertyid'] = $id;
        $data['table_url'] = admin_url('properties_staff/table');

        $this->load->view('admin/properties_staff/manage_properties', $data);
    }



    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('properties_staff');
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
                $data['assigned_agent'] = $data['assigned_agent'] ?? get_staff_user_id(); // Default to current staff if not set

                $id = $this->properties_model->add($data);
                if ($id) {
                    // Handle image uploads
                    $upload_result = handle_property_images($id);
                    if ($upload_result) {
                        $this->properties_model->update($upload_result, $id);
                    }

                    set_alert('success', _l('added_successfully', _l('property')));

                    echo json_encode([
                        'success' => true,
                        'propertyid' => $id,
                        'message' => _l('added_successfully', _l('property')),
                        'url' => admin_url('properties_staff/index/' . $id)
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => _l('something_went_wrong')
                    ]);
                }
            } else {
                // Updating existing property
                // Get original property data to check assigned_agent field
                $originalProperty = $this->properties_model->get($id);
                if (!$originalProperty) {
                    set_alert('danger', _l('not_found'));
                    echo json_encode([
                        'success' => false,
                        'message' => _l('not_found')
                    ]);
                    die;
                }

                $originalAssignedAgent = $originalProperty->assigned_agent;

                // Check if current staff is a team manager (not the owner)
                $current_staff_id = get_staff_user_id();
                $is_team_manager = false;
                $team_members = [];

                $this->db->where("team_manager = {$current_staff_id}");
                $teams = $this->db->get(db_prefix() . 'teams')->result();
                $is_team_manager = count($teams) > 0;

                if ($is_team_manager) {
                    $team_members[] = $current_staff_id;
                    foreach ($teams as $team) {
                        $team_members = array_merge($team_members, explode(',', $team->team_members));
                    }
                    $team_members = array_unique($team_members);
                }

                // If not owner and team manager, only allow updating 'assigned_agent' field
                if ($is_team_manager && ($current_staff_id != $originalAssignedAgent)) {
                    // Validate that the new assigned_agent value belongs to the team
                    if (isset($data['assigned_agent']) && !empty($data['assigned_agent'])) {
                        if (!in_array($data['assigned_agent'], $team_members)) {
                            echo json_encode([
                                'success' => false,
                                'message' => 'You can only assign properties to members of your team.',
                            ]);
                            die;
                        }

                        // Only keep the 'assigned_agent' field
                        $restricted_data = ['assigned_agent' => $data['assigned_agent']];
                        $success = $this->properties_model->update($restricted_data, $id);

                        echo json_encode([
                            'success' => $success,
                            'propertyid' => $id,
                            'message' => $success ? 'Only assigned agent field was updated because you are a team manager.' : _l('problem_updating', _l('property')),
                            'url' => admin_url('properties_staff/index/' . $id)
                        ]);
                    } else {
                        echo json_encode([
                            'success' => false,
                            'message' => 'As a team manager, you can only update the assigned agent field.',
                        ]);
                    }
                } else {
                    // Full update allowed (owner or regular staff member)
                    // Check if property is assigned to current staff
                    if ($current_staff_id != $originalAssignedAgent && !$is_team_manager) {
                        set_alert('danger', _l('access_denied'));
                        echo json_encode([
                            'success' => false,
                            'message' => _l('access_denied')
                        ]);
                        die;
                    }

                    // Handle image uploads first
                    $upload_result = handle_property_images($id);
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
                            'url' => admin_url('properties_staff/index/' . $id)
                        ]);
                    } else {
                        echo json_encode([
                            'success' => false,
                            'message' => _l('problem_updating', _l('property'))
                        ]);
                    }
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

        // Check if current user is a team manager
        $current_staff_id = get_staff_user_id();
        $this->db->where('team_manager', $current_staff_id);
        $user_teams = $this->db->get(db_prefix() . 'teams')->result();
        $is_team_manager = count($user_teams) > 0;

        $data['is_team_manager'] = $is_team_manager;

        // If team manager, load only team members + team manager
        if ($is_team_manager) {
            $team_members = [$current_staff_id]; // Include team manager
            foreach ($user_teams as $team) {
                $members = array_filter(explode(',', $team->team_members));
                $team_members = array_merge($team_members, $members);
            }
            $team_members = array_unique($team_members);

            // Filter staff to only team members
            $all_staff = $this->staff_model->get('', ['is_not_staff' => 0, 'active' => 1]);
            $data['members'] = array_filter($all_staff, function ($staff_member) use ($team_members) {
                return in_array($staff_member['staffid'], $team_members);
            });
            $data['members'] = array_values($data['members']);
        } else {
            // Regular staff member - will use hidden field in view
            $data['members'] = [];
        }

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
        $data['controller_name'] = 'properties_staff';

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
        // if (!has_permission('properties', '', 'delete')) {
        //     access_denied('properties');
        // }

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
        redirect(admin_url('properties_staff'));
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



    /**
     * Add property attachment via Dropzone
     */
    public function add_property_attachment($id)
    {
        handle_property_attachments($id);
        echo json_encode([
            'url' => admin_url('properties_staff/index/' . $id)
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

            // Get property and check ownership
            $property = $this->properties_model->get($id);
            if (!$property) {
                echo json_encode(['success' => false, 'message' => 'Property not found']);
                die;
            }
            if ($property->assigned_agent != get_staff_user_id()) {
                echo json_encode(['success' => false, 'message' => 'Access Denied']);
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
            if ($property->assigned_agent != get_staff_user_id()) {
                echo json_encode(['success' => false, 'message' => 'Access Denied']);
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
            if ($property->assigned_agent != get_staff_user_id()) {
                echo json_encode(['success' => false, 'message' => 'Access Denied']);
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
            'bayut_location' => $property->bayut_location,
            'location' => !empty($pf_location_name) ? $pf_location_name : $property->location,
            'bayut_location_name' => $bayut_location_name,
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
            redirect(admin_url('properties_staff'));
        }

        if (!is_staff_member()) {
            access_denied('Properties');
        }

        // Get property from database
        $property = $this->properties_model->get($id);

        if (!$property) {
            set_alert('danger', _l('not_found'));
            redirect(admin_url('properties_staff'));
        }

        // Get current staff (agent) details
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('staffid', get_staff_user_id());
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
            'pf_location' => $pfApi->getLocationNameById($pfAccessToken, $property->location),
            'bayut_location_name' => $property->bayut_location_name,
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

        $data['property'] = $property;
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
                    'bayut_location_name' => $property->bayut_location_name,
                    'pf_location' => $pfApi->getLocationNameById($pfAccessToken, $property->location),
                    'location' => $property->location,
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
            $this->email->clear();
            $this->email->from(get_option('smtp_email'), get_option('companyname'));
            $this->email->to($email);

            $this->email->subject('Property Details: ' . ($property->project_name ?: 'Property #' . $id));
            $this->email->message(nl2br($message));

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

    /**
     * Get portal modal for PropertyFinder/Bayut publishing
     * 
     * @param int $id Property ID
     */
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
        $data['controller_name'] = 'properties_staff';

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

        // If Bayut portal, resolve amenity IDs to titles and Category Name
        $data['bayut_amenity_map'] = [];
        $data['category_name'] = '';
        if ($portal === 'bayut') {
            require_once(APPPATH . 'services/BayutAPI.php');
            $api = new BayutAPI();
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

    /**
     * Publish property to PropertyFinder portal
     * 
     * @param int $id Property ID
     */
    public function publish_to_propertyfinder($id)
    {
        if (!is_staff_member() || !$this->properties_model->staff_can_access_property($id)) {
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
            // get compliance for Dubai property to verifiy DLD listing type
            // for Abu Dhabi we will use only the permit number, and it will be used in the mapping function
            if (strtolower($city) === 'dubai') {
                $complianceData = $api->getComplianceDetails($accessToken, "rera", $property->permit_number, $property->license_number);

                log_activity('complianceData for permit(fetched from staff) ' . $property->permit_number . ' and license ' . $property->license_number . ' is ' . json_encode($complianceData));



                $propertyData = is_array($complianceData)
                    ? ($complianceData['property'] ?? null)
                    : ($complianceData->property ?? null);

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
        log_activity('PropertyFinder API Payload [Property ID: ' . $id . ', Portal: ' . $portal . ', City: ' . $city . ', Staff: ' . get_staff_user_id() . ']: ' . json_encode($listingData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        // Create new listing (no update logic - always create new)
        $result = $api->createListing($accessToken, $listingData);

        if (!$result['success']) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to submit listing: ' . ($result['error'] ?? 'Unknown error'),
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
        //         log_activity('Property Portal: Listing created but publish failed for property #' . $id . ' on ' . $portal);
        //     }

        //     // Store the listing ID in property record
        // }
        $this->_save_portal_listing_id($id, $portal, $listingId);

        // Log the activity
        log_activity('Property Published to Portal [ID: ' . $id . ', Portal: ' . ucfirst($portal) . ', City: ' . $city . ', Staff: ' . get_staff_user_id() . ']');

        echo json_encode([
            'success' => true,
            'message' => 'Property successfully published to ' . ucfirst($portal),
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
        if (!is_staff_member() || !$this->properties_model->staff_can_access_property($id)) {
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
        log_activity('Bayut API Payload [Property ID: ' . $id . ', City: ' . $city . ', Staff: ' . get_staff_user_id() . ']: ' . json_encode($listingData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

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
        log_activity('Property Published to Bayut [ID: ' . $id . ', City: ' . $city . ', Staff: ' . get_staff_user_id() . ' , email: ' . get_staff(get_staff_user_id())->email . ']');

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
        if (!is_staff_member() || !$this->properties_model->staff_can_access_property($id)) {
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
        log_activity('Bayut API Update Payload [Property ID: ' . $id . ', Listing ID: ' . $property->bayut_listing_id . ', City: ' . $city . ', Staff: ' . get_staff_user_id() . ']: ' . json_encode($updateData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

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
        if (!is_staff_member() || !$this->properties_model->staff_can_access_property($id)) {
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
            'bayut_property_type' => 'Bayut Category', // Added validation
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

        $token = $api->getToken('dubai');
        if (!$token) {
            echo json_encode(['success' => false, 'message' => 'Bayut API key not configured']);
            die;
        }

        $amenities = $api->getAmenities($token);
        echo json_encode(['success' => true, 'data' => $amenities]);
    }

    /**
     * Request portal access for a property
     * Creates a request record and notifies admin and team managers
     * 
     * @param int $id Property ID
     */
    public function request_portal_access($id)
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        $portal = $this->input->post('portal');
        $staffid = get_staff_user_id();

        if (empty($portal)) {
            echo json_encode([
                'success' => false,
                'message' => 'Portal type is required'
            ]);
            die;
        }

        // Check if property exists
        $property = $this->properties_model->get($id);
        if (!$property) {
            echo json_encode([
                'success' => false,
                'message' => 'Property not found'
            ]);
            die;
        }

        // Check if a pending request already exists
        $existing = $this->db->where([
            'staffid' => $staffid,
            'property_id' => $id,
            'portal' => $portal,
            'status' => 'pending'
        ])->get(db_prefix() . 'property_portal_requests')->row();

        if ($existing) {
            echo json_encode([
                'success' => false,
                'message' => _l('portal_access_request_already_exists')
            ]);
            die;
        }

        // Clean up any old denied requests for this staff+property+portal
        $this->db->where([
            'staffid' => $staffid,
            'property_id' => $id,
            'portal' => $portal,
            'status' => 'denied'
        ])->delete(db_prefix() . 'property_portal_requests');

        // Check if staff already has access based on portal type
        if ($portal === 'bayut') {
            $bayut_access = !empty($property->bayut_property_access) ? explode(',', $property->bayut_property_access) : [];
            $bayut_access = array_map('trim', $bayut_access);
            if (in_array((string) $staffid, $bayut_access)) {
                echo json_encode([
                    'success' => false,
                    'message' => _l('you_already_have_portal_access')
                ]);
                die;
            }
        } else {
            $property_access = !empty($property->property_access) ? explode(',', $property->property_access) : [];
            $property_access = array_map('trim', $property_access);
            if (in_array((string) $staffid, $property_access)) {
                echo json_encode([
                    'success' => false,
                    'message' => _l('you_already_have_portal_access')
                ]);
                die;
            }
        }

        // Create the request
        $this->db->insert(db_prefix() . 'property_portal_requests', [
            'staffid' => $staffid,
            'property_id' => $id,
            'portal' => $portal,
            'dateadded' => date('Y-m-d H:i:s')
        ]);

        $request_id = $this->db->insert_id();

        if ($request_id) {
            // Send notifications to admin and team managers
            $this->_send_portal_access_notifications($id, $staffid, $portal, $request_id, $property);

            echo json_encode([
                'success' => true,
                'message' => _l('portal_access_request_sent')
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => _l('portal_access_request_failed')
            ]);
        }
    }

    /**
     * Send notifications to admin and team managers for portal access request
     * 
     * @param int $property_id Property ID
     * @param int $staffid Staff ID who requested
     * @param string $portal Portal name
     * @param int $request_id Request ID
     * @param object $property Property data
     */
    private function _send_portal_access_notifications($property_id, $staffid, $portal, $request_id, $property)
    {
        $staff_name = get_staff_full_name($staffid);
        $portal_label = ($portal == 'property_finder') ? 'Property Finder' : ($portal == 'bayut' ? 'Bayut' : $portal);
        $notification_link = 'properties_staff/portal_access_request/' . $request_id;
        $notification_description = $staff_name . ' ' . _l('requests_portal_access_for') . ' ' . $property->project_name . ' (' . $portal_label . ')';

        $notified_staff = [];

        // Always notify admin (staff ID 1)
        ///not just admin_id = 1, but every tblstaff with is_admin = 1
        $admin_ids = $this->db->where('admin', 1)->get(db_prefix() . 'staff')->result();
        foreach ($admin_ids as $admin_id) {
            add_notification([
                'description' => 'not_portal_access_request',
                'touserid' => $admin_id->staffid,
                'link' => $notification_link,
                'additional_data' => serialize([
                    $staff_name,
                    $property->project_name,
                    $portal_label
                ])
            ]);
            pusher_trigger_notification([$admin_id->staffid]);
            $notified_staff[] = $admin_id->staffid;
        }
        // $admin_id = 1;
        // add_notification([
        //     'description' => 'not_portal_access_request',
        //     'touserid' => $admin_id,
        //     'link' => $notification_link,
        //     'additional_data' => serialize([
        //         $staff_name,
        //         $property->project_name,
        //         $portal_label
        //     ])
        // ]);


        // Get the team managers of the requesting staff
        // Find all teams where this staff is a member (team_members contains comma-separated staff IDs)
        // Then get unique manager IDs from those teams
        $teams = $this->db->where("FIND_IN_SET('{$staffid}', team_members) >", 0)
            ->get(db_prefix() . 'teams')
            ->result();

        $manager_ids = [];
        foreach ($teams as $team) {
            if (!empty($team->team_manager)) {
                $manager_id = (int) $team->team_manager;
                if ($manager_id && !in_array($manager_id, $manager_ids)) {
                    $manager_ids[] = $manager_id;
                }
            }
        }

        // Send notification to each unique manager
        foreach ($manager_ids as $manager_id) {
            // Don't send duplicate notification if manager is admin or already notified
            if (!in_array($manager_id, $notified_staff)) {
                add_notification([
                    'description' => 'not_portal_access_request',
                    'touserid' => $manager_id,
                    'link' => $notification_link,
                    'additional_data' => serialize([
                        $staff_name,
                        $property->project_name,
                        $portal_label
                    ])
                ]);
                pusher_trigger_notification([$manager_id]);
                $notified_staff[] = $manager_id;
            }
        }
    }

    /**
     * View portal access request page for approval
     * 
     * @param int $id Request ID
     */
    public function portal_access_request($id)
    {
        // Only admin or team managers can view this
        if (!is_staff_member()) {
            access_denied('Portal Access Request');
        }

        // Get the request
        $request = $this->db->where('id', $id)->get(db_prefix() . 'property_portal_requests')->row();

        if (!$request) {
            set_alert('danger', _l('request_not_found'));
            redirect(admin_url('properties_staff'));
        }

        // Get the property
        $property = $this->properties_model->get($request->property_id);

        if (!$property) {
            set_alert('danger', _l('property_not_found'));
            redirect(admin_url('properties_staff'));
        }

        // Check if current user is admin or a team manager of the requester
        $current_staff_id = get_staff_user_id();
        $can_approve = false;

        // Admin can always approve
        // if ($current_staff_id == 1 || is_admin()) {
        //     $can_approve = true;
        // } 
        if (is_admin()) {
            $can_approve = true;
        } else {
            // Check if current user is a team manager of the requester
            // Find all teams where the requester is a member
            $teams = $this->db->where("FIND_IN_SET('{$request->staffid}', team_members) >", 0)
                ->get(db_prefix() . 'teams')
                ->result();

            foreach ($teams as $team) {
                if (!empty($team->team_manager) && $team->team_manager == $current_staff_id) {
                    $can_approve = true;
                    break;
                }
            }
        }

        if (!$can_approve) {
            access_denied('Portal Access Request Approval');
        }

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

        $data['request'] = $request;
        $data['property'] = $property;
        $data['portal_label'] = ($request->portal == 'property_finder') ? 'Property Finder' : 'Bayut';
        $data['pf_location_name'] = $pf_location_name;
        $data['bayut_location_name'] = $bayut_location_name;
        $data['title'] = _l('portal_access_request');

        $this->load->view('admin/properties_staff/portal_access_request', $data);
    }

    /**
     * Approve portal access request
     * Grants access to the staff member and deletes the request
     * 
     * @param int $id Request ID
     */
    public function approve_portal_request($id)
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        // Get the request
        $request = $this->db->where('id', $id)->get(db_prefix() . 'property_portal_requests')->row();

        if (!$request) {
            echo json_encode([
                'success' => false,
                'message' => _l('request_not_found')
            ]);
            die;
        }

        // Check permission (same logic as portal_access_request)
        $current_staff_id = get_staff_user_id();
        $can_approve = false;

        if (is_admin()) {
            $can_approve = true;
        } else {
            // Check if current user is a team manager of the requester
            // Find all teams where the requester is a member
            $teams = $this->db->where("FIND_IN_SET('{$request->staffid}', team_members) >", 0)
                ->get(db_prefix() . 'teams')
                ->result();

            foreach ($teams as $team) {
                if (!empty($team->team_manager) && $team->team_manager == $current_staff_id) {
                    $can_approve = true;
                    break;
                }
            }
        }

        if (!$can_approve) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        // Get the property and update access
        $property = $this->properties_model->get($request->property_id);

        if (!$property) {
            echo json_encode([
                'success' => false,
                'message' => _l('property_not_found')
            ]);
            die;
        }

        // Add staff ID to property_access or bayut_property_access based on portal
        if ($request->portal === 'bayut') {
            // Handle Bayut access
            $bayut_access = !empty($property->bayut_property_access) ? explode(',', $property->bayut_property_access) : [];
            $bayut_access = array_map('trim', $bayut_access);
            $bayut_access = array_filter($bayut_access); // Remove empty values

            if (!in_array((string) $request->staffid, $bayut_access)) {
                $bayut_access[] = (string) $request->staffid;
            }

            // Update property
            $this->db->where('id', $request->property_id);
            $this->db->update(db_prefix() . 'properties', [
                'bayut_property_access' => implode(',', $bayut_access)
            ]);
        } else {
            // Handle Property Finder access
            $property_access = !empty($property->property_access) ? explode(',', $property->property_access) : [];
            $property_access = array_map('trim', $property_access);
            $property_access = array_filter($property_access); // Remove empty values

            if (!in_array((string) $request->staffid, $property_access)) {
                $property_access[] = (string) $request->staffid;
            }

            // Update property
            $this->db->where('id', $request->property_id);
            $this->db->update(db_prefix() . 'properties', [
                'property_access' => implode(',', $property_access)
            ]);
        }

        // Delete the request
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'property_portal_requests');

        // Notify the requester
        $portal_label = ($request->portal == 'property_finder') ? 'Property Finder' : 'Bayut';
        add_notification([
            'description' => 'not_portal_access_approved',
            'touserid' => $request->staffid,
            'link' => 'properties_staff',
            'additional_data' => serialize([
                $portal_label,
                $property->project_name
            ])
        ]);
        pusher_trigger_notification([$request->staffid]);

        log_activity('Portal Access Approved [Property: ' . $property->id . ', Staff: ' . $request->staffid . ', Portal: ' . $request->portal . ', Approved by: ' . $current_staff_id . ']');

        echo json_encode([
            'success' => true,
            'message' => _l('portal_access_approved')
        ]);
    }

    /**
     * Deny portal access request
     * Deletes the request without granting access
     * 
     * @param int $id Request ID
     */
    public function deny_portal_request($id)
    {
        if (!is_staff_member()) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        // Get the request
        $request = $this->db->where('id', $id)->get(db_prefix() . 'property_portal_requests')->row();

        if (!$request) {
            echo json_encode([
                'success' => false,
                'message' => _l('request_not_found')
            ]);
            die;
        }

        // Validate denial note
        $denial_note = trim($this->input->post('denial_note'));
        if (empty($denial_note)) {
            echo json_encode([
                'success' => false,
                'message' => _l('denial_note_required')
            ]);
            die;
        }

        // Check permission (same logic as portal_access_request)
        $current_staff_id = get_staff_user_id();
        $can_approve = false;

        if (is_admin()) {
            $can_approve = true;
        } else {
            // Check if current user is a team manager of the requester
            $teams = $this->db->where("FIND_IN_SET('{$request->staffid}', team_members) >", 0)
                ->get(db_prefix() . 'teams')
                ->result();

            foreach ($teams as $team) {
                if (!empty($team->team_manager) && $team->team_manager == $current_staff_id) {
                    $can_approve = true;
                    break;
                }
            }
        }

        if (!$can_approve) {
            echo json_encode([
                'success' => false,
                'message' => _l('access_denied')
            ]);
            die;
        }

        // Get property for notification
        $property = $this->properties_model->get($request->property_id);

        // Mark request as denied (keep for staff to view rejection details)
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'property_portal_requests', [
            'status' => 'denied',
            'denial_note' => $denial_note,
            'denied_by' => $current_staff_id
        ]);

        // Notify the requester with link that opens rejection modal
        $portal_label = ($request->portal == 'property_finder') ? 'Property Finder' : 'Bayut';
        add_notification([
            'description' => 'not_portal_access_denied',
            'touserid' => $request->staffid,
            'link' => 'properties_staff?denied_request_id=' . $id,
            'additional_data' => serialize([
                $portal_label,
                ($property ? $property->project_name : 'Property #' . $request->property_id)
            ])
        ]);
        pusher_trigger_notification([$request->staffid]);

        log_activity('Portal Access Denied [Property: ' . $request->property_id . ', Staff: ' . $request->staffid . ', Portal: ' . $request->portal . ', Denied by: ' . $current_staff_id . ', Note: ' . $denial_note . ']');

        echo json_encode([
            'success' => true,
            'message' => _l('portal_access_denied')
        ]);
    }

    /**
     * Get denied request details for rejection modal
     * Returns JSON with property info, portal, denial note, etc.
     *
     * @param int $id Request ID
     */
    public function get_denied_request($id)
    {
        if (!is_staff_member()) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            die;
        }

        $request = $this->db->where('id', $id)
            ->where('status', 'denied')
            ->get(db_prefix() . 'property_portal_requests')
            ->row();

        if (!$request) {
            echo json_encode(['success' => false, 'message' => _l('request_not_found')]);
            die;
        }

        // Only the requesting staff should see their own denied request
        if ($request->staffid != get_staff_user_id()) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            die;
        }

        $property = $this->properties_model->get($request->property_id);

        $portal_label = ($request->portal == 'property_finder') ? 'Property Finder' : 'Bayut';
        $denied_by_name = !empty($request->denied_by) ? get_staff_full_name($request->denied_by) : '-';

        echo json_encode([
            'success' => true,
            'request_id' => $request->id,
            'property_id' => $request->property_id,
            'property_name' => $property ? $property->project_name : 'Property #' . $request->property_id,
            'thumbnail' => $property ? $property->thumbnail : '',
            'portal' => $request->portal,
            'portal_label' => $portal_label,
            'denial_note' => $request->denial_note,
            'denied_by' => $denied_by_name,
            'dateadded' => _dt($request->dateadded),
        ]);
    }

    /**
     * Delete a denied portal request (cleanup after staff has viewed it)
     *
     * @param int $id Request ID
     */
    public function dismiss_denied_request($id)
    {
        if (!is_staff_member()) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            die;
        }

        $request = $this->db->where('id', $id)
            ->where('status', 'denied')
            ->where('staffid', get_staff_user_id())
            ->get(db_prefix() . 'property_portal_requests')
            ->row();

        if (!$request) {
            echo json_encode(['success' => false, 'message' => _l('request_not_found')]);
            die;
        }

        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'property_portal_requests');

        echo json_encode(['success' => true]);
    }
}

