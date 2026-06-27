<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Db_leads extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('db_leads_model');
    }

    /* List all db_leads */
    public function index($id = '')
    {
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('DB Leads');
        } else if (is_staff_member() && !is_admin()) {
            redirect(admin_url() . 'db_leads_contacts');
        }


        $data['switch_kanban'] = true;

        if ($this->session->userdata('db_leads_kanban_view') == 'true') {
            $data['switch_kanban'] = false;
            $data['bodyclass'] = 'kan-ban-body';
        }

        // Get staff list - filter by team if user is team manager
        $staff_id = get_staff_user_id();
        $this->db->select('team_members');
        $this->db->from(db_prefix() . 'teams');
        $this->db->where('team_manager', $staff_id);
        $managed_teams = $this->db->get()->result_array();

        if (!empty($managed_teams)) {
            // User is a team manager - get team member IDs
            $team_staff_ids = [$staff_id];
            foreach ($managed_teams as $team) {
                if (!empty($team['team_members'])) {
                    $member_ids = explode(',', $team['team_members']);
                    foreach ($member_ids as $member_id) {
                        $member_id = (int) trim($member_id);
                        if ($member_id && !in_array($member_id, $team_staff_ids)) {
                            $team_staff_ids[] = $member_id;
                        }
                    }
                }
            }
            // Filter staff to only team members
            $all_staff = $this->staff_model->get('', ['active' => 1]);
            $data['staff'] = array_filter($all_staff, function ($staff_member) use ($team_staff_ids) {
                return in_array($staff_member['staffid'], $team_staff_ids);
            });
            $data['staff'] = array_values($data['staff']); // Re-index array
        } else {
            // Not a team manager - show all active staff
            $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        }
        $data['summary'] = $this->get_db_leads_summary();
        $data['statuses'] = $this->db_leads_model->get_status();
        $data['sources'] = $this->db_leads_model->get_source();
        $data['title'] = _l('db_leads');
        $data['leadid'] = $id;
        $data['isKanBan'] = $this->session->has_userdata('db_leads_kanban_view') &&
            $this->session->userdata('db_leads_kanban_view') == 'true';

        // Get campaigns for filter
        $this->db->reset_query();
        $this->db->cache_off();
        $data['campaigns'] = $this->db->get(db_prefix() . 'campaigns')->result_array();

        // Load leads model for canned messages
        $this->load->model('leads_model');
        $data['canned_messages'] = $this->leads_model->get_canned_messages();

        $this->load->view('admin/db_leads/manage_db_leads', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('db_leads');

    }

    public function kanban()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        $data['statuses'] = $this->db_leads_model->get_status();
        $data['summary'] = $this->get_db_leads_summary();

        echo $this->load->view('admin/db_leads/kan-ban', $data, true);
    }

    /* Add or update db_lead */
    public function db_lead($id = '')
    {
        if (!is_staff_member() || ($id != '' && !$this->db_leads_model->staff_can_access_lead($id))) {
            ajax_access_denied();
        }

        if ($this->input->post()) {
            // Get post data
            $data = $this->input->post();

            // Process custom fields if provided
            if (isset($data['custom_field_key']) && isset($data['custom_field_value'])) {
                $custom_fields = [];
                $keys = $data['custom_field_key'];
                $values = $data['custom_field_value'];

                for ($i = 0; $i < count($keys); $i++) {
                    if (!empty($keys[$i])) {
                        $custom_fields[] = [
                            'key' => $keys[$i],
                            'value' => isset($values[$i]) ? $values[$i] : ''
                        ];
                    }
                }

                $data['custom_fields'] = !empty($custom_fields) ? json_encode($custom_fields) : '';
                unset($data['custom_field_key']);
                unset($data['custom_field_value']);
            }

            // Validate developer-project relationship
            if (!empty($data['project_id']) && !empty($data['developer_id'])) {
                $project = $this->db_leads_model->get_project($data['project_id']);
                if ($project && $project->developer_id != $data['developer_id']) {
                    // Project doesn't belong to selected developer, clear it
                    $data['project_id'] = null;
                }
            }



            if ($id == '') {
                // Auto-assign to admin (ID = 1) and no campaign
                // $data['assigned'] = 1;
                $data['campaign_id'] = 0;

                // Check for duplicates based on settings
                $validationFields = json_decode(get_option('db_lead_unique_validation'));
                if ($validationFields && is_array($validationFields)) {
                    foreach ($validationFields as $field) {
                        if (!empty($data[$field])) {
                            $existing = null;
                            $fieldLabel = '';

                            switch ($field) {
                                case 'mobile_number':
                                    $existing = $this->db_leads_model->get_lead_by_mobile($data['mobile_number']);
                                    $fieldLabel = _l('lead_add_edit_phonenumber');
                                    break;
                                case 'email':
                                    $existing = $this->db_leads_model->get_lead_by_email($data['email']);
                                    $fieldLabel = _l('lead_add_edit_email');
                                    break;
                                case 'full_name':
                                    $existing = $this->db_leads_model->get_lead_by_name($data['full_name']);
                                    $fieldLabel = _l('lead_add_edit_name');
                                    break;
                            }

                            if ($existing) {
                                echo json_encode([
                                    'success' => false,
                                    'message' => _l('db_lead_duplicate_field', $fieldLabel),
                                ]);
                                die;
                            }
                        }
                    }
                }

                $id = $this->db_leads_model->add($data);
                $message = $id ? _l('added_successfully', _l('db_lead')) : '';

                echo json_encode([
                    'success' => $id ? true : false,
                    'id' => $id,
                    'message' => $message,
                    'leadView' => $id ? $this->_get_db_lead_data($id) : [],
                ]);
            } else {
                $success = $this->db_leads_model->update($data, $id);
                $message = $success ? _l('updated_successfully', _l('db_lead')) : '';

                echo json_encode([
                    'success' => $success,
                    'message' => $message,
                    'id' => $id,
                    'leadView' => $this->_get_db_lead_data($id),
                ]);
            }
            die;
        }

        echo json_encode([
            'leadView' => $this->_get_db_lead_data($id),
        ]);
    }

    private function _get_db_lead_data($id = '')
    {
        $data['openEdit'] = $this->input->get('edit') ? true : false;
        $data['members'] = $this->staff_model->get('', ['is_not_staff' => 0, 'active' => 1]);
        $data['status_id'] = $this->input->get('status_id') ? $this->input->get('status_id') : get_option('db_leads_default_status');

        // Get campaigns
        $this->db->reset_query();
        $this->db->cache_off();
        $data['campaigns'] = $this->db->get(db_prefix() . 'campaigns')->result_array();

        if (is_numeric($id)) {
            $leadWhere = (has_permission('db_leads', '', 'view') ? [] : '(assigned = ' . get_staff_user_id() . ' OR addedfrom=' . get_staff_user_id() . ' OR is_public=1)');

            $lead = $this->db_leads_model->get($id, $leadWhere);

            if (!$lead) {
                header('HTTP/1.0 404 Not Found');
                echo _l('db_lead_not_found');
                die;
            }

            $data['lead'] = $lead;
            $data['activity_log'] = $this->db_leads_model->get_lead_activity_log($id);
            $data['notes'] = $this->misc_model->get_notes($id, 'db_lead');
        }

        $data['statuses'] = $this->db_leads_model->get_status();
        $data['sources'] = $this->db_leads_model->get_source();
        $data['developers'] = $this->db_leads_model->get_developers();
        $data['projects'] = $this->db_leads_model->get_projects();
        $data['unit_types'] = $this->db_leads_model->get_unit_types();
        $data['controller_name'] = 'db_leads'; // Specify which controller to use

        $data['can_change_assigned'] = is_admin();
        // if (!$data['can_change_assigned']) {
        //     $data['can_change_assigned'] = $lead->assigned == get_staff_user_id();
        // }
        // if (!$data['can_change_assigned']) {
        //     $current_staff_id = get_staff_user_id();

        //     $is_team_manager = false;
        //     $team_members = [];

        //     $lead = $this->db->select('assigned, addedfrom')->where('id', $id)->get(db_prefix() . 'db_leads')->row();

        //     // If not the owner and not admin, check if team manager
        //     if ($lead && $lead->assigned != $current_staff_id && !is_admin()) {
        //         // Check if current staff is team manager of the assigned staff
        //         if ($lead->assigned) {
        //             $this->db->select('team_manager, team_members');
        //             $this->db->from(db_prefix() . 'teams');
        //             $this->db->where("FIND_IN_SET('{$lead->assigned}', team_members) >", 0);
        //             $owner_teams = $this->db->get()->result();

        //             foreach ($owner_teams as $team) {
        //                 if ($team->team_manager == $current_staff_id) {
        //                     $is_team_manager = true;
        //                     // Get all team members from this team
        //                     if (!empty($team->team_members)) {
        //                         $members = explode(',', $team->team_members);
        //                         $team_members = array_merge($team_members, $members);
        //                     }
        //                 }
        //             }
        //             $team_members = array_unique($team_members);
        //         }
        //     }
        //     $data['can_change_assigned'] = $is_team_manager;

        // }

        return [
            'data' => $this->load->view('admin/db_leads/db_lead', $data, true),
        ];
    }

    public function switch_kanban($set = 0)
    {
        if ($set == 1) {
            $this->session->set_userdata(['db_leads_kanban_view' => 'true']);
        } else {
            $this->session->unset_userdata('db_leads_kanban_view');
        }
        redirect(admin_url('db_leads'));
    }

    /* Delete db_lead from database */
    public function delete($id)
    {
        if (!has_permission('db_leads', '', 'delete')) {
            ajax_access_denied();
        }

        $response = $this->db_leads_model->delete($id);
        if ($response) {
            set_alert('success', _l('deleted', _l('db_lead')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('db_lead_lowercase')));
        }
        redirect(admin_url('db_leads'));
    }

    public function update_status_order()
    {
        $this->db_leads_model->update_status_order($this->input->post());
    }

    public function change_status_color()
    {
        $this->db_leads_model->change_status_color($this->input->post());
    }

    public function bulk_action()
    {
        hooks()->do_action('before_do_bulk_action_for_db_leads');
        $total_deleted = 0;
        $total_updated = 0;

        if ($this->input->post()) {
            $ids = $this->input->post('ids');
            $status = $this->input->post('status');
            $source = $this->input->post('source');
            $campaign_id = $this->input->post('campaign_id');
            // $assigned = $this->input->post('assigned');
            // $assignees_array = explode(",", $this->input->post('assigned'));
            $assigned = $this->input->post('assigned'); // now an array
            $assignees_array = is_array($assigned) ? $assigned : [$assigned];
            $assignees_count = count($assignees_array) - 1;
            $index_count = 0;
            $visibility = $this->input->post('visibility');
            $mass_delete = $this->input->post('mass_delete');
            $has_permission_delete = has_permission('db_leads', '', 'delete');



            if (is_array($ids)) {
                foreach ($ids as $id) {
                    if ($this->input->post('mass_delete')) {
                        if ($has_permission_delete) {
                            if ($this->db_leads_model->delete($id)) {
                                $total_deleted++;
                            }
                        }
                    } else {
                        $update_data = [];

                        if ($status) {
                            $update_data['status'] = $status;
                        }

                        if ($source) {
                            $update_data['source'] = $source;
                        }

                        if ($campaign_id) {
                            $update_data['campaign_id'] = $campaign_id;
                            $update_data['assigned'] = 0;
                        }
                        if ($assigned) {
                            // Cycle through selected staff for each lead
                            $update_data['assigned'] = $assignees_array[$index_count];
                            $index_count = ($index_count == $assignees_count) ? 0 : $index_count + 1;
                            $update_data['campaign_id'] = 0;
                        }
                        // elseif ($assigned) {
                        //     $update_data['assigned'] = $assigned;
                        //     $update_data['campaign_id'] = 0;
                        // }

                        // if ($assigned) {
                        //         // new custom logic for assign the leads to the sales agents by Darshan Chavda. Note: do not changes this code
                        //         $update['assigned'] = $assignees_array[$index_count];
                        //         if ($index_count == $assignees_count)
                        //             $index_count = 0;
                        //         else
                        //             $index_count++;
                        //     }

                        if ($visibility) {
                            $update_data['is_public'] = ($visibility == 'public' ? 1 : 0);
                        }

                        if (!empty($update_data)) {
                            // Add required fields for the model's update method
                            $update_data['last_status_change'] = date('Y-m-d H:i:s');

                            // Direct database update to avoid model's field processing
                            $this->db->where('id', $id);
                            $this->db->update(db_prefix() . 'db_leads', $update_data);

                            if ($this->db->affected_rows() > 0) {
                                $total_updated++;
                            }
                        }
                    }
                }
            }
        }

        if ($mass_delete) {
            echo json_encode([
                'success' => true,
                'message' => $total_deleted . ' ' . _l('db_leads') . ' deleted successfully'
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'message' => $total_updated . ' ' . _l('db_leads') . ' updated successfully'
            ]);
        }
    }

    private function get_db_leads_summary()
    {
        $statuses = $this->db_leads_model->get_status();
        $summary = [];

        $has_permission_view = has_permission('db_leads', '', 'view');

        foreach ($statuses as $status) {
            $this->db->where('status', $status['id']);

            if (!$has_permission_view) {
                $this->db->where('assigned', get_staff_user_id());
            }

            $total = $this->db->count_all_results(db_prefix() . 'db_leads');

            $summary[] = [
                'total' => $total,
                'name' => $status['name'],
                'color' => $status['color'],
                'id' => $status['id'],
            ];
        }

        return $summary;
    }

    /* AJAX validation for mobile number */
    public function validate_mobile()
    {
        if ($this->input->is_ajax_request()) {
            $validationFields = json_decode(get_option('db_lead_unique_validation'), true);
            $shouldValidateMobile = is_array($validationFields) && in_array('mobile_number', $validationFields, true);

            if (!$shouldValidateMobile) {
                echo json_encode(true);
                return;
            }

            $mobile = $this->input->post('mobile_number');
            $id = $this->input->post('db_lead_id');

            $this->db->where('mobile_number', $mobile);
            if ($id) {
                $this->db->where('id !=', $id);
            }
            $total = $this->db->count_all_results(db_prefix() . 'db_leads');

            echo json_encode($total == 0);
        }
    }

    /* AJAX validation for email */
    public function validate_email()
    {
        if ($this->input->is_ajax_request()) {
            $validationFields = json_decode(get_option('db_lead_unique_validation'), true);
            $shouldValidateEmail = is_array($validationFields) && in_array('email', $validationFields, true);

            if (!$shouldValidateEmail) {
                echo json_encode(true);
                return;
            }

            $email = $this->input->post('email');
            $id = $this->input->post('db_lead_id');

            if (empty($email)) {
                echo json_encode(true);
                return;
            }

            $this->db->where('email', $email);
            if ($id) {
                $this->db->where('id !=', $id);
            }
            $total = $this->db->count_all_results(db_prefix() . 'db_leads');

            echo json_encode($total == 0);
        }
    }

    /* Import DB Leads */
    public function import()
    {
        if (!is_admin() && get_option('allow_non_admin_members_to_import_leads') != '1') {
            access_denied('DB Leads Import');
        }

        $dbFields = $this->db->list_fields(db_prefix() . 'db_leads');

        $this->load->library('import/import_db_leads', [], 'import');
        $this->import->setDatabaseFields($dbFields)
            ->setCustomFields(get_custom_fields('db_leads'));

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

            $data['total_rows_post'] = $this->import->totalRows();

            if (!$this->import->isSimulation()) {
                set_alert('success', _l('import_total_imported', $this->import->totalImported()));
                redirect(admin_url('db_leads/import'));
            }
        }

        $data['statuses'] = $this->db_leads_model->get_status();

        $data['title'] = _l('import');
        $this->load->view('admin/db_leads/import', $data);
    }

    // Sources
    /* Manage db leads sources */
    public function sources()
    {
        if (!is_admin()) {
            access_denied('DB Leads Sources');
        }
        $data['sources'] = $this->db_leads_model->get_source();
        $data['title'] = 'DB Leads sources';
        $this->load->view('admin/db_leads/manage_sources', $data);
    }

    /* Add or update db leads sources */
    public function source()
    {
        if (!is_admin() && get_option('staff_members_create_inline_db_lead_source') == '0') {
            access_denied('DB Leads Sources');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->db_leads_model->add_source($data);
                $message = $id ? _l('added_successfully', _l('db_lead_source')) : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->db_leads_model->update_source($data, $id);
                $message = $success ? _l('updated_successfully', _l('db_lead_source')) : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    /* Delete db leads source */
    public function delete_source($id)
    {
        if (!is_admin()) {
            access_denied('Delete DB Lead Source');
        }
        if (!$id) {
            redirect(admin_url('db_leads/sources'));
        }
        $response = $this->db_leads_model->delete_source($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', _l('db_lead_source_lowercase')));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', _l('db_lead_source')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('db_lead_source_lowercase')));
        }
        redirect(admin_url('db_leads/sources'));
    }

    // Statuses
    /* View db leads statuses */
    public function statuses()
    {
        if (!is_admin()) {
            access_denied('DB Leads Statuses');
        }
        $data['statuses'] = $this->db_leads_model->get_status();
        $data['title'] = 'DB Leads statuses';
        $this->load->view('admin/db_leads/manage_statuses', $data);
    }

    /* Add or update db leads status */
    public function status()
    {
        if (!is_admin() && get_option('staff_members_create_inline_db_lead_status') == '0') {
            access_denied('DB Leads Statuses');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->db_leads_model->add_status($data);
                $message = $id ? _l('added_successfully', _l('db_lead_status')) : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->db_leads_model->update_status($data, $id);
                $message = $success ? _l('updated_successfully', _l('db_lead_status')) : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    /* Delete db leads status from database */
    public function delete_status($id)
    {
        if (!is_admin()) {
            access_denied('Delete DB Lead Status');
        }
        if (!$id) {
            redirect(admin_url('db_leads/statuses'));
        }
        $response = $this->db_leads_model->delete_status($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', _l('db_lead_status_lowercase')));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', _l('db_lead_status')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('db_lead_status_lowercase')));
        }
        redirect(admin_url('db_leads/statuses'));
    }

    /* Update DB lead status via AJAX */
    public function update_db_lead_status()
    {
        if (!$this->input->is_ajax_request()) {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }


        if ($this->input->post()) {
            $lead_id = $this->input->post('leadid');
            $status_id = $this->input->post('status');

            if (!$lead_id || !$status_id) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
                return;
            }

            // Get the status details to check if it's "Qualified"
            $status = $this->db_leads_model->get_status($status_id);

            $db_lead = $this->db_leads_model->get($lead_id);


            // Update the DB lead status
            $success = $this->db_leads_model->update(['status' => $status_id], $lead_id);

            if ($success && $status && strtolower($status->name) === 'interested to buy') {
                // Convert DB lead to regular lead

                $conversion_result = $this->db_leads_model->convert_to_lead($lead_id);

                header('Content-Type: application/json');
                if ($conversion_result['success']) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'DB Lead status updated and converted to lead successfully',
                        'converted' => true,
                        'new_lead_id' => $conversion_result['lead_id']
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => $conversion_result['message']
                    ]);
                }
            } else {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => $success,
                    'message' => $success ? 'DB Lead status updated successfully' : 'Failed to update status'
                ]);
            }
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No data received']);
        }
    }

    // Developers Management
    /* View db leads developers */
    public function developers()
    {
        if (!is_admin() && !has_permission('developers', '', 'view')) {
            access_denied('developers');
        }
        $data['developers'] = $this->db_leads_model->get_developers();
        $data['title'] = 'DB Leads Developers';
        $this->load->view('admin/db_leads/manage_developers', $data);
    }

    /* Add or update developer */
    public function developer()
    {
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                if (!is_admin() && !has_permission('developers', '', 'create')) {
                    ajax_access_denied();
                }
                $id = $this->db_leads_model->add_developer($data);
                $message = $id ? _l('added_successfully', 'Developer') : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                if (!is_admin() && !has_permission('developers', '', 'edit')) {
                    ajax_access_denied();
                }
                $id = $data['id'];
                unset($data['id']);
                $success = $this->db_leads_model->update_developer($data, $id);
                $message = $success ? _l('updated_successfully', 'Developer') : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    /* Delete developer */
    public function delete_developer($id)
    {
        if (!is_admin() && !has_permission('developers', '', 'delete')) {
            access_denied('developers');
        }
        if (!$id) {
            redirect(admin_url('db_leads/developers'));
        }
        $response = $this->db_leads_model->delete_developer($id);
        if ($response == true) {
            set_alert('success', _l('deleted', 'Developer'));
        } else {
            set_alert('warning', _l('problem_deleting', 'developer'));
        }
        redirect(admin_url('db_leads/developers'));
    }

    // Projects Management
    /* View db leads projects */
    public function projects()
    {
        if (!is_admin()) {
            access_denied('DB Leads Projects');
        }
        $data['projects'] = $this->db_leads_model->get_projects();
        $data['developers'] = $this->db_leads_model->get_developers();
        $data['title'] = 'DB Leads Projects';
        $this->load->view('admin/db_leads/manage_projects', $data);
    }

    /* Add or update project */
    public function project()
    {
        if (!is_admin()) {
            access_denied('DB Leads Projects');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->db_leads_model->add_project($data);
                $message = $id ? _l('added_successfully', 'Project') : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->db_leads_model->update_project($data, $id);
                $message = $success ? _l('updated_successfully', 'Project') : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    /* Delete project */
    public function delete_project($id)
    {
        if (!is_admin()) {
            access_denied('Delete DB Lead Project');
        }
        if (!$id) {
            redirect(admin_url('db_leads/projects'));
        }
        $response = $this->db_leads_model->delete_project($id);
        if ($response == true) {
            set_alert('success', _l('deleted', 'Project'));
        } else {
            set_alert('warning', _l('problem_deleting', 'project'));
        }
        redirect(admin_url('db_leads/projects'));
    }

    // Unit Types
    /* Manage db leads unit types */
    public function unit_types()
    {
        if (!is_admin()) {
            access_denied('DB Leads Unit Types');
        }
        $data['unit_types'] = $this->db_leads_model->get_unit_types();
        $data['title'] = 'DB Leads Unit Types';
        $this->load->view('admin/db_leads/manage_unit_types', $data);
    }

    /* Add or update db leads unit type */
    public function unit_type()
    {
        if (!is_admin()) {
            access_denied('DB Leads Unit Types');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->db_leads_model->add_unit_type($data);
                $message = $id ? _l('added_successfully', _l('db_lead_unit_type')) : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->db_leads_model->update_unit_type($data, $id);
                $message = $success ? _l('updated_successfully', _l('db_lead_unit_type')) : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    /* Delete unit type */
    public function delete_unit_type($id)
    {
        if (!is_admin()) {
            access_denied('Delete DB Lead Unit Type');
        }
        if (!$id) {
            redirect(admin_url('db_leads/unit_types'));
        }
        $response = $this->db_leads_model->delete_unit_type($id);
        if ($response == true) {
            set_alert('success', _l('deleted', 'Unit Type'));
        } else {
            set_alert('warning', _l('problem_deleting', 'unit type'));
        }
        redirect(admin_url('db_leads/unit_types'));
    }

    /* Add note to db lead */
    public function add_note($rel_id)
    {
        if (!is_staff_member() || !$this->db_leads_model->staff_can_access_lead($rel_id)) {
            ajax_access_denied();
        }

        if ($this->input->post()) {
            $data = $this->input->post();

            if ($data['contacted_indicator'] == 'yes') {
                $contacted_date = to_sql_date($data['custom_contact_date'], true);
                $data['date_contacted'] = $contacted_date;
            }

            unset($data['contacted_indicator']);
            unset($data['custom_contact_date']);

            // Handle description field name
            $data['description'] = isset($data['db_lead_note_description']) ? $data['db_lead_note_description'] : $data['description'];

            if (isset($data['db_lead_note_description'])) {
                unset($data['db_lead_note_description']);
            }

            $note_id = $this->misc_model->add_note($data, 'db_lead', $rel_id);

            if ($note_id && isset($contacted_date)) {
                $this->db_leads_model->log_lead_activity($rel_id, 'not_db_lead_activity_contacted', false, serialize([
                    get_staff_full_name(get_staff_user_id()),
                    _dt($contacted_date),
                ]));
            }
        }
        echo json_encode(['success' => $note_id ? true : false, 'message' => $note_id ? _l('added_successfully', _l('note')) : '', 'leadView' => $this->_get_db_lead_data($rel_id), 'id' => $rel_id]);
    }

    /* Edit note */
    public function edit_note($id)
    {
        if ($this->input->post() && $this->input->is_ajax_request()) {
            $data = $this->input->post();
            $success = $this->misc_model->edit_note(['description' => $data['note']], $id);

            $message = '';
            if ($success) {
                $message = _l('updated_successfully', _l('note'));
            }

            echo json_encode([
                'success' => $success,
                'message' => $message,
                'description' => check_for_links(app_happy_text(nl2br($data['note'])))
            ]);
        }
    }

    /* Delete note */
    public function delete_note($id, $lead_id)
    {
        if (!is_staff_member() || !$this->db_leads_model->staff_can_access_lead($lead_id)) {
            ajax_access_denied();
        }
        echo json_encode([
            'success' => $this->misc_model->delete_note($id),
            'message' => _l('deleted', _l('note')),
            'leadView' => $this->_get_db_lead_data($lead_id),
            'id' => $lead_id,
        ]);
    }

    /* Add manual activity entry to db lead */
    public function add_activity()
    {
        $lead_id = $this->input->post('leadid');
        if (!is_staff_member() || !$this->db_leads_model->staff_can_access_lead($lead_id)) {
            ajax_access_denied();
        }
        if ($this->input->post()) {
            $message = $this->input->post('activity');
            $aId = $this->db_leads_model->log_lead_activity($lead_id, $message);
            if ($aId) {
                $this->db->where('id', $aId);
                $this->db->update(db_prefix() . 'db_leads_activity_log', ['custom_activity' => 1]);
            }
            echo json_encode(['leadView' => $this->_get_db_lead_data($lead_id), 'id' => $lead_id]);
        }
    }
}

