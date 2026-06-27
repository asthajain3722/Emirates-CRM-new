<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . 'libraries/import/App_import.php');

class Import_properties extends App_import
{
    protected $notImportableFields = [
        'id',
        'dateadded',
        'addedfrom',
        'last_updated',
        // 'architecture_images',
        'lobby_images',
        'interior_images',
        'property_access',
        "location",
        'bayut_location',
    ];

    public function __construct()
    {
        parent::__construct();

        // Add import guidelines for JSON fields
        $this->addImportGuidelinesInfo(
            '<b>payment_plans</b>: Enter as JSON array. Example: [{"plan_name":"Plan A","EOI":"10000","condition":"On booking","steps":[{"percentage":10,"description":"On booking"},{"percentage":90,"description":"On completion"}]}]',
            true
        );

        $this->addImportGuidelinesInfo(
            '<b>Amenities</b>: Enter as a <b>JSON array</b>.
    Each amenity object may include <b>name</b>, <b>image_url</b>, and <b>description</b>.
    The <b>image_url</b> must be a <b>JSON-encoded image URL string</b>.
   
    <b>Example:</b>
    [{"name":"Swimming Pool","image_url":"https:\/\/example.com\/pool.jpg","description":"Olympic size pool"},{"name":"Gym","image_url":"https:\/\/example.com\/gym.jpg","description":"Fully equipped"}]',
            true
        );

        $this->addImportGuidelinesInfo(
            '<b>Image fields</b> (thumbnail, master_plan_image):
    Enter full image URLs.
    <br>
    <ul>
        <li><b>thumbnail</b> and <b>master_plan_image</b>: Single image URL (string)</li>
        <li><b>architecture_images</b>: Enter as <b>JSON-encoded array of image URL strings</b></li>
    </ul>
    <b>Example (multiple images):</b> 
    ["https:\/\/example.com\/img1.jpg","https:\/\/example.com\/img2.jpg"]'

        );


        $this->addImportGuidelinesInfo(
            '<b>latitude/longitude</b>: Enter decimal values (e.g., 25.19714700 for latitude, 55.27437800 for longitude).'
        );

        $this->addImportGuidelinesInfo(
            '<b>purpose</b>: Valid values are "For Sale" or "For Rent".'
        );

        $this->addImportGuidelinesInfo(
            '<b>property_type</b>: Valid values for Residential: apartment, villa, townhouse, penthouse, duplex, compound, hotel-apartment, bungalow, full-floor, half-floor, whole-building, bulk-rent-unit, bulk-sale-unit, land. For Commercial: office-space, retail, shop, showroom, warehouse, factory, labor-camp, staff-accommodation, business-center, co-working-space, farm.'
        );

        $this->addImportGuidelinesInfo(
            '<b>category</b>: Valid values are "residential" or "commercial".'
        );

        $this->addImportGuidelinesInfo(
            '<b>listing_type</b>: Valid values are "Off-plan" or "Secondary".'
        );

        $this->addImportGuidelinesInfo(
            '<b>property_status</b>: Valid values are "Available", "Sold", or "Reserved".'
        );

        $this->addImportGuidelinesInfo(
            '<b>unit_type</b>: Valid values are "Studio", "1BR", "2BR", "3BR", "4BR", or "5BR+".'
        );

        $this->addImportGuidelinesInfo(
            '<b>description</b> and <b>near_by_locations</b>: These fields support HTML content.'
        );

        $this->addImportGuidelinesInfo(
            '<b>furnishing</b>: Valid values are "furnished", "unfurnished", or "semi-furnished".'
        );

        $this->addImportGuidelinesInfo(
            '<b>parking_availability</b>: Enter 1 for yes, 0 for no (or leave empty for no).'
        );

        $this->addImportGuidelinesInfo(
            '<b>bedrooms</b> and <b>bathrooms</b>: Enter numeric values (e.g., 3 for 3 bedrooms).'
        );

        $this->addImportGuidelinesInfo(
            '<b>trakheesi_permit_number</b>: Optional text field for Bayut transfer.'
        );

        $this->addImportGuidelinesInfo(
            '<b>rent_duration</b>: Valid values are "yearly", "monthly", "weekly", or "daily". Required only when purpose is "For Rent".'
        );

        $this->addImportGuidelinesInfo(
            '<b>permit_type</b>, <b>permit_number</b>, <b>license_number</b>: Optional DLD compliance fields for Property Finder/Bayut publishing in Dubai.'
        );

        $this->addImportGuidelinesInfo(
            '<b>email</b>: Required owner/contact email address (e.g., contact@developer.com).'
        );

        $this->addImportGuidelinesInfo(
            '<b>owner_phone_1</b>: Required owner/contact phone number (e.g., +971 XX XXX XXXX).'
        );

        $this->addImportGuidelinesInfo(
            '<b>owner_phone_2</b>: Optional second owner phone number.'
        );

        $this->addImportGuidelinesInfo(
            '<b>remarks</b>: Optional text field for additional notes or comments about the property.'
        );

        $this->addImportGuidelinesInfo(
            '<b>bayut_property_type</b>: Optional Bayut category slug (e.g., "apartment", "villa", "townhouse"). Used when publishing to Bayut portal.'
        );

        $this->addImportGuidelinesInfo(
            '<b>bayut_amenities</b>: Optional JSON array of Bayut amenity IDs. Example: ["1","5","12"]. Used when publishing to Bayut portal.'
        );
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
                $insert[$databaseFields[$i]] = $row[$i];
            }

            $insert = $this->trimInsertValues($insert);

            if (count($insert) > 0) {
                // Check if property_reference already exists
                if (isset($insert['property_reference']) && !empty($insert['property_reference'])) {
                    $this->ci->db->where('property_reference', $insert['property_reference']);
                    $exists = $this->ci->db->count_all_results(db_prefix() . 'properties');
                    if ($exists > 0) {
                        continue;
                    }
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
                    $insert['assigned_agent'] = get_staff_user_id();

                    // Handle handover_date
                    if (isset($insert['handover_date']) && !empty($insert['handover_date'])) {
                        $insert['handover_date'] = to_sql_date($insert['handover_date']);
                    } else {
                        $insert['handover_date'] = null;
                    }

                    // Handle latitude/longitude
                    if (isset($insert['latitude']) && $insert['latitude'] !== '') {
                        $insert['latitude'] = floatval($insert['latitude']);
                    } else {
                        $insert['latitude'] = null;
                    }

                    if (isset($insert['longitude']) && $insert['longitude'] !== '') {
                        $insert['longitude'] = floatval($insert['longitude']);
                    } else {
                        $insert['longitude'] = null;
                    }

                    // Handle description - support HTML
                    if (isset($insert['description'])) {
                        $insert['description'] = html_purify($insert['description']);
                    }

                    // Handle near_by_locations - support HTML
                    if (isset($insert['near_by_locations'])) {
                        $insert['near_by_locations'] = html_purify($insert['near_by_locations']);
                    }

                    // Handle payment_plans - validate JSON
                    if (isset($insert['payment_plans']) && !empty($insert['payment_plans'])) {
                        $decoded = json_decode($insert['payment_plans'], true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $insert['payment_plans'] = json_encode($decoded);
                        } else {
                            // Invalid JSON, set to empty array
                            $insert['payment_plans'] = '[]';
                        }
                    } else {
                        $insert['payment_plans'] = '[]';
                    }

                    // Handle amenities - validate JSON
                    if (isset($insert['amenities']) && !empty($insert['amenities'])) {
                        $decoded = json_decode($insert['amenities'], true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $insert['amenities'] = json_encode($decoded);
                        } else {
                            // Invalid JSON, set to empty array
                            $insert['amenities'] = '[]';
                        }
                    } else {
                        $insert['amenities'] = '[]';
                    }

                    // Handle furnishing - validate allowed values
                    if (isset($insert['furnishing'])) {
                        $allowed_furnishing = ['furnished', 'unfurnished', 'semi-furnished'];
                        $insert['furnishing'] = strtolower(trim($insert['furnishing']));
                        if (!in_array($insert['furnishing'], $allowed_furnishing)) {
                            $insert['furnishing'] = null;
                        }
                    }

                    // Handle parking_availability - normalize to 0 or 1
                    if (isset($insert['parking_availability'])) {
                        $insert['parking_availability'] = (int) $insert['parking_availability'] === 1 ? 1 : 0;
                    } else {
                        $insert['parking_availability'] = 0;
                    }

                    // Handle bedrooms - normalize to integer or null
                    if (isset($insert['bedrooms']) && $insert['bedrooms'] !== '') {
                        $insert['bedrooms'] = (int) $insert['bedrooms'];
                    } else {
                        $insert['bedrooms'] = null;
                    }

                    // Handle bathrooms - normalize to integer or null
                    if (isset($insert['bathrooms']) && $insert['bathrooms'] !== '') {
                        $insert['bathrooms'] = (int) $insert['bathrooms'];
                    } else {
                        $insert['bathrooms'] = null;
                    }

                    // Handle rent_duration - validate allowed values and only when purpose is For Rent
                    if (isset($insert['rent_duration'])) {
                        $allowed_rent_duration = ['yearly', 'monthly', 'weekly', 'daily'];
                        $insert['rent_duration'] = strtolower(trim($insert['rent_duration']));

                        // Only keep rent_duration if purpose is For Rent and value is valid
                        if (isset($insert['purpose']) && $insert['purpose'] === 'For Rent') {
                            if (!in_array($insert['rent_duration'], $allowed_rent_duration)) {
                                $insert['rent_duration'] = 'monthly'; // Default to monthly if invalid
                            }
                        } else {
                            // If purpose is not For Rent, ignore rent_duration
                            $insert['rent_duration'] = null;
                        }
                    } else {
                        // If not provided and purpose is For Rent, default to monthly
                        if (isset($insert['purpose']) && $insert['purpose'] === 'For Rent') {
                            $insert['rent_duration'] = 'monthly';
                        } else {
                            $insert['rent_duration'] = null;
                        }
                    }

                    // Handle bayut_property_type - just a slug string
                    if (isset($insert['bayut_property_type'])) {
                        $insert['bayut_property_type'] = trim($insert['bayut_property_type']);
                        if (empty($insert['bayut_property_type'])) {
                            $insert['bayut_property_type'] = null;
                        }
                    }

                    // Handle bayut_amenities - validate JSON array
                    if (isset($insert['bayut_amenities']) && !empty($insert['bayut_amenities'])) {
                        $decoded = json_decode($insert['bayut_amenities'], true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $insert['bayut_amenities'] = json_encode($decoded);
                        } else {
                            $insert['bayut_amenities'] = null;
                        }
                    } else {
                        $insert['bayut_amenities'] = null;
                    }

                    $this->ci->db->insert(db_prefix() . 'properties', $insert);
                    $id = $this->ci->db->insert_id();
                } else {
                    $this->simulationData[$rowNumber] = $insert;
                }

                $this->handleCustomFieldsInsert($id, $row, $i, $rowNumber, 'properties');
            }

            if ($this->isSimulation() && $rowNumber >= $this->maxSimulationRows) {
                break;
            }
        }
    }

    protected function requiredColumns()
    {
        return [
            'property_type',
            'property_status',
            'email',
            'owner_phone_1',
        ];
    }

    // Sample data format methods for each field

    protected function property_type_formatSampleData()
    {
        return 'bulk-rent-unit';
    }

    protected function purpose_formatSampleData()
    {
        return 'For Sale';
    }

    protected function developer_formatSampleData()
    {
        return 'Emaar Properties';
    }

    protected function owner_name_formatSampleData()
    {
        return 'John Smith';
    }

    protected function project_name_formatSampleData()
    {
        return 'Creek Beach Residences';
    }

    protected function property_reference_formatSampleData()
    {
        return 'PROP-2026-001';
    }

    protected function unit_type_formatSampleData()
    {
        return '2BR';
    }

    protected function price_formatSampleData()
    {
        return '1850000';
    }

    protected function area_formatSampleData()
    {
        return '1345.60';
    }

    // protected function location_formatSampleData()
    // {
    //     return 'Dubai Creek Harbour';
    // }

    protected function latitude_formatSampleData()
    {
        return '25.19714700';
    }

    protected function longitude_formatSampleData()
    {
        return '55.27437800';
    }

    protected function handover_date_formatSampleData()
    {
        return date('Y-m-d', strtotime('+2 years'));
    }

    protected function property_status_formatSampleData()
    {
        return 'Available';
    }

    protected function assigned_agent_formatSampleData()
    {
        return '1';
    }

    protected function thumbnail_formatSampleData()
    {
        return '';
    }
    protected function architecture_images_formatSampleData()
    {
        return '';
    }

    protected function master_plan_image_formatSampleData()
    {
        return '';
    }

    protected function description_formatSampleData()
    {
        return 'Modern 2-bedroom apartment with creek views, premium finishes.';
    }

    protected function youtube_video_link_formatSampleData()
    {
        return 'https://www.youtube.com/watch?v=example';
    }

    protected function near_by_locations_formatSampleData()
    {
        return 'Dubai Mall - 5 min, Metro Station - 3 min';
    }

    protected function payment_plans_formatSampleData()
    {
        return '';
    }

    protected function amenities_formatSampleData()
    {
        return '';
    }

    protected function furnishing_formatSampleData()
    {
        return 'furnished';
    }

    protected function parking_availability_formatSampleData()
    {
        return '1';
    }

    protected function bedrooms_formatSampleData()
    {
        return '2';
    }

    protected function bathrooms_formatSampleData()
    {
        return '2';
    }

    protected function trakheesi_permit_number_formatSampleData()
    {
        return 'TRK123456';
    }

    protected function rent_duration_formatSampleData()
    {
        return 'monthly';
    }

    protected function category_formatSampleData()
    {
        return 'residential';
    }

    protected function listing_type_formatSampleData()
    {
        return 'Off-plan';
    }

    protected function permit_type_formatSampleData()
    {
        return '';
    }

    protected function permit_number_formatSampleData()
    {
        return '';
    }

    protected function license_number_formatSampleData()
    {
        return '';
    }

    protected function email_formatSampleData()
    {
        return 'contact@example.com';
    }

    protected function owner_phone_1_formatSampleData()
    {
        return '+971 50 123 4567';
    }

    protected function owner_phone_2_formatSampleData()
    {
        return '+971 4 123 4567';
    }

    protected function remarks_formatSampleData()
    {
        return 'Additional notes or special conditions for this property';
    }

    protected function bayut_property_type_formatSampleData()
    {
        return 'apartment';
    }

    protected function bayut_amenities_formatSampleData()
    {
        return '';
    }

    protected function failureRedirectURL()
    {
        return admin_url('properties/import');
    }

    private function getTableRowDataText($fieldName = null)
    {
        if (!$fieldName) {
            return $this->sampleDataText;
        }

        $customFormatSampleDataMethod = $fieldName . '_formatSampleData';
        // Only for database fields
        if (method_exists($this, $customFormatSampleDataMethod)) {
            return $this->{$customFormatSampleDataMethod}();
        }

        return $this->sampleDataText;
    }
    public function createSampleTableHtml($simulation = false)
    {
        $totalFields = 0;
        $allFields = [];
        $dbFieldKeys = [];

        $table = '<div class="table-responsive no-dt">';
        $table .= '<table class="table table-hover table-bordered no-mtop">';
        $table .= '<thead>';
        $table .= '<tr>';

        foreach ($this->getImportableDatabaseFields() as $key => $field) {
            array_push($allFields, $field);
            $dbFieldKeys[$key] = $field;

            $table .= '<th class="bold database_field_' . $field . '" style="white-space: nowrap;">';
            if (in_array($field, $this->getRequiredFields())) {
                $table .= '<span class="text-danger">*</span> ';
            }
            $table .= $this->formatFieldNameForHeading($field);

            // Only for database fields
            if (method_exists($this, 'afterSampleTableHeadingText')) {
                $table .= $this->afterSampleTableHeadingText($field);
            }
            $table .= '</th>';
        }

        foreach ($this->getCustomFields() as $field) {
            array_push($allFields, $field['name']);
            $table .= '<th class="bold custom_field_' . $field['id'] . '">';
            $table .= $field['name'];
            $table .= '</th>';
        }

        $totalFields = count($allFields);

        $table .= '</tr>';
        $table .= '</thead>';
        $table .= '<tbody>';

        if ($simulation == false) {
            for ($i = 0; $i < 1; $i++) {
                $table .= '<tr>';
                for ($x = 0; $x < $totalFields; $x++) {
                    $sampleDataText = $this->getTableRowDataText(isset($dbFieldKeys[$x]) ? $dbFieldKeys[$x] : null);

                    $table .= '<td>' . $sampleDataText . '</td>';
                }
                $table .= '</tr>';
            }
        } else {
            $simulationData = $this->getSimulationData();

            $totalSimulationRows = count($simulationData);
            for ($i = 0; $i < $totalSimulationRows; $i++) {
                $table .= '<tr>';
                for ($x = 0; $x < $totalFields; $x++) {
                    if (!isset($simulationData[$i][$allFields[$x]])) {
                        $table .= '<td>/</td>';
                    } else {
                        $table .= '<td>' . $simulationData[$i][$allFields[$x]] . '</td>';
                    }
                }
                $table .= '</tr>';
            }
        }
        $table .= '</tbody>';
        $table .= '</table>';
        $table .= '</div>';

        return $table;
    }
}
