<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Db_leads_contacts extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('db_leads_model');
    }

    /* List all db_leads assigned to employee */
    public function index($id = '')
    {
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('DB Leads');
        }

        // Only allow employees (non-admins) to access this
        if (is_admin()) {
            redirect(admin_url('db_leads'));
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
        $data['summary'] = $this->get_db_leads_summary();
        $data['statuses'] = $this->db_leads_model->get_status();
        $data['sources'] = $this->db_leads_model->get_source();
        $data['title'] = _l('db_leads');
        $data['leadid'] = $id;

        // Get campaigns for filter
        $this->db->reset_query();
        $this->db->cache_off();
        $data['campaigns'] = $this->db->get(db_prefix() . 'campaigns')->result_array();

        // Load leads model for canned messages
        $this->load->model('leads_model');
        $data['canned_messages'] = $this->leads_model->get_canned_messages();

        $this->load->view('admin/db_leads_contacts/manage_db_leads', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('db_leads_contacts');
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

            $data['assigned'] = $data['assigned'] ? $data['assigned'] : get_staff_user_id();


            if ($id == '') {
                // Auto-assign to currently logged-in user and no campaign
                $data['assigned'] = get_staff_user_id();
                $data['campaign_id'] = 0;

                $validationFields = json_decode(get_option('db_lead_unique_validation'), true);
                $shouldValidateMobile = is_array($validationFields) && in_array('mobile_number', $validationFields, true);
                $shouldValidateEmail = is_array($validationFields) && in_array('email', $validationFields, true);

                if ($shouldValidateMobile && !empty($data['mobile_number'])) {
                    $existing = $this->db_leads_model->get_lead_by_mobile($data['mobile_number']);
                    if ($existing) {
                        echo json_encode([
                            'success' => false,
                            'message' => _l('db_lead_mobile_already_exists'),
                        ]);
                        die;
                    }
                }

                if ($shouldValidateEmail && !empty($data['email'])) {
                    $existing = $this->db_leads_model->get_lead_by_email($data['email']);
                    if ($existing) {
                        echo json_encode([
                            'success' => false,
                            'message' => _l('db_lead_email_already_exists'),
                        ]);
                        die;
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
                // Only allow editing if staff can access this lead (owner, team manager, or has permission)
                if (!$this->db_leads_model->staff_can_access_lead($id)) {
                    echo json_encode([
                        'success' => false,
                        'message' => _l('access_denied'),
                    ]);
                    die;
                }

                // Check if current staff is a team manager (not the owner)
                $current_staff_id = get_staff_user_id();
                $is_team_manager = false;
                $team_members = [];



                ///assigned value will not be sent by anyone other than team member
                $this->db->where("team_manager = {$current_staff_id}");
                $teams = $this->db->get(db_prefix() . 'teams')->result();
                $is_team_manager = count($teams) > 0;
                foreach ($teams as $team) {
                    $team_members = array_merge($team_members, explode(',', $team->team_members));
                }
                $team_members = array_unique($team_members);



                // If team manager, only allow updating 'assigned' field
                if ($is_team_manager && ($current_staff_id != $data['assigned'])) {
                    // Validate that the new assigned value belongs to the team
                    if (isset($data['assigned']) && !empty($data['assigned'])) {
                        if (!in_array($data['assigned'], $team_members) && $data['assigned'] != $current_staff_id) {
                            echo json_encode([
                                'success' => false,
                                'message' => 'You can only assign leads to members of your team.',
                            ]);
                            die;
                        }

                        // Only keep the 'assigned' field
                        $restricted_data = ['assigned' => $data['assigned']];
                        $success = $this->db_leads_model->update($restricted_data, $id);
                        $message = 'Only assigned agent field was modified because you are a team manager.';

                        echo json_encode([
                            'success' => $success,
                            'message' => $message,
                            'id' => $id,
                            'leadView' => $this->_get_db_lead_data($id),
                        ]);
                    } else {
                        echo json_encode([
                            'success' => false,
                            'message' => 'As a team manager, you can only update the assigned agent field.',
                        ]);
                    }
                } else {
                    // Full update allowed
                    $success = $this->db_leads_model->update($data, $id);
                    $message = $success ? _l('updated_successfully', _l('db_lead')) : '';

                    echo json_encode([
                        'success' => $success,
                        'message' => $message,
                        'id' => $id,
                        'leadView' => $this->_get_db_lead_data($id),
                    ]);
                }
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
            // Check if staff can access this lead (owner, team manager, or has permission)
            if (!$this->db_leads_model->staff_can_access_lead($id)) {
                header('HTTP/1.0 404 Not Found');
                echo _l('db_lead_not_found');
                die;
            }

            $lead = $this->db_leads_model->get($id);

            $data['lead'] = $lead;
            $data['activity_log'] = $this->db_leads_model->get_lead_activity_log($id);
            $data['notes'] = $this->misc_model->get_notes($id, 'db_lead');
        }

        $data['statuses'] = $this->db_leads_model->get_status();
        $data['sources'] = $this->db_leads_model->get_source();
        $data['developers'] = $this->db_leads_model->get_developers();
        $data['projects'] = $this->db_leads_model->get_projects();
        $data['unit_types'] = $this->db_leads_model->get_unit_types();
        $data['controller_name'] = 'db_leads_contacts'; // Specify which controller to use

        $data['can_change_assigned'] = is_admin();

        // If not admin or owner, check if team manager
        if (!$data['can_change_assigned']) {
            $current_staff_id = get_staff_user_id();

            $is_team_manager = false;
            $this->db->where("team_manager = {$current_staff_id}");
            $is_team_manager = $this->db->get(db_prefix() . 'teams')->num_rows() > 0;

            $data['can_change_assigned'] = $is_team_manager;

        }



        return [
            'data' => $this->load->view('admin/db_leads/db_lead', $data, true),
        ];
    }

    /* Delete db_lead from database */
    public function delete($id)
    {
        if (!has_permission('db_leads', '', 'delete')) {
            ajax_access_denied();
        }
        if (!is_staff_member()) {
            set_alert('warning', _l('access_denied'));
            redirect(admin_url('db_leads_contacts'));
        }

        // Check if staff can access this lead


        $staff_id = get_staff_user_id();



        // Check if the lead is assigned to the staff or is public or added by the staff
        $this->db->reset_query();
        $this->db->where('id', $id);
        $this->db->group_start();
        $this->db->where('assigned', $staff_id);
        $this->db->or_where('is_public', 1);
        $this->db->or_where('addedfrom', $staff_id);
        $this->db->group_end();

        if ($this->db->count_all_results(db_prefix() . 'db_leads') == 0) {
            set_alert('warning', _l('access_denied'));
            redirect(admin_url('db_leads_contacts'));
        }




        $response = $this->db_leads_model->delete($id);
        if ($response) {
            set_alert('success', _l('deleted', _l('db_lead')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('db_lead_lowercase')));
        }
        redirect(admin_url('db_leads_contacts'));
    }

    /* Update db_lead status */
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

            // Verify staff can access this lead (owner, team manager, or has permission)
            if (!$this->db_leads_model->staff_can_access_lead($lead_id)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Access denied']);
                return;
            }

            // Get the status details to check if it's "Qualified"
            $status = $this->db_leads_model->get_status($status_id);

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

    // public function bulk_action()
    // {
    //     hooks()->do_action('before_do_bulk_action_for_db_leads');
    //     $total_deleted = 0;
    //     $total_updated = 0;

    //     if ($this->input->post()) {
    //         $ids = $this->input->post('ids');
    //         $status = $this->input->post('status');
    //         $source = $this->input->post('source');
    //         $visibility = $this->input->post('visibility');
    //         $mass_delete = $this->input->post('mass_delete');


    //         if (is_array($ids)) {
    //             foreach ($ids as $id) {
    //                 // Check if staff can access this lead (owner, team manager, or has permission)
    //                 if (!$this->db_leads_model->staff_can_access_lead($id)) {
    //                     continue;
    //                 }

    //                 if ($this->input->post('mass_delete')) {
    //                     if ($this->db_leads_model->delete($id)) {
    //                         $total_deleted++;
    //                     }
    //                 } else {
    //                     $update_data = [];

    //                     if ($status) {
    //                         $update_data['status'] = $status;
    //                     }

    //                     if ($source) {
    //                         $update_data['source'] = $source;
    //                     }

    //                     if ($visibility) {
    //                         $update_data['is_public'] = ($visibility == 'public' ? 1 : 0);
    //                     }

    //                     if (!empty($update_data)) {
    //                         $update_data['last_status_change'] = date('Y-m-d H:i:s');

    //                         $this->db->where('id', $id);
    //                         $this->db->update(db_prefix() . 'db_leads', $update_data);

    //                         if ($this->db->affected_rows() > 0) {
    //                             $total_updated++;
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //     }

    //     if ($mass_delete) {
    //         echo json_encode([
    //             'success' => true,
    //             'message' => $total_deleted . ' ' . _l('db_leads') . ' deleted successfully'
    //         ]);
    //     } else {
    //         echo json_encode([
    //             'success' => true,
    //             'message' => $total_updated . ' ' . _l('db_leads') . ' updated successfully'
    //         ]);
    //     }
    // }

    public function bulk_action()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        $current_staff_id = get_staff_user_id();
        $staff_team_id = 0;
        $this->db->reset_query();
        $this->db->where('staffid', $current_staff_id);
        $staff_row = $this->db->get(db_prefix() . 'staff')->row();
        if ($staff_row) {
            $staff_team_id = $staff_row->team_id;
        }

        if ($staff_team_id == 0) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        $total_updated = 0;

        if ($this->input->post()) {
            $ids = $this->input->post('ids');
            $assigned = $this->input->post('assigned'); // array of selected staff IDs

            if (!is_array($assigned) || empty($assigned)) {
                echo json_encode(['success' => false, 'message' => 'No agent selected']);
                return;
            }

            $assignees_array = $assigned;
            $assignees_count = count($assignees_array) - 1;
            $index_count = 0;

            if (is_array($ids)) {
                shuffle($ids);
                foreach ($ids as $id) {
                    $update_data = [
                        'assigned' => $assignees_array[$index_count],
                        'campaign_id' => 0,
                        'last_status_change' => date('Y-m-d H:i:s'),
                    ];
                    $index_count = ($index_count == $assignees_count) ? 0 : $index_count + 1;

                    $this->db->where('id', $id);
                    $this->db->update(db_prefix() . 'db_leads', $update_data);

                    if ($this->db->affected_rows() > 0) {
                        $total_updated++;
                    }
                }
            }
        }

        echo json_encode([
            'success' => true,
            'message' => $total_updated . ' ' . _l('db_leads') . ' updated successfully',
        ]);
    }

    private function get_db_leads_summary()
    {
        $statuses = $this->db_leads_model->get_status();
        $summary = [];
        $has_permission_view = has_permission('db_leads', '', 'view');

        $current_staff_id = get_staff_user_id();
        $this->db->where("team_manager = {$current_staff_id}");
        $managed_teams = $this->db->get(db_prefix() . 'teams')->result();
        $is_team_manager = count($managed_teams) > 0;
        $team_member_ids = [$current_staff_id];
        if ($is_team_manager) {
            foreach ($managed_teams as $team) {
                $members = array_filter(array_map('intval', explode(',', $team->team_members)));
                $team_member_ids = array_merge($team_member_ids, $members);
            }
            $team_member_ids = array_unique(array_filter($team_member_ids));
        }

        foreach ($statuses as $status) {
            $this->db->where('status', $status['id']);
            if (!$has_permission_view) {
                $this->db->where_in('assigned', $team_member_ids);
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
