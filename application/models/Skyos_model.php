<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Skyos_model extends App_Model
{

// public function sync_skyos_calls($calls)
// {

//     $inserted = 0;
//     $updated  = 0;
//     $skipped  = 0;

//     foreach ($calls as $call) {

//         $lead_name = $call['lead_data']['name'] ?? '';
//         $phone     = $call['lead_data']['phone_number'] ?? '';
//         $email     = $call['lead_data']['email'] ?? '';
//         $lead_id   = $call['lead_data']['lead_id'] ?? '';
//         $call_id   = $call['id'] ?? '';
        
//         // Get widget name for tag
//         $widget_name = $call['widget_details']['name'] ?? $call['widget_name'] ?? '';

//         if ($phone == '') {
//             $skipped++;
//             continue;
//         }

//         // ✅ FIND EXISTING LEAD
//         $this->db->like('description', 'Lead ID: '.$lead_id);
//         $existing = $this->db->get(db_prefix().'leads')->row();

//         // ✅ GET STAFF
//         $assigned_staff_id = 0;

//         if (!empty($call['agents'][0]['agent']['email'])) {

//             $agent_email = $call['agents'][0]['agent']['email'];

//             $this->db->where('email', $agent_email);

//             $staff = $this->db->get(db_prefix().'staff')->row();

//             if ($staff) {
//                 $assigned_staff_id = $staff->staffid;
//             }

//         }

//         // DATA
//         $recording_url = $call['recording_url'] ?? '';

//         $call_date = date(
//             'Y-m-d H:i:s',
//             strtotime($call['created_at'] ?? $call['start_time'] ?? 'now')
//         );

//         $duration = isset($call['call_details']['total_call_duration'])
//             ? intval($call['call_details']['total_call_duration'] / 1000)
//             : 0;

//          $description =
//             "Lead ID: ".$lead_id."<br>".
//             "Call ID: ".$call_id."<br>".
//             "campaign: ".$widget_name."<br>".  // ← ADD THIS LINE
//             "Recording: ".$recording_url;

//         // =====================================================
//         // INSERT NEW LEAD
//         // =====================================================

//         if (!$existing) {

//             $data = [
//                 'name'        => $lead_name,
//                 'phonenumber' => $phone,
//                 'email'       => $email,
//                 'assigned'    => $assigned_staff_id,
//                 'addedfrom'   => $assigned_staff_id,
//                 'dateadded'   => $call_date,
//                 'description' => $description,
//                 'source'      => 2,
//                 'status'      => 1,
//                 'hash'        => app_generate_hash(),
//                 'is_public'   => 1
//             ];

//             $this->db->insert(db_prefix().'leads', $data);
//             $lead_insert_id = $this->db->insert_id();

//             // ✅ ADD TAG IF WIDGET NAME EXISTS
//             if (!empty($widget_name) && $lead_insert_id) {
//                 $this->add_tag_to_lead($lead_insert_id, $widget_name);
//             }

//             $inserted++;

//         }
//         // =====================================================
//         // UPDATE EXISTING LEAD
//         // =====================================================
//         else {
//             $lead_insert_id = $existing->id;

//             $update_data = [
//                 'assigned'    => $assigned_staff_id,
//                 'email'       => $email,
//                 'name'        => $lead_name,
//                 'description' => $description
//             ];

//             $this->db->where('id', $lead_insert_id);
//             $this->db->update(db_prefix().'leads', $update_data);

//             // ✅ ADD TAG IF WIDGET NAME EXISTS (for existing leads too)
//             if (!empty($widget_name) && $lead_insert_id) {
//                 $this->add_tag_to_lead($lead_insert_id, $widget_name);
//             }

//             $updated++;
//         }

//         // =====================================================
//         // INSERT CALL LOG (CHECK DUPLICATE)
//         // =====================================================
//         $this->db->where('leadid', $lead_insert_id);
//         $this->db->where('date', $call_date);
//         $call_exist = $this->db->get(db_prefix().'call_log')->row();

//         if (!$call_exist) {
//             $this->db->insert(db_prefix().'call_log', [
//                 'leadid'         => $lead_insert_id,
//                 'staffid'        => $assigned_staff_id,
//                 'date'           => $call_date,
//                 'duration'       => $duration,
//                 'rel_type'       => 'lead',
//                 'recording_link' => $recording_url,
//             ]);
//         }
//     }

//     return [
//         'inserted' => $inserted,
//         'updated'  => $updated,
//         'skipped'  => $skipped
//     ];
// }


public function sync_skyos_calls($calls)
{

$inserted = 0;
$updated  = 0;
$skipped  = 0;

foreach ($calls as $call) {

    $lead_name = $call['lead_data']['name'] ?? '';
    $phone     = $call['lead_data']['phone_number'] ?? '';
    $email     = $call['lead_data']['email'] ?? '';
    $lead_id   = $call['lead_data']['lead_id'] ?? '';
    $call_id   = $call['id'] ?? '';

    $widget_name = $call['widget_details']['name'] ?? $call['widget_name'] ?? '';

    if ($phone == '') {
        $skipped++;
        continue;
    }

    // FIND EXISTING LEAD
    $this->db->like('description', 'Lead ID: '.$lead_id);
    $existing = $this->db->get(db_prefix().'leads')->row();


    // GET STAFF
    $assigned_staff_id = 0;

    if (!empty($call['agents'][0]['agent']['email'])) {

        $agent_email = $call['agents'][0]['agent']['email'];

        $this->db->where('email', $agent_email);

        $staff = $this->db->get(db_prefix().'staff')->row();

        if ($staff) {

            $assigned_staff_id = $staff->staffid;

        }

    }


    $recording_url = $call['recording_url'] ?? '';

    $call_date = date(
        'Y-m-d H:i:s',
        strtotime($call['created_at'] ?? $call['start_time'] ?? 'now')
    );

    $duration = isset($call['call_details']['total_call_duration'])
        ? intval($call['call_details']['total_call_duration'] / 1000)
        : 0;


    $description =
        "Lead ID: ".$lead_id."<br>".
        "Call ID: ".$call_id."<br>".
        "Campaign: ".$widget_name."<br>".
        "Recording: ".$recording_url;



    // =====================================================
    // INSERT NEW LEAD ONLY
    // =====================================================

    if (!$existing) {

        $data = [

            'name'        => $lead_name,
            'phonenumber' => $phone,
            'email'       => $email,
            'assigned'    => $assigned_staff_id,
            'addedfrom'   => $assigned_staff_id,
            'dateadded'   => $call_date,
            'description' => $description,
            'source'      => 2,
            'status'      => 1,
            'hash'        => app_generate_hash(),
            'is_public'   => 1

        ];

        $this->db->insert(db_prefix().'leads', $data);

        $lead_insert_id = $this->db->insert_id();


        // ADD TAG ONLY FOR NEW LEAD

        if (!empty($widget_name) && $lead_insert_id) {

            $this->add_tag_to_lead($lead_insert_id, $widget_name);

        }


        $inserted++;

    }

    else {

        // DO NOT UPDATE EXISTING LEAD

        $lead_insert_id = $existing->id;

        $updated++;

    }



    // =====================================================
    // INSERT CALL LOG (NO DUPLICATE)
    // =====================================================

    $this->db->where('leadid', $lead_insert_id);

    $this->db->where('recording_link', $recording_url);

    $call_exist = $this->db->get(db_prefix().'call_log')->row();



    if (!$call_exist) {

        $this->db->insert(db_prefix().'call_log', [

            'leadid'         => $lead_insert_id,
            'staffid'        => $assigned_staff_id,
            'date'           => $call_date,
            'duration'       => $duration,
            'rel_type'       => 'lead',
            'recording_link' => $recording_url,

        ]);

    }

}

return [

    'inserted' => $inserted,
    'existing' => $updated,
    'skipped'  => $skipped

];


}



/**
 * Add tag to lead
 */
private function add_tag_to_lead($lead_id, $tag_name)
{
    // First, check if tag exists or create it
    $this->db->where('name', $tag_name);
    $tag = $this->db->get(db_prefix().'tags')->row();
    
    if (!$tag) {
        // Create new tag
        $this->db->insert(db_prefix().'tags', [
            'name' => $tag_name
        ]);
        $tag_id = $this->db->insert_id();
    } else {
        $tag_id = $tag->id;
    }
    
    // Check if tag is already attached to this lead
    $this->db->where('rel_id', $lead_id);
    $this->db->where('rel_type', 'lead');
    $this->db->where('tag_id', $tag_id);
    $existing = $this->db->get(db_prefix().'taggables')->row();
    
    if (!$existing) {
        // Get the highest tag order for this lead
        $this->db->select('MAX(tag_order) as max_order');
        $this->db->where('rel_id', $lead_id);
        $this->db->where('rel_type', 'lead');
        $result = $this->db->get(db_prefix().'taggables')->row();
        $next_order = ($result->max_order ?? 0) + 1;
        
        // Attach tag to lead
        $this->db->insert(db_prefix().'taggables', [
            'rel_id'     => $lead_id,
            'rel_type'   => 'lead',
            'tag_id'     => $tag_id,
            'tag_order'  => $next_order
        ]);
        
        return true;
    }
    
    return false;


}
}