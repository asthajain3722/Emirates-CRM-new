<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Deals_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Add new deal
     * @param array $data deal data
     * @return mixed - deal id or false
     */
    public function add($data)
    {
        $data['datecreated'] = date('Y-m-d H:i:s');
        $data['addedfrom'] = get_staff_user_id();

        $this->db->insert(db_prefix() . 'deals', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            log_activity('New Deal Created [ID: ' . $insert_id . ']');
            return $insert_id;
        }

        return false;
    }

    /**
     * Update deal
     * @param  array $data deal data
     * @param  int   $id   deal id
     * @return boolean
     */
    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'deals', $data);

        if ($this->db->affected_rows() > 0) {
            log_activity('Deal Updated [ID: ' . $id . ']');
            return true;
        }

        return false;
    }

    /**
     * Get deal or all deals
     * @param  mixed $id deal id (optional)
     * @return mixed     object or array
     */
    public function get($id = '')
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);
            $deal = $this->db->get(db_prefix() . 'deals')->row();

            return $deal;
        }

        $this->db->order_by('id', 'desc');
        return $this->db->get(db_prefix() . 'deals')->result_array();
    }

    /**
     * Delete deal
     * @param  int $id deal id
     * @return boolean
     */
    public function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'deals');

        if ($this->db->affected_rows() > 0) {
            log_activity('Deal Deleted [ID: ' . $id . ']');
            return true;
        }

        return false;
    }

    // ========================
    // Deal Statuses
    // ========================

    public function get_status($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);
            return $this->db->get(db_prefix() . 'deals_statuses')->row();
        }
        $this->db->order_by('statusorder', 'ASC');
        return $this->db->get(db_prefix() . 'deals_statuses')->result_array();
    }

    public function add_status($data)
    {
        $this->db->insert(db_prefix() . 'deals_statuses', $data);
        return $this->db->insert_id();
    }

    public function update_status($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'deals_statuses', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete_status($id)
    {
        // Check if referenced
        $this->db->where('deal_status', $id);
        $count = $this->db->count_all_results(db_prefix() . 'deals');
        if ($count > 0) {
            return ['referenced' => true];
        }
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'deals_statuses');
        return $this->db->affected_rows() > 0;
    }

    // ========================
    // Deal Sources
    // ========================

    public function get_source($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);
            return $this->db->get(db_prefix() . 'deals_sources')->row();
        }
        return $this->db->get(db_prefix() . 'deals_sources')->result_array();
    }

    public function add_source($data)
    {
        $this->db->insert(db_prefix() . 'deals_sources', $data);
        return $this->db->insert_id();
    }

    public function update_source($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'deals_sources', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete_source($id)
    {
        $this->db->where('deal_source', $id);
        $count = $this->db->count_all_results(db_prefix() . 'deals');
        if ($count > 0) {
            return ['referenced' => true];
        }
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'deals_sources');
        return $this->db->affected_rows() > 0;
    }

    // ========================
    // Deal Types
    // ========================

    public function get_type($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);
            return $this->db->get(db_prefix() . 'deals_types')->row();
        }
        return $this->db->get(db_prefix() . 'deals_types')->result_array();
    }

    public function add_type($data)
    {
        $this->db->insert(db_prefix() . 'deals_types', $data);
        return $this->db->insert_id();
    }

    public function update_type($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'deals_types', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete_type($id)
    {
        $this->db->where('deal_type', $id);
        $count = $this->db->count_all_results(db_prefix() . 'deals');
        if ($count > 0) {
            return ['referenced' => true];
        }
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'deals_types');
        return $this->db->affected_rows() > 0;
    }

    // ========================
    // Deal Classifications
    // ========================

    public function get_classification($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);
            return $this->db->get(db_prefix() . 'deals_classifications')->row();
        }
        return $this->db->get(db_prefix() . 'deals_classifications')->result_array();
    }

    public function add_classification($data)
    {
        $this->db->insert(db_prefix() . 'deals_classifications', $data);
        return $this->db->insert_id();
    }

    public function update_classification($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'deals_classifications', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete_classification($id)
    {
        $this->db->where('client_classification', $id);
        $count = $this->db->count_all_results(db_prefix() . 'deals');
        if ($count > 0) {
            return ['referenced' => true];
        }
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'deals_classifications');
        return $this->db->affected_rows() > 0;
    }

    // ========================
    // Deal Activities
    // ========================

    public function get_activity($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);
            return $this->db->get(db_prefix() . 'deals_activities')->row();
        }
        return $this->db->get(db_prefix() . 'deals_activities')->result_array();
    }

    public function add_activity($data)
    {
        $this->db->insert(db_prefix() . 'deals_activities', $data);
        return $this->db->insert_id();
    }

    public function update_activity($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'deals_activities', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete_activity($id)
    {
        $this->db->where('client_activity', $id);
        $count = $this->db->count_all_results(db_prefix() . 'deals');
        if ($count > 0) {
            return ['referenced' => true];
        }
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'deals_activities');
        return $this->db->affected_rows() > 0;
    }
}
