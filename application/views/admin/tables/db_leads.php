<?php

defined('BASEPATH') or exit('No direct script access allowed');

$has_permission_delete = has_permission('leads', '', 'delete');
$statuses = $this->ci->db_leads_model->get_status();

$aColumns = [
    '1',
    db_prefix() . 'db_leads.id as id',
    db_prefix() . 'db_leads.full_name as full_name',
    db_prefix() . 'db_leads.area as area',

    db_prefix() . 'db_leads.mobile_number as mobile_number',
    db_prefix() . 'db_leads.email as email',
    db_prefix() . 'db_leads.property_status as property_status',
    db_prefix() . 'db_leads.budget as budget',
    'firstname as assigned_firstname',
    db_prefix() . 'campaigns.campaign_name as campaign_name',
    db_prefix() . 'db_leads_status.name as status_name',
    db_prefix() . 'db_leads_sources.name as source_name',
    db_prefix() . 'db_leads.dateadded as dateadded',
];

$sIndexColumn = 'id';
$sTable = db_prefix() . 'db_leads';

$join = [
    'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'db_leads.assigned',
    'LEFT JOIN ' . db_prefix() . 'campaigns ON ' . db_prefix() . 'campaigns.campaign_id = ' . db_prefix() . 'db_leads.campaign_id',
    'LEFT JOIN ' . db_prefix() . 'db_leads_status ON ' . db_prefix() . 'db_leads_status.id = ' . db_prefix() . 'db_leads.status',
    'LEFT JOIN ' . db_prefix() . 'db_leads_sources ON ' . db_prefix() . 'db_leads_sources.id = ' . db_prefix() . 'db_leads.source',
];

$where = [];

// Filter by campaign
if ($this->ci->input->post('campaign')) {
    array_push($where, 'AND ' . db_prefix() . 'db_leads.campaign_id = ' . $this->ci->db->escape_str($this->ci->input->post('campaign')));
}

// Filter by assigned agent
if (has_permission('leads', '', 'view') && $this->ci->input->post('assigned')) {
    array_push($where, 'AND ' . db_prefix() . 'db_leads.assigned =' . $this->ci->db->escape_str($this->ci->input->post('assigned')));
}

// Filter by status
if ($this->ci->input->post('status') && count($this->ci->input->post('status')) > 0) {
    array_push($where, 'AND ' . db_prefix() . 'db_leads.status IN (' . implode(',', $this->ci->db->escape_str($this->ci->input->post('status'))) . ')');
}

// Filter by source
if ($this->ci->input->post('source')) {
    $source_id = $this->ci->db->escape_str($this->ci->input->post('source'));
    array_push($where, 'AND ' . db_prefix() . 'db_leads.source = ' . $source_id);
}

// Filter by area (text)
if ($this->ci->input->post('area')) {
    $area = $this->ci->db->escape_like_str($this->ci->input->post('area'));
    array_push($where, 'AND ' . db_prefix() . 'db_leads.area LIKE "%' . $area . '%"');
}

// Filter by date range
if ($this->ci->input->post('start_date') && $this->ci->input->post('end_date')) {
    $start_date = date('Y-m-d H:i:s', strtotime($this->ci->input->post('start_date') . ' 00:00:00'));
    $end_date = date('Y-m-d H:i:s', strtotime($this->ci->input->post('end_date') . ' 23:59:00'));
    array_push($where, 'AND ' . db_prefix() . 'db_leads.dateadded >= "' . $start_date . '" AND ' . db_prefix() . 'db_leads.dateadded <= "' . $end_date . '"');
}

// Permission check - non-admin users can only see their assigned leads
if (!has_permission('leads', '', 'view')) {
    array_push($where, 'AND ' . db_prefix() . 'db_leads.assigned =' . get_staff_user_id());
}

$aColumns = hooks()->apply_filters('db_leads_table_sql_columns', $aColumns);

$additionalColumns = hooks()->apply_filters('db_leads_table_additional_columns_sql', [
    db_prefix() . 'db_leads_status.color as color',
    db_prefix() . 'db_leads.status as status',
    db_prefix() . 'db_leads.assigned as assigned',
    db_prefix() . 'db_leads.campaign_id as campaign_id',
    db_prefix() . 'staff.lastname as assigned_lastname',
    db_prefix() . 'db_leads.addedfrom as addedfrom',
    db_prefix() . 'db_leads.is_public as is_public',
]);

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, $additionalColumns);

$output = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];

    $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';

    $hrefAttr = 'href="' . admin_url('db_leads/index/' . $aRow['id']) . '" onclick="init_db_lead(' . $aRow['id'] . ');return false;"';
    $row[] = '<a ' . $hrefAttr . '>' . $aRow['id'] . '</a>';

    // Full Name with row options
    $nameRow = '<a ' . $hrefAttr . '>' . $aRow['full_name'] . '</a>';
    $nameRow .= '<div class="row-options">';
    $nameRow .= '<a ' . $hrefAttr . '>' . _l('view') . '</a>';
    if ($aRow['assigned'] == get_staff_user_id() || is_admin()) {
        $nameRow .= ' | <a href="' . admin_url('db_leads/index/' . $aRow['id'] . '?edit=true') . '" onclick="init_db_lead(' . $aRow['id'] . ', true);return false;">' . _l('edit') . '</a>';
    }


    if (($aRow['addedfrom'] == get_staff_user_id() || $has_permission_delete) && ($aRow['assigned'] == get_staff_user_id() || is_admin())) {
        $nameRow .= ' | <a href="' . admin_url('db_leads/delete/' . $aRow['id']) . '" class="_delete text-danger">' . _l('delete') . '</a>';
    }

    if ($aRow['mobile_number'] != "") {
        $nameRow .= ' | <a href="javascript:void(0);" class="whtsApp text-success" onclick="send_whatsapp_message(' . str_replace(" ", "", $aRow['mobile_number']) . ', true);return false;">
                    <i class="fa-brands fa-whatsapp" style="color: #25d366;"></i>
                    ' . _l('whatsapp_message') . '</a>';
    }

    $nameRow .= '</div>';

    $row[] = $nameRow;

    
    // Area
    $row[] = $aRow['area'] ? $aRow['area'] : '-';

    // Mobile Number
    $row[] = $aRow['mobile_number'];

    // Email
    $row[] = $aRow['email'] ? $aRow['email'] : '-';

    // Property Status
    $row[] = $aRow['property_status'] ? $aRow['property_status'] : '-';


    // Budget
    $row[] = $aRow['budget'] ? $aRow['budget'] : '-';

    // Assigned Agent
    $assignedOutput = '';
    if ($aRow['assigned'] != 0) {
        $full_name = $aRow['assigned_firstname'] . ' ' . $aRow['assigned_lastname'];
        $assignedOutput = '<a data-toggle="tooltip" data-title="' . $full_name . '" href="' . admin_url('profile/' . $aRow['assigned']) . '">' .
            staff_profile_image($aRow['assigned'], ['staff-profile-image-small']) . '<br>' . $full_name . '</a>';
        // For exporting
        $assignedOutput .= '<span class="hide">' . $full_name . '</span>';
    } else {
        $assignedOutput = '<span class="text-muted">-</span>';
    }
    $row[] = $assignedOutput;

    // Campaign
    $campaignOutput = '';
    if ($aRow['campaign_name']) {
        $campaignOutput = '<span class="label label-info"><i class="fa fa-bullhorn" style="margin-right:5px; margin-bottom:2px;"></i> ' . $aRow['campaign_name'] . '</span>';
    } else {
        $campaignOutput = '<span class="text-muted">-</span>';
    }
    $row[] = $campaignOutput;

    // Status
    $status = '<span class="label" style="color:' . $aRow['color'] . ';border:1px solid ' . $aRow['color'] . '">' . $aRow['status_name'];

    // Add dropdown for changing status
    $status .= '<div class="dropdown inline-block mleft5 table-export-exclude">';
    $status .= '<a href="#" style="font-size:14px;vertical-align:middle;" class="dropdown-toggle text-dark" id="tableDbLeadsStatus-' . $aRow['id'] . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">';
    $status .= '<span data-toggle="tooltip" title="' . _l('ticket_single_change_status') . '"><i class="fa-solid fa-chevron-down tw-opacity-70"></i></span>';
    $status .= '</a>';

    $status .= '<ul class="dropdown-menu dropdown-menu-right" aria-labelledby="tableDbLeadsStatus-' . $aRow['id'] . '">';
    foreach ($statuses as $dbLeadChangeStatus) {
        if ($aRow['status'] != $dbLeadChangeStatus['id']) {
            $status .= '<li>
                <a href="#" onclick="db_lead_mark_as(' . $dbLeadChangeStatus['id'] . ',' . $aRow['id'] . '); return false;">
                    ' . $dbLeadChangeStatus['name'] . '
                </a>
            </li>';
        }
    }
    $status .= '</ul>';
    $status .= '</div>';
    $status .= '</span>';

    $row[] = $status;

    // Source
    $row[] = $aRow['source_name'];

    // Date Created
    $row[] = '<span data-toggle="tooltip" data-title="' . _dt($aRow['dateadded']) . '" class="text-has-action is-date">' . time_ago($aRow['dateadded']) . '</span>';

    $row['DT_RowClass'] = 'has-row-options';

    $row = hooks()->apply_filters('db_leads_table_row_data', $row, $aRow);

    $output['aaData'][] = $row;
}
