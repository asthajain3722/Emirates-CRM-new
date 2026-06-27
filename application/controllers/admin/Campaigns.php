<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Campaigns extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('db_leads_model');
        $this->load->model('campaigns_model');
    }

    /* List all campaigns */
    public function index()
    {
        if (!is_admin()) {
            access_denied('Campaigns List.');
        }

        $where = array();
        $sdate = $this->input->get('sdate') ? $this->input->get('sdate') : '';
        $edate = $this->input->get('edate') ? $this->input->get('edate') : '';

        if ($sdate != "" && $edate != "") {
            $strStart = date('Y-m-d H:i:s', strtotime($sdate . ' 00:00:00'));
            $strEnd = date('Y-m-d H:i:s', strtotime($edate . ' 23:59:59'));

            $where = array('dateadded >=' => $strStart, 'dateadded <=' => $strEnd);
        }

        //get the camapigns data from model
        $data['campaigns'] = $this->campaigns_model->get('', $where);

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        $staff_name = array();
        foreach ($data['staff'] as $staff) {
            $staff_name[$staff['staffid']] = $staff['firstname'] . ' ' . $staff['lastname'];
        }
        $data['staff_name'] = $staff_name;

        $data['title'] = _l('als_campaigns');
        $this->load->view('admin/campaigns/manage', $data);
    }

    public function create()
    {
        if (!is_admin()) {
            access_denied('Campaigns Create.');
        }
        $data['statuses'] = $this->db_leads_model->get_status();

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        $data['sources'] = $this->db_leads_model->get_source();
        $data['title'] = _l('campaigns_new');

        $this->load->view('admin/campaigns/create', $data);
    }

    public function add_campaign_users()
    {
        if (!is_admin()) {
            access_denied('Campaign users.');
        }

        $campaign_id = $this->input->get('id') ? intval($this->input->get('id')) : 0;

        if ($campaign_id > 0) {
            // need to find the campaign details.
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('campaign_id', $campaign_id);
            $campaign_data = $this->db->get(db_prefix() . 'campaigns');
            $campaign_assigned = array();
            if ($campaign_data->num_rows() > 0) {
                $campaign_data = $campaign_data->row();
                $data['campaign_data'] = $campaign_data;
            } else {
                set_alert('warning', 'Campaign not found.');
                redirect(admin_url() . 'campaigns');
            }

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('active', 1);
            $this->db->where_not_in('staffid', explode(',', $campaign_data->assigned));
            $this->db->order_by('firstname', 'desc');
            $data['staff'] = $this->db->get(db_prefix() . 'staff')->result_array();

            $data['campaign_id'] = $campaign_id;

            $data['title'] = _l('als_campaigns');

            $this->load->view('admin/campaigns/add_campaign_users', $data);
        } else {
            set_alert('warning', 'Campaign not found.');
            redirect(admin_url() . 'campaigns');
        }
    }

    public function add_users()
    {
        if (!is_admin()) {
            access_denied('Campaigns users.');
        }

        $campaign_id = $this->input->post('campaign_id') ? intval($this->input->post('campaign_id')) : 0;

        if ($campaign_id > 0) {
            $old_users = explode(",", $this->input->post('old_users'));
            $new_users = explode(",", implode(",", $this->input->post('view_users')));

            $users = array_merge($old_users, $new_users);

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('campaign_id', $campaign_id);
            $this->db->update(db_prefix() . 'campaigns', array('assigned' => implode(',', $users)));

            // need to find the all the contacts for the campaign and re assign them to all.
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('status' => 2, 'campaign_id' => $campaign_id, 'lead_call' => 0));
            $all_data = $this->db->get(db_prefix() . 'leads')->result();

            $assignees_count = count($users) - 1;
            $index_count = 0;

            foreach ($all_data as $tr) {
                $update = [];
                $update['campaign_assigned'] = $users[$index_count];
                if ($index_count == $assignees_count)
                    $index_count = 0;
                else
                    $index_count++;

                $update['campaign_id'] = $campaign_id;
                $update['status'] = 2;
                $update['assigned'] = 0;
                $update['lead_call'] = 0;
                $update['lead_points'] = 0;

                // need to hit the query for update.
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where('id', $tr->id);
                $this->db->update(db_prefix() . 'db_leads', $update);
            }

            set_alert('success', 'Campaign Users Updated.');
            redirect(admin_url() . 'campaigns');
        } else {
            set_alert('warning', 'Campaign not found.');
            redirect(admin_url() . 'campaigns');
        }
    }

    public function remove_campaign_user()
    {
        if (!is_admin()) {
            access_denied('Campaign users.');
        }

        $campaign_id = $this->input->get('id') ? intval($this->input->get('id')) : 0;

        if ($campaign_id > 0) {
            // need to find the campaign details.
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('campaign_id', $campaign_id);
            $campaign_data = $this->db->get(db_prefix() . 'campaigns');
            if ($campaign_data->num_rows() > 0) {
                $campaign_data = $campaign_data->row();
                $data['campaign_data'] = $campaign_data;
            } else {
                set_alert('warning', 'Campaign not found.');
                redirect(admin_url() . 'campaigns');
            }

            $data['staff'] = $this->staff_model->get('', ['active' => 1]);
            $staff_name = array();
            foreach ($data['staff'] as $staff) {
                $staff_name[$staff['staffid']] = $staff['firstname'] . ' ' . $staff['lastname'];
            }
            $data['staff_name'] = $staff_name;
            $data['campaign_id'] = $campaign_id;

            $data['title'] = _l('als_campaigns');

            $this->load->view('admin/campaigns/remove_user', $data);
        } else {
            set_alert('warning', 'Campaign not found.');
            redirect(admin_url() . 'campaigns');
        }
    }

    public function remove_user_from_campaign()
    {
        if (!is_admin()) {
            access_denied('Campaign users.');
        }

        $campaign_id = $this->input->post('campaign_id') ? intval($this->input->post('campaign_id')) : 0;
        $users = implode(",", $this->input->post('view_users'));

        if ($campaign_id > 0 && $users != "") {
            // need to find the campaign details.
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('campaign_id', $campaign_id);
            $campaign_data = $this->db->get(db_prefix() . 'campaigns')->row();

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('campaign_id' => $campaign_id));
            $this->db->where_in('assigned', $users);
            $this->db->update(db_prefix() . 'db_leads', array('campaign_id' => 0, 'assigned' => 1, 'expires_at' => null));

            $affectedRows = $this->db->affected_rows();

            // need to find the unique values.
            $campaign_users = explode(",", $campaign_data->assigned);
            $removed_users = explode(",", implode(",", $this->input->post('view_users')));

            $up_users_value = implode(",", array_diff($campaign_users, $removed_users));
            $up_total_value = $campaign_data->total_data - $affectedRows;

            // need to update the campaigns.
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('campaign_id', $campaign_id);
            $this->db->update(db_prefix() . 'campaigns', array('assigned' => $up_users_value, 'total_data' => $up_total_value));

            set_alert('success', 'Campaign user removed.');
            redirect(admin_url() . 'campaigns');

        } else {
            set_alert('error_message', 'Campaign not found.');
            redirect(admin_url() . 'campaigns');
        }
    }

    public function view_data()
    {
        if (!is_admin()) {
            access_denied('Campaigns Create.');
        }

        $campaign_id = $this->input->get('id') ? intval($this->input->get('id')) : 0;

        $ext = $this->input->get('ext') ? $this->input->get('ext') : 0;
        $sdate = $this->input->get('sdate') ? $this->input->get('sdate') : '';
        $edate = $this->input->get('edate') ? $this->input->get('edate') : '';

        if ($sdate != "" && $edate != "") {
            $strStart = date('Y-m-d H:i:s', strtotime($sdate . ' 00:00:00'));
            $strEnd = date('Y-m-d H:i:s', strtotime($edate . ' 23:59:59'));
        }

        $funnel_chart_data = [];
        $funnel_chart_color = array();

        $data['campaign_data'] = array();
        if ($campaign_id > 0) {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('campaign_id', $campaign_id);
            $camp_data = $this->db->get(db_prefix() . 'campaigns')->row();
            $users = explode(',', $camp_data->assigned);
            $data['assigned_users'] = $users;

            // need to hit join query with camapign table.
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->select('*');
            $this->db->from(db_prefix() . 'campaigns');
            $this->db->join(db_prefix() . 'campaign_report', db_prefix() . 'campaigns.campaign_id = ' . db_prefix() . 'campaign_report.campaign_id');
            $this->db->join(db_prefix() . 'leads', db_prefix() . 'leads.id = ' . db_prefix() . 'campaign_report.lead_id');
            $this->db->where(db_prefix() . 'campaign_report.campaign_id', $campaign_id);
            if ($ext > 0) {
                $this->db->where(db_prefix() . 'campaign_report.assigned', $ext);
            }
            if ($sdate != "" && $edate != "") {
                $this->db->where(db_prefix() . 'campaign_report.last_calldate >=', $strStart);
                $this->db->where(db_prefix() . 'campaign_report.last_calldate <=', $strEnd);
            }
            $c_data = $this->db->get();

            // old query
            // $this->db->reset_query(); $this->db->cache_off();
            // $this->db->where('campaign_id',$campaign_id);
            // $campaign_data = $this->db->get(db_prefix().'leads');

            // $data['campaign_data'] = $campaign_data->result();

            $data['campaign_data'] = $c_data->result();
        }

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        $staff_name = array();
        foreach ($data['staff'] as $staff) {
            $staff_name[$staff['staffid']] = $staff['firstname'] . ' ' . $staff['lastname'];
        }
        $data['staff_name'] = $staff_name;

        // get all leads sources.
        $this->db->reset_query();
        $this->db->cache_off();
        $query = $this->db->get(db_prefix() . 'leads_sources');

        $sources = array();
        foreach ($query->result() as $source) {
            $sources[$source->id] = $source->name;
        }

        $data['sources'] = $sources;

        // get all leads status.
        $this->db->reset_query();
        $this->db->cache_off();
        $query = $this->db->get(db_prefix() . 'leads_status');

        $statuses = array();
        foreach ($query->result() as $status) {
            $statuses[$status->id] = $status->name;

            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->select('*');
            $this->db->from(db_prefix() . 'campaigns');
            $this->db->join(db_prefix() . 'campaign_report', db_prefix() . 'campaigns.campaign_id = ' . db_prefix() . 'campaign_report.campaign_id');
            $this->db->join(db_prefix() . 'leads', db_prefix() . 'leads.id = ' . db_prefix() . 'campaign_report.lead_id');
            $this->db->where(db_prefix() . 'campaigns.campaign_id', $campaign_id);
            if ($ext > 0) {
                $this->db->where(db_prefix() . 'campaign_report.assigned', $ext);
            }
            if ($sdate != "" && $edate != "") {
                $this->db->where(db_prefix() . 'campaign_report.last_calldate >=', $strStart);
                $this->db->where(db_prefix() . 'campaign_report.last_calldate <=', $strEnd);
            }
            $this->db->where(db_prefix() . 'leads.status', $status->id);
            $leads = $this->db->get();

            // $this->db->where(array('status'=>$status->id,'campaign_id'=>$campaign_id));
            // $leads = $this->db->get(db_prefix().'leads');

            if ($leads->num_rows() > 0) {
                $temp_data = array(
                    'label' => ucwords(strtolower($status->name)),
                    'y' => $leads->num_rows(),
                );
                $temp_color = $status->color;
                array_push($funnel_chart_color, $temp_color);
                array_push($funnel_chart_data, $temp_data);
            }
        }

        $data['funnel_chart_data'] = $funnel_chart_data;
        $data['funnel_chart_color'] = $funnel_chart_color;
        $data['campaign_id'] = $campaign_id;
        $data['statuses'] = $statuses;
        $data['title'] = _l('campaigns_data');

        $this->load->view('admin/campaigns/data', $data);
    }

    public function view_reports()
    {
        if (!is_admin()) {
            access_denied('Campaigns Reports.');
        }

        $ext = $this->input->get('ext') ? $this->input->get('ext') : 0;
        $sdate = $this->input->get('sdate') ? $this->input->get('sdate') : '';
        $edate = $this->input->get('edate') ? $this->input->get('edate') : '';

        if ($sdate != "" && $edate != "") {
            $strStart = date('Y-m-d H:i:s', strtotime($sdate . ' 00:00:00'));
            $strEnd = date('Y-m-d H:i:s', strtotime($edate . ' 23:59:59'));
        }

        $tbl_data = [];
        $total_contacts = 0;
        $campaign_id = $this->input->get('id') ? intval($this->input->get('id')) : 0;

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);

        if ($ext > 0) {
            $data['staff_data'] = $this->staff_model->get('', ['staffid' => $ext, 'active' => 1]);
        } else {
            $data['staff_data'] = $this->staff_model->get('', ['active' => 1]);
        }

        $staff_name = array();
        foreach ($data['staff_data'] as $staff) {
            $staff_name[$staff['staffid']] = $staff['firstname'] . ' ' . $staff['lastname'];
        }

        if ($campaign_id > 0) {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('campaign_id', $campaign_id);
            $campaign_data = $this->db->get(db_prefix() . 'campaigns');

            if ($campaign_data->num_rows() > 0) {
                $campaign_data = $campaign_data->row();
                $total_contacts = $campaign_data->total_data;
                $users = explode(',', $campaign_data->assigned);
                $data['assigned_users'] = $users;

                foreach ($users as $user) {
                    $nestedData = [];

                    $nestedData['username'] = $staff_name[$user];

                    // need to find the total calls.
                    $this->db->reset_query();
                    $this->db->cache_off();
                    if ($sdate != "" && $edate != "") {
                        $this->db->where('last_calldate >=', $strStart);
                        $this->db->where('last_calldate <=', $strEnd);
                    }
                    $this->db->where('assigned', $user);
                    $this->db->where('campaign_id', $campaign_id);
                    $t_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
                    $nestedData['t_calls'] = $t_calls;

                    // need to find the interested calls.
                    $this->db->reset_query();
                    $this->db->cache_off();
                    if ($sdate != "" && $edate != "") {
                        $this->db->where('last_calldate >=', $strStart);
                        $this->db->where('last_calldate <=', $strEnd);
                    }
                    $this->db->where('assigned', $user);
                    $this->db->where('campaign_id', $campaign_id);
                    $this->db->where('last_callstatus', 3);
                    $i_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
                    $nestedData['i_calls'] = $i_calls;

                    // need to find the not interested calls.
                    $this->db->reset_query();
                    $this->db->cache_off();
                    if ($sdate != "" && $edate != "") {
                        $this->db->where('last_calldate >=', $strStart);
                        $this->db->where('last_calldate <=', $strEnd);
                    }
                    $this->db->where('assigned', $user);
                    $this->db->where('campaign_id', $campaign_id);
                    $this->db->where('last_callstatus', 17);
                    $ni_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
                    $nestedData['ni_calls'] = $ni_calls;

                    // need to find the meeting calls.
                    $this->db->reset_query();
                    $this->db->cache_off();
                    if ($sdate != "" && $edate != "") {
                        $this->db->where('last_calldate >=', $strStart);
                        $this->db->where('last_calldate <=', $strEnd);
                    }
                    $this->db->where('assigned', $user);
                    $this->db->where('campaign_id', $campaign_id);
                    $this->db->where('last_callstatus', 4);
                    $m_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
                    $nestedData['m_calls'] = $m_calls;

                    // need to find the reminder calls.
                    $this->db->reset_query();
                    $this->db->cache_off();
                    if ($sdate != "" && $edate != "") {
                        $this->db->where('last_calldate >=', $strStart);
                        $this->db->where('last_calldate <=', $strEnd);
                    }
                    $this->db->where('assigned', $user);
                    $this->db->where('campaign_id', $campaign_id);
                    $this->db->where('last_callstatus', 13);
                    $r_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
                    $nestedData['r_calls'] = $r_calls;


                    // need to find the no answer calls.
                    $this->db->reset_query();
                    $this->db->cache_off();
                    if ($sdate != "" && $edate != "") {
                        $this->db->where('last_calldate >=', $strStart);
                        $this->db->where('last_calldate <=', $strEnd);
                    }
                    $this->db->where('assigned', $user);
                    $this->db->where('campaign_id', $campaign_id);
                    $this->db->where('last_callstatus', 16);
                    $no_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
                    $nestedData['no_calls'] = $no_calls;

                    // need to find the wrong calls.
                    $this->db->reset_query();
                    $this->db->cache_off();
                    if ($sdate != "" && $edate != "") {
                        $this->db->where('last_calldate >=', $strStart);
                        $this->db->where('last_calldate <=', $strEnd);
                    }
                    $this->db->where('assigned', $user);
                    $this->db->where('campaign_id', $campaign_id);
                    $this->db->where('last_callstatus', 0);
                    $w_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();
                    $nestedData['w_calls'] = $w_calls;

                    $tbl_data[] = $nestedData;
                }
            } else {
                $data['assigned_users'] = array();
            }
        } else {
            redirect(admin_url() . 'campaigns');
        }

        // echo '<pre>';
        // print_r($tbl_data);
        // echo '</pre>';die;

        $data['campaign_id'] = $campaign_id;
        $data['tbl_data'] = $tbl_data;
        $data['total_contacts'] = $total_contacts;

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('campaign_id', $campaign_id);
        $campaign_data = $this->db->get(db_prefix() . 'campaigns');

        // need to fine the data for the camapaign reports.
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('campaign_id', $campaign_id);
        $campaign_report = $this->db->get(db_prefix() . 'campaign_report');

        $data['campaign_report'] = $campaign_report->result();


        $data['staff_name'] = $staff_name;
        $data['title'] = _l('campaigns_report');

        $this->load->view('admin/campaigns/campaign_report', $data);

    }

    public function search_contacts()
    {
        if (!is_admin()) {
            access_denied('Campaigns Create.');
        }

        $assigned = $this->input->get('assigned') ? intval($this->input->get('assigned')) : 0;
        $source = $this->input->get('source') ? intval($this->input->get('source')) : 0;
        $country = $this->input->get('country') ? intval($this->input->get('country')) : 0;
        $language = $this->input->get('language') ? $this->input->get('language') : '';
        $area = $this->input->get('area') ? $this->input->get('area') : '';
        $datetype = $this->input->get('datetype') ? $this->input->get('datetype') : '';
        $sdate = $this->input->get('sdate') ? $this->input->get('sdate') : '';
        $edate = $this->input->get('edate') ? $this->input->get('edate') : '';
        $statuses = $this->input->get('status') ? $this->input->get('status') : '';

        // Query db_leads table for available leads (campaign_id = 0)
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where(array('campaign_id' => 0));

        if ($assigned > 0) {
            $this->db->where('assigned', $assigned);
        }
        if ($source > 0) {
            $this->db->where('source', $source);
        }
        if ($country > 0) {
            $this->db->where('country', $country);
        }
        if ($language != "") {
            $this->db->like('language', $language, 'both');
        }
        if ($area != "") {
            $this->db->like('area', $area, 'both');
        }
        if ($statuses != "") {
            $this->db->where_in('status', explode(',', $statuses));
        }
        if ($datetype != "" && $sdate != "" && $edate != "") {
            // Format dates
            $start_date = date('Y-m-d H:i:s', strtotime($sdate . ' 00:00:00'));
            $end_date = date('Y-m-d H:i:s', strtotime($edate . ' 23:59:00'));

            $this->db->where($datetype . ' >= ', $start_date);
            $this->db->where($datetype . ' <= ', $end_date);
        }
        $total_records = $this->db->get(db_prefix() . 'db_leads');

        if ($total_records->num_rows() > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Data Found.',
                'total' => $total_records->num_rows()
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No Data Found. Please Change The filter.',
                'total' => 0
            ]);
        }
    }

    public function store_campaign()
    {
        if (!is_admin()) {
            access_denied('Campaigns Create.');
        }

        $assigned = $this->input->post('view_assigned') ? intval($this->input->post('view_assigned')) : 0;
        $source = $this->input->post('view_source') ? intval($this->input->post('view_source')) : 0;
        $country = $this->input->post('view_country') ? intval($this->input->post('view_country')) : 0;
        $language = $this->input->post('view_language') ? $this->input->post('view_language') : '';
        $area = $this->input->post('view_area') ? $this->input->post('view_area') : '';
        $datetype = $this->input->post('view_datetype') ? $this->input->post('view_datetype') : '';
        $sdate = $this->input->post('view_periodfrom') ? $this->input->post('view_periodfrom') : '';
        $edate = $this->input->post('view_periodto') ? $this->input->post('view_periodto') : '';
        $statuses = $this->input->post('view_status') ? $this->input->post('view_status') : '';

        // Query db_leads table for available leads (campaign_id = 0)
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where(array('campaign_id' => 0));

        if ($assigned > 0) {
            $this->db->where('assigned', $assigned);
        }
        if ($source > 0) {
            $this->db->where('source', $source);
        }
        if ($country > 0) {
            $this->db->where('country', $country);
        }
        if ($language != "") {
            $this->db->like('language', $language, 'both');
        }
        if ($area != "") {
            $this->db->like('area', $area, 'both');
        }
        if ($statuses != "") {
            $this->db->where_in('status', $statuses);
        }
        if ($datetype != "" && $sdate != "" && $edate != "") {
            // Format dates
            $start_date = date('Y-m-d H:i:s', strtotime($sdate . ' 00:00:00'));
            $end_date = date('Y-m-d H:i:s', strtotime($edate . ' 23:59:00'));

            $this->db->where($datetype . ' >= ', $start_date);
            $this->db->where($datetype . ' <= ', $end_date);
        }
        $this->db->order_by('id', 'RANDOM');
        $total_records = $this->db->get(db_prefix() . 'db_leads');

        // Get assignees array for round-robin distribution
        $assignees_array = explode(",", implode(",", $this->input->post('assign_to_contacts_bulk')));
        $assignees_count = count($assignees_array);
        $index_count = 0;

        // Get expires_after value (hours)
        $expires_after_hours = $this->input->post('expires_after') ? intval($this->input->post('expires_after')) : 0;
        $expires_at_value = null;

        // Calculate expires_at datetime if expires_after is provided
        if ($expires_after_hours > 0) {
            $expires_at_value = date('Y-m-d H:i:s', strtotime('+' . $expires_after_hours . ' hours'));
        }

        // Create campaign record
        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->insert(db_prefix() . 'campaigns', array(
            'campaign_name' => $this->input->post('name'),
            'campaign_desc' => $this->input->post('description'),
            'assigned' => implode(",", $this->input->post('assign_to_contacts_bulk')),
            'total_data' => $total_records->num_rows(),
            'dateadded' => date('Y-m-d H:i:s'),
            'database_expiry' => $expires_at_value
        ));

        $campaign_id = $this->db->insert_id();

        if ($campaign_id > 0) {
            // Distribute db_leads to staff in round-robin fashion
            foreach ($total_records->result() as $tr) {
                $update = array(
                    'campaign_id' => $campaign_id,
                    'assigned' => $assignees_array[$index_count]
                );

                // Add expires_at if hours were provided
                if ($expires_at_value !== null) {
                    $update['expires_at'] = $expires_at_value;
                }

                // Round-robin: move to next staff member
                $index_count++;
                if ($index_count >= $assignees_count) {
                    $index_count = 0;
                }

                // Update db_lead
                $this->db->reset_query();
                $this->db->cache_off();
                $this->db->where('id', $tr->id);
                $this->db->update(db_prefix() . 'db_leads', $update);
            }
        }

        set_alert('success', 'Campaign created successfully with ' . $total_records->num_rows() . ' leads distributed.');
        redirect(admin_url() . 'campaigns');
    }

    public function contacts_approval()
    {
        if (!is_admin() && !get_staff_team_id()) {
            access_denied('Contact Approval Access.');
        }

        $assigned = $this->input->get('assigned') ? intval($this->input->get('assigned')) : 0;
        $sdate = $this->input->get('sdate') ? $this->input->get('sdate') : date('Y-m-d');
        $edate = $this->input->get('edate') ? $this->input->get('edate') : date('Y-m-d');

        // need to get the team id
        // need to get the team details.
        $team_id = get_staff_team_id();

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->where('team_id', $team_id);
        $team_data = $this->db->get(db_prefix() . 'teams');

        $team_members_array = array();
        if ($team_data->num_rows() > 0) {
            $team_data = $team_data->row();
            $team_members_array = explode(',', $team_data->team_members);
        }

        if ($sdate != "" && $edate != "") {
            $startDate = date('Y-m-d H:i:s', strtotime($sdate . ' 00:00:00'));
            $endDate = date('Y-m-d H:i:s', strtotime($edate . ' 23:59:59'));
        }

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->select('*');
        $this->db->from(db_prefix() . 'campaign_report');
        $this->db->join(db_prefix() . 'leads', db_prefix() . 'leads.id = ' . db_prefix() . 'campaign_report.lead_id');
        if ($team_id > 0) {
            $this->db->where_in(db_prefix() . 'leads.assigned', $team_members_array);
        }
        $this->db->where(db_prefix() . 'campaign_report.last_callstatus', 3);
        $this->db->where(db_prefix() . 'campaign_report.last_calldate >=', $startDate);
        $this->db->where(db_prefix() . 'campaign_report.last_calldate <=', $endDate);
        if ($assigned > 0) {
            $this->db->where(db_prefix() . 'campaign_report.lead_id', $assigned);
        }

        $contacts_approval_data = $this->db->get();
        $data['contacts_approval_data'] = $contacts_approval_data->result();

        if ($team_id > 0) {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where_in('staffid', $team_members_array);
            $this->db->where('active', 1);
            $data['staff'] = $this->db->get(db_prefix() . 'staff')->result_array();
        } else {
            $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        }
        $staff_name = array();
        foreach ($data['staff'] as $staff) {
            $staff_name[$staff['staffid']] = $staff['firstname'] . ' ' . $staff['lastname'];
        }
        $data['staff_name'] = $staff_name;

        // get all leads sources.
        $this->db->reset_query();
        $this->db->cache_off();
        $query = $this->db->get(db_prefix() . 'leads_sources');

        $sources = array();
        foreach ($query->result() as $source) {
            $sources[$source->id] = $source->name;
        }

        $data['sources'] = $sources;

        // get all leads status.
        $this->db->reset_query();
        $this->db->cache_off();
        $query = $this->db->get(db_prefix() . 'leads_status');

        $statuses = array();
        foreach ($query->result() as $status) {
            $statuses[$status->id] = $status->name;
        }

        $data['statuses'] = $statuses;

        $data['title'] = _l('als_call_masking_approval');

        $this->load->view('admin/campaigns/contacts_approval', $data);

    }

    public function mark_contact_approved()
    {
        if (!is_admin() && get_staff_team_id() == 0) {
            access_denied('Contact Approval.');
        }

        $id = $this->input->get('id') ? intval($this->input->get('id')) : 0;
        $success = false;
        if ($id > 0) {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('id', $id);
            $this->db->update(db_prefix() . 'leads', array(
                'is_approved' => 1
            ));
            $success = true;
        }

        echo json_encode([
            'success' => $success
        ]);
    }

    public function mark_contact_decline()
    {
        if (!is_admin() && get_staff_team_id() == 0) {
            access_denied('Contact Approval.');
        }

        $id = $this->input->get('id') ? intval($this->input->get('id')) : 0;
        $success = false;

        if ($id > 0) {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('id', $id);
            $this->db->update(db_prefix() . 'leads', array(
                'assigned' => 0,
                'status' => 17,
                'lead_call' => 0,
                'lead_feedback' => 0,
                'campaign_assigned' => 0,
                'is_approved' => 0
            ));

            // hit the todo delete query
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('lead_id', $id);
            $this->db->delete(db_prefix() . 'todos');

            // hit the reminder delete query
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('rel_id' => $id, 'rel_type' => 'lead'));
            $this->db->delete(db_prefix() . 'reminders');

            $success = true;
        }

        echo json_encode([
            'success' => $success
        ]);
    }

    public function load_campaigns_callrecording()
    {
        if (!is_admin()) {
            access_denied('Call Recording.');
        }

        // need to hit the two api's for the call recording.
        $num = $this->input->post('num') ? $this->input->post('num') : '';
        $camp_id = $this->input->post('camp_id') ? $this->input->post('camp_id') : 0;
        $lead_id = $this->input->post('lead_id') ? $this->input->post('lead_id') : 0;

        $success = false;

        if ($num != "" && $camp_id > 0 && $lead_id > 0) {
            // need to find the a last call date based on lead and campaign id.
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where(array('campaign_id' => $camp_id, 'lead_id' => $lead_id));
            $row_data = $this->db->get(db_prefix() . 'campaign_report');

            if ($row_data->num_rows() > 0) {
                $row_data = $row_data->row();
                $last_calldate = $row_data->last_calldate;

                $startTime = date('m/d/Y H:i:s', strtotime('+1 minutes', strtotime($last_calldate)));
                $endTime = date('m/d/Y H:i:s', strtotime('-1 minutes', strtotime($last_calldate)));

                // need to hit call information api for recording.
                $this->getAccessToken();
                error_reporting(null);
                $ext_parms = '';
                $ext_parms .= '&call_to=' . $num;
                $ext_parms .= '&start_time=' . $startTime . '&end_time=' . $endTime;

                $calllogs_url = 'https://agre.ras.yeastar.com/openapi/v1.0/cdr/search?access_token=' . $this->session->userdata('access_token') . $ext_parms;
                $calllogs_url = str_replace(" ", '%20', $calllogs_url);

                $curl = curl_init($calllogs_url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

                $curl_response = curl_exec($curl);
                curl_close($curl);
                $curl_jason = json_decode($curl_response, true);

                $calllogs_data = $curl_jason['data'];

                // $calllogs_data = array(
                //     array(
                //         "id" => 2710
                //     ),
                //     array(
                //         "id" => 2711
                //     ),
                //     array(
                //         "id" => 2712
                //     ),
                // );

                $index_counter = 0;
                foreach ($calllogs_data as $data) {
                    $index_counter += 1;
                }

                $id = $calllogs_data[$index_counter - 1]['id'];

                $this->getAccessToken();

                error_reporting(null);

                $curl_url = 'https://agre.ras.yeastar.com/openapi/v1.0/recording/download?access_token=' . $this->session->userdata('access_token') . '&id=' . $id;

                $curl = curl_init($curl_url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

                //execute the session
                $curl_response = curl_exec($curl);
                //finish off the session
                curl_close($curl);

                $curl_json = json_decode($curl_response, true);

                // $curl_json = array(
                //     "errcode" => 0,
                //     "errmsg" => "SUCCESS",
                //     "file" => "20220412173331-1649756009.12-2002-2005-Internal.wav",
                //     "download_resource_url" => "/api/download/Recording-X.7.0.6-1-download-20220412175901-M8zB66xYUNTNMr2D.wav"
                // );

                if ($curl_json['errcode'] == 0) {
                    echo json_encode([
                        'success' => true,
                        'download_resource_url' => $curl_json['download_resource_url'],
                        'access_token' => $this->session->userdata('access_token')
                    ]);
                } else {
                    echo json_encode([
                        'success' => $success,
                    ]);
                }
            } else {
                echo json_encode([
                    'success' => $success,
                ]);
            }
        } else {
            echo json_encode([
                'success' => $success,
            ]);
        }
    }
}
