<?php

defined('BASEPATH') or exit('No direct script access allowed');

hooks()->add_filter(
    'lead_view_data',
    'add_skyos_calls_to_lead'
);


function add_skyos_calls_to_lead($data)
{

    log_message('error', 'HOOK RUNNING');

    $CI = &get_instance();

    log_message('error', 'Lead ID: '.$data['lead']->id);


    $CI->db->where(
        'leadid',
        $data['lead']->id
    );


    $calls =
        $CI->db->get(
            db_prefix().'call_log'
        )->result_array();


    log_message('error', 'SkyOS Calls Found: '.count($calls));


    foreach ($calls as $call){

        log_message('error', 'Call ID: '.$call['id']);

        $data['call_logs_data'][] = [

            'id' => $call['id'],

            'time' => $call['date'],

            'call_from' =>
                $data['lead']->phonenumber,

            'talk_duration' =>
                $call['duration'],

            'call_type' => 'SkyOS',

            'disposition' => 'Completed',

            'recording_link' =>
                $call['recording_link']

        ];
    }


    return $data;

}
