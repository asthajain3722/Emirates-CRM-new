<?php 

// defined('BASEPATH') or exit('No direct script access allowed');

class Whatsapp_message extends CI_Controller
{
    public function __construct()
    {
    }
    
    public function index()
    {
        
        $hubVerifyToken = '09d64cfb47d18b5089a6ab4e309f084f';
        $accessToken = '';
        
        // Verify the webhook
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['hub_challenge']) && isset($_GET['hub_verify_token']) && $_GET['hub_verify_token'] === $hubVerifyToken) {
            echo $_GET['hub_challenge'];
            exit;
        }
        
        // Handle the webhook event
        $requestData = file_get_contents('php://input');
        $requestData = json_decode($requestData, true);
        
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->insert(db_prefix().'_test_wa ',array(
            'message' => $requestData
        ));
        
        if (!empty($requestData['entry'])) {
            file_put_contents("response.txt", $requestData);
            
            foreach ($requestData['entry'] as $entry) {
                $changes = $entry['changes'];
                foreach ($changes as $change) {
                    $field = $change['field'];
                    $value = $change['value'];
        
                    // Handle the event based on the field and value
                    // You can write your own logic here
                }
            }
        }
        
        // Return a 200 OK response to acknowledge receipt of the event
        http_response_code(200);
    }
}
?>