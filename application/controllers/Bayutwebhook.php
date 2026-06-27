<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * BayutWebhook Controller
 * Receives lead webhooks from Bayut's WhatsApp integration
 * Validates signature and creates leads in the CRM
 */
class Bayutwebhook extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('leads_model');

        // Disable CSRF protection for webhook endpoint
        $this->config->set_item('csrf_protection', FALSE);
    }

    /**
     * Main webhook endpoint
     * Receives POST requests from Bayut with lead data
     * Accessible via: yoursite.com/bayutwebhook or CLI
     */
    public function index()
    {
        // Log the incoming request
        log_activity('Bayut Webhook: Request received');

        // Get raw POST body
        $body = file_get_contents('php://input');

        if (empty($body)) {
            log_activity('Bayut Webhook: Empty request body');
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Empty request body']));
            return;
        }

        // Validate signature
        $validatedKey = $this->validateSignature($body);
        if (!$validatedKey) {
            log_activity('Bayut Webhook: Invalid signature');
            $this->output
                ->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Invalid signature']));
            return;
        }

        // Parse JSON payload
        $payload = json_decode($body, true);

        if (!$payload) {
            log_activity('Bayut Webhook: Invalid JSON payload');
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Invalid JSON']));
            return;
        }

        // Process the lead
        $result = $this->processLead($payload, $validatedKey);

        if ($result['success']) {
            log_activity('Bayut Webhook: Lead processed successfully - ID: ' . $result['lead_id']);
            $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode($result));
        } else {
            log_activity('Bayut Webhook: Failed to process lead - ' . $result['message']);
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode($result));
        }
    }

    /**
     * Validate webhook signature using X-Bayut-Signature header
     * 
     * @param string $body Raw request body
     * @return string|bool Validated key name or false if invalid
     */
    private function validateSignature($body)
    {
        // Get signature from header
        $receivedSignature = $this->input->get_request_header('X-Bayut-Signature');

        if (empty($receivedSignature)) {
            return false;
        }

        // Try validating with key 1
        $key1 = 'bayut_api_key_1';
        $secretKey1 = get_option($key1);
        if (!empty($secretKey1)) {
            $expectedSignature1 = md5($secretKey1 . $body, false);
            if (strcasecmp($receivedSignature, $expectedSignature1) === 0) {
                return $key1;
            }
        }

        // Try validating with key 2
        $key2 = 'bayut_api_key_2';
        $secretKey2 = get_option($key2);
        if (!empty($secretKey2)) {
            $expectedSignature2 = md5($secretKey2 . $body, false);
            if (strcasecmp($receivedSignature, $expectedSignature2) === 0) {
                return $key2;
            }
        }

        log_activity('Bayut Webhook: Invalid signature or keys not configured');
        return false;
    }

    /**
     * Process Bayut lead and create in database
     * 
     * @param array $payload Bayut lead data
     * @param string $validatedKey The API key that validated the request
     * @return array Result with success status and lead_id or error message
     */
    private function processLead($payload, $validatedKey)
    {
        try {
            // Check for duplicate based on validation rules
            if ($this->isDuplicate($payload)) {
                return [
                    'success' => false,
                    'message' => 'Duplicate lead (email or phone already exists)',
                    'bayut_id' => $payload['id'] ?? null
                ];
            }

            // Map Bayut data to CRM lead structure
            $lead = $this->mapBayutLead($payload, $validatedKey);

            // Insert lead
            $leadId = $this->leads_model->add($lead);

            if (!$leadId) {
                return [
                    'success' => false,
                    'message' => 'Failed to insert lead into database'
                ];
            }

            return [
                'success' => true,
                'lead_id' => $leadId,
                'bayut_id' => $payload['id'] ?? null,
                'message' => 'Lead created successfully'
            ];

        } catch (Exception $e) {
            log_activity('Bayut Webhook Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error processing lead: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Check if lead is duplicate based on validation rules
     * 
     * @param array $payload Bayut lead data
     * @return bool True if duplicate exists
     */
    private function isDuplicate($payload)
    {
        $validationFields = json_decode(get_option('lead_unique_validation'));

        if (empty($validationFields) || !is_array($validationFields)) {
            return false;
        }

        // Extract email and phone from enquirer
        $email = $payload['enquirer']['email'] ?? null;
        $phone = $payload['enquirer']['phone_number'] ?? null;

        // Strip leading + from phone number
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
     * Map Bayut lead data to CRM lead structure
     * 
     * @param array $payload Bayut lead data
     * @param string $validatedKey The API key that validated the request
     * @return array Mapped lead data
     */
    private function mapBayutLead($payload, $validatedKey)
    {
        $lead = [];

        // Basic enquirer information
        $lead['name'] = $payload['enquirer']['name'] ?? '';

        // Email (if present)
        $lead['email'] = $payload['enquirer']['email'] ?? '';

        // Phone number (strip leading +)
        $phone = $payload['enquirer']['phone_number'] ?? '';
        $lead['phonenumber'] = $phone ? ltrim($phone, '+') : '';

        // Build description from Bayut data (comma-separated)
        $descriptionParts = [];

        // Add Bayut ID
        if (!empty($payload['id'])) {
            $descriptionParts[] = 'Bayut ID: ' . $payload['id'];
        }

        // Add listing information (if present)
        if (isset($payload['listing'])) {
            if (!empty($payload['listing']['reference'])) {
                $descriptionParts[] = 'Reference: ' . $payload['listing']['reference'];
            }
            if (!empty($payload['listing']['url'])) {
                $descriptionParts[] = 'Listing URL: <a href="' . $payload['listing']['url'] . '" target="_blank">' . $payload['listing']['url'] . '</a>';
            }
        }

        // // Add message
        // if (!empty($payload['message'])) {
        //     $descriptionParts[] = 'Message: ' . $payload['message'];
        // }

        // // Add enquirer intent (if present)
        // if (!empty($payload['enquirer']['intent'])) {
        //     $descriptionParts[] = 'Intent: ' . $payload['enquirer']['intent'];
        // }

        $lead['description'] = implode("\n", $descriptionParts);

        // Date added (from received_at)
        $lead['dateadded'] = isset($payload['received_at'])
            ? date('Y-m-d H:i:s', strtotime($payload['received_at']))
            : date('Y-m-d H:i:s');

        // Determine source (Bayut or Dubizzle) based on URL keywords
        $sourceName = $this->determineSourceFromUrls($payload);

        // Append location based on validated key
        if ($validatedKey === 'bayut_api_key_1') {
            $sourceName .= ' Dubai';
        } else {
            $sourceName .= ' Abu Dhabi';
        }
        $lead['source'] = $this->getSourceIdByName($sourceName);

        // Get or create default status
        $lead['status'] = $this->getStatusIdByName("new lead") ?: 1;

        // Assign to agent if email matches, otherwise assign to admin
        $lead['assigned'] = $this->findAssignedAgent($payload);
        $lead['addedfrom'] = $lead['assigned'];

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
     * Find and assign agent based on email, or default to admin
     * 
     * @param array $payload Bayut lead data
     * @return int Staff ID
     */
    private function findAssignedAgent($payload)
    {
        // Check if agent email is provided
        if (isset($payload['agent']['email']) && !empty($payload['agent']['email'])) {
            // Try to find staff with matching email
            $this->db->where('email', $payload['agent']['email']);
            $this->db->where('active', 1);
            $staff = $this->db->get(db_prefix() . 'staff')->row();

            if ($staff) {
                return $staff->staffid;
            }
        }

        // Default to first admin user
        $this->db->where('admin', 1);
        $this->db->where('active', 1);
        $this->db->limit(1);
        $admin = $this->db->get(db_prefix() . 'staff')->row();

        return $admin ? $admin->staffid : 0;
    }

    /**
     * Determine source (Bayut or Dubizzle) by checking URL keywords
     * 
     * @param array $payload Bayut lead data
     * @return string Source name ('Bayut' or 'Dubizzle')
     */
    private function determineSourceFromUrls($payload)
    {
        // Check agent URL
        if (isset($payload['agent']['url'])) {
            $agentUrl = strtolower($payload['agent']['url']);
            if (strpos($agentUrl, 'dubizzle') !== false) {
                return 'Dubizzle';
            }
            if (strpos($agentUrl, 'bayut') !== false) {
                return 'Bayut';
            }
        }

        // Check listing URL
        if (isset($payload['listing']['url'])) {
            $listingUrl = strtolower($payload['listing']['url']);
            if (strpos($listingUrl, 'dubizzle') !== false) {
                return 'Dubizzle';
            }
            if (strpos($listingUrl, 'bayut') !== false) {
                return 'Bayut';
            }
        }

        // Default to Bayut if no keyword found
        return 'Bayut';
    }

    /**
     * Get source ID by name from tblleads_sources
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

        // Log warning if source not found
        log_activity('Bayut Webhook Warning: Source "' . $sourceName . '" not found in database');
        return 0;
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
}
