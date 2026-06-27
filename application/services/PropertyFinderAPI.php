<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * PropertyFinder API Service
 * Handles authentication and API calls to PropertyFinder Atlas API
 */
class PropertyFinderAPI
{
    private $ci;
    private $baseUrl = 'https://atlas.propertyfinder.com';

    public function __construct()
    {
        $this->ci = &get_instance();
        $this->ci->load->database();
    }

    /**
     * Get valid access token for a given API key option
     * Fetches new token if expired or doesn't exist
     * 
     * @param string $apiKeyOption The option name (e.g., 'prope_api_key_1')
     * @return string|null Access token or null on failure
     */
    public function getAccessToken($apiKeyOption)
    {
        // Check if we have a valid token in database
        $this->ci->db->where('api_key_option', $apiKeyOption);
        $this->ci->db->where('expires_at >', date('Y-m-d H:i:s'));
        $tokenRecord = $this->ci->db->get(db_prefix() . 'propertyfinder_tokens')->row();

        if ($tokenRecord) {
            return $tokenRecord->access_token;
        }

        // Token doesn't exist or is expired, fetch new one
        return $this->fetchAndStoreNewToken($apiKeyOption);
    }

    /**
     * Fetch a new access token from PropertyFinder and store it
     * 
     * @param string $apiKeyOption The option name (e.g., 'prope_api_key_1')
     * @return string|null Access token or null on failure
     */
    private function fetchAndStoreNewToken($apiKeyOption)
    {
        // Get the API key and secret from options
        $apiKey = get_option($apiKeyOption);

        // Determine secret option name (replace '_key_' with '_secret_')
        $apiSecretOption = str_replace('_api_key_', '_api_secret_', $apiKeyOption);
        $apiSecret = get_option($apiSecretOption);

        if (empty($apiKey) || empty($apiSecret)) {
            log_activity('PropertyFinder API: Missing API key or secret for ' . $apiKeyOption);
            return null;
        }

        // Make API request to get token
        $response = $this->requestToken($apiKey, $apiSecret);

        if (!$response || !isset($response['accessToken'])) {
            log_activity('PropertyFinder API: Failed to get access token for ' . $apiKeyOption);
            return null;
        }

        // Calculate expiry time
        $expiresIn = $response['expiresIn'] ?? 1800; // Default 30 minutes
        $createdAt = date('Y-m-d H:i:s');
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$expiresIn} seconds"));

        // Store or update token in database
        $tokenData = [
            'api_key_option' => $apiKeyOption,
            'access_token' => $response['accessToken'],
            'token_type' => $response['tokenType'] ?? 'Bearer',
            'expires_in' => $expiresIn,
            'created_at' => $createdAt,
            'expires_at' => $expiresAt,
        ];

        // Check if record exists
        $this->ci->db->where('api_key_option', $apiKeyOption);
        $existing = $this->ci->db->get(db_prefix() . 'propertyfinder_tokens')->row();

        if ($existing) {
            // Update existing
            $this->ci->db->where('api_key_option', $apiKeyOption);
            $this->ci->db->update(db_prefix() . 'propertyfinder_tokens', $tokenData);
        } else {
            // Insert new
            $this->ci->db->insert(db_prefix() . 'propertyfinder_tokens', $tokenData);
        }

        log_activity('PropertyFinder API: New access token fetched and stored for ' . $apiKeyOption);

        return $response['accessToken'];
    }

    /**
     * Make HTTP request to get access token
     * 
     * @param string $apiKey
     * @param string $apiSecret
     * @return array|null Response data or null on failure
     */
    private function requestToken($apiKey, $apiSecret)
    {
        $url = $this->baseUrl . '/v1/auth/token';

        $data = json_encode([
            'apiKey' => $apiKey,
            'apiSecret' => $apiSecret,
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error: ' . $curlError);
            return null;
        }

        if ($httpCode !== 200 || !$response) {
            log_activity('PropertyFinder API Error: HTTP ' . $httpCode . ' - ' . substr($response, 0, 500));
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Fetch leads from PropertyFinder API
     * 
     * @param string $accessToken Bearer token
     * @param array $params Query parameters for filtering
     * @return array|null Response data or null on failure
     */
    public function fetchLeads($accessToken, $params = [])
    {
        $url = $this->baseUrl . '/v1/leads';

        // Build query string
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on fetch: ' . $curlError);
            return null;
        }

        if ($httpCode !== 200 || !$response) {
            log_activity('PropertyFinder API: Failed to fetch leads. HTTP ' . $httpCode . ' - ' . substr($response, 0, 500));
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Get or create lead status by name
     * 
     * @param string $statusName
     * @return int Status ID
     */
    public function getOrCreateStatus($statusName)
    {
        // Check if status exists
        $tableName = db_prefix() . 'leads_status';
        $this->ci->db->select($tableName . '.id, ' . $tableName . '.name');
        $this->ci->db->from($tableName);
        $this->ci->db->where($tableName . '.name', $statusName);
        $status = $this->ci->db->get()->row();

        if ($status) {
            return $status->id;
        }

        // Create new status
        $statusData = [
            'name' => $statusName,
            'color' => '#28b8da', // Default color
            'statusorder' => 0,
            'show_kanban' => 1,
        ];

        $this->ci->db->insert(db_prefix() . 'leads_status', $statusData);
        return $this->ci->db->insert_id();
    }

    /**
     * Get or create lead source by name
     * 
     * @param string $sourceName
     * @return int Source ID
     */
    public function getOrCreateSource($sourceName)
    {
        // Check if source exists
        $tableName = db_prefix() . 'leads_sources';
        $this->ci->db->select($tableName . '.id, ' . $tableName . '.name');
        $this->ci->db->from($tableName);
        $this->ci->db->where($tableName . '.name', $sourceName);
        $source = $this->ci->db->get()->row();

        if ($source) {
            return $source->id;
        }

        // Create new source
        $sourceData = [
            'name' => $sourceName,
        ];

        $this->ci->db->insert(db_prefix() . 'leads_sources', $sourceData);
        return $this->ci->db->insert_id();
    }

    /**
     * Get or create tag and return tag ID
     * 
     * @param string $tagName
     * @return int Tag ID
     */
    public function getOrCreateTag($tagName)
    {
        // Check if tag exists
        $tableName = db_prefix() . 'tags';
        $this->ci->db->select($tableName . '.id, ' . $tableName . '.name');
        $this->ci->db->from($tableName);
        $this->ci->db->where($tableName . '.name', $tagName);
        $tag = $this->ci->db->get()->row();

        if ($tag) {
            return $tag->id;
        }

        // Create new tag
        $tagData = [
            'name' => $tagName,
        ];

        $this->ci->db->insert(db_prefix() . 'tags', $tagData);
        return $this->ci->db->insert_id();
    }

    /**
     * Assign tag to lead (taggables table)
     * 
     * @param int $leadId
     * @param int $tagId
     */
    public function assignTagToLead($leadId, $tagId)
    {
        // Check if already assigned
        $this->ci->db->where('rel_id', $leadId);
        $this->ci->db->where('rel_type', 'lead');
        $this->ci->db->where('tag_id', $tagId);
        $exists = $this->ci->db->get(db_prefix() . 'taggables')->row();

        if (!$exists) {
            $this->ci->db->insert(db_prefix() . 'taggables', [
                'rel_id' => $leadId,
                'rel_type' => 'lead',
                'tag_id' => $tagId,
            ]);
        }
    }

    /**
     * Fetch user by public profile ID
     * 
     * @param string $accessToken Bearer token
     * @param string $publicProfileId Public profile ID
     * @return array|null User data or null if not found
     */
    public function fetchUser($accessToken, $publicProfileId)
    {
        $url = $this->baseUrl . '/v1/users?publicProfileId=' . $publicProfileId;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) {
            log_activity('PropertyFinder API: Failed to fetch user for publicProfileId=' . $publicProfileId);
            return null;
        }

        $data = json_decode($response, true);

        // Return first user from data array if exists
        if (isset($data['data']) && is_array($data['data']) && !empty($data['data'])) {
            return $data['data'][0];
        }

        return null;
    }

    /**
     * Search for location by name/query string
     * 
     * @param string $accessToken Bearer token
     * @param string $searchQuery Location name to search for
     * @return int|null Location ID or null if not found
     */
    public function searchLocation($accessToken, $searchQuery)
    {
        if (empty($searchQuery)) {
            return null;
        }

        $url = $this->baseUrl . '/v1/locations?' . http_build_query(['search' => $searchQuery]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on location search: ' . $curlError);
            return null;
        }

        if ($httpCode !== 200 || !$response) {
            return null;
        }

        $data = json_decode($response, true);

        // Return first location ID from data array if exists
        if (isset($data['data']) && is_array($data['data']) && !empty($data['data'])) {
            return $data['data'][0]['id'] ?? null;
        }

        return null;
    }

    /**
     * Search for locations by name/query string and return full list
     * 
     * @param string $accessToken Bearer token
     * @param string $searchQuery Location name to search for
     * @return array List of locations with id and name
     */
    public function searchLocations($accessToken, $searchQuery)
    {
        if (empty($searchQuery)) {
            return [];
        }

        $url = $this->baseUrl . '/v1/locations?' . http_build_query(['search' => $searchQuery]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError || $httpCode !== 200 || !$response) {
            return [];
        }

        $data = json_decode($response, true);
        $results = [];

        if (isset($data['data']) && is_array($data['data'])) {
            foreach ($data['data'] as $loc) {
                $results[] = [
                    'id' => $loc['id'] ?? '',
                    'name' => $loc['path'] ?? $loc['name'] ?? '',
                ];
            }
        }

        return $results;
    }

    /**
     * Get location name by ID
     * 
     * @param string $accessToken Bearer token
     * @param string $locationId Location ID
     * @return string Location name or ID if not found
     */
    public function getLocationNameById($accessToken, $locationId)
    {
        if (empty($locationId) || empty($accessToken)) {
            return $locationId;
        }

        // Use filter[id] query parameter as per API documentation
        $url = $this->baseUrl . '/v1/locations?' . http_build_query(['filter' => ['id' => $locationId]]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) {
            return $locationId;
        }

        $data = json_decode($response, true);

        // Log the response structure for debugging
        // log_activity('PropertyFinder API Response for location ' . $locationId . ': ' . substr(json_encode($data), 0, 500));

        // API returns array of locations with filter
        if (isset($data['data']) && is_array($data['data']) && count($data['data']) > 0) {
            $location = $data['data'][0];
            if (isset($location['path'])) {
                return $location['path'];
            } elseif (isset($location['name'])) {
                return $location['name'];
            }
        }

        return $locationId;
    }

    /**
     * Search for user by email address
     * 
     * @param string $accessToken Bearer token
     * @param string $email User email to search for
     * @return int|null User ID or null if not found
     */
    public function searchUserByEmail($accessToken, $email)
    {
        if (empty($email)) {
            return null;
        }

        $url = $this->baseUrl . '/v1/users?' . http_build_query(['email' => $email]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on user search: ' . $curlError);
            return null;
        }

        if ($httpCode !== 200 || !$response) {
            return null;
        }

        $data = json_decode($response, true);

        // Return first user ID from data array if exists
        if (isset($data['data']) && is_array($data['data']) && !empty($data['data'])) {
            return $data['data'][0]['publicProfile']['id'] ?? null;
        }

        return null;
    }

    /**
     * Get compliance details from DLD for Dubai/Abu Dhabi listings
     * Retrieves official permit data to ensure listing matches DLD records
     * 
     * @param string $accessToken Bearer token
     * @param string $permitType Permit type (e.g., 'broker', 'owner')
     * @param string $permitNumber DLD permit number
     * @param string $licenseNumber Broker/company license number
     * @return array|null Compliance data or null if not found
     */
    public function getComplianceDetails($accessToken, $permitType, $permitNumber, $licenseNumber)
    {
        if (empty($permitNumber) || empty($licenseNumber)) {
            return null;
        }

        $url = $this->baseUrl . '/v1/compliances/' . urlencode($permitNumber) . '/' . urlencode($licenseNumber);
        // Add permitType as query parameter if provided
        if (!empty($permitType)) {
            $url .= '?' . http_build_query(['permitType' => $permitType]);
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        // log_activity('compliance response: ' . $response);

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on compliance check: ' . $curlError);
            return null;
        }

        if ($httpCode !== 200 || !$response) {
            return null;
        }

        $data = json_decode($response, true);

        // Return compliance data
        if (isset($data['data']) && is_array($data['data']) && !empty($data['data'])) {
            return $data['data'][0]; // Return first compliance record
        }

        return null;
    }

    /**
     * Create a new listing on PropertyFinder
     * 
     * @param string $accessToken Bearer token
     * @param array $listingData Listing data following PropertyFinder API schema
     * @return array Response with success status and data/error
     */
    public function createListing($accessToken, $listingData)
    {
        $url = $this->baseUrl . '/v1/listings';

        $data = json_encode($listingData);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, ''); // Handle gzip/deflate automatically
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on listing create: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        // Log response for debugging (truncate if HTML error page)
        // $logResponse = strlen($response) > 500 ? substr($response, 0, 500) . '...' : $response;
        // log_activity('PropertyFinder API createListing response (HTTP ' . $httpCode . '): ' . $logResponse);

        $responseData = json_decode($response, true);

        if ($httpCode === 201 || $httpCode === 200) {
            log_activity('PropertyFinder API: Listing created successfully ' . $response);
            return ['success' => true, 'data' => $responseData];
        }

        // Default error message
        $errorMessage = 'Failed to create Property Finder listing';


        log_activity('PropertyFinder API: Failed to create listing. HTTP ' . $httpCode . ' Response: ' . json_encode($responseData));
        return ['success' => false, 'error' => $errorMessage, 'details' => $responseData];
    }

    /**
     * Publish a listing to make it live
     * 
     * @param string $accessToken Bearer token
     * @param string $listingId The PropertyFinder listing ID
     * @return array Response with success status and data/error
     */
    public function publishListing($accessToken, $listingId)
    {
        $url = $this->baseUrl . '/v1/listings/' . $listingId . '/publish';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        // log_activity('PropertyFinder: Publish response ' . json_encode($response));
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on listing publish: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        $responseData = json_decode($response, true);

        if ($httpCode === 200 || $httpCode === 202) {
            log_activity('PropertyFinder API: Listing published successfully - ID: ' . $listingId);
            return ['success' => true, 'data' => $responseData];
        }

        $errorMessage = isset($responseData['message']) ? $responseData['message'] : 'Unknown error';
        log_activity('PropertyFinder API: Failed to publish listing. HTTP ' . $httpCode . ' - ' . json_encode($response));
        return ['success' => false, 'error' => $errorMessage, 'details' => $responseData];
    }

    /**
     * Unpublish (deactivate) a listing
     * 
     * @param string $accessToken Bearer token
     * @param string $listingId The PropertyFinder listing ID
     * @return array Response with success status and data/error
     */
    public function unpublishListing($accessToken, $listingId)
    {
        $url = $this->baseUrl . '/v1/listings/' . $listingId . '/unpublish';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on listing unpublish: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        $responseData = json_decode($response, true);

        if ($httpCode === 200 || $httpCode === 202) {
            log_activity('PropertyFinder API: Listing unpublished successfully - ID: ' . $listingId);
            return ['success' => true, 'data' => $responseData];
        }

        $errorMessage = isset($responseData['message']) ? $responseData['message'] : 'Unknown error';
        log_activity('PropertyFinder API: Failed to unpublish listing. HTTP ' . $httpCode . ' - ' . $errorMessage);
        return ['success' => false, 'error' => $errorMessage, 'details' => $responseData];
    }

    /**
     * Delete a listing from PropertyFinder
     * 
     * @param string $accessToken Bearer token
     * @param string $listingId The PropertyFinder listing ID
     * @return array Response with success status and data/error
     */
    public function deleteListing($accessToken, $listingId)
    {
        $url = $this->baseUrl . '/v1/listings/' . $listingId;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on listing delete: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        $responseData = json_decode($response, true);

        if ($httpCode === 200 || $httpCode === 202 || $httpCode === 204) {
            log_activity('PropertyFinder API: Listing deleted successfully - ID: ' . $listingId);
            return ['success' => true, 'data' => $responseData];
        }

        $errorMessage = isset($responseData['message']) ? $responseData['message'] : 'Unknown error';
        log_activity('PropertyFinder API: Failed to delete listing. HTTP ' . $httpCode . ' - ' . $errorMessage);
        return ['success' => false, 'error' => $errorMessage, 'details' => $responseData];
    }

    /**
     * Get listing status from PropertyFinder
     * 
     * @param string $accessToken Bearer token
     * @param string $listingId The PropertyFinder listing ID
     * @return array|null Listing data or null on failure
     */
    public function getListing($accessToken, $listingId)
    {
        $url = $this->baseUrl . '/v1/listings/' . $listingId;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on get listing: ' . $curlError);
            return null;
        }

        if ($httpCode !== 200 || !$response) {
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Get all listings from PropertyFinder (both published and drafts)
     * 
     * @param string $accessToken Bearer token
     * @return array Response with success status and listings data
     */
    public function getAllListings($accessToken)
    {
        // Get both published and draft listings
        $url = $this->baseUrl . '/v1/listings?draft=true&page=1&perPage=100';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; Emirates-CRM/1.0; +https://emiratescrm.com)',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('PropertyFinder API CURL Error on get all listings: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        if ($httpCode !== 200 || !$response) {
            log_activity('PropertyFinder API: Failed to get all listings. HTTP ' . $httpCode);
            return ['success' => false, 'error' => 'Failed to fetch listings'];
        }

        $responseData = json_decode($response, true);

        return ['success' => true, 'data' => $responseData];
    }

    /**
     * Map CRM property data to PropertyFinder listing format
     * 
     * @param object $property Property object from database
     * @param string $portal Portal name ('propertyfinder' or 'bayut')
     * @param string $city City/Emirate for the listing (dubai, abu_dhabi, etc.)
     * @param array|null $complianceData Official DLD compliance data (optional, recommended for Dubai/Abu Dhabi)
     * @return array Formatted listing data for API
     */
    public function mapPropertyToListing($property, $portal = 'propertyfinder', $city = 'dubai', $complianceData = null)
    {
        // Determine price type from purpose (sale or rental frequency)
        $priceType = 'sale';
        if (isset($property->purpose) && stripos($property->purpose, 'rent') !== false) {
            // Map rent duration to price type
            $rentDuration = strtolower($property->rent_duration ?? 'yearly');
            $priceTypeMap = [
                'yearly' => 'yearly',
                'monthly' => 'monthly',
                'weekly' => 'weekly',
                'daily' => 'daily'
            ];
            $priceType = $priceTypeMap[$rentDuration] ?? 'yearly';
        }

        // Map category (residential/commercial)
        $category = strtolower($property->category ?? 'residential');

        // Map property type to API format (lowercase, hyphenated)
        $propertyType = strtolower(str_replace(' ', '-', $property->property_type ?? 'apartment'));

        // Map UAE emirate
        $uaeEmirate = strtolower(str_replace(' ', '_', $city));

        // Build the listing data with correct API structure
        $listingData = [
            'reference' => $property->property_reference,
            'category' => $category,
            'type' => $propertyType,
            'title' => [
                'en' => $property->project_name ?? ''
            ],
            'description' => [
                'en' => strip_tags($property->description ?? '')
            ],
            'size' => intval(round(floatval($property->area ?? 0))),
            'uaeEmirate' => $uaeEmirate,
        ];

        // Build price object with amounts
        $priceAmount = intval(($property->price ?? 0) * 100); // Convert to fils from AED(2 decimal places)
        $listingData['price'] = [
            'type' => $priceType,
            'amounts' => []
        ];

        // Set the amount for the matching price type
        $listingData['price']['amounts'][$priceType] = $priceAmount;

        // Add downpayment for sale listings (required)
        if ($priceType === 'sale') {
            $listingData['price']['downpayment'] = 0; // If sale, full price as downpayment
        }

        // Map bedrooms (API uses strings like "studio", "1", "2", etc.)
        if (isset($property->bedrooms)) {
            $bedroomValue = intval($property->bedrooms);
            if ($bedroomValue === 0) {
                $listingData['bedrooms'] = 'studio';
            } else {
                $listingData['bedrooms'] = (string) $bedroomValue;
            }
        }

        // Map bathrooms (required unless Land/Farm) - API uses strings
        if (isset($property->bathrooms)) {
            $bathroomValue = intval($property->bathrooms);
            if ($bathroomValue === 0) {
                $listingData['bathrooms'] = 'none';
            } else {
                $listingData['bathrooms'] = (string) $bathroomValue;
            }
        }

        // Map furnishing status to furnishingType
        if (!empty($property->furnishing)) {
            $furnishingMap = [
                'furnished' => 'furnished',
                'semi-furnished' => 'semi-furnished',
                'unfurnished' => 'unfurnished',
                // Handle uppercase variations
                'Furnished' => 'furnished',
                'Semi-Furnished' => 'semi-furnished',
                'Unfurnished' => 'unfurnished'
            ];
            $listingData['furnishingType'] = $furnishingMap[$property->furnishing] ?? 'unfurnished';
        } else {
            $listingData['furnishingType'] = 'unfurnished';
        }

        // Add parking availability (hasParkingOnSite - boolean)
        if (!empty($property->parking_availability)) {
            $listingData['hasParkingOnSite'] = true;
        }

        // Add DLD compliance for Dubai and Abu Dhabi
        if (in_array($uaeEmirate, ['dubai', 'abu_dhabi'])) {
            // Use official DLD compliance data if available
            if (!empty($property->permit_number)) {
                // Use official compliance data from DLD
                $listingData['compliance'] = [
                    'type' => 'rera',
                    'listingAdvertisementNumber' => $property->permit_number,
                    // 'issuingClientLicenseNumber' => $complianceData['compliance']['issuingClientLicenseNumber'] ?? $property->license_number,
                    // 'userConfirmedDataIsCorrect' => true
                ];

                // Optional: Add advertisement license issuance date if available
                if (isset($complianceData['compliance']['advertisementLicenseIssuanceDate'])) {
                    $listingData['compliance']['advertisementLicenseIssuanceDate'] = $complianceData['compliance']['advertisementLicenseIssuanceDate'];
                }

                // Validate property type against DLD listingType
                if (isset($complianceData['property']['listingType'])) {
                    $dldListingType = $complianceData['property']['listingType'];
                    $currentType = $propertyType;

                    // Map DLD listingType to allowed property types
                    $allowedTypesMap = [
                        'Unit' => ['apartment', 'duplex', 'full-floor', 'half-floor', 'penthouse', 'hotel-apartment'],
                        'Villa' => ['villa', 'townhouse', 'bungalow'],
                        'Building' => ['compound', 'whole-building', 'bulk-rent-unit', 'bulk-sale-unit', 'labor-camp', 'office-space', 'retail', 'shop', 'showroom', 'warehouse', 'factory', 'business-center', 'co-working-space', 'staff-accommodation'],
                        'Land' => ['land', 'farm', 'villa', 'townhouse', 'bungalow', 'whole-building']
                    ];

                    // Check if current property type is allowed for this DLD listing type
                    $allowedTypes = $allowedTypesMap[$dldListingType] ?? [];
                    if (!empty($allowedTypes) && !in_array($currentType, $allowedTypes)) {
                        // Type mismatch warning will be caught in validation
                    }
                }
            }
        }

        // Build media structure
        $media = [
            'images' => [],
        ];

        // Process architecture_images - array of full URLs stored in DB
        if (!empty($property->architecture_images)) {
            $archImages = is_string($property->architecture_images)
                ? json_decode($property->architecture_images, true)
                : $property->architecture_images;

            if (!empty($archImages) && is_array($archImages)) {
                if (!empty($property->thumbnail)) {
                    $media['images'][] = [
                        'original' => [
                            'url' => $property->thumbnail, // Use thumbnail URL for original image
                        ],
                    ];
                }
                foreach ($archImages as $key => $value) {

                    // Map architecture_images array positions to image types
                    if (isset($archImages[$key]) && !empty($archImages[$key])) {
                        $media['images'][] = [
                            'original' => [
                                'url' => $archImages[$key],
                            ],
                        ];
                    }
                }

            }
        }

        // Add YouTube video if available
        if (!empty($property->youtube_video_link)) {
            $media['videos'] = [
                'default' => $property->youtube_video_link,
                'view360' => null
            ];
        }

        // Add media to listing
        $listingData['media'] = $media;

        // Map amenities - extract name from JSON and convert to kebab-case
        if (!empty($property->amenities)) {
            $amenitiesData = is_string($property->amenities)
                ? json_decode($property->amenities, true)
                : $property->amenities;

            if (!empty($amenitiesData) && is_array($amenitiesData)) {
                $mappedAmenities = [];

                // Mapping from our amenity names to PropertyFinder API format
                $amenityNameMap = [
                    'Shared Gym' => 'shared-gym',
                    'Private Gym' => 'private-gym',
                    'Shared Pool' => 'shared-pool',
                    'Private Pool' => 'private-pool',
                    'Children\'s Pool' => 'childrens-pool',
                    'Central AC' => 'central-ac',
                    'Balcony' => 'balcony',
                    'Built-in Wardrobes' => 'built-in-wardrobes',
                    'Covered Parking' => 'covered-parking',
                    'Maids Room' => 'maids-room',
                    'Pets Allowed' => 'pets-allowed',
                    'Private Garden' => 'private-garden',
                    'Security' => 'security',
                    'Shared Spa' => 'shared-spa',
                    'View of Water' => 'view-of-water',
                    'View of Landmark' => 'view-of-landmark',
                    'Walk-in Closet' => 'walk-in-closet',
                    'Barbecue Area' => 'barbecue-area',
                    'Children\'s Play Area' => 'childrens-play-area',
                    'Concierge' => 'concierge',
                    'Dining in Building' => 'dining-in-building',
                    'Kitchen Appliances' => 'kitchen-appliances',
                    'Lobby in Building' => 'lobby-in-building',
                    'Maid Service' => 'maid-service',
                    'Networked' => 'networked',
                    'Private Jacuzzi' => 'private-jacuzzi',
                    'Study' => 'study',
                    'Vastu Compliant' => 'vastu-compliant',
                    'Conference Room' => 'conference-room'
                ];

                foreach ($amenitiesData as $amenity) {
                    if (isset($amenity['name']) && !empty($amenity['name'])) {
                        $amenityName = $amenity['name'];
                        // Use mapped value or convert to kebab-case
                        if (isset($amenityNameMap[$amenityName])) {
                            $mappedAmenities[] = $amenityNameMap[$amenityName];
                        } else {
                            // Fallback: convert to kebab-case
                            $mappedAmenities[] = strtolower(str_replace([' ', '\''], ['-', ''], $amenityName));
                        }
                    }
                }

                if (!empty($mappedAmenities)) {
                    $listingData['amenities'] = $mappedAmenities;
                }
            }
        }

        // Add developer if available
        if (!empty($property->developer)) {
            $listingData['developer'] = $property->developer;
        }

        return $listingData;
    }

    /**
     * Fetch properties from Bayut API (Test Method)
     * 
     * @return string JSON response
     */
    // public function fetchBayutProperties()
    // {
    //     $baseUrl = 'https://api.bayut.com/v1';
    //     $token = '46540240|vWKVHtOb3wYEhJtkOYTu9q9y5fTtekB0IgEhdX1p608c2482';

    //     $headers = [
    //         'Authorization: Bearer ' . $token,
    //         'Accept: application/json',
    //         'Content-Type: application/json',
    //     ];

    //     $ch = curl_init();

    //     curl_setopt_array($ch, [
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_SSL_VERIFYPEER => true,
    //         CURLOPT_HTTPHEADER => $headers,
    //     ]);

    //     /**
    //      * STEP 1: Fetch first user
    //      */
    //     curl_setopt($ch, CURLOPT_URL, $baseUrl . '/users');
    //     $usersResponse = curl_exec($ch);

    //     $usersData = json_decode($usersResponse, true);
    //     // return json_encode($usersData);

    //     if (empty($usersData['data'][1]['id'])) {
    //         curl_close($ch);
    //         return json_encode(['error' => 'No valid user found']);
    //     }

    //     $userId = $usersData['data'][1]['id'];

    //     /**
    //      * STEP 2: Fetch first category slug
    //      */
    //     curl_setopt($ch, CURLOPT_URL, $baseUrl . '/categories?per_page=1');
    //     $catResponse = curl_exec($ch);

    //     $catData = json_decode($catResponse, true);

    //     if (empty($catData['data'][0]['slug'])) {
    //         curl_close($ch);
    //         return json_encode(['error' => 'No valid category found']);
    //     }

    //     $categorySlug = $catData['data'][0]['slug'];

    //     /**
    //      * STEP 3: Fetch first location ID
    //      */
    //     curl_setopt($ch, CURLOPT_URL, $baseUrl . '/locations?per_page=1');
    //     $locResponse = curl_exec($ch);

    //     $locData = json_decode($locResponse, true);

    //     if (empty($locData['data'][0]['id'])) {
    //         curl_close($ch);
    //         return json_encode(['error' => 'No valid location found']);
    //     }

    //     $locationId = $locData['data'][0]['id'];

    //     /**
    //      * STEP 4: Create property
    //      */
    //     $payload = [
    //         "reference" => "REF-" . time(),
    //         "title" => [
    //             "en" => "API Test Property"
    //         ],
    //         "description" => [
    //             "en" => "Property created dynamically via API"
    //         ],
    //         "user_id" => $userId,
    //         "purpose" => "rent",
    //         "category" => $categorySlug,
    //         "location_id" => $locationId,
    //         "construction_status" => "completed",
    //         "price" => 150000,
    //         "area" => 1200,
    //         "permit_number" => "71145437455",

    //         "rental_details" => [
    //             "rent_frequency" => "yearly"
    //         ],

    //         "images" => [
    //             [
    //                 "title" => "Main Image",
    //                 "path" => "https://images.pexels.com/photos/31344895/pexels-photo-31344895.jpeg",
    //                 "is_main" => true
    //             ]
    //         ]
    //     ];

    //     $jsonPayload = json_encode($payload);

    //     curl_setopt_array($ch, [
    //         CURLOPT_URL => $baseUrl . '/properties',
    //         CURLOPT_POST => true,
    //         CURLOPT_POSTFIELDS => $jsonPayload,
    //         CURLOPT_HTTPHEADER => array_merge($headers, [
    //             'Content-Length: ' . strlen($jsonPayload)
    //         ]),
    //     ]);

    //     $propertyResponse = curl_exec($ch);
    //     $curlError = curl_error($ch);

    //     curl_close($ch);

    //     if ($curlError) {
    //         return json_encode(['error' => $curlError]);
    //     }

    //     return json_encode(["message" => "property created successfully", "data" => $propertyResponse]);
    // }



    // public function createBayutListing()
    // {
    //     $baseUrl = 'https://api.bayut.com/v1';
    //     $token = '46540240|vWKVHtOb3wYEhJtkOYTu9q9y5fTtekB0IgEhdX1p608c2482';

    //     $headers = [
    //         'Authorization: Bearer ' . $token,
    //         'Accept: application/json',
    //         'Content-Type: application/json',
    //     ];



    //     // ---------- STEP 2: Create property ----------

    //     $propertyPayload = [
    //         "reference" => "REF-" . time(),
    //         "title" => [
    //             "en" => "Test Apartment"
    //         ],
    //         "description" => [
    //             "en" => "Test description"
    //         ],
    //         "user_id" => 123,
    //         "purpose" => "rent",
    //         "category" => "Apartments",
    //         "location_id" => 14550,
    //         "price" => 150000,

    //         "rental_details" => [
    //             "rent_frequency" => "yearly"
    //         ],
    //         "brn_number" => "76399",
    //         "images" => [
    //             [
    //                 "title" => "Main Image",
    //                 "path" => "https://picsum.photos/800/600",
    //                 "is_main" => true
    //             ]
    //         ]
    //     ];

    //     curl_setopt_array($ch, [
    //         CURLOPT_URL => $baseUrl . '/properties',
    //         CURLOPT_POSTFIELDS => json_encode($propertyPayload),
    //     ]);

    //     $propertyResponse = curl_exec($ch);

    //     curl_close($ch);

    //     return $propertyResponse;
    // }








}
