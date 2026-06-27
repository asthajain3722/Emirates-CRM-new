<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Db_leads_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get db_lead
     * @param  string $id Optional - db_leadid
     * @return mixed
     */
    public function get($id = '', $where = [])
    {
        $this->db->select(db_prefix() . 'db_leads.*, ' . db_prefix() . 'db_leads_status.name as status_name, ' . db_prefix() . 'db_leads_sources.name as source_name');
        $this->db->join(db_prefix() . 'db_leads_status', db_prefix() . 'db_leads_status.id=' . db_prefix() . 'db_leads.status', 'left');
        $this->db->join(db_prefix() . 'db_leads_sources', db_prefix() . 'db_leads_sources.id=' . db_prefix() . 'db_leads.source', 'left');

        $this->db->where($where);
        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'db_leads.id', $id);
            $lead = $this->db->get(db_prefix() . 'db_leads')->row();


            return $lead;
        }

        return $this->db->get(db_prefix() . 'db_leads')->result_array();
    }

    /**
     * Get db_lead by given email
     *
     * @param  string $email
     *
     * @return \stdClass|null
     */
    public function get_lead_by_email($email)
    {
        $this->db->where('email', $email);
        $this->db->limit(1);

        return $this->db->get(db_prefix() . 'db_leads')->row();
    }

    /**
     * Get db_lead by given mobile number
     *
     * @param  string $mobile_number
     *
     * @return \stdClass|null
     */
    public function get_lead_by_mobile($mobile_number)
    {
        $this->db->where('mobile_number', $mobile_number);
        $this->db->limit(1);

        return $this->db->get(db_prefix() . 'db_leads')->row();
    }

    /**
     * Get db_lead by given full name
     *
     * @param  string $full_name
     *
     * @return \stdClass|null
     */
    public function get_lead_by_name($full_name)
    {
        $this->db->where('full_name', $full_name);
        $this->db->limit(1);

        return $this->db->get(db_prefix() . 'db_leads')->row();
    }

    /**
     * Add new db_lead to database
     * @param mixed $data db_lead data
     * @return mixed false || db_leadid
     */
    public function add($data)
    {
        if (isset($data['is_public']) && ($data['is_public'] == 1 || $data['is_public'] === 'on')) {
            $data['is_public'] = 1;
        } else {
            $data['is_public'] = 0;
        }

        if (is_staff_member()) {
            $data['addedfrom'] = get_staff_user_id();
        }

        $data['dateadded'] = date('Y-m-d H:i:s');

        $data = hooks()->apply_filters('before_db_lead_added', $data);

        // Don't unset custom_fields - we're storing it as JSON in the table now

        $data['notes'] = nl2br($data['notes']);
        $data['hash'] = app_generate_hash();

        $this->db->insert(db_prefix() . 'db_leads', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            $this->log_lead_activity($insert_id, 'db_lead_created');

            if ($data['assigned'] != 0 && is_staff_member()) {
                $this->lead_assigned_member_notification($insert_id, $data['assigned']);
            }

            hooks()->do_action('db_lead_created', $insert_id);

            log_activity('New DB Lead Added [ID: ' . $insert_id . ', ' . $data['full_name'] . ']');

            return $insert_id;
        }

        return false;
    }

    public function lead_assigned_member_notification($lead_id, $assigned)
    {
        $lead = $this->get($lead_id);

        if (!$lead) {
            return false;
        }

        $notification_data = [
            'description' => 'not_db_lead_assigned_to_you',
            'touserid' => $assigned,
            'link' => 'db_leads/index/' . $lead_id,
            'additional_data' => serialize([
                $lead->full_name,
            ]),
        ];

        if (add_notification($notification_data)) {
            pusher_trigger_notification([$assigned]);
        }

        $this->log_lead_activity($lead_id, 'not_db_lead_activity_assigned_to', false, serialize([
            get_staff_full_name(),
            '<a href="' . admin_url('profile/' . $assigned) . '" target="_blank">' . get_staff_full_name($assigned) . '</a>',
        ]));

        return true;
    }

    /**
     * Update db_lead
     * @param mixed $data db_lead data
     * @param mixed $id   db_leadid
     * @return boolean
     */
    public function update($data, $id)
    {
        $affectedRows = 0;

        // Capture current state before update for activity logging
        $this->db->select('status, assigned');
        $this->db->where('id', $id);
        $current = $this->db->get(db_prefix() . 'db_leads')->row();

        // Only update last_status_change if status is changing
        if (isset($data['status']) && $current && $current->status != $data['status']) {
            $data['last_status_change'] = date('Y-m-d H:i:s');
        }

        if (isset($data['is_public'])) {
            $data['is_public'] = $data['is_public'] == 'on' || $data['is_public'] == '1' ? 1 : 0;
        }

        $data = hooks()->apply_filters('before_db_lead_updated', $data, $id);

        // Custom fields is now stored as JSON in the table, no need to unset

        if (isset($data['notes'])) {
            $data['notes'] = nl2br($data['notes']);
        }

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'db_leads', $data);

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
        }

        if ($affectedRows > 0) {
            // Log status change activity
            if (isset($data['status']) && $current && $current->status != $data['status']) {
                $old_status = $this->get_status($current->status);
                $new_status = $this->get_status($data['status']);
                $old_status_name = $old_status ? $old_status->name : $current->status;
                $new_status_name = $new_status ? $new_status->name : $data['status'];
                $this->log_lead_activity($id, 'not_db_lead_activity_status_updated', false, serialize([
                    get_staff_full_name(),
                    $old_status_name,
                    $new_status_name,
                ]));
            }

            // Log assignment change activity (also sends notification)
            if (isset($data['assigned']) && $current && $data['assigned'] != 0 && $current->assigned != $data['assigned']) {
                $this->lead_assigned_member_notification($id, $data['assigned']);
            }

            hooks()->do_action('db_lead_updated', $id);
            log_activity('DB Lead Updated [ID: ' . $id . ']');

            return true;
        }

        return false;
    }

    /**
     * Delete db_lead from database
     * @param mixed $id db_leadid
     * @return boolean
     */
    public function delete($id)
    {


        hooks()->do_action('before_db_lead_deleted', $id);

        $lead = $this->get($id);
        if (!$lead) {
            return false;
        }

        // Delete activity log
        $this->db->where('leadid', $id);
        $this->db->delete(db_prefix() . 'db_leads_activity_log');

        // Delete custom fields values
        $this->db->where('relid', $id);
        $this->db->where('fieldto', 'db_leads');
        $this->db->delete(db_prefix() . 'customfieldsvalues');

        // Delete the lead
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'db_leads');


        if ($this->db->affected_rows() > 0) {
            hooks()->do_action('db_lead_deleted', $id);
            log_activity('DB Lead Deleted [' . $lead->full_name . ']');

            return true;
        }

        return false;
    }



    // Sources

    /**
     * Get db_lead sources
     * @param  mixed $id
     * @return mixed
     */
    public function get_source($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'db_leads_sources')->row();
        }

        return $this->db->get(db_prefix() . 'db_leads_sources')->result_array();
    }

    /**
     * Add db_lead source
     * @param array $data source data
     * @return boolean
     */
    public function add_source($data)
    {
        $this->db->insert(db_prefix() . 'db_leads_sources', $data);

        return $this->db->insert_id();
    }

    /**
     * Update db_lead source
     * @param  array $data source data
     * @param  mixed $id   sourceid
     * @return boolean
     */
    public function update_source($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'db_leads_sources', $data);

        return $this->db->affected_rows() > 0 ? true : false;
    }

    /**
     * Delete db_lead source from database
     * @param  mixed $id sourceid
     * @return boolean
     */
    public function delete_source($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'db_leads_sources');

        if ($this->db->affected_rows() > 0) {
            log_activity('DB Lead Source Deleted [SourceID: ' . $id . ']');

            return true;
        }

        return false;
    }

    // Statuses

    /**
     * Get db_lead statuses
     * @param  string $id
     * @return mixed
     */
    public function get_status($id = '', $where = [])
    {
        $this->db->where($where);
        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'db_leads_status')->row();
        }
        $this->db->order_by('statusorder', 'asc');

        return $this->db->get(db_prefix() . 'db_leads_status')->result_array();
    }

    /**
     * Add db_lead status
     * @param array $data status data
     * @return boolean
     */
    public function add_status($data)
    {
        $this->db->insert(db_prefix() . 'db_leads_status', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            log_activity('New DB Lead Status Added [StatusID: ' . $insert_id . ', Name: ' . $data['name'] . ']');

            return $insert_id;
        }

        return false;
    }

    public function update_status($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'db_leads_status', $data);

        return $this->db->affected_rows() > 0 ? true : false;
    }

    /**
     * Delete db_lead status from database
     * @param  mixed $id status id
     * @return boolean
     */
    public function delete_status($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'db_leads_status');

        if ($this->db->affected_rows() > 0) {
            log_activity('DB Lead Status Deleted [StatusID: ' . $id . ']');

            return true;
        }

        return false;
    }

    /**
     * Update db_lead status
     * @param  array $data status data
     * @return boolean
     */
    public function update_lead_status($data)
    {
        $this->db->where('id', $data['lead_id']);
        $this->db->update(db_prefix() . 'db_leads', [
            'status' => $data['status'],
            'last_status_change' => date('Y-m-d H:i:s'),
        ]);

        if ($this->db->affected_rows() > 0) {
            $this->log_lead_activity($data['lead_id'], 'db_lead_status_changed', false, serialize([
                'status_name' => $this->get_status($data['status'])->name,
            ]));

            hooks()->do_action('db_lead_status_changed', [
                'lead_id' => $data['lead_id'],
                'status' => $data['status'],
            ]);

            return true;
        }

        return false;
    }

    /* Ajax */

    /**
     * Get db_lead activity log
     * @param  mixed $id db_leadid
     * @return array
     */
    public function get_lead_activity_log($id)
    {
        $this->db->where('leadid', $id);
        $this->db->order_by('date', 'DESC');

        return $this->db->get(db_prefix() . 'db_leads_activity_log')->result_array();
    }

    public function staff_can_access_lead($id, $staff_id = '')
    {
        if (is_admin()) {
            return true;
        }
        if ($staff_id == '') {
            $staff_id = get_staff_user_id();
        }

        if (has_permission('db_leads', '', 'view')) {
            return true;
        }

        // Check if the lead is assigned to the staff or is public or added by the staff
        $this->db->reset_query();
        $this->db->where('id', $id);
        $this->db->group_start();
        $this->db->where('assigned', $staff_id);
        $this->db->or_where('is_public', 1);
        $this->db->or_where('addedfrom', $staff_id);
        $this->db->group_end();

        if ($this->db->count_all_results(db_prefix() . 'db_leads') > 0) {
            return true;
        }

        // Check if current staff is the team manager of the team to which the lead's owner belongs
        $this->db->reset_query();
        $lead = $this->db->select('assigned, addedfrom')->where('id', $id)->get(db_prefix() . 'db_leads')->row();
        if ($lead) {
            // Check for assigned staff's team manager
            if ($lead->assigned) {
                $this->db->reset_query();
                // Find teams where the assigned staff is a member (using FIND_IN_SET on team_members)
                $this->db->select('team_manager');
                $this->db->from(db_prefix() . 'teams');
                $this->db->where("FIND_IN_SET('{$lead->assigned}', team_members) >", 0);
                $owner_teams = $this->db->get()->result();

                foreach ($owner_teams as $team) {
                    if ($team->team_manager == $staff_id) {
                        return true;
                    }
                }
            }


        }

        return false;
    }

    /**
     * Log db_lead activity
     * @param  mixed $id          db_leadid
     * @param  string $description activity description
     * @return boolean
     */
    public function log_lead_activity($id, $description, $integration = false, $additional_data = '')
    {
        $log = [
            'leadid' => $id,
            'description' => $description,
            'additional_data' => $additional_data,
            'date' => date('Y-m-d H:i:s'),
            'staffid' => get_staff_user_id(),
            'full_name' => get_staff_full_name(),
        ];

        $this->db->insert(db_prefix() . 'db_leads_activity_log', $log);
        $insert_id = $this->db->insert_id();

        return $insert_id;
    }

    public function change_status_color($data)
    {
        $this->db->where('id', $data['status_id']);
        $this->db->update(db_prefix() . 'db_leads_status', ['color' => $data['color']]);
    }

    public function update_status_order($data)
    {
        foreach ($data['data'] as $status) {
            $this->db->where('id', $status[0]);
            $this->db->update(db_prefix() . 'db_leads_status', ['statusorder' => $status[1]]);
        }
    }

    /**
     * Convert DB lead to regular lead
     * @param  int $db_lead_id
     * @return array
     */
    public function convert_to_lead($db_lead_id)
    {
        // Get DB lead data
        $db_lead = $this->get($db_lead_id);

        if (!$db_lead) {
            return ['success' => false, 'message' => 'DB Lead not found'];
        }

        // Debug: Log the entire DB lead object

        // Load leads model
        $this->load->model('leads_model');

        // Check for duplicates based on lead unique validation settings
        $validationFields = json_decode(get_option('lead_unique_validation'));
        if ($validationFields && is_array($validationFields)) {
            foreach ($validationFields as $field) {
                $value = null;

                switch ($field) {
                    case 'phonenumber':
                        $value = $db_lead->mobile_number;
                        if (!empty($value)) {
                            $existing = $this->leads_model->get_lead_by_phonenumber($value);
                            if ($existing) {
                                return ['success' => false, 'message' => 'A lead with this phone number already exists'];
                            }
                        }
                        break;
                    case 'email':
                        $value = $db_lead->email;
                        if (!empty($value)) {
                            $existing = $this->leads_model->get_lead_by_email($value);
                            if ($existing) {
                                return ['success' => false, 'message' => 'A lead with this email already exists'];
                            }
                        }
                        break;
                }
            }
        }

        // Map DB lead fields to normal lead fields
        $lead_data = [
            'name' => $db_lead->full_name,
            'phonenumber' => $db_lead->mobile_number,
            'email' => $db_lead->email,
            'lead_value' => $db_lead->budget,
            'address' => $db_lead->location_preference,
            'country' => $db_lead->country ?? 0,
            'default_language' => $db_lead->language ?? '',
            'area' => $db_lead->area ?? '',
            'city' => $db_lead->city ?? '',
            'observer' => $db_lead->observer ?? '',
            'bedroom' => $db_lead->bedroom ?? null,
            'unit_number' => $db_lead->unit_number ?? '',
            'unit_type' => $db_lead->unit_type ?? '',
            // 'property_status' => $db_lead->property_status ?? '',
            'developer_id' => $db_lead->developer_id ?? null,
            'project_id' => $db_lead->project_id ?? null,
            'custom_fields' => $db_lead->custom_fields ?? '',
            'assigned' => $db_lead->assigned,
            'addedfrom' => $db_lead->addedfrom,
            'dateadded' => date('Y-m-d H:i:s'),
            'description' => !empty($db_lead->notes) ? $db_lead->notes : '',
        ];

        // Map source - try to find matching source name in leads_sources
        if ($db_lead->source) {
            $db_source = $this->get_source($db_lead->source);
            if ($db_source) {
                // Try to find matching lead source by name
                $this->db->where('name', $db_source->name);
                $lead_source = $this->db->get(db_prefix() . 'leads_sources')->row();

                if ($lead_source) {
                    $lead_data['source'] = $lead_source->id;
                } else {
                    // Use default source if no match found
                    $lead_data['source'] = get_option('leads_default_source');
                }
            }
        }

        // Set status to "Customer" if exists, otherwise use default
        $this->db->where('name', 'New Lead');
        $customer_status = $this->db->get(db_prefix() . 'leads_status')->row();

        if ($customer_status) {
            $lead_data['status'] = $customer_status->id;
        } else {
            $lead_data['status'] = get_option('leads_default_status') || 1;
        }

        // Generate hash for the lead
        $lead_data['hash'] = app_generate_hash();


        // Insert into leads table
        $this->db->insert(db_prefix() . 'leads', $lead_data);
        $lead_id = $this->db->insert_id();

        if (!$lead_id) {
            // Log the database error
            $db_error = $this->db->error();
            log_activity('DB Lead Conversion Failed - DB Error: ' . json_encode($db_error));
            return ['success' => false, 'message' => 'Failed to create lead: ' . ($db_error['message'] ?? 'Unknown error')];
        }

        // Convert property_status to tag if exists
        if (!empty($db_lead->property_status)) {
            // Check if taggables table exists (for tags functionality)
            if ($this->db->table_exists(db_prefix() . 'taggables')) {
                // Check if tag already exists
                $this->db->where('name', $db_lead->property_status);
                $tag = $this->db->get(db_prefix() . 'tags')->row();

                if (!$tag) {
                    // Create new tag
                    $this->db->insert(db_prefix() . 'tags', [
                        'name' => $db_lead->property_status
                    ]);
                    $tag_id = $this->db->insert_id();
                } else {
                    $tag_id = $tag->id;
                }

                // Link tag to lead
                $this->db->insert(db_prefix() . 'taggables', [
                    'rel_id' => $lead_id,
                    'rel_type' => 'lead',
                    'tag_id' => $tag_id
                ]);
            }
        }

        // Log activity for DB lead
        $this->log_lead_activity($db_lead_id, 'db_lead_activity_converted_to_lead', false, serialize(['lead_id' => $lead_id]));

        // Delete the DB lead after successful conversion
        $this->db->where('id', $db_lead_id);
        $this->db->delete(db_prefix() . 'db_leads');

        // Return success with the new lead ID
        return ['success' => true, 'lead_id' => $lead_id, 'message' => 'DB Lead converted to lead successfully'];
    }

    /**
     * Get all developers
     * @return array
     */
    public function get_developers()
    {
        return $this->db->order_by('name', 'ASC')->get(db_prefix() . 'db_leads_developers')->result_array();
    }

    /**
     * Get developer by id
     * @param  int $id developer id
     * @return object
     */
    public function get_developer($id)
    {
        $this->db->where('id', $id);
        return $this->db->get(db_prefix() . 'db_leads_developers')->row();
    }

    /**
     * Add developer
     * @param array $data developer data
     * @return int developer id
     */
    public function add_developer($data)
    {
        $this->db->insert(db_prefix() . 'db_leads_developers', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            log_activity('New DB Lead Developer Added [ID: ' . $insert_id . ', ' . $data['name'] . ']');
        }

        return $insert_id;
    }

    /**
     * Update developer
     * @param  array $data developer data
     * @param  int $id   developer id
     * @return boolean
     */
    public function update_developer($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'db_leads_developers', $data);

        if ($this->db->affected_rows() > 0) {
            log_activity('DB Lead Developer Updated [ID: ' . $id . ']');
            return true;
        }

        return false;
    }

    /**
     * Delete developer
     * @param  int $id developer id
     * @return boolean
     */
    public function delete_developer($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'db_leads_developers');

        if ($this->db->affected_rows() > 0) {
            log_activity('DB Lead Developer Deleted [ID: ' . $id . ']');
            return true;
        }

        return false;
    }

    /**
     * Get all projects
     * @return array
     */
    public function get_projects()
    {
        $this->db->select(db_prefix() . 'db_leads_projects.*, ' . db_prefix() . 'db_leads_developers.name as developer_name');
        $this->db->join(db_prefix() . 'db_leads_developers', db_prefix() . 'db_leads_developers.id = ' . db_prefix() . 'db_leads_projects.developer_id', 'left');
        $this->db->order_by(db_prefix() . 'db_leads_projects.name', 'ASC');
        return $this->db->get(db_prefix() . 'db_leads_projects')->result_array();
    }

    /**
     * Get project by id
     * @param  int $id project id
     * @return object
     */
    public function get_project($id)
    {
        $this->db->where('id', $id);
        return $this->db->get(db_prefix() . 'db_leads_projects')->row();
    }

    /**
     * Add project
     * @param array $data project data
     * @return int project id
     */
    public function add_project($data)
    {
        $this->db->insert(db_prefix() . 'db_leads_projects', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            log_activity('New DB Lead Project Added [ID: ' . $insert_id . ', ' . $data['name'] . ']');
        }

        return $insert_id;
    }

    /**
     * Update project
     * @param  array $data project data
     * @param  int $id   project id
     * @return boolean
     */
    public function update_project($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'db_leads_projects', $data);

        if ($this->db->affected_rows() > 0) {
            log_activity('DB Lead Project Updated [ID: ' . $id . ']');
            return true;
        }

        return false;
    }

    /**
     * Delete project
     * @param  int $id project id
     * @return boolean
     */
    public function delete_project($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'db_leads_projects');

        if ($this->db->affected_rows() > 0) {
            log_activity('DB Lead Project Deleted [ID: ' . $id . ']');
            return true;
        }

        return false;
    }

    /**
     * Get all unit types
     *
     * @return array
     */
    public function get_unit_types()
    {
        $this->db->order_by('name', 'ASC');
        return $this->db->get(db_prefix() . 'db_leads_unit_types')->result_array();
    }

    /**
     * Get unit type by id
     *
     * @param  integer $id
     * @return object
     */
    public function get_unit_type($id)
    {
        $this->db->where('id', $id);
        return $this->db->get(db_prefix() . 'db_leads_unit_types')->row();
    }

    /**
     * Add new unit type
     *
     * @param array $data
     * @return integer
     */
    public function add_unit_type($data)
    {
        $this->db->insert(db_prefix() . 'db_leads_unit_types', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            log_activity('New DB Lead Unit Type Added [ID: ' . $insert_id . ', Name: ' . $data['name'] . ']');
        }

        return $insert_id;
    }

    /**
     * Update unit type
     *
     * @param  array $data
     * @param  integer $id
     * @return boolean
     */
    public function update_unit_type($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'db_leads_unit_types', $data);

        if ($this->db->affected_rows() > 0) {
            log_activity('DB Lead Unit Type Updated [ID: ' . $id . ']');
            return true;
        }

        return false;
    }

    /**
     * Delete unit type
     *
     * @param  integer $id
     * @return boolean
     */
    public function delete_unit_type($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'db_leads_unit_types');

        if ($this->db->affected_rows() > 0) {
            log_activity('DB Lead Unit Type Deleted [ID: ' . $id . ']');
            return true;
        }

        return false;
    }
}

