<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Properties_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get property
     * @param  string $id Optional - property id
     * @return mixed
     */
    public function get($id = '', $where = [])
    {
        $this->db->select(db_prefix() . 'properties.*');
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'properties.id', $id);
            return $this->db->get(db_prefix() . 'properties')->row();
        }

        return $this->db->get(db_prefix() . 'properties')->result_array();
    }

    /**
     * Get property by property_id
     *
     * @param  string $property_id
     *
     * @return \stdClass|null
     */
    public function get_property_by_property_id($property_id)
    {
        $this->db->where('property_id', $property_id);
        $this->db->limit(1);

        return $this->db->get(db_prefix() . 'properties')->row();
    }

    /**
     * Add new property to database
     * @param mixed $data property data
     * @return mixed false || property id
     */
    public function add($data)
    {
        if (is_staff_member()) {
            $data['addedfrom'] = get_staff_user_id();
        }

        $data['dateadded'] = date('Y-m-d H:i:s');

        // Remove id if present to avoid duplicate key errors
        unset($data['id']);

        // Process rich text fields
        if (isset($data['description'])) {
            $data['description'] = html_purify($data['description']);
        }

        if (isset($data['near_by_locations'])) {
            $data['near_by_locations'] = html_purify($data['near_by_locations']);
        }

        // Handle handover_date
        if (isset($data['handover_date']) && !empty($data['handover_date'])) {
            $data['handover_date'] = to_sql_date($data['handover_date']);
        } else {
            $data['handover_date'] = null;
        }

        // Handle latitude/longitude
        if (isset($data['latitude']) && $data['latitude'] !== '') {
            $data['latitude'] = floatval($data['latitude']);
        } else {
            $data['latitude'] = null;
        }

        if (isset($data['longitude']) && $data['longitude'] !== '') {
            $data['longitude'] = floatval($data['longitude']);
        } else {
            $data['longitude'] = null;
        }

        $data = hooks()->apply_filters('before_property_added', $data);

        $this->db->insert(db_prefix() . 'properties', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            log_activity('New Property Added [ID: ' . $insert_id . ']');

            hooks()->do_action('after_property_added', $insert_id);

            return $insert_id;
        }

        return false;
    }

    /**
     * Update property
     * @param mixed $data property data
     * @param mixed $id   property id
     * @return boolean
     */
    public function update($data, $id)
    {
        $affectedRows = 0;

        $data['last_updated'] = date('Y-m-d H:i:s');

        // Remove id from data to prevent update errors
        unset($data['id']);

        // Process rich text fields
        if (isset($data['description'])) {
            $data['description'] = html_purify($data['description']);
        }

        if (isset($data['near_by_locations'])) {
            $data['near_by_locations'] = html_purify($data['near_by_locations']);
        }

        // Handle handover_date
        if (array_key_exists('handover_date', $data)) {
            if (!empty($data['handover_date'])) {
                $data['handover_date'] = to_sql_date($data['handover_date']);
            } else {
                $data['handover_date'] = null;
            }
        }

        // Handle latitude/longitude
        if (array_key_exists('latitude', $data)) {
            if ($data['latitude'] !== '') {
                $data['latitude'] = floatval($data['latitude']);
            } else {
                $data['latitude'] = null;
            }
        }

        if (array_key_exists('longitude', $data)) {
            if ($data['longitude'] !== '') {
                $data['longitude'] = floatval($data['longitude']);
            } else {
                $data['longitude'] = null;
            }
        }

        $data = hooks()->apply_filters('before_property_updated', $data, $id);

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'properties', $data);

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
        }

        if ($affectedRows > 0) {
            log_activity('Property Updated [ID: ' . $id . ']');

            hooks()->do_action('after_property_updated', $id);

            return true;
        }

        return false;
    }

    /**
     * Delete property from database
     * @param mixed $id property id
     * @return boolean
     */
    public function delete($id)
    {
        // if (!has_permission('properties', '', 'delete')) {
        //         return false;
        //     }

        hooks()->do_action('before_property_deleted', $id);

        $property = $this->get($id);
        if (!$property) {
            return false;
        }

        // Delete custom fields values
        $this->db->where('relid', $id);
        $this->db->where('fieldto', 'properties');
        $this->db->delete(db_prefix() . 'customfieldsvalues');

        // Delete the property
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'properties');

        if ($this->db->affected_rows() > 0) {
            log_activity('Property Deleted [ID: ' . $id . ']');

            hooks()->do_action('after_property_deleted', $id);

            return true;
        }

        return false;
    }

    /**
     * Get properties years for filtering
     * @return array
     */
    public function get_properties_years()
    {
        return $this->db->query('SELECT DISTINCT(YEAR(dateadded)) as year FROM ' . db_prefix() . 'properties ORDER BY year DESC')->result_array();
    }

    /**
     * Staff can access property
     * @param  mixed $id property id
     * @param  mixed $staff_id staff id
     * @return boolean
     */
    public function staff_can_access_property($id, $staff_id = '')
    {
        if ($staff_id == '') {
            $staff_id = get_staff_user_id();
        }
        if (is_admin($staff_id)) {
            return true;
        }

        // Get the property first to check assignment
        $this->db->select('assigned_agent');
        $this->db->where('id', $id);
        $property = $this->db->get(db_prefix() . 'properties')->row();

        if ($property) {
            // Staff can access properties assigned to them
            if ($property->assigned_agent == $staff_id) {
                return true;
            }

            // Check if current staff is the team manager of the team to which the property owner belongs
            if ($property->assigned_agent) {
                // Find teams where the assigned staff is a member (using FIND_IN_SET on team_members)
                $this->db->select('team_manager');
                $this->db->from(db_prefix() . 'teams');
                $this->db->where("FIND_IN_SET('{$property->assigned_agent}', team_members) >", 0);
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
     * Get categories (residential/commercial)
     * @return array
     */
    public function get_categories()
    {
        return [
            ['value' => 'residential', 'label' => 'Residential'],
            ['value' => 'commercial', 'label' => 'Commercial'],
        ];
    }

    /**
     * Get listing types (Off-plan/Secondary - formerly property_type)
     * @return array
     */
    public function get_listing_types()
    {
        return [
            ['value' => 'Off-plan', 'label' => 'Off-plan'],
            ['value' => 'Secondary', 'label' => 'Secondary'],
        ];
    }

    /**
     * Get property types based on category
     * For PropertyFinder/Bayut integration
     * @param string $category optional - 'residential' or 'commercial'
     * @return array
     */
    public function get_property_types($category = null)
    {
        $residential_types = [
            ['value' => 'apartment', 'label' => 'Apartment'],
            ['value' => 'villa', 'label' => 'Villa'],
            ['value' => 'townhouse', 'label' => 'Townhouse'],
            ['value' => 'penthouse', 'label' => 'Penthouse'],
            ['value' => 'duplex', 'label' => 'Duplex'],
            ['value' => 'compound', 'label' => 'Compound'],
            ['value' => 'hotel-apartment', 'label' => 'Hotel Apartment'],
            ['value' => 'bungalow', 'label' => 'Bungalow'],
            ['value' => 'full-floor', 'label' => 'Full Floor'],
            ['value' => 'half-floor', 'label' => 'Half Floor'],
            ['value' => 'whole-building', 'label' => 'Whole Building'],
            ['value' => 'bulk-rent-unit', 'label' => 'Bulk Rent Unit'],
            ['value' => 'bulk-sale-unit', 'label' => 'Bulk Sale Unit'],
            ['value' => 'land', 'label' => 'Land'],
        ];

        $commercial_types = [
            ['value' => 'office-space', 'label' => 'Office Space'],
            ['value' => 'retail', 'label' => 'Retail'],
            ['value' => 'shop', 'label' => 'Shop'],
            ['value' => 'showroom', 'label' => 'Showroom'],
            ['value' => 'warehouse', 'label' => 'Warehouse'],
            ['value' => 'factory', 'label' => 'Factory'],
            ['value' => 'labor-camp', 'label' => 'Labor Camp'],
            ['value' => 'staff-accommodation', 'label' => 'Staff Accommodation'],
            ['value' => 'business-center', 'label' => 'Business Center'],
            ['value' => 'co-working-space', 'label' => 'Co-working Space'],
            ['value' => 'full-floor', 'label' => 'Full Floor'],
            ['value' => 'half-floor', 'label' => 'Half Floor'],
            ['value' => 'whole-building', 'label' => 'Whole Building'],
            ['value' => 'bulk-rent-unit', 'label' => 'Bulk Rent Unit'],
            ['value' => 'bulk-sale-unit', 'label' => 'Bulk Sale Unit'],
            ['value' => 'villa', 'label' => 'Villa'],
            ['value' => 'land', 'label' => 'Land'],
            ['value' => 'farm', 'label' => 'Farm'],
        ];

        if ($category === 'residential') {
            return $residential_types;
        } elseif ($category === 'commercial') {
            return $commercial_types;
        }

        // Return all unique types if no category specified
        $all_types = array_merge($residential_types, $commercial_types);
        $unique_types = [];
        $seen = [];
        foreach ($all_types as $type) {
            if (!isset($seen[$type['value']])) {
                $unique_types[] = $type;
                $seen[$type['value']] = true;
            }
        }
        return $unique_types;
    }

    /**
     * Get unit types
     * @return array
     */
    public function get_unit_types()
    {
        return [
            ['value' => 'Studio', 'label' => 'Studio'],
            ['value' => '1BR', 'label' => '1BR'],
            ['value' => '2BR', 'label' => '2BR'],
            ['value' => '3BR', 'label' => '3BR'],
            ['value' => '4BR', 'label' => '4BR'],
            ['value' => '5BR+', 'label' => '5BR+'],
        ];
    }

    /**
     * Get property statuses
     * @return array
     */
    public function get_property_statuses()
    {
        return [
            ['value' => 'Available', 'label' => 'Available'],
            ['value' => 'Sold', 'label' => 'Sold'],
            ['value' => 'Reserved', 'label' => 'Reserved'],
        ];
    }

    /**
     * Get property purposes
     * @return array
     */
    public function get_purposes()
    {
        return [
            ['value' => 'For Sale', 'label' => 'For Sale'],
            ['value' => 'For Rent', 'label' => 'For Rent'],
        ];
    }

    /**
     * Get property attachments
     * @param  integer $property_id
     * @return array
     */
    public function get_property_attachments($property_id)
    {
        $this->db->where('rel_id', $property_id);
        $this->db->where('rel_type', 'property');
        $this->db->order_by('dateadded', 'desc');

        return $this->db->get(db_prefix() . 'files')->result_array();
    }

    /**
     * Delete property attachment
     * @param  integer $id attachment id
     * @return boolean
     */
    public function delete_property_attachment($id)
    {
        $attachment = $this->get_property_attachment($id);
        $deleted = false;

        if ($attachment) {
            if (empty($attachment->external)) {
                unlink(get_upload_path_by_type('property') . $attachment->rel_id . '/' . $attachment->file_name);
            }
            $this->db->where('id', $attachment->id);
            $this->db->delete(db_prefix() . 'files');
            if ($this->db->affected_rows() > 0) {
                $deleted = true;
                log_activity('Property Attachment Deleted [PropertyID: ' . $attachment->rel_id . ']');
            }

            if (is_dir(get_upload_path_by_type('property') . $attachment->rel_id)) {
                // Check if no attachments left, so we can delete the folder also
                $other_attachments = list_files(get_upload_path_by_type('property') . $attachment->rel_id);
                if (count($other_attachments) == 0) {
                    // okey only index.html so we can delete the folder also
                    delete_dir(get_upload_path_by_type('property') . $attachment->rel_id);
                }
            }
        }

        return $deleted;
    }

    /**
     * Get single property attachment
     * @param  integer $id attachment id
     * @return object
     */
    public function get_property_attachment($id)
    {
        $this->db->where('id', $id);
        return $this->db->get(db_prefix() . 'files')->row();
    }
}
