<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * BayutSync Controller
 * Syncs leads from Bayut API to local database
 * Fetches from 5 endpoints × 2 regions (Dubai + Abu Dhabi) = 10 total
 */
class BayutSync extends App_Controller
{
    /**
     * The 5 Bayut endpoint types to fetch
     */
    private $endpoints = [
        ['target' => 'listing', 'type' => 'email', 'label' => 'Email Listing'],
        ['target' => 'agent', 'type' => 'email', 'label' => 'Email Agent'],
        ['target' => 'agency', 'type' => 'email', 'label' => 'Email Agency'],
        ['target' => 'listing', 'type' => 'whatsapp', 'label' => 'WhatsApp Listing'],
        ['target' => 'agent', 'type' => 'whatsapp', 'label' => 'WhatsApp Agent'],
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->model('leads_model');
    }

    /**
     * Main sync method
     * Accessible via browser button or CLI
     */
    public function index()
    {
        $output = [];
        $output[] = '=== Bayut Lead Sync Started at ' . date('Y-m-d H:i:s') . ' ===';

        $apiKeys = [
            ['option' => 'bayut_api_key_1', 'label' => 'Dubai', 'key_number' => '1'],
            ['option' => 'bayut_api_key_2', 'label' => 'Abu Dhabi', 'key_number' => '2'],
        ];

        $totalSynced = 0;
        $totalSkipped = 0;
        $totalErrors = 0;

        foreach ($apiKeys as $apiKeyConfig) {
            $apiKey = get_option($apiKeyConfig['option']);

            if (empty($apiKey)) {
                $output[] = "\nSkipping {$apiKeyConfig['label']}: API key not configured ({$apiKeyConfig['option']})";
                continue;
            }

            $output[] = "\n--- Processing {$apiKeyConfig['label']} ({$apiKeyConfig['option']}) {$apiKey} ---";

            foreach ($this->endpoints as $endpoint) {
                $endpointKey = $apiKeyConfig['key_number'] . '_' . $endpoint['type'] . '_' . $endpoint['target'];
                $timestampOption = 'bayut_sync_last_created_at_' . $endpointKey;
                $lastCreatedAt = get_option($timestampOption);

                $output[] = "\n  Endpoint: {$endpoint['label']} (target={$endpoint['target']}, type={$endpoint['type']})";

                // Determine timestamp for API call
                if (!empty($lastCreatedAt)) {
                    $timestamp = $lastCreatedAt;
                } else {
                    // First run – default to 30 days ago
                    $timestamp = date('Y-m-d H:i:s', strtotime('-30 days'));
                }

                $output[] = "  Using timestamp: {$timestamp}";

                // Fetch leads from this endpoint
                $leads = $this->fetchLeadsFromEndpoint($apiKey, $endpoint['target'], $endpoint['type'], $timestamp);

                if ($leads === false) {
                    $output[] = "  ERROR: Failed to fetch leads from API";
                    $totalErrors++;
                    continue;
                }

                $output[] = "  Fetched " . count($leads) . " leads";

                if (!empty($leads)) {
                    $output[] = "  Lead date_time timestamps:";
                    foreach ($leads as $idx => $ld) {
                        $dt = $ld['date_time'] ?? 'N/A';
                        $output[] = "    [" . ($idx + 1) . "] " . $dt;
                    }
                }

                // Process each lead
                $synced = 0;
                $skipped = 0;

                foreach ($leads as $leadData) {
                    $result = $this->processLead($leadData, $endpoint, $apiKeyConfig);

                    if ($result === 'inserted') {
                        $synced++;
                        $totalSynced++;
                    } elseif ($result === 'skipped') {
                        $skipped++;
                        $totalSkipped++;
                    } else {
                        $totalErrors++;
                    }
                }

                $output[] = "  Inserted: {$synced}, Skipped (duplicates): {$skipped}";

                // Update last sync timestamp
                if (!empty($leads)) {
                    $timestampUpdate = $this->updateLastSyncTimestamp($leads, $timestampOption);
                    $output[] = "  " . $timestampUpdate;
                }
            }
        }

        $output[] = "\n=== Summary ===";
        $output[] = "Total Synced: {$totalSynced}";
        $output[] = "Total Skipped: {$totalSkipped}";
        $output[] = "Total Errors: {$totalErrors}";
        $output[] = "=== Sync Completed at " . date('Y-m-d H:i:s') . " ===\n";

        // Log activity
        log_activity('Bayut Lead Sync: Synced=' . $totalSynced . ', Skipped=' . $totalSkipped . ', Errors=' . $totalErrors);

        // Output results
        if (is_cli()) {
            foreach ($output as $line) {
                echo $line . PHP_EOL;
            }
        } else {
            header('Content-Type: text/plain');
            echo implode("\n", $output);
        }
    }

    /**
     * AJAX sync method
     * Returns JSON response for frontend consumption
     */
    public function sync_ajax()
    {
        $apiKeys = [
            ['option' => 'bayut_api_key_1', 'label' => 'Dubai', 'key_number' => '1'],
            ['option' => 'bayut_api_key_2', 'label' => 'Abu Dhabi', 'key_number' => '2'],
        ];

        $totalSynced = 0;
        $totalSkipped = 0;
        $totalErrors = 0;
        $details = [];

        foreach ($apiKeys as $apiKeyConfig) {
            $apiKey = get_option($apiKeyConfig['option']);

            if (empty($apiKey)) {
                $details[] = "Skipped {$apiKeyConfig['label']}: API key not configured";
                continue;
            }

            foreach ($this->endpoints as $endpoint) {
                $endpointKey = $apiKeyConfig['key_number'] . '_' . $endpoint['type'] . '_' . $endpoint['target'];
                $timestampOption = 'bayut_sync_last_created_at_' . $endpointKey;
                $lastCreatedAt = get_option($timestampOption);

                if (!empty($lastCreatedAt)) {
                    $timestamp = $lastCreatedAt;
                } else {
                    $timestamp = date('Y-m-d H:i:s', strtotime('-30 days'));
                }

                $leads = $this->fetchLeadsFromEndpoint($apiKey, $endpoint['target'], $endpoint['type'], $timestamp);

                if ($leads === false) {
                    $totalErrors++;
                    $details[] = "{$apiKeyConfig['label']} - {$endpoint['label']}: Failed to fetch";
                    continue;
                }

                $synced = 0;
                $skipped = 0;

                foreach ($leads as $leadData) {
                    $result = $this->processLead($leadData, $endpoint, $apiKeyConfig);

                    if ($result === 'inserted') {
                        $synced++;
                        $totalSynced++;
                    } elseif ($result === 'skipped') {
                        $skipped++;
                        $totalSkipped++;
                    } else {
                        $totalErrors++;
                    }
                }

                if (!empty($leads)) {
                    $this->updateLastSyncTimestamp($leads, $timestampOption);
                }

                $details[] = "{$apiKeyConfig['label']} - {$endpoint['label']}: " . count($leads) . " fetched, {$synced} inserted, {$skipped} skipped";
            }
        }

        // Log activity
        log_activity('Bayut Lead Sync (AJAX): Synced=' . $totalSynced . ', Skipped=' . $totalSkipped . ', Errors=' . $totalErrors);

        // Return JSON response
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => ($totalErrors < 10), // Success if not all endpoints failed
                'total_synced' => $totalSynced,
                'total_skipped' => $totalSkipped,
                'total_errors' => $totalErrors,
                'details' => $details,
                'message' => "Synced: {$totalSynced}, Skipped: {$totalSkipped}, Errors: {$totalErrors}"
            ]));
    }

    /**
     * Fetch leads from a specific Bayut API endpoint
     *
     * @param string $apiKey   Bearer token
     * @param string $target   listing | agent | agency
     * @param string $type     email | whatsapp
     * @param string $timestamp  Fetch leads after this datetime
     * @return array|false
     */
    private function fetchLeadsFromEndpoint($apiKey, $target, $type, $timestamp)
    {
        $url = 'https://www.bayut.com/api-v7/stats/website-client-leads?' . http_build_query([
            'timestamp' => $timestamp,
            'target' => $target,
            'type' => $type,
            'is_trulead' => 1,
        ]);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_activity('Bayut Sync: cURL error for target=' . $target . ' type=' . $type . ' – ' . $error);
            return false;
        }

        if ($httpCode !== 200) {
            log_activity('Bayut Sync: HTTP ' . $httpCode . ' for target=' . $target . ' type=' . $type . ' – ' . $response);
            return false;
        }

        $data = json_decode($response, true);

        if (!is_array($data)) {
            log_activity('Bayut Sync: Invalid JSON response for target=' . $target . ' type=' . $type);
            return false;
        }

        return $data;
    }

    /**
     * Process a single lead from Bayut
     *
     * @param array $leadData      Single lead from API response
     * @param array $endpoint      Endpoint config (target, type, label)
     * @param array $apiKeyConfig  API key config (option, label, key_number)
     * @return string 'inserted', 'skipped', or 'error'
     */
    private function processLead($leadData, $endpoint, $apiKeyConfig)
    {
        try {
            // Check for duplicates
            if ($this->isDuplicate($leadData)) {
                return 'skipped';
            }

            // Map lead data to our structure
            $lead = $this->mapLeadData($leadData, $endpoint, $apiKeyConfig);

            // Insert lead
            $leadId = $this->leads_model->add($lead);

            if (!$leadId) {
                log_activity('Bayut Sync: Failed to insert lead ' . ($leadData['lead_id'] ?? ''));
                return 'error';
            }

            return 'inserted';

        } catch (Exception $e) {
            log_activity('Bayut Sync Error: ' . $e->getMessage() . ' for lead ' . ($leadData['lead_id'] ?? ''));
            return 'error';
        }
    }

    /**
     * Check if lead is duplicate based on validation rules
     *
     * @param array $leadData Lead data from API
     * @return bool True if duplicate exists
     */
    private function isDuplicate($leadData)
    {
        $validationFields = json_decode(get_option('lead_unique_validation'));

        if (empty($validationFields) || !is_array($validationFields)) {
            return false;
        }

        $email = $leadData['inquirer_details']['email'] ?? null;
        $phone = $leadData['inquirer_details']['cell'] ?? null;

        // Strip leading + from phone number
        if ($phone) {
            $phone = ltrim($phone, '+');
        }

        $tableName = db_prefix() . 'leads';
        $this->db->select($tableName . '.id');
        $this->db->from($tableName);

        $whereConditions = [];

        foreach ($validationFields as $field) {
            if ($field === 'email' && !empty($email)) {
                $whereConditions[] = $tableName . ".email = " . $this->db->escape($email);
            } elseif ($field === 'phonenumber' && !empty($phone)) {
                $whereConditions[] = $tableName . ".phonenumber = " . $this->db->escape($phone);
            }
        }

        if (empty($whereConditions)) {
            return false;
        }

        // Use OR condition for duplicate check
        $this->db->where('(' . implode(' OR ', $whereConditions) . ')', null, false);

        $result = $this->db->get()->row();

        return ($result !== null);
    }

    /**
     * Map Bayut lead data to our tblleads structure
     *
     * Handles all 5 endpoint response variants:
     *  - Email Listing:    inquirer_details + listing_details
     *  - Email Agent:      inquirer_details + agent_details
     *  - Email Agency:     inquirer_details + agency_details
     *  - WhatsApp Listing: inquirer_details + listing_details + delivery_notifications
     *  - WhatsApp Agent:   inquirer_details + agent_details  + delivery_notifications + visitor_intent
     *
     * @param array $leadData
     * @param array $endpoint
     * @param array $apiKeyConfig
     * @return array Mapped lead data ready for leads_model->add()
     */
    private function mapLeadData($leadData, $endpoint, $apiKeyConfig)
    {
        $lead = [];

        // --- Contact information from inquirer_details ---
        $lead['name'] = $leadData['inquirer_details']['name'] ?? '';
        $lead['email'] = $leadData['inquirer_details']['email'] ?? '';

        $phone = $leadData['inquirer_details']['cell'] ?? '';
        $lead['phonenumber'] = $phone ? ltrim($phone, '+') : '';

        // --- Build description ---
        $descriptionParts = [];
        $descriptionParts[] = 'Lead ID: ' . ($leadData['lead_id'] ?? '');
        $descriptionParts[] = 'Source: ' . ($leadData['source'] ?? 'bayut');
        $descriptionParts[] = 'Type: ' . $endpoint['label'];

        // Listing details (Email Listing & WhatsApp Listing)
        if (isset($leadData['listing_details'])) {
            $descriptionParts[] = 'Listing ID: ' . ($leadData['listing_details']['listing_id'] ?? '');
            $descriptionParts[] = 'Listing Reference: ' . ($leadData['listing_details']['listing_reference'] ?? '');
            $descriptionParts[] = 'Property Type: ' . ($leadData['listing_details']['current_type'] ?? '');
        }

        // Agent details (Email Agent & WhatsApp Agent)
        if (isset($leadData['agent_details'])) {
            $descriptionParts[] = 'Agent: ' . ($leadData['agent_details']['name'] ?? '');
            if (!empty($leadData['agent_details']['url'])) {
                $descriptionParts[] = 'Agent URL: <a href="' . $leadData['agent_details']['url'] . '" target="_blank">' . $leadData['agent_details']['url'] . '</a>';
            }
        }

        // Agency details (Email Agency)
        if (isset($leadData['agency_details'])) {
            $descriptionParts[] = 'Agency: ' . ($leadData['agency_details']['name'] ?? '');
            if (!empty($leadData['agency_details']['url'])) {
                $descriptionParts[] = 'Agency URL: <a href="' . $leadData['agency_details']['url'] . '" target="_blank">' . $leadData['agency_details']['url'] . '</a>';
            }
        }

        // Visitor intent (WhatsApp Agent)
        if (!empty($leadData['visitor_intent'])) {
            $descriptionParts[] = 'Visitor Intent: ' . $leadData['visitor_intent'];
        }

        // Inquirer message
        if (!empty($leadData['inquirer_details']['message'])) {
            $descriptionParts[] = 'Message: ' . $leadData['inquirer_details']['message'];
        }

        // Delivery notifications (WhatsApp endpoints)
        // if (isset($leadData['delivery_notifications']) && is_array($leadData['delivery_notifications'])) {
        //     $notifications = [];
        //     foreach ($leadData['delivery_notifications'] as $notif) {
        //         $notifications[] = ($notif['status'] ?? '') . ' at ' . ($notif['created_at'] ?? '');
        //     }
        //     if (!empty($notifications)) {
        //         $descriptionParts[] = 'Delivery: ' . implode(', ', $notifications);
        //     }
        // }

        $lead['description'] = implode(", ", $descriptionParts);

        // --- Date added (from date_time) ---
        $lead['dateadded'] = isset($leadData['date_time'])
            ? date('Y-m-d H:i:s', strtotime($leadData['date_time']))
            : date('Y-m-d H:i:s');

        // --- Status ---
        $lead['status'] = $this->getStatusIdByName('new lead') ?: 1;

        // --- Source: "Bayut Dubai" or "Bayut Abu Dhabi" ---
        $sourceName = 'Bayut ' . $apiKeyConfig['label'];
        $lead['source'] = $this->getSourceIdByName($sourceName);

        // --- Assigned agent ---
        $assignedStaffId = $this->findAssignedAgent($leadData);
        $lead['assigned'] = $assignedStaffId;
        $lead['addedfrom'] = $assignedStaffId;

        // --- Hash ---
        $lead['hash'] = app_generate_hash();

        // --- Default values for remaining fields ---
        $lead['title'] = '';
        $lead['company'] = '';
        $lead['country'] = 0;
        $lead['zip'] = '';
        $lead['city'] = '';
        $lead['state'] = '';
        $lead['address'] = '';
        $lead['website'] = '';
        $lead['default_language'] = '';
        $lead['lastcontact'] = null;
        $lead['is_public'] = 1;
        $lead['lead_value'] = null;

        return $lead;
    }

    /**
     * Find assigned agent based on agent_details email, fall back to admin
     *
     * @param array $leadData
     * @return int Staff ID
     */
    private function findAssignedAgent($leadData)
    {
        if (isset($leadData['agent_details']['email']) && !empty($leadData['agent_details']['email'])) {
            $this->db->where('email', $leadData['agent_details']['email']);
            $this->db->where('active', 1);
            $staff = $this->db->get(db_prefix() . 'staff')->row();

            if ($staff) {
                return $staff->staffid;
            }
        }
    ////al zaabi
        return 151;
    }

    /**
     * Get status ID by name from tblleads_status (case insensitive)
     *
     * @param string $statusName
     * @return int Status ID (defaults to 1 if not found)
     */
    private function getStatusIdByName($statusName)
    {
        $this->db->where('LOWER(name)', strtolower($statusName));
        $status = $this->db->get(db_prefix() . 'leads_status')->row();

        if ($status) {
            return $status->id;
        }

        log_activity('Bayut Sync Warning: Status "' . $statusName . '" not found in database');
        return 1;
    }

    /**
     * Get source ID by name from tblleads_sources (case insensitive)
     *
     * @param string $sourceName
     * @return int Source ID (defaults to 0 if not found)
     */
    private function getSourceIdByName($sourceName)
    {
        $this->db->where('LOWER(name)', strtolower($sourceName));
        $source = $this->db->get(db_prefix() . 'leads_sources')->row();

        if ($source) {
            return $source->id;
        }

        log_activity('Bayut Sync Warning: Source "' . $sourceName . '" not found in database');
        return 0;
    }

    /**
     * Update the last sync timestamp for a specific endpoint
     *
     * @param array  $leads           Array of lead data
     * @param string $timestampOption Option name to store the timestamp
     * @return string Log message about the update
     */
    private function updateLastSyncTimestamp($leads, $timestampOption)
    {
        if (empty($leads)) {
            return 'No leads to update timestamp';
        }

        $oldValue = get_option($timestampOption);

        // Find the latest date_time
        $latestTimestamp = null;
        $latestLeadId = null;

        foreach ($leads as $lead) {
            if (isset($lead['date_time'])) {
                $ts = $lead['date_time'];
                if ($latestTimestamp === null || $ts > $latestTimestamp) {
                    $latestTimestamp = $ts;
                    $latestLeadId = $lead['lead_id'] ?? 'unknown';
                }
            }
        }

        if ($latestTimestamp) {
            update_option($timestampOption, $latestTimestamp);
            return "Updated {$timestampOption}: '{$oldValue}' -> '{$latestTimestamp}' (from lead: {$latestLeadId})";
        }

        return 'No valid date_time timestamps found';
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
}
