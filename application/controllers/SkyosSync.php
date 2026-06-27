<?php

defined('BASEPATH') or exit('No direct script access allowed');

class SkyosSync extends App_Controller
{

    private $api_url;
    private $api_key;

    public function __construct()
    {
        parent::__construct();

        $this->api_url = SKYOS_API_URL;
        $this->api_key = SKYOS_API_KEY;
    }

    /**
     * Main sync method
     * Accessible via browser or CLI
     */
    public function index()
    {
        $output = [];
        $output[] = '=== SkyOS Call Sync Started at ' . date('Y-m-d H:i:s') . ' ===';

        // Fetch calls from SkyOS API
        $output[] = "\nFetching calls from SkyOS...";
        $calls = $this->fetchCalls();

        if (!$calls) {
            $output[] = "ERROR: Failed to fetch SkyOS data";
            $output[] = "=== Sync Completed at " . date('Y-m-d H:i:s') . " ===\n";

            $this->outputResults($output);
            return;
        }

        $output[] = "Fetched " . count($calls) . " calls from API";

        // Load model
        $this->load->model('Skyos_model');

        // Sync calls
        $output[] = "\nProcessing calls...";
        $result = $this->Skyos_model->sync_skyos_calls($calls);

        $output[] = "Inserted: {$result['inserted']}";
        $output[] = "Existing (skipped): {$result['existing']}";
        $output[] = "Skipped (errors): {$result['skipped']}";

        // Log activity
        log_activity('SkyOS Call Sync: Inserted=' . $result['inserted'] . ', Existing=' . $result['existing'] . ', Skipped=' . $result['skipped']);

        $output[] = "\n=== Summary ===";
        $output[] = "Total Inserted: {$result['inserted']}";
        $output[] = "Total Existing: {$result['existing']}";
        $output[] = "Total Skipped: {$result['skipped']}";
        $output[] = "=== Sync Completed at " . date('Y-m-d H:i:s') . " ===\n";

        $this->outputResults($output);
    }


    //     public function sync_ajax()
// {
//     $calls = $this->fetchCalls();

    //     if (!$calls) {
//         echo json_encode([
//             'success' => false,
//             'message' => 'Failed to fetch SkyOS data'
//         ]);
//         exit;
//     }

    //     // ✅ LOAD YOUR MODEL
//     $this->load->model('Skyos_model');

    //     // ✅ CALL YOUR FUNCTION
//     $result = $this->Skyos_model->sync_skyos_calls($calls);

    //     header('Content-Type: application/json');

    //     echo json_encode([
//         'success' => true,
//         'message' => 'Inserted: '.$result['inserted'].
//                     ' Updated: '.$result['updated'].
//                     ' Skipped: '.$result['skipped']
//     ]);

    //     exit;


    // }


    public function sync_ajax()
    {
        $calls = $this->fetchCalls();
        if (!$calls) {

            echo json_encode([
                'success' => false,
                'message' => 'Failed to fetch SkyOS data'
            ]);

            exit;

        }

        // LOAD MODEL
        $this->load->model('Skyos_model');

        // CALL SYNC FUNCTION
        $result = $this->Skyos_model->sync_skyos_calls($calls);


        header('Content-Type: application/json');


        echo json_encode([

            'success' => true,

            'message' =>
                'Inserted: ' . $result['inserted'] .
                ' | Existing: ' . $result['existing'] .
                ' | Skipped: ' . $result['skipped']

        ]);
        exit;
    }


    private function fetchCalls()
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-API-KEY: ' . $this->api_key
        ]);

        $response = curl_exec($ch);

        curl_close($ch);

        $result = json_decode($response, true);

        return $result['data'] ?? [];
    }

    private function leadExists($lead_id)
    {
        $this->db->where('description LIKE', "%Lead ID: $lead_id%");
        return $this->db->count_all_results(db_prefix() . 'leads') > 0;
    }

    private function getStaffByEmail($email)
    {
        $this->db->where('email', $email);

        $staff = $this->db->get(db_prefix() . 'staff')->row();

        return $staff->staffid ?? 0;
    }

    private function getStatusId($name)
    {
        $this->db->where('name', $name);

        return $this->db
            ->get(db_prefix() . 'leads_status')
            ->row()
            ->id ?? 1;
    }

    private function getSourceId($name)
    {
        $this->db->where('name', $name);

        return $this->db
            ->get(db_prefix() . 'leads_sources')
            ->row()
            ->id ?? 1;
    }

    /**
     * Output results for CLI or browser
     *
     * @param array $output Array of output lines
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
