<?php

// Main Execution Handler
function main()
{
   
    $result = StoreDubizzleLeads();
    $result = StoreBayutLeads();
}

function StoreDubizzleLeads()
{
    // Database configuration
    $dbConfig = [
        'host' => 'localhost',
        'username' => 'agluxury_crm',
        'password' => '@A12cm%pass',
        'database' => 'agluxury_crm'
    ];

    try {
        // Initialize database connection
        $db = new mysqli($dbConfig['host'], $dbConfig['username'], $dbConfig['password'], $dbConfig['database']);

        if ($db->connect_error) {
            throw new Exception("Database connection failed: " . $db->connect_error);
        }

        // Get API key from database
        $apiKey = getApiKeyFromDb($db, "dubiz_api_key");
        if (!$apiKey) {
            throw new Exception("Dubizzle API key not found in database");
        }
        // Calculate timestamp (current time minus 30 minutes)
        $timestamp = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $encodedTimestamp = urlencode($timestamp);

        // API endpoint with dynamic timestamp
        $apiUrl = "https://dubizzle.com/profolio/api-v7/stats/website-client-leads?timestamp={$encodedTimestamp}&target=listing&type=email&is_trulead=1";

        // Add API key to headers
        $headers = [
            'Authorization: Bearer ' . $apiKey,
            'Accept: application/json'
        ];

        // Fetch data from API
        $leadsData = fetchFromApi($apiUrl, $headers);
        $leads = json_decode($leadsData, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON response from API");
        }

        $processedCount = 0;

        foreach ($leads as $lead) {
            // Validate required fields
            if (empty($lead['actor_details']) || empty($lead['agent_details'])) {
                continue;
            }

            $actor = $lead['actor_details'];
            $agent = $lead['agent_details'];

            // Get staff ID
            $staffId = getStaffIdByEmail($db, $agent['email']);
            if (!$staffId) {
                error_log("Staff not found for email: " . $agent['email']);
                continue;
            }

            // Prepare lead data
            $leadData = [
                'name' => !empty($actor['name']) ? $actor['name'] : '',
                'phonenumber' => !empty($actor['cell']) ? $actor['cell'] : '',
                'email' => !empty($actor['email']) ? $actor['email'] : '',
                'description' => !empty($actor['message']) ? $actor['message'] : '',
                'assigned' => $staffId,
                'source' => 11, // Fixed value
                'status' => 14, // Fixed value
                'dateadded' => date('Y-m-d H:i:s')
            ];

            // Insert into database
            $inserted = insertLead($db, $leadData);
            if ($inserted) {
                $processedCount++;
            }
        }

        $db->close();
        return $processedCount;
    } catch (Exception $e) {
        error_log("Error in StoreDubizzleLeads: " . $e->getMessage());
        if (isset($db) && $db instanceof mysqli) {
            $db->close();
        }
        return false;
    }
}

function StoreBayutLeads()
{
    // Database configuration
    $dbConfig = [
        'host' => 'localhost',
        'username' => 'agluxury_crm',
        'password' => '@A12cm%pass',
        'database' => 'agluxury_crm'
    ];

    try {
        // Initialize database connection
        $db = new mysqli($dbConfig['host'], $dbConfig['username'], $dbConfig['password'], $dbConfig['database']);

        if ($db->connect_error) {
            throw new Exception("Database connection failed: " . $db->connect_error);
        }

        // Get API key from database
        $apiKey = getApiKeyFromDb($db, "bayut_api_key");
        if (!$apiKey) {
            throw new Exception("Dubizzle API key not found in database");
        }

        // Calculate timestamp (current time minus 30 minutes)
        $timestamp = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $encodedTimestamp = urlencode($timestamp);

        // API endpoint with dynamic timestamp
        $apiUrl = "www.bayut.com/api-v7/stats/website-client-leads?timestamp={$encodedTimestamp}&target=listing&type=email&is_trulead=1";

        // Add API key to headers
        $headers = [
            'Authorization: Bearer ' . $apiKey,
            'Accept: application/json'
        ];

        // Fetch data from API
        $leadsData = fetchFromApi($apiUrl, $headers);
        $leads = json_decode($leadsData, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON response from API");
        }

        $processedCount = 0;

        foreach ($leads as $lead) {
            // Validate required fields
            if (empty($lead['actor_details']) || empty($lead['agent_details'])) {
                continue;
            }

            $actor = $lead['actor_details'];
            $agent = $lead['agent_details'];

            // Get staff ID
            $staffId = getStaffIdByEmail($db, $agent['email']);
            if (!$staffId) {
                error_log("Staff not found for email: " . $agent['email']);
                continue;
            }

            // Prepare lead data
            $leadData = [
                'name' => !empty($actor['name']) ? $actor['name'] : '',
                'phonenumber' => !empty($actor['cell']) ? $actor['cell'] : '',
                'email' => !empty($actor['email']) ? $actor['email'] : '',
                'description' => !empty($actor['message']) ? $actor['message'] : '',
                'assigned' => $staffId,
                'source' => 10, // Fixed value
                'status' => 14, // Fixed value
                'dateadded' => date('Y-m-d H:i:s')
            ];

            // Insert into database
            $inserted = insertLead($db, $leadData);
            if ($inserted) {
                $processedCount++;
            }
        }

        $db->close();
        return $processedCount;
    } catch (Exception $e) {
        error_log("Error in StoreDubizzleLeads: " . $e->getMessage());
        if (isset($db) && $db instanceof mysqli) {
            $db->close();
        }
        return false;
    }
}



///UTILITY FUNCTIONS

//Gets API key from database

function getApiKeyFromDb($db, $name = "dubiz_api_key")
{
    $stmt = $db->prepare("SELECT value FROM tbloptions WHERE name = 'dubiz_api_key'");
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['value'];
    }

    return false;
}

/// Fetches data from API with headers

function fetchFromApi($url, $headers = [])
{
    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => $headers
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        throw new Exception("Curl error: " . curl_error($ch));
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($httpCode !== 200) {
        throw new Exception("API request failed with HTTP code: " . $httpCode);
    }

    curl_close($ch);
    return $response;
}


// Gets staff ID by email

function getStaffIdByEmail($db, $email)
{
    $stmt = $db->prepare("SELECT staffid FROM tblstaff WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['staffid'];
    }

    return false;
}


///Inserts lead into database

function insertLead($db, $leadData)
{
    $stmt = $db->prepare("INSERT INTO tblleads 
        (name, phonenumber, email, description, assigned, source, status, dateadded) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssssiiis",
        $leadData['name'],
        $leadData['phonenumber'],
        $leadData['email'],
        $leadData['description'],
        $leadData['assigned'],
        $leadData['source'],
        $leadData['status'],
        $leadData['dateadded']
    );

    return $stmt->execute();
}


// Execute
exit(main());
