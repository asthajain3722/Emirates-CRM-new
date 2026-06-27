<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * ExpireLeads Controller
 * Processes expired db_leads and resets their status
 * Can be run via cron job or CLI
 */
class ExpireLeads extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Main process method
     * Accessible via: CLI or direct URL access
     */
    public function index()
    {
        $output = [];
        $output[] = '=== Expire Leads Process Started at ' . date('Y-m-d H:i:s') . ' ===';

        $totalProcessed = 0;
        $totalExpired = 0;
        $totalNotExpired = 0;
        $totalCleared = 0;

        try {
            // Get all db_leads with non-null expires_at
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('expires_at IS NOT NULL', null, false);
            $leads = $this->db->get(db_prefix() . 'db_leads');

            $output[] = 'Found ' . $leads->num_rows() . ' leads to process';

            $currentTime = time();

            if ($leads->num_rows() > 0) {
                foreach ($leads->result() as $lead) {
                    $totalProcessed++;

                    $expiresAt = strtotime($lead->expires_at);
                    $lastStatusChange = !empty($lead->last_status_change) ? strtotime($lead->last_status_change) : null;

                    // Check if expires_at is less than current time (expired)
                    if ($expiresAt < $currentTime) {
                        // Lead has expired

                        // If last_status_change doesn't exist OR last_status_change >= expires_at
                        if ($lastStatusChange === null || $lastStatusChange >= $expiresAt) {
                            // User never changed status or changed it after expiry time
                            // Set assigned = 151 and expires_at = null
                            $updateData = [
                                'assigned' => 151,
                                'expires_at' => null,
                                'campaign_id' => 0,
                            ];
                            $totalExpired++;
                            $output[] = "  Lead ID {$lead->id}: EXPIRED - assigned set to 151 (no status change or changed after expiry)";
                        } else {
                            // last_status_change < expires_at (user changed status before expiry)
                            // Just clear expires_at
                            $updateData = ['expires_at' => null];
                            $totalCleared++;
                            $output[] = "  Lead ID {$lead->id}: Status changed before expiry - just clearing expires_at";
                        }

                        // Update the lead
                        $this->db->reset_query();
                        $this->db->cache_off();
                        $this->db->where('id', $lead->id);
                        $this->db->update(db_prefix() . 'db_leads', $updateData);
                    } else {
                        // Lead has not expired yet (expires_at >= current time)
                        $totalNotExpired++;
                        $remainingHours = round(($expiresAt - $currentTime) / 3600, 1);
                        $output[] = "  Lead ID {$lead->id}: Not expired yet (expires in {$remainingHours} hours)";
                    }
                }
            }

            $output[] = "\n=== Summary ===";
            $output[] = "Total Processed: {$totalProcessed}";
            $output[] = "Total Expired (assigned set to 151): {$totalExpired}";
            $output[] = "Total Cleared (status changed before expiry): {$totalCleared}";
            $output[] = "Total Not Expired: {$totalNotExpired}";
            $output[] = "=== Process Completed at " . date('Y-m-d H:i:s') . " ===\n";

            // Log activity
            log_activity('Expire Leads Process: Processed=' . $totalProcessed . ', Expired=' . $totalExpired . ', Cleared=' . $totalCleared . ', Not Expired=' . $totalNotExpired);

        } catch (Exception $e) {
            $output[] = 'ERROR: ' . $e->getMessage();
            log_activity('Expire Leads Process Error: ' . $e->getMessage());
        }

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
     * AJAX method to run expire leads process
     * Returns JSON response for frontend consumption
     */
    public function expire_ajax()
    {
        $totalProcessed = 0;
        $totalExpired = 0;
        $totalCleared = 0;
        $totalNotExpired = 0;

        try {
            $this->db->reset_query();
            $this->db->cache_off();
            $this->db->where('expires_at IS NOT NULL', null, false);
            $leads = $this->db->get(db_prefix() . 'db_leads');

            $currentTime = time();

            if ($leads->num_rows() > 0) {
                foreach ($leads->result() as $lead) {
                    $totalProcessed++;

                    $expiresAt = strtotime($lead->expires_at);
                    $lastStatusChange = !empty($lead->last_status_change) ? strtotime($lead->last_status_change) : null;

                    if ($expiresAt < $currentTime) {
                        if ($lastStatusChange === null || $lastStatusChange >= $expiresAt) {
                            $updateData = ['assigned' => 151, 'expires_at' => null];
                            $totalExpired++;
                        } else {
                            $updateData = ['expires_at' => null];
                            $totalCleared++;
                        }

                        $this->db->reset_query();
                        $this->db->cache_off();
                        $this->db->where('id', $lead->id);
                        $this->db->update(db_prefix() . 'db_leads', $updateData);
                    } else {
                        $totalNotExpired++;
                    }
                }
            }

            log_activity('Expire Leads (AJAX): Processed=' . $totalProcessed . ', Expired=' . $totalExpired . ', Cleared=' . $totalCleared);

            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'total_processed' => $totalProcessed,
                    'total_expired' => $totalExpired,
                    'total_cleared' => $totalCleared,
                    'total_not_expired' => $totalNotExpired,
                    'message' => "Processed: {$totalProcessed}, Reassigned: {$totalExpired}, Cleared: {$totalCleared}"
                ]));

        } catch (Exception $e) {
            log_activity('Expire Leads (AJAX) Error: ' . $e->getMessage());
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ]));
        }
    }
}
