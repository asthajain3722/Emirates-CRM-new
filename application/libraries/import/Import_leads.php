<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . 'libraries/import/App_import.php');

class Import_leads extends App_import
{
    private $uniqueValidationFields = [];

    protected $notImportableFields = [];

    protected $requiredFields = ['name'];

    public function __construct()
    {
        $this->notImportableFields = hooks()->apply_filters('not_importable_leads_fields', ['id', 'source', 'assigned', 'status', 'dateadded', 'last_status_change', 'addedfrom', 'leadorder', 'date_converted', 'lost', 'junk', 'is_imported_from_email_integration', 'email_integration_uid', 'is_public', 'dateassigned', 'client_id', 'lastcontact', 'last_lead_status', 'from_form_id', 'default_language', 'hash']);

        $uniqueValidationFields = json_decode(get_option('lead_unique_validation'));
        if (count($uniqueValidationFields) > 0) {
            $this->uniqueValidationFields = $uniqueValidationFields;
            $message                      = '';
            foreach ($uniqueValidationFields as $key => $field) {
                if ($key === 0) {
                    $message .= 'Based on your leads <b class="text-danger">unique validation</b> configured <a href="' . admin_url('settings?group=leads#unique_validation_wrapper') . '" target="_blank">options</a>, the lead <b>won\'t</b> be imported if:<br />';
                }

                $message .= '<br />&nbsp;&nbsp;&nbsp; - Lead <b>' . $field . '</b> already exists OR';
            }

            if ($message != '') {
                $message = substr($message, 0, -3);
            }

            $message .= '<br /><br />If you still want to import all leads, uncheck all unique validation field';

            $this->addImportGuidelinesInfo($message);
            $this->addImportGuidelinesInfo('If you use the Custom fields column, it must be a valid JSON array (example: [{"key":"Parking Spaces","value":"2"}]). When placing JSON in CSV, wrap the value in quotes to avoid breaking the CSV columns.');
        }

        parent::__construct();
    }

    public function perform()
    {
        $this->initialize();

        $databaseFields      = $this->getImportableDatabaseFields();
        $totalDatabaseFields = count($databaseFields);

        foreach ($this->getRows() as $rowNumber => $row) {
            $insert = [];
            for ($i = 0; $i < $totalDatabaseFields; $i++) {
                $row[$i] = $this->checkNullValueAddedByUser($row[$i]);

                if ($databaseFields[$i] == 'name' && empty($row[$i])) {
                    $row[$i] = '/';
                } elseif ($databaseFields[$i] == 'country') {
                    $row[$i] = $this->countryValue($row[$i]);
                }

                $insert[$databaseFields[$i]] = $row[$i];
            }

            $insert = $this->trimInsertValues($insert);

            if (count($insert) > 0) {
                // Validate and clean bedroom field
                if (isset($insert['bedroom']) && !empty($insert['bedroom']) && !is_numeric($insert['bedroom'])) {
                    unset($insert['bedroom']);
                }

                // Validate developer_id exists
                if (isset($insert['developer_id']) && !empty($insert['developer_id'])) {
                    if (!is_numeric($insert['developer_id'])) {
                        unset($insert['developer_id']);
                    } else {
                        $this->ci->load->model('db_leads_model');
                        $developer = $this->ci->db_leads_model->get_developer($insert['developer_id']);
                        if (!$developer) {
                            unset($insert['developer_id']);
                        }
                    }
                }

                // Validate project_id exists
                if (isset($insert['project_id']) && !empty($insert['project_id'])) {
                    if (!is_numeric($insert['project_id'])) {
                        unset($insert['project_id']);
                    } else {
                        if (!isset($this->ci->db_leads_model)) {
                            $this->ci->load->model('db_leads_model');
                        }
                        $project = $this->ci->db_leads_model->get_project($insert['project_id']);
                        if (!$project) {
                            unset($insert['project_id']);
                        }
                    }
                }

                // Validate custom_fields JSON
                if (isset($insert['custom_fields']) && !empty($insert['custom_fields'])) {
                    $decoded = json_decode($insert['custom_fields'], true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        unset($insert['custom_fields']);
                    }
                }

                // Validate developer-project relationship
                if (!empty($insert['developer_id']) && !empty($insert['project_id'])) {
                    if (!isset($this->ci->db_leads_model)) {
                        $this->ci->load->model('db_leads_model');
                    }
                    $project = $this->ci->db_leads_model->get_project($insert['project_id']);
                    if ($project && $project->developer_id != $insert['developer_id']) {
                        // Project doesn't belong to developer, clear it
                        unset($insert['project_id']);
                    }
                }

                if ($this->isDuplicateLead($insert)) {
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
                    $insert['source'] = $this->ci->input->post('source');

                    if ($this->ci->input->post('responsible')) {
                        $insert['assigned'] = $this->ci->input->post('responsible');
                    }

                    $tags = '';
                    if (isset($insert['tags']) || is_null($insert['tags'])) {
                        if (!is_null($insert['tags'])) {
                            $tags = $insert['tags'];
                        }
                        unset($insert['tags']);
                    }

                    $this->ci->db->insert(db_prefix() . 'leads', $insert);
                    $id = $this->ci->db->insert_id();

                    if ($id) {
                        handle_tags_save($tags, $id, 'lead');
                    }
                } else {
                    $this->simulationData[$rowNumber] = $this->formatValuesForSimulation($insert);
                }

                $this->handleCustomFieldsInsert($id, $row, $i, $rowNumber, 'leads');
            }

            if ($this->isSimulation() && $rowNumber >= $this->maxSimulationRows) {
                break;
            }
        }
    }

    protected function tags_formatSampleData()
    {
        return 'tag1,tag2';
    }

    public function formatFieldNameForHeading($field)
    {
        if (strtolower($field) == 'title') {
            return 'Position';
        }

        return parent::formatFieldNameForHeading($field);
    }

    protected function email_formatSampleData()
    {
        return uniqid() . '@example.com';
    }

    protected function city_formatSampleData()
    {
        return 'Dubai';
    }

    protected function observer_formatSampleData()
    {
        return 'John Doe';
    }

    protected function bedroom_formatSampleData()
    {
        return '2';
    }

    protected function unit_number_formatSampleData()
    {
        return '101';
    }

    protected function unit_type_formatSampleData()
    {
        return 'Apartment';
    }

    protected function property_status_formatSampleData()
    {
        return 'off-plan';
    }

    protected function developer_id_formatSampleData()
    {
        return '1';
    }

    protected function project_id_formatSampleData()
    {
        return '1';
    }

    protected function custom_fields_formatSampleData()
    {
        return '';
    }

    protected function failureRedirectURL()
    {
        return admin_url('leads/import');
    }

    private function isDuplicateLead($data)
    {
        foreach ($this->uniqueValidationFields as $field) {
            if ((isset($data[$field]) && $data[$field] != '')
                && total_rows(db_prefix() . 'leads', [$field => $data[$field]]) > 0) {
                return true;
            }
        }

        return false;
    }

    private function formatValuesForSimulation($values)
    {
        foreach ($values as $column => $val) {
            if ($column == 'country' && !empty($val) && is_numeric($val)) {
                $country = $this->getCountry(null, $val);
                if ($country) {
                    $values[$column] = $country->short_name;
                }
            }
        }

        return $values;
    }

    private function getCountry($search = null, $id = null)
    {
        if ($search) {
            $this->ci->db->where('iso2', $search);
            $this->ci->db->or_where('short_name', $search);
            $this->ci->db->or_where('long_name', $search);
        } else {
            $this->ci->db->where('country_id', $id);
        }

        return  $this->ci->db->get(db_prefix() . 'countries')->row();
    }

    private function countryValue($value)
    {
        if ($value != '') {
            if (!is_numeric($value)) {
                $country = $this->getCountry($value);
                $value   = $country ? $country->country_id : 0;
            }
        } else {
            $value = 0;
        }

        return $value;
    }
}
