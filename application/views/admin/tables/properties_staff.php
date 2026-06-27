<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    '1', // 0: Checkbox
    'id', // 1: ID
    'project_name', // 2: Project Name
    'property_type', // 3: Property Type
    'developer', // 4: Developer
    'unit_type', // 5: Unit Type
    'price', // 6: Price
    'area', // 7: Area
    'location', // 8: Location
    'property_status', // 9: Property Status
    'assigned_agent', // 10: Assigned Agent
    '1', // 11: Actions
    'dateadded' // 12: Date Created
];

$sIndexColumn = 'id';
$sTable = db_prefix() . 'properties';

$join = [];

$where = [];

// Filter by assigned agent (current user)
// Filter by assigned agent (current user) or team members if manager
$staff_id = get_staff_user_id();

// Get teams where current staff is a team manager
// $this->ci->db->select('team_members');
// $this->ci->db->from(db_prefix() . 'teams');
// $this->ci->db->where('team_manager', $staff_id);
// $managed_teams = $this->ci->db->get()->result_array();

// if (!empty($managed_teams)) {
//     // Extract all team member IDs from comma-separated strings
//     $team_staff_ids = [$staff_id]; // Include manager's own ID

//     foreach ($managed_teams as $team) {
//         if (!empty($team['team_members'])) {
//             $member_ids = explode(',', $team['team_members']);
//             foreach ($member_ids as $member_id) {
//                 $member_id = (int) trim($member_id);
//                 if ($member_id && !in_array($member_id, $team_staff_ids)) {
//                     $team_staff_ids[] = $member_id;
//                 }
//             }
//         }
//     }

//     array_push($where, 'AND ' . db_prefix() . 'properties.assigned_agent IN (' . implode(',', array_map('intval', $team_staff_ids)) . ')');

//     // Filter by specific assigned agent (when team manager selects one)
//     if ($this->ci->input->post('view_assigned_agent')) {
//         $assigned_id = (int) $this->ci->input->post('view_assigned_agent');
//         if (in_array($assigned_id, $team_staff_ids)) {
//             array_push($where, 'AND ' . db_prefix() . 'properties.assigned_agent = ' . $assigned_id);
//         }
//     }
// } else {
//     // Not a manager, only show own properties
//     array_push($where, 'AND ' . db_prefix() . 'properties.assigned_agent = ' . $staff_id);
// }

// Filter by property type
if ($this->ci->input->post('view_property_type')) {
    array_push($where, 'AND ' . db_prefix() . 'properties.property_type = "' . $this->ci->db->escape_str($this->ci->input->post('view_property_type')) . '"');
}

// Filter by property status
if ($this->ci->input->post('view_property_status')) {
    array_push($where, 'AND ' . db_prefix() . 'properties.property_status = "' . $this->ci->db->escape_str($this->ci->input->post('view_property_status')) . '"');
}

// Filter by unit type
if ($this->ci->input->post('view_unit_type')) {
    array_push($where, 'AND ' . db_prefix() . 'properties.unit_type = "' . $this->ci->db->escape_str($this->ci->input->post('view_unit_type')) . '"');
}

// Filter by date created from
if ($this->ci->input->post('view_date_created_from')) {
    $date_from = to_sql_date($this->ci->input->post('view_date_created_from'));
    array_push($where, 'AND DATE(' . db_prefix() . 'properties.dateadded) >= "' . $date_from . '"');
}

// Filter by date created to
if ($this->ci->input->post('view_date_created_to')) {
    $date_to = to_sql_date($this->ci->input->post('view_date_created_to'));
    array_push($where, 'AND DATE(' . db_prefix() . 'properties.dateadded) <= "' . $date_to . '"');
}

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [
    'id',
    'thumbnail',
    'description',
    'payment_plans',
    'handover_date',
    'addedfrom',
    'developer',
    'project_name',
    'property_access',
    'bayut_property_access',
    'assigned_agent'
]);

$output = $result['output'];
$rResult = $result['rResult'];

// API enabled flags (read once, not per row)
$bayut_dubai_enabled = (get_option('bayut_listing_api_key_1_enabled') == '1');
$bayut_abudhabi_enabled = (get_option('bayut_listing_api_key_2_enabled') == '1');
$pf_dubai_enabled = (get_option('prope_api_key_1_enabled') == '1');
$pf_abudhabi_enabled = (get_option('prope_api_key_2_enabled') == '1');

// Get current staff ID for access check
$current_staff_id = get_staff_user_id();

// Get all existing pending requests for current staff to check for pending requests
$existing_requests = [];
$requests_query = $this->ci->db->where('staffid', $current_staff_id)
    ->where('status', 'pending')
    ->get(db_prefix() . 'property_portal_requests')
    ->result_array();
foreach ($requests_query as $req) {
    $key = $req['property_id'] . '_' . $req['portal'];
    $existing_requests[$key] = true;
}

$this->ci->db->select('team_members');
$this->ci->db->from(db_prefix() . 'teams');
$this->ci->db->where('team_manager', $staff_id);
$managed_teams = $this->ci->db->get()->result_array();

$team_staff_ids = [$staff_id]; // Include manager's own ID

if (!empty($managed_teams)) {
    // Extract all team member IDs from comma-separated strings

    foreach ($managed_teams as $team) {
        if (!empty($team['team_members'])) {
            $member_ids = explode(',', $team['team_members']);
            foreach ($member_ids as $member_id) {
                $member_id = (int) trim($member_id);
                if ($member_id && !in_array($member_id, $team_staff_ids)) {
                    $team_staff_ids[] = $member_id;
                }
            }
        }
    }

}

foreach ($rResult as $aRow) {
    $row = [];

    // Check if current staff has portal access for Property Finder
    $property_access = isset($aRow['property_access']) ? $aRow['property_access'] : '';
    $pf_access_ids = !empty($property_access) ? array_map('trim', explode(',', $property_access)) : [];
    $has_pf_portal_access = in_array((string) $current_staff_id, $pf_access_ids);

    // Check if current staff has portal access for Bayut
    $bayut_property_access = isset($aRow['bayut_property_access']) ? $aRow['bayut_property_access'] : '';
    $bayut_access_ids = !empty($bayut_property_access) ? array_map('trim', explode(',', $bayut_property_access)) : [];
    $has_bayut_portal_access = in_array((string) $current_staff_id, $bayut_access_ids);

    // Check if request already exists for PropertyFinder
    $request_key = $aRow['id'] . '_property_finder';
    $has_pending_request = isset($existing_requests[$request_key]);

    // Checkbox
    $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';

    // ID column with thumbnail
    $idOutput = '<span class="tw-font-bold">#' . $aRow['id'] . '</span>';
    if (!empty($aRow['thumbnail'])) {
        $idOutput .= '<div class="tw-mt-1"><img src="' . $aRow['thumbnail'] . '" class="img-thumbnail" style="max-width: 80px; max-height: 80px; height: auto;"></div>';
    }
    $row[] = $idOutput;

    // Project Name with row options (clickable)
    $hrefAttr = 'href="' . admin_url('properties/load_project/' . $aRow['id']) . '"';
    $projectOutput = '<a ' . $hrefAttr . '>' . ($aRow['project_name'] ?: '-') . '</a>';

    // Add row options for edit/delete
    $projectOutput .= '<div class="row-options">';
    $projectOutput .= '<a ' . $hrefAttr . '>' . _l('view') . '</a>';

    if (in_array($aRow['assigned_agent'], $team_staff_ids)) {
        $projectOutput .= ' | <a href="#" onclick="init_property(' . $aRow['id'] . ', true); return false;">' . _l('edit') . '</a>';
    }
    if (get_staff_user_id() == $aRow['assigned_agent']) {

        $projectOutput .= ' | <a href="' . admin_url('properties_staff/delete/' . $aRow['id']) . '" class="_delete text-danger">' . _l('delete') . '</a>';
    }
    // if (has_permission('properties', '', 'delete')) {
    //    $projectOutput .= ' | <a href="' . admin_url('properties/delete/' . $aRow['id']) . '" class="_delete text-danger">' . _l('delete') . '</a>';
    // }

    // WhatsApp button
    $projectOutput .= ' | <a href="javascript:void(0);" class="whtsApp text-success" style="white-space: nowrap;" onclick="send_property_whatsapp(' . $aRow['id'] . '); return false;">
                    <i class="fa-brands fa-whatsapp" style="color: #25d366;"></i>
                    ' . _l('whatsapp') . '</a>';

    $projectOutput .= '</div>';

    $row[] = $projectOutput;

    // Property Type
    $row[] = $aRow['property_type'];

    // Developer
    $row[] = $aRow['developer'] ?: '-';

    // Unit Type
    $row[] = $aRow['unit_type'] ?: '-';

    // Price
    $row[] = !empty($aRow['price']) ? app_format_money($aRow['price'], '') : '-';

    // Area (Sqft)
    $row[] = !empty($aRow['area']) ? number_format($aRow['area'], 2) . ' Sqft' : '-';

    // Location
    $locationOutput = $aRow['location'] ?: '-';
    if (strlen($locationOutput) > 30) {
        $locationOutput = substr($locationOutput, 0, 30) . '...';
    }
    $row[] = $locationOutput;

    // Property Status with color badge
    $statusBadgeClass = 'default';
    if ($aRow['property_status'] == 'Available') {
        $statusBadgeClass = 'success';
    } elseif ($aRow['property_status'] == 'Sold') {
        $statusBadgeClass = 'danger';
    } elseif ($aRow['property_status'] == 'Reserved') {
        $statusBadgeClass = 'warning';
    }
    $row[] = '<span class="label label-' . $statusBadgeClass . '">' . $aRow['property_status'] . '</span>';

    // Assigned Agent - removed for staff view
    $assignedAgentOutput = '-';
    if ($aRow['assigned_agent'] != 0) {
        $full_name = get_staff_full_name($aRow['assigned_agent']);

        $assignedAgentOutput = '<a data-toggle="tooltip" data-title="' . $full_name . '" href="' . admin_url('profile/' . $aRow['assigned_agent']) . '">' .
            staff_profile_image($aRow['assigned_agent'], ['staff-profile-image-small']) . '<br>' . $full_name . '</a>';

        $assignedAgentOutput .= '<span class="hide">' . $full_name . '</span>';

    }
    $row[] = $assignedAgentOutput;

    // Actions column with AI Presentation button and email icon
    $actionsOutput = '<div style="min-width: 350px; ">';

    // First Row: AI Presentation and Bayut
    $actionsOutput .= '<div style="margin-bottom: 5px; ">';

    // AI Presentation Button with dropdown
    $actionsOutput .= '<div class="btn-group" style="display: inline-block;margin-right: 5px;">';
    $actionsOutput .= '<a href="#" class="btn btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 6px 12px; border-radius: 4px; font-weight: 500; font-size: 12px;">';
    $actionsOutput .= 'AI Presentation';
    $actionsOutput .= '</a>';
    $actionsOutput .= '<ul class="dropdown-menu dropdown-menu-right">';
    $actionsOutput .= '<li><a href="' . admin_url('properties_staff/pdf/' . $aRow['id'] . '?output_type=I') . '" target="_blank">View AI Presentation</a></li>';
    $actionsOutput .= '<li><a href="' . admin_url('properties_staff/pdf/' . $aRow['id']) . '">Download</a></li>';
    $actionsOutput .= '</ul>';
    $actionsOutput .= '</div>';

    // Check if request already exists for Bayut
    $bayut_request_key = $aRow['id'] . '_bayut';
    $has_bayut_pending_request = isset($existing_requests[$bayut_request_key]);

    // Bayut Button
    if ($aRow['assigned_agent'] == $current_staff_id) {
        if ($has_bayut_portal_access) {
            if ($bayut_dubai_enabled || $bayut_abudhabi_enabled) {
                $actionsOutput .= '<div class="btn-group" style="display: inline-block;">';
                $actionsOutput .= '<a href="#" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 6px 12px; border-radius: 4px; font-size: 12px;">';
                $actionsOutput .= '<img src="' . base_url('assets/icons/bayut.png') . '" style="height: 16px; width: auto; vertical-align: middle; margin-right: 4px;"> Bayut';
                $actionsOutput .= '</a>';
                $actionsOutput .= '<ul class="dropdown-menu dropdown-menu-right">';
                if ($bayut_dubai_enabled) {
                    $actionsOutput .= '<li><a href="#" onclick="open_portal_modal(' . $aRow['id'] . ', \'bayut\', \'Dubai\'); return false;">' . _l('dubai') . '</a></li>';
                }
                if ($bayut_abudhabi_enabled) {
                    $actionsOutput .= '<li><a href="#" onclick="open_portal_modal(' . $aRow['id'] . ', \'bayut\', \'Abu Dhabi\'); return false;">' . _l('abu_dhabi') . '</a></li>';
                }
                $actionsOutput .= '</ul>';
                $actionsOutput .= '</div>';
            }
        } elseif ($has_bayut_pending_request) {
            // Staff has pending request - show disabled button with "request already sent" tooltip
            $actionsOutput .= '<div style="display: inline-block; ">';
            $actionsOutput .= '<a href="#" class="btn btn-default btn-sm btn-with-tooltip" onclick="return false;" data-toggle="tooltip" title="' . _l('request_already_sent') . '" data-placement="bottom" style="padding: 6px 12px; border-radius: 4px; font-size: 12px; opacity: 0.6; cursor: not-allowed;">';
            $actionsOutput .= '<img src="' . base_url('assets/icons/bayut-disabled.png') . '" style="height: 16px; width: auto; vertical-align: middle; margin-right: 4px;"> Bayut';
            $actionsOutput .= '</a>';
            $actionsOutput .= '</div>';
        } else {
            // Staff doesn't have access and no pending request - show button that triggers request
            $actionsOutput .= '<div style="display: inline-block; ">';
            $actionsOutput .= '<a href="#" class="btn btn-default btn-sm btn-with-tooltip" onclick="request_portal_access(' . $aRow['id'] . ', \'bayut\'); return false;" data-toggle="tooltip" title="' . _l('request_portal_access') . '" data-placement="bottom" style="padding: 6px 12px; border-radius: 4px; font-size: 12px; opacity: 0.7;">';
            $actionsOutput .= '<img src="' . base_url('assets/icons/bayut-disabled.png') . '" style="height: 16px; width: auto; vertical-align: middle; margin-right: 4px;"> Bayut';
            $actionsOutput .= '</a>';
            $actionsOutput .= '</div>';
        }

        $actionsOutput .= '</div>'; // End first row

        // Second Row: Email and Property Finder
        $actionsOutput .= '<div>';
    }
    // Email Button (styled like invoice preview)
    $actionsOutput .= '<div style="display: inline-block;">';
    $actionsOutput .= '<a href="#" onclick="send_property_email(' . $aRow['id'] . '); return false;" class="btn btn-default btn-sm btn-with-tooltip" data-toggle="tooltip" title="Email Property" data-placement="bottom">';
    $actionsOutput .= '<i class="fa-regular fa-envelope"></i>';
    $actionsOutput .= '</a>';
    $actionsOutput .= '</div>';


    // Property Finder Button - Check access
    if ($aRow['assigned_agent'] == $current_staff_id) {
        if ($has_pf_portal_access && $aRow['assigned_agent'] == $current_staff_id) {
            // Staff has access - show enabled button with dropdown
            if ($pf_dubai_enabled || $pf_abudhabi_enabled) {
                $actionsOutput .= '<div class="btn-group" style="display: inline-block; margin-left: 5px;">';
                $actionsOutput .= '<a href="#" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 6px 12px; border-radius: 4px; font-size: 12px;">';
                $actionsOutput .= '<img src="' . base_url('assets/icons/property-finder.png') . '" style="height: 16px; width: auto; vertical-align: middle; margin-right: 4px;"> Property Finder';
                $actionsOutput .= '</a>';
                $actionsOutput .= '<ul class="dropdown-menu dropdown-menu-right">';
                if ($pf_dubai_enabled) {
                    $actionsOutput .= '<li><a href="#" onclick="open_portal_modal(' . $aRow['id'] . ', \'property_finder\', \'Dubai\'); return false;">' . _l('dubai') . '</a></li>';
                }
                if ($pf_abudhabi_enabled) {
                    $actionsOutput .= '<li><a href="#" onclick="open_portal_modal(' . $aRow['id'] . ', \'property_finder\', \'Abu Dhabi\'); return false;">' . _l('abu_dhabi') . '</a></li>';
                }
                $actionsOutput .= '</ul>';
                $actionsOutput .= '</div>';
            }
        } elseif ($has_pending_request) {
            // Staff has pending request - show disabled button with "request already sent" tooltip
            $actionsOutput .= '<div style="display: inline-block; margin-left: 5px;">';
            $actionsOutput .= '<a href="#" class="btn btn-default btn-sm btn-with-tooltip" onclick="return false;" data-toggle="tooltip" title="' . _l('request_already_sent') . '" data-placement="bottom" style="padding: 6px 12px; border-radius: 4px; font-size: 12px; opacity: 0.6; cursor: not-allowed;">';
            $actionsOutput .= '<img src="' . base_url('assets/icons/property-finder-disabled.png') . '" style="height: 16px; width: auto; vertical-align: middle; margin-right: 4px;"> Property Finder';
            $actionsOutput .= '</a>';
            $actionsOutput .= '</div>';
        } else {
            // Staff doesn't have access and no pending request - show button that triggers request
            $actionsOutput .= '<div style="display: inline-block; margin-left: 5px;">';
            $actionsOutput .= '<a href="#" class="btn btn-default btn-sm btn-with-tooltip" onclick="request_portal_access(' . $aRow['id'] . ', \'property_finder\'); return false;" data-toggle="tooltip" title="' . _l('request_portal_access') . '" data-placement="bottom" style="padding: 6px 12px; border-radius: 4px; font-size: 12px; opacity: 0.7;">';
            $actionsOutput .= '<img src="' . base_url('assets/icons/property-finder-disabled.png') . '" style="height: 16px; width: auto; vertical-align: middle; margin-right: 4px;"> Property Finder';
            $actionsOutput .= '</a>';
            $actionsOutput .= '</div>';
        }

        $actionsOutput .= '</div>'; // End second row

        $actionsOutput .= '</div>';
    }

    $row[] = $actionsOutput;

    // Date Added
    $row[] = _dt($aRow['dateadded']);

    $row['DT_RowClass'] = 'has-row-options';

    $output['aaData'][] = $row;
}

