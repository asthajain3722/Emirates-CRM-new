#!/usr/bin/env php
<?php

/**
 * Bayut Webhook Test Script
 * Tests the Bayut webhook endpoint with sample data
 */

echo "\n=== Bayut Webhook Test ===\n\n";

// Sample Bayut webhook payload
$payload = [
    "agent" => [
        "url" => "https://www.bayut.com/brokers/john-doe-575554.html",
        "id" => "575554",
        "name" => "John Doe",
        "email" => "john.doe@agent.com",
        "phone_number" => "971527654123"
    ],
    "listing" => [
        "url" => "https://www.bayut.com/property/details-1234567.html",
        "reference" => "BX-S-49811"
    ],
    "id" => "1291df0-afca-453e-a9b7-20cdfbb9f074",
    "message" => "Hi, I am interested in your property on Bayut.\nLink:\nhttps://www.bayut.com/pm/1234567/f6f497f5-e9b5-4ed6-b99b-163ec71f5b65\nReference no.: BX-S-49811",
    "received_at" => "2023-09-14T12:00:15.550546Z",
    "enquirer" => [
        "name" => "Jane Doe",
        "contact_link" => "https://www.bayut.com/whatsapp/lead?payload=...",
        "phone_number" => "+971527654321",
        "intent" => "Buying/Renting"
    ],
    "wam_id" => ""
];

$body = json_encode($payload);

// You need to set this - get it from your database tbloptions table
$secretKey = '133351e408c010b23808f61fb4a3a319';

if ($secretKey === 'YOUR_BAYUT_SECRET_KEY_HERE') {
    echo "❌ ERROR: Please edit this file and set your Bayut secret key on line 41\n";
    echo "   Run this SQL query to get it:\n";
    echo "   SELECT value FROM tbloptions WHERE name = 'bayut_api_secret_1';\n\n";
    exit(1);
}

// Calculate signature
$signature = md5($secretKey . $body, false);

echo "Testing with:\n";
echo "  Endpoint: http://localhost:8000/bayutwebhook\n";
echo "  Secret Key: " . substr($secretKey, 0, 10) . "...\n";
echo "  Signature: $signature\n\n";

echo "Sending webhook request...\n";

// Make POST request to the webhook endpoint
$ch = curl_init('http://localhost:8000/bayutwebhook');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-Bayut-Signature: ' . $signature,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Status: {$httpCode}\n";

if ($error) {
    echo "❌ CURL Error: {$error}\n\n";
    exit(1);
}

if ($httpCode !== 200) {
    echo "❌ FAILED: Non-200 response\n";
    echo "Response: {$response}\n\n";
    exit(1);
}

$result = json_decode($response, true);

if (!$result) {
    echo "❌ FAILED: Invalid response format\n";
    echo "Response: {$response}\n\n";
    exit(1);
}

echo "✅ SUCCESS!\n\n";
echo "Response:\n";
echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";

if (isset($result['lead_id'])) {
    echo "Lead created with ID: " . $result['lead_id'] . "\n";
    echo "Check your CRM leads section to verify.\n\n";
}

echo "Test with invalid signature...\n";
$ch = curl_init('http://localhost:8000/bayutwebhook');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-Bayut-Signature: invalid_signature_12345',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 401) {
    echo "✅ Signature validation working correctly (rejected invalid signature)\n\n";
} else {
    echo "⚠️  WARNING: Expected 401 for invalid signature, got {$httpCode}\n\n";
}

echo "✅ All tests completed!\n\n";
