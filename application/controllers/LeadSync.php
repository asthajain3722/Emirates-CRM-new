<?php

defined('BASEPATH') or exit('No direct script access allowed');
/**
 * LeadSync Controller
 * Syncs leads from PropertyFinder API to local database
 * Can be run via cron job or CLI
 */

// Extend App_Controller when running from CLI to avoid authentication checks
// if (is_cli()) {
//     class LeadSync_Base extends App_Controller {}
// } else {
//     class LeadSync_Base extends AdminController {}
// }

class LeadSync extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('leads_model');

        // Load PropertyFinder API service
        require_once(APPPATH . 'services/PropertyFinderAPI.php');
    }

    /**
     * Main sync method
     * Accessible via:  CLI ONLY
     */
    public function index()
    {
        // Check if running from CLI or has admin access
        if (!is_cli()) {
            access_denied('Lead Sync');
        }

        $output = [];
        $output[] = '=== PropertyFinder Lead Sync Started at ' . date('Y-m-d H:i:s') . ' ===';

        $api = new PropertyFinderAPI();

        // Sync leads from both API keys
        $apiKeys = ['prope_api_key_1', 'prope_api_key_2'];
        $totalSynced = 0;
        $totalSkipped = 0;
        $totalErrors = 0;

        foreach ($apiKeys as $apiKeyOption) {
            $output[] = "\nProcessing: {$apiKeyOption}";

            // Get access token
            $accessToken = $api->getAccessToken($apiKeyOption);

            if (!$accessToken) {
                $output[] = "  ERROR: Could not get access token for {$apiKeyOption}";
                $totalErrors++;
                continue;
            }

            $output[] = "  Access token retrieved successfully";

            // Determine query parameters based on last sync time for this specific API key
            $params = $this->buildQueryParams($apiKeyOption);

            $output[] = "  Fetching leads with params: " . json_encode($params);

            // Fetch leads
            $response = $api->fetchLeads($accessToken, $params);

            if (!$response || !isset($response['data'])) {
                $output[] = "  ERROR: Failed to fetch leads from API";
                $totalErrors++;
                continue;
            }

            $leads = $response['data'];
            $output[] = "  Fetched " . count($leads) . " leads";

            // Log all createdAt timestamps
            if (!empty($leads)) {
                $output[] = "  Lead createdAt timestamps:";
                foreach ($leads as $idx => $leadData) {
                    $createdAt = $leadData['createdAt'] ?? 'N/A';
                    $output[] = "    [" . ($idx + 1) . "] " . $createdAt;
                }
            }

            // Process each lead
            $synced = 0;
            $skipped = 0;

            foreach ($leads as $leadData) {
                $result = $this->processLead($leadData, $api, $accessToken, $apiKeyOption);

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

            // Update last sync timestamp for this specific API key
            if (!empty($leads)) {
                $timestampUpdate = $this->updateLastSyncTimestamp($leads, $apiKeyOption);
                $output[] = "  " . $timestampUpdate;
            }
        }

        $output[] = "\n=== Summary ===";
        $output[] = "Total Synced: {$totalSynced}";
        $output[] = "Total Skipped: {$totalSkipped}";
        $output[] = "Total Errors: {$totalErrors}";
        $output[] = "=== Sync Completed at " . date('Y-m-d H:i:s') . " ===\n";

        // Log activity
        log_activity('PropertyFinder Lead Sync: Synced=' . $totalSynced . ', Skipped=' . $totalSkipped . ', Errors=' . $totalErrors);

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
     * Build query parameters for API request
     * Uses last sync timestamp or defaults to latest 10 leads
     * 
     * @param string $apiKeyOption The API key option name (e.g., 'prope_api_key_1')
     * @return array Query parameters
     */
    private function buildQueryParams($apiKeyOption)
    {
        $params = [
            'page' => 1,
            'orderBy' => 'createdAt',
            'orderDirection' => 'desc',
        ];

        // Get the last created timestamp for this specific API key
        $keyNumber = str_replace('prope_api_key_', '', $apiKeyOption);
        $timestampOption = 'prope_api_last_created_at_' . $keyNumber;
        $lastCreatedAt = get_option($timestampOption);

        if (!empty($lastCreatedAt)) {
            // Fetch all leads created after last sync (no perPage limit)
            $params['createdAtFrom'] = $lastCreatedAt;
        } else {
            // First run - fetch latest 10 leads only
            $params['perPage'] = 10;
        }

        return $params;
    }

    /**
     * Process a single lead from PropertyFinder
     * 
     * @param array $leadData Lead data from API
     * @param PropertyFinderAPI $api API service instance
     * @param string $accessToken Access token for API calls
     * @return string 'inserted', 'skipped', or 'error'
     */
    private function processLead($leadData, $api, $accessToken, $apiKeyOption)
    {
        try {
            // Check for duplicates based on validation rules
            if ($this->isDuplicate($leadData)) {
                return 'skipped';
            }

            // Map PropertyFinder lead to our lead structure
            $lead = $this->mapLeadData($leadData, $api, $accessToken, $apiKeyOption);

            // Insert lead
            $leadId = $this->leads_model->add($lead);

            if (!$leadId) {
                log_activity('PropertyFinder Sync: Failed to insert lead ' . $leadData['id']);
                return 'error';
            }

            // Handle tags
            // if (isset($leadData['tags']) && is_array($leadData['tags'])) {
            //     foreach ($leadData['tags'] as $tagName) {
            //         $tagId = $api->getOrCreateTag($tagName);
            //         $api->assignTagToLead($leadId, $tagId);
            //     }
            // }

            return 'inserted';

        } catch (Exception $e) {
            log_activity('PropertyFinder Sync Error: ' . $e->getMessage() . ' for lead ' . $leadData['id']);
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

        // Extract email from sender contacts
        $email = null;
        $phone = null;

        if (isset($leadData['sender']['contacts']) && is_array($leadData['sender']['contacts'])) {
            foreach ($leadData['sender']['contacts'] as $contact) {
                if ($contact['type'] === 'email') {
                    $email = $contact['value'];
                }
                if ($contact['type'] === 'phone') {
                    $phone = $contact['value'];
                }
            }
        }

        // Strip leading + from phone number to match stored format
        if ($phone) {
            $phone = ltrim($phone, '+');
        }

        // Build query to check duplicates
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
     * Map PropertyFinder lead data to our lead structure
     * 
     * @param array $leadData Lead data from API
     * @param PropertyFinderAPI $api API service instance
     * @param string $accessToken Access token for API calls
     * @return array Mapped lead data
     */
    private function mapLeadData($leadData, $api, $accessToken, $apiKeyOption)
    {
        $lead = [];

        // Basic fields
        $lead['name'] = $leadData['sender']['name'] ?? '';

        // Extract contacts
        $email = null;
        $phone = null;

        if (isset($leadData['sender']['contacts']) && is_array($leadData['sender']['contacts'])) {
            foreach ($leadData['sender']['contacts'] as $contact) {
                if ($contact['type'] === 'email' && empty($email)) {
                    $email = $contact['value'];
                }
                if ($contact['type'] === 'phone' && empty($phone)) {
                    $phone = $contact['value'];
                }
            }
        }

        $lead['email'] = $email ?? '';
        // Strip leading + from phone number
        $lead['phonenumber'] = $phone ? ltrim($phone, '+') : '';

        // Build description from available data
        $descriptionParts = [];
        $descriptionParts[] = 'Lead ID: ' . ($leadData['id'] ?? '');
        $descriptionParts[] = 'Entity Type: ' . ($leadData['entityType'] ?? '');
        $descriptionParts[] = 'Channel: ' . ($leadData['channel'] ?? '');
        $descriptionParts[] = 'Status: ' . ($leadData['status'] ?? '');

        if (isset($leadData['listing'])) {
            $descriptionParts[] = 'Listing ID: ' . ($leadData['listing']['id'] ?? '');
            $descriptionParts[] = 'Listing Reference: ' . ($leadData['listing']['reference'] ?? '');

            if (!empty($leadData['listing']['id'])) {
                $listingUrl = 'https://www.propertyfinder.ae/go/' . $leadData['listing']['id'];
                $descriptionParts[] = 'Listing URL: <a href="' . $listingUrl . '" target="_blank">' . $listingUrl . '</a>';
            }
        }

        if (isset($leadData['publicProfile'])) {
            $descriptionParts[] = 'Public Profile ID: ' . ($leadData['publicProfile']['id'] ?? '');
        }

        $lead['description'] = implode(", ", $descriptionParts);

        // Date added (from createdAt)
        $lead['dateadded'] = isset($leadData['createdAt'])
            ? date('Y-m-d H:i:s', strtotime($leadData['createdAt']))
            : date('Y-m-d H:i:s');

        // Status: Always assign 'new' status from database
        $lead['status'] = $this->getStatusIdByName('New Lead');

        // Source: Use 'Property Finder' source from database
        $lead['source'] = $this->getSourceIdByName($apiKeyOption == 'prope_api_key_1' ? 'Property Finder Dubai' : 'Property Finder Abu Dhabi');

        // Assign lead to user based on publicProfileId
        $assignedStaffId = $this->findAssignedStaffByPublicProfile($leadData, $api, $accessToken);
        $lead['assigned'] = $assignedStaffId;
        $lead['addedfrom'] = $assignedStaffId;

        // Generate unique hash
        $lead['hash'] = app_generate_hash();

        // Default values for other fields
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

        // Log warning if status not found and return default
        log_activity('PropertyFinder Sync Warning: Status "' . $statusName . '" not found in database');
        return 1; // Default to first status
    }

    /**
     * Get source ID by name from tblleads_sources
     * 
     * @param string $sourceName
     * @return int Source ID (defaults to 0 if not found)
     */
    private function getSourceIdByName($sourceName)
    {
        $this->db->where('name', $sourceName);
        $source = $this->db->get(db_prefix() . 'leads_sources')->row();

        if ($source) {
            return $source->id;
        }

        // Log warning if source not found
        log_activity('PropertyFinder Sync Warning: Source "' . $sourceName . '" not found in database');
        return 0;
    }

    /**
     * Update the last sync timestamp with detailed logging
     * 
     * @param array $leads Array of lead data
     * @param string $apiKeyOption The API key option name (e.g., 'prope_api_key_1')
     * @return string Log message about the update
     */
    private function updateLastSyncTimestamp($leads, $apiKeyOption)
    {
        if (empty($leads)) {
            return 'No leads to update timestamp';
        }

        // Get the timestamp option name for this specific API key
        $keyNumber = str_replace('prope_api_key_', '', $apiKeyOption);
        $timestampOption = 'prope_api_last_created_at_' . $keyNumber;

        // Get current value
        $oldValue = get_option($timestampOption);

        // Find the latest createdAt timestamp
        $latestTimestamp = null;
        $latestLeadId = null;

        foreach ($leads as $lead) {
            if (isset($lead['createdAt'])) {
                $timestamp = $lead['createdAt'];
                if ($latestTimestamp === null || $timestamp > $latestTimestamp) {
                    $latestTimestamp = $timestamp;
                    $latestLeadId = $lead['id'] ?? 'unknown';
                }
            }
        }

        if ($latestTimestamp) {
            update_option($timestampOption, $latestTimestamp);
            return "Updated {$timestampOption}: '{$oldValue}' -> '{$latestTimestamp}' (from lead: {$latestLeadId})";
        }

        return 'No valid createdAt timestamps found';
    }

    /**
     * Find assigned staff based on publicProfileId from lead data
     * 
     * @param array $leadData Lead data from API
     * @param PropertyFinderAPI $api API service instance
     * @param string $accessToken Access token for API calls
     * @return int Staff ID
     */
    private function findAssignedStaffByPublicProfile($leadData, $api, $accessToken)
    {
        // Check if publicProfile exists in lead data
        if (!isset($leadData['publicProfile']['id']) || empty($leadData['publicProfile']['id'])) {
            // No public profile, return admin
            return $this->getAdminStaffId();
        }

        $publicProfileId = $leadData['publicProfile']['id'];

        // Fetch user from PropertyFinder API
        $user = $api->fetchUser($accessToken, $publicProfileId);

        if (!$user || !isset($user['email']) || empty($user['email'])) {
            // User not found or no email, return admin
            return $this->getAdminStaffId();
        }

        // Look up staff by email in our database
        $this->db->where('email', $user['email']);
        $this->db->where('active', 1);
        $staff = $this->db->get(db_prefix() . 'staff')->row();

        if ($staff) {
            return $staff->staffid;
        }

        // Staff not found, return admin
        return $this->getAdminStaffId();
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
