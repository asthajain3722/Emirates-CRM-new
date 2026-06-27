<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . 'libraries/import/App_import.php');

class Import_db_leads extends App_import
{
    protected $notImportableFields = [];

    protected $requiredFields = ['full_name', 'mobile_number'];

    public function __construct()
    {
        $this->notImportableFields = hooks()->apply_filters('not_importable_db_leads_fields', [
            'id',
            'dateadded',
            'last_status_change',
            'addedfrom',
            'is_public',
            'last_db_lead_status',
            'hash',
            'campaign_id',
            'assigned'
        ]);

        $this->addImportGuidelinesInfo('The CSV file should match the sample format provided.');
        $this->addImportGuidelinesInfo('If you use the Custom fields column, it must be a valid JSON array (example: [{"key":"Parking Spaces","value":"2"}]). When placing JSON in CSV, wrap the value in quotes to avoid breaking the CSV columns.');
        $this->addImportGuidelinesInfo('Duplicate mobile numbers and email addresses will be ignored.');

        parent::__construct();
    }

    public function perform()
    {
        $this->initialize();

        $databaseFields = $this->getImportableDatabaseFields();
        $totalDatabaseFields = count($databaseFields);

        foreach ($this->getRows() as $rowNumber => $row) {
            $insert = [];
            for ($i = 0; $i < $totalDatabaseFields; $i++) {
                $row[$i] = $this->checkNullValueAddedByUser($row[$i]);

                if ($databaseFields[$i] == 'full_name' && empty($row[$i])) {
                    $row[$i] = '/';
                }

                $insert[$databaseFields[$i]] = $row[$i];
            }

            $insert = $this->trimInsertValues($insert);

            if (count($insert) > 0) {
                if ($this->isDuplicateDbLead($insert)) {
                    continue;
                }

                $this->incrementImported();

                $id = null;

                if (!$this->isSimulation()) {
                    if (!isset($insert['dateadded'])) {
                        $insert['dateadded'] = date('Y-m-d H:i:s');
                    }

                    if (!isset($insert['addedfrom'])) {
                        $insert['addedfrom'] = get_staff_user_id();
                    }

                    $insert['status'] = $this->ci->input->post('status');

                    if (!isset($insert['is_public'])) {
                        $insert['is_public'] = 0;
                    }

                    // Generate hash
                    $insert['hash'] = app_generate_hash();

                    // Assign to currently logged-in user and set campaign_id to 0
                    $insert['assigned'] = get_staff_user_id();
                    $insert['campaign_id'] = 0;

                    // Validate and clean new field data types
                    if (isset($insert['bedroom']) && !empty($insert['bedroom'])) {
                        $insert['bedroom'] = (int) $insert['bedroom'];
                    }

                    if (isset($insert['developer_id']) && !empty($insert['developer_id'])) {
                        $insert['developer_id'] = (int) $insert['developer_id'];
                    }

                    if (isset($insert['project_id']) && !empty($insert['project_id'])) {
                        $insert['project_id'] = (int) $insert['project_id'];
                    }

                    // Validate developer-project relationship
                    if (!empty($insert['project_id']) && !empty($insert['developer_id'])) {
                        $this->ci->db->where('id', $insert['project_id']);
                        $project = $this->ci->db->get(db_prefix() . 'db_leads_projects')->row();

                        // If project doesn't belong to the specified developer, clear the project
                        if ($project && $project->developer_id != $insert['developer_id']) {
                            unset($insert['project_id']);
                        }
                    }

                    // Validate custom_fields JSON
                    if (isset($insert['custom_fields']) && !empty($insert['custom_fields'])) {
                        // Check if it's already valid JSON
                        $decoded = json_decode($insert['custom_fields'], true);
                        if (json_last_error() !== JSON_ERROR_NONE) {
                            // Invalid JSON, skip this field
                            unset($insert['custom_fields']);
                        }
                    }

                    $this->ci->db->insert(db_prefix() . 'db_leads', $insert);
                    $id = $this->ci->db->insert_id();
                } else {
                    $this->simulationData[$rowNumber] = $insert;
                }

                $this->handleCustomFieldsInsert($id, $row, $i, $rowNumber, 'db_leads');
            }

            if ($this->isSimulation() && $rowNumber >= $this->maxSimulationRows) {
                break;
            }
        }
    }

    protected function email_formatSampleData()
    {
        return uniqid() . '@example.com';
    }

    protected function mobile_number_formatSampleData()
    {
        return '971501234567';
    }

    protected function full_name_formatSampleData()
    {
        return 'John Doe';
    }

    protected function country_formatSampleData()
    {
        return '1'; // UAE country ID
    }

    protected function language_formatSampleData()
    {
        return 'english';
    }

    protected function area_formatSampleData()
    {
        return 'Dubai Marina';
    }

    protected function city_formatSampleData()
    {
        return 'Dubai';
    }

    protected function observer_formatSampleData()
    {
        return 'John Smith';
    }

    protected function bedroom_formatSampleData()
    {
        return '2';
    }

    protected function unit_type_formatSampleData()
    {
        // Get first available unit type
        $unit_type = $this->ci->db->select('name')->get(db_prefix() . 'db_leads_unit_types')->row();
        return $unit_type ? $unit_type->name : 'Apartment';
    }

    protected function unit_number_formatSampleData()
    {
        return 'A-101';
    }

    protected function developer_id_formatSampleData()
    {
        // Get first available developer ID
        $developer = $this->ci->db->select('id')->get(db_prefix() . 'db_leads_developers')->row();
        return $developer ? $developer->id : '1';
    }

    protected function project_id_formatSampleData()
    {
        // Get first available project ID
        $project = $this->ci->db->select('id')->get(db_prefix() . 'db_leads_projects')->row();
        return $project ? $project->id : '1';
    }

    protected function custom_fields_formatSampleData()
    {
        return '';
    }

    protected function budget_formatSampleData()
    {
        return '50000';
    }

    protected function source_formatSampleData()
    {
        return '1';
    }

    protected function status_formatSampleData()
    {
        // Get first available status ID
        $status = $this->ci->db->select('id')->get(db_prefix() . 'db_leads_status')->row();
        return $status ? $status->id : '1';
    }

    protected function property_status_formatSampleData()
    {
        return 'off-plan';
    }

    protected function location_preference_formatSampleData()
    {
        return 'Dubai Marina';
    }

    protected function notes_formatSampleData()
    {
        return 'Sample lead notes';
    }

    protected function failureRedirectURL()
    {
        return admin_url('db_leads/import');
    }

    private function isDuplicateDbLead($data)
    {
        $validationFields = json_decode(get_option('db_lead_unique_validation'), true);

        if (!is_array($validationFields) || empty($validationFields)) {
            return false;
        }

        $checkMobile = in_array('mobile_number', $validationFields, true);
        $checkEmail = in_array('email', $validationFields, true);

        if ($checkMobile && isset($data['mobile_number']) && $data['mobile_number'] != '') {
            if (total_rows(db_prefix() . 'db_leads', ['mobile_number' => $data['mobile_number']]) > 0) {
                return true;
            }
        }

        if ($checkEmail && isset($data['email']) && $data['email'] != '') {
            if (total_rows(db_prefix() . 'db_leads', ['email' => $data['email']]) > 0) {
                return true;
            }
        }

        return false;
    }
}
