<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * ReellySync Controller
 * Syncs properties from Reelly API to local database
 */
class ReellySync extends App_Controller
{
    private $apiBaseUrl = 'https://search-listings-production.up.railway.app/v1/properties';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('properties_model');
    }

    /**
     * Main sync method
     * Accessible via browser or CLI
     */
    public function index()
    {
        $output = [];
        $output[] = '=== Reelly Property Sync Started at ' . date('Y-m-d H:i:s') . ' ===';

        $apiKey = get_option('reelly_api_key_1');

        if (empty($apiKey)) {
            $output[] = 'ERROR: Reelly API key not configured (reelly_api_key_1)';
            $this->outputResults($output);
            return;
        }

        $timestampOption = 'reelly_sync_last_updated_at';
        $lastSyncTimestamp = get_option($timestampOption);

        $totalSynced = 0;
        $totalSkipped = 0;
        $totalErrors = 0;

        $isFirstRun = empty($lastSyncTimestamp);

        // Capture current time before making the API call
        $currentTimestamp = time();

        if ($isFirstRun) {
            $output[] = 'First run detected – fetching latest 5 properties';
            $propertyIds = $this->fetchPropertyIds($apiKey, null, 5);
        } else {
            $output[] = 'Fetching properties updated since: ' . date('Y-m-d H:i:s', $lastSyncTimestamp);
            $propertyIds = $this->fetchPropertyIds($apiKey, $lastSyncTimestamp);
        }

        if ($propertyIds === false) {
            $output[] = 'ERROR: Failed to fetch property list from Reelly API';
            $totalErrors++;
            $this->outputResults($output);
            return;
        }

        $output[] = 'Fetched ' . count($propertyIds) . ' property IDs';

        foreach ($propertyIds as $propertyId) {
            $propertyData = $this->fetchPropertyDetails($apiKey, $propertyId);

            if ($propertyData === false) {
                $output[] = "  ERROR: Failed to fetch details for property ID {$propertyId}";
                $totalErrors++;
                continue;
            }

            $result = $this->processProperty($propertyData);

            if ($result === 'inserted') {
                $totalSynced++;
                $output[] = "  Inserted property: {$propertyData['name']} (ID: {$propertyId})";
            } elseif ($result === 'skipped') {
                $totalSkipped++;
            } else {
                $totalErrors++;
                $output[] = "  ERROR processing property ID {$propertyId}";
            }
        }

        // Update stored timestamp to current time
        $oldValue = get_option($timestampOption);
        update_option($timestampOption, $currentTimestamp);
        $output[] = "Updated {$timestampOption}: '" . ($oldValue ? date('Y-m-d H:i:s', $oldValue) : 'none') . "' -> '" . date('Y-m-d H:i:s', $currentTimestamp) . "'";

        $output[] = "\n=== Summary ===";
        $output[] = "Total Synced: {$totalSynced}";
        $output[] = "Total Skipped: {$totalSkipped}";
        $output[] = "Total Errors: {$totalErrors}";
        $output[] = '=== Sync Completed at ' . date('Y-m-d H:i:s') . " ===\n";

        log_activity('Reelly Property Sync: Synced=' . $totalSynced . ', Skipped=' . $totalSkipped . ', Errors=' . $totalErrors);

        $this->outputResults($output);
    }

    /**
     * AJAX sync method
     * Returns JSON response for frontend consumption
     */
    public function sync_ajax()
    {
        $apiKey = get_option('reelly_api_key_1');

        if (empty($apiKey)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Reelly API key not configured (reelly_api_key_1)',
                ]));
            return;
        }

        $timestampOption = 'reelly_sync_last_updated_at';
        $lastSyncTimestamp = get_option($timestampOption);

        $totalSynced = 0;
        $totalSkipped = 0;
        $totalErrors = 0;
        $details = [];

        // $isFirstRun = empty($lastSyncTimestamp);
        $isFirstRun = true;

        // Capture current time before making the API call
        $currentTimestamp = time();

        if ($isFirstRun) {
            $details[] = 'First run – fetching latest 5 properties';
            $propertyIds = $this->fetchPropertyIds($apiKey, null, 5);
        } else {
            $propertyIds = $this->fetchPropertyIds($apiKey, $lastSyncTimestamp);
        }

        if ($propertyIds === false) {
            $totalErrors++;
            $details[] = 'Failed to fetch property list from Reelly API';
        } else {
            $details[] = 'Fetched ' . count($propertyIds) . ' property IDs';

            foreach ($propertyIds as $propertyId) {
                $propertyData = $this->fetchPropertyDetails($apiKey, $propertyId);

                if ($propertyData === false) {
                    $totalErrors++;
                    $details[] = "Failed to fetch details for property ID {$propertyId}";
                    continue;
                }

                $result = $this->processProperty($propertyData);

                if ($result === 'inserted') {
                    $totalSynced++;
                } elseif ($result === 'skipped') {
                    $totalSkipped++;
                } else {
                    $totalErrors++;
                }
            }

            // Update stored timestamp to current time
            update_option($timestampOption, $currentTimestamp);
        }

        log_activity('Reelly Property Sync (AJAX): Synced=' . $totalSynced . ', Skipped=' . $totalSkipped . ', Errors=' . $totalErrors);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => ($totalErrors < count($details)),
                'total_synced' => $totalSynced,
                'total_skipped' => $totalSkipped,
                'total_errors' => $totalErrors,
                'details' => $details,
                'message' => "Synced: {$totalSynced}, Skipped: {$totalSkipped}, Errors: {$totalErrors}",
            ]));
    }

    /**
     * AJAX search endpoint
     * Searches Reelly API by query string and returns matching properties
     * with flag indicating whether they already exist in the DB
     */
    public function search_ajax()
    {
        $apiKey = get_option('reelly_api_key_1');

        if (empty($apiKey)) {
            echo json_encode(['success' => false, 'message' => 'Reelly API key not configured']);
            return;
        }

        $query = $this->input->get('q');

        if (empty(trim($query))) {
            echo json_encode(['success' => true, 'items' => []]);
            return;
        }

        $url = $this->apiBaseUrl . '?' . http_build_query([
            'search_query' => $query,
            'per_page' => 20,
        ]);

        $response = $this->makeApiRequest($apiKey, $url);

        if ($response === false) {
            echo json_encode(['success' => false, 'message' => 'Failed to reach Reelly API']);
            return;
        }

        $data = json_decode($response, true);

        if (!is_array($data) || !isset($data['items'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid response from Reelly API']);
            return;
        }

        $items = [];
        foreach ($data['items'] as $item) {
            $reellyId = $item['id'] ?? null;
            $alreadyAdded = false;
            if ($reellyId) {
                $this->db->where('property_reference', 'REELLY-' . $reellyId);
                $exists = $this->db->get(db_prefix() . 'properties')->row();
                $alreadyAdded = ($exists !== null);
            }
            $items[] = [
                'id' => $reellyId,
                'name' => $item['name'] ?? '',
                'developer' => $item['developer'] ?? '',
                'area' => $item['area'] ?? '',
                'already_added' => $alreadyAdded,
            ];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'items' => $items]));
    }

    /**
     * AJAX add-single endpoint
     * Fetches a single property by Reelly ID, maps it and inserts into DB
     */
    public function add_single_ajax()
    {
        $apiKey = get_option('reelly_api_key_1');

        if (empty($apiKey)) {
            echo json_encode(['success' => false, 'message' => 'Reelly API key not configured']);
            return;
        }

        $reellyId = intval($this->input->post('reelly_id'));

        if (!$reellyId) {
            echo json_encode(['success' => false, 'message' => 'Invalid property ID']);
            return;
        }

        // Check duplicate
        $this->db->where('property_reference', 'REELLY-' . $reellyId);
        $exists = $this->db->get(db_prefix() . 'properties')->row();
        if ($exists) {
            echo json_encode(['success' => false, 'message' => 'Property already exists in your database']);
            return;
        }

        $propertyData = $this->fetchPropertyDetails($apiKey, $reellyId);

        if ($propertyData === false) {
            echo json_encode(['success' => false, 'message' => 'Failed to fetch property details from Reelly API']);
            return;
        }

        $mapped = $this->mapPropertyData($propertyData);
        $insertedId = $this->properties_model->add($mapped);

        if (!$insertedId) {
            log_activity('Reelly Sync: Failed to insert single property ID ' . $reellyId);
            echo json_encode(['success' => false, 'message' => 'Failed to save property to database']);
            return;
        }

        log_activity('Reelly Sync: Manually added property ID ' . $reellyId . ' as DB ID ' . $insertedId);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'Property "' . ($propertyData['name'] ?? $reellyId) . '" added successfully',
                'db_id' => $insertedId,
                'reelly_id' => $reellyId,
            ]));
    }

    /**
     * Fetch property IDs from the Reelly listing endpoint
     * On first run (no lastSyncTimestamp), fetches without updated_at param, limited to $limit
     * On subsequent runs, uses stored timestamp as range start and current time as range end
     *
     * @param string   $apiKey
     * @param int|null $lastSyncTimestamp  Unix timestamp of last sync (null on first run)
     * @param int|null $limit             Max properties to fetch (first run)
     * @return array|false  Array of property IDs or false on failure
     */
    private function fetchPropertyIds($apiKey, $lastSyncTimestamp = null, $limit = null)
    {
        $allIds = [];
        $page = 1;
        $perPage = 5;

        do {
            $params = [
                'page' => $page,
                'per_page' => $perPage,
            ];

            // Build updated_at range filter for subsequent runs
            if ($lastSyncTimestamp !== null) {
                $fromMs = intval($lastSyncTimestamp) * 1000;
                $toMs = time() * 1000;
                $params['updated_at'] = $fromMs . '-' . $toMs;
            }

            $url = $this->apiBaseUrl . '?' . http_build_query($params);
            $response = $this->makeApiRequest($apiKey, $url);

            if ($response === false) {
                return false;
            }

            $data = json_decode($response, true);

            if (!is_array($data) || !isset($data['items'])) {
                log_activity('Reelly Sync: Invalid JSON response from listing endpoint');
                return false;
            }

            foreach ($data['items'] as $item) {
                if (isset($item['id'])) {
                    $allIds[] = $item['id'];
                }
            }

            // If this is a first-run limited fetch, stop after getting enough
            if ($limit !== null && count($allIds) >= $limit) {
                $allIds = array_slice($allIds, 0, $limit);
                break;
            }

            $hasNext = isset($data['pagination']['has_next']) ? $data['pagination']['has_next'] : false;
            $page++;

        } while ($hasNext);

        return $allIds;
    }

    /**
     * Fetch property details by ID
     *
     * @param string $apiKey
     * @param int    $propertyId
     * @return array|false
     */
    private function fetchPropertyDetails($apiKey, $propertyId)
    {
        $url = $this->apiBaseUrl . '/' . $propertyId;

        $response = $this->makeApiRequest($apiKey, $url);

        if ($response === false) {
            return false;
        }

        $data = json_decode($response, true);

        if (!is_array($data) || !isset($data['id'])) {
            log_activity('Reelly Sync: Invalid property details response for ID ' . $propertyId);
            return false;
        }

        return $data;
    }

    /**
     * Make an API request to the Reelly API
     *
     * @param string $apiKey
     * @param string $url
     * @return string|false
     */
    private function makeApiRequest($apiKey, $url)
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'X-API-Key: ' . $apiKey,
                'Accept: application/json',
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_activity('Reelly Sync: cURL error – ' . $error);
            return false;
        }

        if ($httpCode !== 200) {
            log_activity('Reelly Sync: HTTP ' . $httpCode . ' – ' . $response);
            return false;
        }

        return $response;
    }

    /**
     * Process a single property from Reelly
     *
     * @param array $propertyData Property data from the details endpoint
     * @return string 'inserted', 'skipped', or 'error'
     */
    private function processProperty($propertyData)
    {
        try {
            // Check for duplicates by Reelly ID stored in property_reference
            if ($this->isDuplicate($propertyData['id'])) {
                return 'skipped';
            }

            $mapped = $this->mapPropertyData($propertyData);

            $propertyId = $this->properties_model->add($mapped);

            if (!$propertyId) {
                log_activity('Reelly Sync: Failed to insert property ' . ($propertyData['name'] ?? $propertyData['id']));
                return 'error';
            }

            return 'inserted';

        } catch (Exception $e) {
            log_activity('Reelly Sync Error: ' . $e->getMessage() . ' for property ID ' . ($propertyData['id'] ?? ''));
            return 'error';
        }
    }

    /**
     * Check if property already exists by Reelly ID (stored in property_reference)
     *
     * @param int $reellyId
     * @return bool
     */
    private function isDuplicate($reellyId)
    {
        $this->db->where('property_reference', 'REELLY-' . $reellyId);
        $result = $this->db->get(db_prefix() . 'properties')->row();

        return ($result !== null);
    }

    /**
     * Map Reelly property data to tblproperties structure
     *
     * @param array $data Property data from Reelly API
     * @return array Mapped data ready for properties_model->add()
     */
    private function mapPropertyData($data)
    {
        $property = [];



        // property_type: map status to Off-plan or Secondary
        $status = isset($data['status']) ? strtolower($data['status']) : '';
        // if (in_array($status, ['under construction', 'off-plan', 'pre-launch'])) {
        //     $property['property_type'] = 'Off-plan';
        // } else {
        //     $property['property_type'] = 'Secondary';
        // }

        // category
        $property['category'] = 'residential';

        // listing_type
        $property['listing_type'] = 'Off-plan';

        // purpose
        $property['purpose'] = 'For Sale';

        // owner_name: developer name
        $property['owner_name'] = isset($data['developer_data']['name']) ? $data['developer_data']['name'] : ($data['developer'] ?? '');

        // email: developer email
        $property['email'] = isset($data['developer_data']['email']) ? $data['developer_data']['email'] : '';

        // owner_phone_1 / owner_phone_2
        $property['owner_phone_1'] = '';
        $property['owner_phone_2'] = '';

        // project_name
        $property['project_name'] = $data['name'] ?? '';

        // property_reference: unique identifier using Reelly ID
        $property['property_reference'] = 'REELLY-' . $data['id'];

        // bedrooms, bathrooms, unit_type from unit_blocks[0]
        $property['bedrooms'] = null;
        $property['bathrooms'] = null;
        $property['unit_type'] = '';
        $property['reelly_unit_type'] = '';

        // price
        if (!empty($data['min_price_aed'])) {
            $property['price'] = $data['min_price_aed'];
        } elseif (!empty($data['min_price'])) {
            $property['price'] = $data['min_price'];
        } else {
            $property['price'] = null;
        }
        // area (min_area from the payload)
        if (!empty($data['min_area'])) {
            $property['area'] = $data['min_area'];
        } elseif (!empty($data['max_area'])) {
            $property['area'] = $data['max_area'];
        } else {
            $property['area'] = null;
        }

        if (!empty($data['unit_blocks']) && is_array($data['unit_blocks'])) {
            // unit_blocks can be nested arrays, get the first block
            $firstBlock = $data['unit_blocks'][0];
            if (is_array($firstBlock) && isset($firstBlock[0])) {
                $firstBlock = $firstBlock[0];
            }

            if (isset($firstBlock['bedrooms'])) {
                $bedrooms = intval($firstBlock['bedrooms']);
                $property['bedrooms'] = $bedrooms;

                // Derive unit_type from bedroom count
                if ($bedrooms == 0) {
                    $property['unit_type'] = 'Studio';
                } elseif ($bedrooms >= 5) {
                    $property['unit_type'] = '5BR+';
                } else {
                    $property['unit_type'] = $bedrooms . 'BR';
                }
            }

            if (isset($firstBlock['unit_type'])) {
                $property['reelly_unit_type'] = ucfirst(strtolower($firstBlock['unit_type']));
            }
            if (isset($firstBlock['units_price_from_aed']) && empty($property['price'])) {
                $property['price'] = $firstBlock['units_price_from_aed'];
            }
            if (isset($firstBlock['units_area_from']) && empty($property['area'])) {
                $property['area'] = $firstBlock['units_area_from'];
            }
        }

        // furnishing
        $property['furnishing'] = $data['furnishing'] == 'Yes' ? 'furnished' : ($data['furnishing'] == 'No' ? 'unfurnished' : 'semi-furnished');

        // parking_availability
        $property['parking_availability'] = 0;
        if (!empty($data['parkings']) && is_array($data['parkings'])) {
            $property['parking_availability'] = 1;
        }

        // trakheesi_permit_number, rent_duration, permit_type, permit_number, license_number
        $property['trakheesi_permit_number'] = '';
        $property['rent_duration'] = '';
        $property['permit_type'] = '';
        $property['permit_number'] = '';
        $property['license_number'] = '';

        // propertyfinder_listing_id, bayut_listing_id
        $property['propertyfinder_listing_id'] = '';
        $property['bayut_listing_id'] = '';

        // property_access, bayut_property_access
        $property['property_access'] = '';
        $property['bayut_property_access'] = '';





        // location
        $property['location'] = $data['area'] ?? '';

        // latitude, longitude from coordinates "25.0189777, 55.1441793"
        if (!empty($data['coordinates'])) {
            $coords = explode(',', $data['coordinates']);
            if (count($coords) === 2) {
                $property['latitude'] = trim($coords[0]);
                $property['longitude'] = trim($coords[1]);
            }
        }

        // payment_plans: convert Reelly format to our DB format
        if (!empty($data['payment_plans']) && is_array($data['payment_plans'])) {
            $mappedPlans = [];
            foreach ($data['payment_plans'] as $plan) {
                $planName = isset($plan['Plan_name']) ? $plan['Plan_name'] : 'Payment Plan';
                $steps = [];
                if (!empty($plan['Payments']) && is_array($plan['Payments'])) {
                    foreach ($plan['Payments'] as $payment) {
                        // Each payment may be wrapped in an extra array
                        $p = is_array($payment) && isset($payment[0]) ? $payment[0] : $payment;
                        $steps[] = [
                            'percentage' => isset($p['Percent_of_payment']) ? floatval($p['Percent_of_payment']) : 0,
                            'description' => isset($p['Payment_time']) ? $p['Payment_time'] : '',
                        ];
                    }
                }
                $mappedPlans[] = [
                    'plan_name' => $planName,
                    'EOI' => '',
                    'condition' => '',
                    'steps' => $steps,
                ];
            }
            $property['payment_plans'] = json_encode($mappedPlans);
        } else {
            $property['payment_plans'] = '';
        }

        // reelly_amenities from facilities (comma-separated names)
        if (!empty($data['facilities']) && is_array($data['facilities'])) {
            $facilityNames = [];
            foreach ($data['facilities'] as $facility) {
                if (isset($facility['name'])) {
                    $facilityNames[] = $facility['name'];
                }
            }
            $property['reelly_amenities'] = implode(',', $facilityNames);
        } else {
            $property['reelly_amenities'] = '';
        }

        // handover_date from completion_datetime
        if (!empty($data['completion_datetime'])) {
            $property['handover_date'] = date('Y-m-d', strtotime($data['completion_datetime']));
        } else {
            $property['handover_date'] = null;
        }

        // property_status
        $saleStatus = isset($data['sale_status']) ? strtolower($data['sale_status']) : '';
        if (in_array($saleStatus, ['sold out', 'out of stock'])) {
            $property['property_status'] = 'Sold';
        } elseif ($saleStatus === 'reserved') {
            $property['property_status'] = 'Reserved';
        } else {
            $property['property_status'] = 'Available';
        }

        // assigned_agent will be admin
        $property['assigned_agent'] = 1;

        // thumbnail from cover_image_url
        if (!empty($data['cover_image_url']['url'])) {
            $property['thumbnail'] = $data['cover_image_url']['url'];
        } elseif (!empty($data['cover']['url'])) {
            $property['thumbnail'] = $data['cover']['url'];
        } else {
            $property['thumbnail'] = '';
        }

        // architecture_images
        if (!empty($data['architecture']) && is_array($data['architecture'])) {
            $urls = [];
            foreach ($data['architecture'] as $img) {
                if (isset($img['url'])) {
                    $urls[] = $img['url'];
                }
            }
            $property['architecture_images'] = json_encode($urls);
        } else {
            $property['architecture_images'] = '';
        }

        // lobby_images
        if (!empty($data['lobby']) && is_array($data['lobby'])) {
            $urls = [];
            foreach ($data['lobby'] as $img) {
                if (isset($img['url'])) {
                    $urls[] = $img['url'];
                }
            }
            $property['lobby_images'] = json_encode($urls);
        } else {
            $property['lobby_images'] = '';
        }

        // interior_images
        if (!empty($data['interior']) && is_array($data['interior'])) {
            $urls = [];
            foreach ($data['interior'] as $img) {
                if (isset($img['url'])) {
                    $urls[] = $img['url'];
                }
            }
            $property['interior_images'] = json_encode($urls);
        } else {
            $property['interior_images'] = '';
        }

        // master_plan_image
        if (!empty($data['master_plan']) && is_array($data['master_plan'])) {
            $urls = [];
            foreach ($data['master_plan'] as $img) {
                if (isset($img['url'])) {
                    $urls[] = $img['url'];
                }
            }
            $property['master_plan_image'] = $urls[0];
        } else {
            $property['master_plan_image'] = '';
        }

        // description from overview
        $property['description'] = $data['overview'] ?? '';

        // youtube_video_link
        $property['youtube_video_link'] = $data['video_url'] ?? '';

        // near_by_locations from map_points
        if (!empty($data['map_points']) && is_array($data['map_points'])) {
            $locations = [];
            foreach ($data['map_points'] as $point) {
                $name = $point['name'] ?? '';
                $distance = $point['distance_km'] ?? '';
                $locations[] = $name . ' (' . $distance . ' km)';
            }
            $property['near_by_locations'] = implode(', ', $locations);
        } else {
            $property['near_by_locations'] = '';
        }

        // remarks
        $property['remarks'] = 'Synced from Reelly API. Status: ' . ($data['status'] ?? '') . '. Sale Status: ' . ($data['sale_status'] ?? '') . '. Readiness: ' . ($data['readiness'] ?? '');

        // dateadded
        $property['dateadded'] = date('Y-m-d H:i:s');

        // addedfrom
        $property['addedfrom'] = $this->getAdminStaffId();

        // last_updated from API's updated_at
        if (!empty($data['updated_at'])) {
            $property['last_updated'] = date('Y-m-d H:i:s', strtotime($data['updated_at']));
        }

        // bayut_property_type
        $property['bayut_property_type'] = '';

        // bayut_amenities
        $property['bayut_amenities'] = '';

        // developer
        $property['developer'] = $data['developer'] ?? '';

        return $property;
    }

    /**
     * Get first admin staff ID
     *
     * @return int Admin staff ID
     */
    private function getAdminStaffId()
    {
        $this->db->where('admin', 1);
        $this->db->where('active', 1);
        $this->db->limit(1);
        $admin = $this->db->get(db_prefix() . 'staff')->row();

        return $admin ? $admin->staffid : 0;
    }

    /**
     * Output results – handles both CLI and browser
     *
     * @param array $output
     */
    private function outputResults($output)
    {
        if (is_cli()) {
            foreach ($output as $line) {
                echo $line . PHP_EOL;
            }
        } else {
            header('Content-Type: text/plain');
            echo implode("\n", $output);
        }
    }
}
