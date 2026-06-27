<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Deals extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('deals_model');
        $this->load->model('staff_model');
    }

    /**
     * List all deals (main page)
     */
    public function index()
    {
        if (!is_staff_member()) {
            access_denied('Deals');
        }

        // Check if current user is admin or team manager
        $current_staff_id = get_staff_user_id();
        $is_admin = is_admin();

        // Check team manager status
        $this->db->where('team_manager', $current_staff_id);
        $teams = $this->db->get(db_prefix() . 'teams')->result();
        $is_team_manager = count($teams) > 0;

        // Get staff list based on permissions
        if ($is_admin) {
            // Admin sees all active staff
            $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        } elseif ($is_team_manager) {
            // Team manager sees only team members
            $team_members = [];
            foreach ($teams as $team) {
                if (!empty($team->team_members)) {
                    $team_members = array_merge($team_members, explode(',', $team->team_members));
                }
            }
            $team_members = array_unique($team_members);
            $team_members[] = $current_staff_id; // Include self

            // Filter staff by team members
            $valid_ids = array_filter($team_members, function ($id) {
                return is_numeric($id) && $id > 0;
            });

            if (!empty($valid_ids)) {
                $this->db->where_in('staffid', $valid_ids);
                $this->db->where('active', 1);
                $data['staff'] = $this->db->get(db_prefix() . 'staff')->result_array();
            } else {
                $data['staff'] = [];
            }
        } else {
            // Regular staff - no filter shown
            $data['staff'] = [];
        }

        $data['is_team_manager'] = $is_team_manager;
        $data['statuses'] = $this->deals_model->get_status();
        $data['title'] = _l('deals');

        $this->load->view('admin/deals/manage_deals', $data);
    }

    /**
     * AJAX table data for deals
     */
    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('deals');
    }

    /**
     * View/edit deal or add new deal
     */
    public function deal($id = '')
    {
        if (!is_staff_member()) {
            access_denied('deals');
        }

        if ($this->input->post()) {
            $post = $this->input->post();


            // All allowed deal fields
            $deal_fields = [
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
            foreach ($deal_fields as $field) {
                if (isset($post[$field])) {
                    $data[$field] = $post[$field];
                }
            }

            // Ensure empty numeric fields are saved as NULL, not empty string (which MySQL casts to 0.00)
            $numeric_fields = [
                'unit_price',
                'down_payment',
                'dld_fee',
                'total_commission',
                'company_commission',
                'outside_commission',
                'resolved_amount',
                'agent_commission',
                'deal_value',
                'admin_fee',
                'paid_amount',
                'unpaid_amount',
            ];
            foreach ($numeric_fields as $nf) {
                if (isset($data[$nf]) && $data[$nf] === '') {
                    $data[$nf] = null;
                }
            }

            // Build agent JSON from array inputs (agent_staffid[] + agent_commission[])
            $agent_staffids = $this->input->post('agent_staffid');
            $agent_commissions = $this->input->post('agent_commission');
            $agents = [];
            if (is_array($agent_staffids)) {
                foreach ($agent_staffids as $i => $sid) {
                    $sid = trim($sid);
                    $comm = isset($agent_commissions[$i]) ? trim($agent_commissions[$i]) : '';
                    if ($sid !== '' && is_numeric($sid)) {
                        $agents[] = [
                            'staffid' => (string) (int) $sid,
                            'commission' => is_numeric($comm) ? $comm : '',
                        ];
                    }
                }
            }
            // Only update agent field if agent data was actually posted
            if (is_array($agent_staffids)) {
                $data['agent'] = !empty($agents) ? json_encode($agents) : null;
            }
            // Remove array keys from $data so they don't go to DB as columns
            unset($data['agent_staffid'], $data['agent_commission']);

           

            if ($id == '') {
                $id = $this->deals_model->add($data);
                if ($id) {
                    // Handle file attachments
                    $upload_result = handle_deal_attachments($id);
                    if ($upload_result) {
                        $this->deals_model->update($upload_result, $id);
                    }
                    set_alert('success', _l('added_successfully', 'Deal'));

                    echo json_encode([
                        'success' => true,
                        'dealid' => $id,
                        'message' => _l('added_successfully', 'Deal'),
                        'url' => admin_url('deals')
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => _l('something_went_wrong')
                    ]);
                }
            } else {
                // Handle file attachments first

                $deal = $this->deals_model->get($id);
                if (!is_admin() && (string) $deal->addedfrom !== (string) get_staff_user_id()) {
                    echo json_encode([
                        'success' => false,
                        'dealid' => $id,
                        'message' => "You don't have permission to edit this deal",
                        'url' => admin_url('deals/view_deal/' . $id)
                    ]);
                    die;
                }
                $upload_result = handle_deal_attachments($id);
                if ($upload_result) {
                    $data = array_merge($data, $upload_result);
                }
                $success = $this->deals_model->update($data, $id);

                if ($success || $upload_result) {
                    set_alert('success', _l('updated_successfully', 'Deal'));
                }

                echo json_encode([
                    'success' => true,
                    'dealid' => $id,
                    'message' => _l('updated_successfully', 'Deal'),
                  'url' => admin_url('deals/deal/' . $id)
                ]);

            }
            die;
        }

        if ($id == '') {
            $title = 'Add New Deal';

        } else {
            $deal = $this->deals_model->get($id);

            if (!$deal) {
                show_404();
            }

            // Access check: Admin, or the staff who added the deal, or Team Manager of the addedfrom staff
            if (!is_admin() && (string) $deal->addedfrom !== (string) get_staff_user_id()) {
                $has_permission = false;
                $current_staff_id = get_staff_user_id();

                $this->db->where('team_manager', $current_staff_id);
                $teams = $this->db->get(db_prefix() . 'teams')->result();

                foreach ($teams as $team) {
                    if (!empty($team->team_members)) {
                        $team_member_list = array_map('trim', explode(',', $team->team_members));
                        if (in_array((string) $deal->addedfrom, $team_member_list)) {
                            $has_permission = true;
                            break;
                        }
                    }
                }

                if (!$has_permission) {
                    access_denied('deals');
                    die;
                }
            }

            $data['isEdit'] = true;

            $data['deal'] = $deal;
            $title = !empty($deal->deal_name) ? $deal->deal_name : 'Deal #' . $deal->id;
        }

        $this->load->model('staff_model');
        $data['members'] = $this->staff_model->get('', ['active' => 1]);

        // Lookup data for dropdowns
        $data['statuses'] = $this->deals_model->get_status();
        $data['sources'] = $this->deals_model->get_source();
        $data['types'] = $this->deals_model->get_type();
        $data['classifications'] = $this->deals_model->get_classification();
        $data['activities'] = $this->deals_model->get_activity();

        // Developers and Projects (same source as db_leads)
        $this->load->model('db_leads_model');
        $data['developers'] = $this->db_leads_model->get_developers();
        $data['projects'] = $this->db_leads_model->get_projects();

        $data['title'] = $title;
        $data['bodyclass'] = 'deal-profile';
        $staff_team_id = (int) $this->db
            ->select('team_id')
            ->where('staffid', get_staff_user_id())
            ->get(db_prefix() . 'staff')
            ->row('team_id');

        $data['staff_team_id'] = $staff_team_id;

        $this->load->view('admin/deals/deal', $data);
    }

    /**
     * View deal (read-only)
     */
    public function view_deal($id = '')
    {
        if (!is_staff_member()) {
            access_denied('deals');
        }

        if ($id == '') {
            redirect(admin_url('deals'));
        }

        $deal = $this->deals_model->get($id);

        if (!$deal) {
            show_404();
        }

        // Access check: Admin, or the staff who added the deal, or Team Manager of the addedfrom staff
        if (!is_admin() && (string) $deal->addedfrom !== (string) get_staff_user_id()) {
            $has_permission = false;
            $current_staff_id = get_staff_user_id();

            $this->db->where('team_manager', $current_staff_id);
            $teams = $this->db->get(db_prefix() . 'teams')->result();

            foreach ($teams as $team) {
                if (!empty($team->team_members)) {
                    $team_member_list = array_map('trim', explode(',', $team->team_members));
                    if (in_array((string) $deal->addedfrom, $team_member_list)) {
                        $has_permission = true;
                        break;
                    }
                }
            }

            if (!$has_permission) {
                access_denied('deals');
            }
        }

        $data['deal'] = $deal;
        $title = !empty($deal->deal_name) ? $deal->deal_name : 'Deal #' . $deal->id;

        // Lookup data for display
        $data['statuses'] = $this->deals_model->get_status();
        $data['sources'] = $this->deals_model->get_source();
        $data['types'] = $this->deals_model->get_type();
        $data['classifications'] = $this->deals_model->get_classification();
        $data['activities'] = $this->deals_model->get_activity();

        $this->load->model('db_leads_model');
        $data['developers'] = $this->db_leads_model->get_developers();
        $data['projects'] = $this->db_leads_model->get_projects();

        $data['title'] = $title;
        $data['bodyclass'] = 'deal-profile';
         $staff_team_id = (int) $this->db
            ->select('team_id')
            ->where('staffid', get_staff_user_id())
            ->get(db_prefix() . 'staff')
            ->row('team_id');

        $data['staff_team_id'] = $staff_team_id;

        $this->load->view('admin/deals/deal_view', $data);
    }

    /**
     * Delete deal attachment (AJAX)
     */
    public function delete_attachment()
    {
        if (!is_staff_member() || !$this->input->is_ajax_request()) {
            access_denied('deals');
        }

        $deal_id = $this->input->post('deal_id');
        $file_url = $this->input->post('file_url');
        $field = $this->input->post('field') ?: 'attachments';

        // Validate field name
        $allowed_fields = ['attachments', 'personal_documents', 'finance_documents', 'property_documents'];
        if (!in_array($field, $allowed_fields)) {
            echo json_encode(['success' => false]);
            return;
        }

        $deal = $this->deals_model->get($deal_id);
        if (!$deal) {
            echo json_encode(['success' => false]);
            return;
        }

        $files = json_decode($deal->{$field}, true);
        if (!is_array($files)) {
            echo json_encode(['success' => false]);
            return;
        }

        $key = array_search($file_url, $files);
        if ($key !== false) {
            unset($files[$key]);
            $files = array_values($files);

            // Delete the physical file
            $file_path = str_replace(site_url(), FCPATH, $file_url);
            if (file_exists($file_path)) {
                @unlink($file_path);
            }

            $this->deals_model->update([
                $field => !empty($files) ? json_encode($files) : null,
            ], $deal_id);

            echo json_encode(['success' => true]);
            return;
        }

        echo json_encode(['success' => false]);
    }

    /**
     * Delete deal
     */
    public function delete($id)
    {
        if (!is_staff_member()) {
            access_denied('deals');
        }

        // Delete attachments physically before deleting the deal
        $deal = $this->deals_model->get($id);
        if ($deal) {
            $doc_fields = ['attachments', 'personal_documents', 'finance_documents', 'property_documents'];
            foreach ($doc_fields as $df) {
                if (!empty($deal->{$df})) {
                    $file_list = json_decode($deal->{$df}, true);
                    if (is_array($file_list)) {
                        foreach ($file_list as $file_url) {
                            $file_path = str_replace(site_url(), FCPATH, $file_url);
                            if (file_exists($file_path) && !is_dir($file_path)) {
                                @unlink($file_path);
                            }
                        }
                    }
                }
            }
        }

        $success = $this->deals_model->delete($id);
        if ($success) {
            set_alert('success', _l('deleted', 'Deal'));
        }
        redirect(admin_url('deals'));
    }

    /**
     * Bulk action for deals (mass delete, etc.)
     */
    public function bulk_action()
    {
        hooks()->do_action('before_do_bulk_action_for_deals');
        $total_deleted = 0;
        $total_updated = 0;

        if ($this->input->post()) {
            $ids = $this->input->post('ids');
            $mass_delete = $this->input->post('mass_delete');
            $addedfrom = $this->input->post('addedfrom');

            if (is_array($ids)) {
                foreach ($ids as $id) {
                    if ($mass_delete) {
                        if (is_staff_member()) {
                            $deal = $this->deals_model->get($id);
                            if ($deal) {
                                $doc_fields = ['attachments', 'personal_documents', 'finance_documents', 'property_documents'];
                                foreach ($doc_fields as $df) {
                                    if (!empty($deal->{$df})) {
                                        $file_list = json_decode($deal->{$df}, true);
                                        if (is_array($file_list)) {
                                            foreach ($file_list as $file_url) {
                                                $file_path = str_replace(site_url(), FCPATH, $file_url);
                                                if (file_exists($file_path) && !is_dir($file_path)) {
                                                    @unlink($file_path);
                                                }
                                            }
                                        }
                                    }
                                }
                            }

                            if ($this->deals_model->delete($id)) {
                                $total_deleted++;
                            }
                        }
                    } else {
                        if ($addedfrom && is_numeric($addedfrom)) {
                            $this->db->where('id', $id);
                            $this->db->update(db_prefix() . 'deals', [
                                'addedfrom' => (int) $addedfrom,
                            ]);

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
                'message' => $total_deleted . ' deal(s) deleted successfully',
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'message' => $total_updated . ' deal(s) updated successfully',
            ]);
        }
    }

    // ========================
    // Deal Statuses Management
    // ========================

    public function statuses()
    {
        if (!is_admin()) {
            access_denied('Deals Statuses');
        }
        $data['statuses'] = $this->deals_model->get_status();
        $data['title'] = 'Deal Statuses';
        $this->load->view('admin/deals/manage_statuses', $data);
    }

    public function status()
    {
        if (!is_admin()) {
            access_denied('Deals Statuses');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->deals_model->add_status($data);
                $message = $id ? _l('added_successfully', 'Deal Status') : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->deals_model->update_status($data, $id);
                $message = $success ? _l('updated_successfully', 'Deal Status') : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    public function delete_status($id)
    {
        if (!is_admin()) {
            access_denied('Delete Deal Status');
        }
        if (!$id) {
            redirect(admin_url('deals/statuses'));
        }
        $response = $this->deals_model->delete_status($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', 'Deal Status'));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', 'Deal Status'));
        } else {
            set_alert('warning', _l('problem_deleting', 'deal status'));
        }
        redirect(admin_url('deals/statuses'));
    }

    // ========================
    // Deal Sources Management
    // ========================

    public function sources()
    {
        if (!is_admin()) {
            access_denied('Deals Sources');
        }
        $data['sources'] = $this->deals_model->get_source();
        $data['title'] = 'Deal Sources';
        $this->load->view('admin/deals/manage_sources', $data);
    }

    public function source()
    {
        if (!is_admin()) {
            access_denied('Deals Sources');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->deals_model->add_source($data);
                $message = $id ? _l('added_successfully', 'Deal Source') : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->deals_model->update_source($data, $id);
                $message = $success ? _l('updated_successfully', 'Deal Source') : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    public function delete_source($id)
    {
        if (!is_admin()) {
            access_denied('Delete Deal Source');
        }
        if (!$id) {
            redirect(admin_url('deals/sources'));
        }
        $response = $this->deals_model->delete_source($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', 'Deal Source'));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', 'Deal Source'));
        } else {
            set_alert('warning', _l('problem_deleting', 'deal source'));
        }
        redirect(admin_url('deals/sources'));
    }

    // ========================
    // Deal Types Management
    // ========================

    public function types()
    {
        if (!is_admin()) {
            access_denied('Deals Types');
        }
        $data['types'] = $this->deals_model->get_type();
        $data['title'] = 'Deal Types';
        $this->load->view('admin/deals/manage_types', $data);
    }

    public function type()
    {
        if (!is_admin()) {
            access_denied('Deals Types');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->deals_model->add_type($data);
                $message = $id ? _l('added_successfully', 'Deal Type') : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->deals_model->update_type($data, $id);
                $message = $success ? _l('updated_successfully', 'Deal Type') : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    public function delete_type($id)
    {
        if (!is_admin()) {
            access_denied('Delete Deal Type');
        }
        if (!$id) {
            redirect(admin_url('deals/types'));
        }
        $response = $this->deals_model->delete_type($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', 'Deal Type'));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', 'Deal Type'));
        } else {
            set_alert('warning', _l('problem_deleting', 'deal type'));
        }
        redirect(admin_url('deals/types'));
    }

    // ========================
    // Deal Classifications Management
    // ========================

    public function classifications()
    {
        if (!is_admin()) {
            access_denied('Deals Classifications');
        }
        $data['classifications'] = $this->deals_model->get_classification();
        $data['title'] = 'Deal Classifications';
        $this->load->view('admin/deals/manage_classifications', $data);
    }

    public function classification()
    {
        if (!is_admin()) {
            access_denied('Deals Classifications');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->deals_model->add_classification($data);
                $message = $id ? _l('added_successfully', 'Deal Classification') : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->deals_model->update_classification($data, $id);
                $message = $success ? _l('updated_successfully', 'Deal Classification') : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    public function delete_classification($id)
    {
        if (!is_admin()) {
            access_denied('Delete Deal Classification');
        }
        if (!$id) {
            redirect(admin_url('deals/classifications'));
        }
        $response = $this->deals_model->delete_classification($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', 'Deal Classification'));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', 'Deal Classification'));
        } else {
            set_alert('warning', _l('problem_deleting', 'deal classification'));
        }
        redirect(admin_url('deals/classifications'));
    }

    // ========================
    // Deal Activities Management
    // ========================

    public function activities()
    {
        if (!is_admin()) {
            access_denied('Deals Activities');
        }
        $data['activities'] = $this->deals_model->get_activity();
        $data['title'] = 'Deal Activities';
        $this->load->view('admin/deals/manage_activities', $data);
    }

    public function activity()
    {
        if (!is_admin()) {
            access_denied('Deals Activities');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $id = $this->deals_model->add_activity($data);
                $message = $id ? _l('added_successfully', 'Deal Activity') : '';
                echo json_encode(['success' => $id ? true : false, 'message' => $message]);
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->deals_model->update_activity($data, $id);
                $message = $success ? _l('updated_successfully', 'Deal Activity') : '';
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    public function delete_activity($id)
    {
        if (!is_admin()) {
            access_denied('Delete Deal Activity');
        }
        if (!$id) {
            redirect(admin_url('deals/activities'));
        }
        $response = $this->deals_model->delete_activity($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', 'Deal Activity'));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', 'Deal Activity'));
        } else {
            set_alert('warning', _l('problem_deleting', 'deal activity'));
        }
        redirect(admin_url('deals/activities'));
    }
}

