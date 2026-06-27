<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    '1',
    db_prefix() . 'deals.id as id',
    db_prefix() . 'deals.deal_name as deal_name',
    db_prefix() . 'deals.client_name as client_name',
    db_prefix() . 'deals_statuses.name as status_name',
    db_prefix() . 'deals_types.name as type_name',
    db_prefix() . 'deals.unit_price as unit_price',
    db_prefix() . 'deals.total_commission as total_commission',
    db_prefix() . 'deals.agent as agent',
    db_prefix() . 'deals.close_date as close_date',
    db_prefix() . 'deals.datecreated as datecreated',
];

$sIndexColumn = 'id';
$sTable = db_prefix() . 'deals';

$join = [
    'LEFT JOIN ' . db_prefix() . 'deals_statuses ON ' . db_prefix() . 'deals.deal_status = ' . db_prefix() . 'deals_statuses.id',
    'LEFT JOIN ' . db_prefix() . 'deals_types ON ' . db_prefix() . 'deals.deal_type = ' . db_prefix() . 'deals_types.id'
];

$where = [];

// No row-level agent access filtering since agent is stored as JSON.
// All staff members see deals (additional permission logic lives in controller).

// Filter by deal status
$deal_status_filter = $this->ci->input->post('view_deal_status');
if (!empty($deal_status_filter)) {
    if (!is_array($deal_status_filter)) {
        $deal_status_filter = [$deal_status_filter];
    }

    $deal_status_ids = [];
    foreach ($deal_status_filter as $status_id) {
        $status_id = (int) $status_id;
        if ($status_id > 0) {
            $deal_status_ids[] = $status_id;
        }
    }

    if (!empty($deal_status_ids)) {
        array_push($where, 'AND ' . db_prefix() . 'deals.deal_status IN (' . implode(',', $deal_status_ids) . ')');
    }
}

// Filter by deal type
if ($this->ci->input->post('view_deal_type')) {
    array_push($where, 'AND ' . db_prefix() . 'deals.deal_type = "' . $this->ci->db->escape_str($this->ci->input->post('view_deal_type')) . '"');
}

// Filter by date created from
if ($this->ci->input->post('view_date_created_from')) {
    $date_from = to_sql_date($this->ci->input->post('view_date_created_from'));
    array_push($where, 'AND DATE(' . db_prefix() . 'deals.datecreated) >= "' . $date_from . '"');
}

// Filter by date created to
if ($this->ci->input->post('view_date_created_to')) {
    $date_to = to_sql_date($this->ci->input->post('view_date_created_to'));
    array_push($where, 'AND DATE(' . db_prefix() . 'deals.datecreated) <= "' . $date_to . '"');
}

// Get teams where current staff is a team manager
$staff_id = get_staff_user_id();
$this->ci->db->select('team_members');
$this->ci->db->from(db_prefix() . 'teams');
$this->ci->db->where('team_manager', $staff_id);
$managed_teams = $this->ci->db->get()->result_array();

$team_staff_ids = [(string) $staff_id]; // Include manager's own ID

if (!empty($managed_teams)) {
    // Extract all team member IDs from comma-separated strings

    foreach ($managed_teams as $team) {
        if (!empty($team['team_members'])) {
            $member_ids = explode(',', $team['team_members']);
            foreach ($member_ids as $member_id) {
                $member_id = (int) trim($member_id);
                if ($member_id && !in_array($member_id, $team_staff_ids)) {
                    $team_staff_ids[] = (string) $member_id;
                }
            }
        }
    }
}

// Filter by addedfrom access for non-admin users
if (!is_admin()) {
    $addedfrom_ids = array_map('intval', $team_staff_ids);
    array_push($where, 'AND ' . db_prefix() . 'deals.addedfrom IN (' . implode(',', $addedfrom_ids) . ')');
}

$additionalColumns = [
    db_prefix() . 'deals.deal_status as deal_status',
    db_prefix() . 'deals.deal_type as deal_type',
    db_prefix() . 'deals.client_phone as client_phone',
    db_prefix() . 'deals.client_email as client_email',
    db_prefix() . 'deals.addedfrom as addedfrom'
];

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, $additionalColumns);

$output = $result['output'];
$rResult = $result['rResult'];





foreach ($rResult as $aRow) {
    $row = [];

    // Checkbox
    $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';

    // ID column
    $row[] = '<span class="tw-font-bold">#' . $aRow['id'] . '</span>';

    // Deal Name with row options (clickable)
    $hrefAttr = 'href="' . admin_url('deals/view_deal/' . $aRow['id']) . '"';
    $dealOutput = '<a ' . $hrefAttr . '>' . ($aRow['deal_name'] ?: 'Deal #' . $aRow['id']) . '</a>';

    // Add row options for view/edit/delete
    $dealOutput .= '<div class="row-options">';
    $dealOutput .= '<a ' . $hrefAttr . '>' . _l('view') . '</a>';
    $deal_agent_ids = [];
    if (!empty($aRow['agent'])) {
        $aj = json_decode($aRow['agent'], true);
        if (is_array($aj)) {
            foreach ($aj as $e) {
                if (!empty($e['staffid']))
                    $deal_agent_ids[] = (string) $e['staffid'];
            }
        }
    }

    if (is_admin() || (string) $aRow['addedfrom'] === (string) get_staff_user_id()) {
        $dealOutput .= ' | <a href="' . admin_url('deals/deal/' . $aRow['id']) . '">' . _l('edit') . '</a>';
        $dealOutput .= ' | <a href="' . admin_url('deals/delete/' . $aRow['id']) . '" class="_delete text-danger">' . _l('delete') . '</a>';
    }



    // $dealOutput .= ' | <a href="' . admin_url('deals/deal/' . $aRow['id']) . '">' . _l('edit') . '</a>';


    $dealOutput .= '</div>';

    $row[] = $dealOutput;

    // Client Name
    $row[] = $aRow['client_name'] ?: '-';

    // Deal Status with color badge
    $statusName = isset($aRow['status_name']) ? $aRow['status_name'] : '-';
    $statusBadgeClass = 'default';
    if ($statusName == 'Completed') {
        $statusBadgeClass = 'success';
    } elseif ($statusName == 'In Progress') {
        $statusBadgeClass = 'info';
    } elseif ($statusName == 'Pending') {
        $statusBadgeClass = 'warning';
    } elseif ($statusName == 'Closed') {
        $statusBadgeClass = 'danger';
    }
    $row[] = '<span class="label label-' . $statusBadgeClass . '">' . $statusName . '</span>';

    // Deal Type
    $row[] = isset($aRow['type_name']) ? $aRow['type_name'] : '-';

    // Unit Price
    $row[] = !empty($aRow['unit_price']) ? app_format_money($aRow['unit_price'], '') : '-';

    // Total Commission
    $row[] = !empty($aRow['total_commission']) ? app_format_money($aRow['total_commission'], '') : '-';

    // Agent - show addedfrom
    $agentOutput = '-';
    if (!empty($aRow['addedfrom'])) {
        $addedfrom_id = $aRow['addedfrom'];
        $full_name = get_staff_full_name($addedfrom_id);

        $agentOutput = '<a data-toggle="tooltip" data-title="' . $full_name . '" href="' . admin_url('profile/' . $addedfrom_id) . '">' .
            staff_profile_image($addedfrom_id, ['staff-profile-image-small']) . '<br>' . $full_name . '</a>';

        $agentOutput .= '<span class="hide">' . $full_name . '</span>';
    } else if ($deal_agent_ids > 0) {
        $first_agent = $deal_agent_ids[0];
        $full_name = get_staff_full_name($first_agent);

        $agentOutput = '<a data-toggle="tooltip" data-title="' . $full_name . '" href="' . admin_url('profile/' . $first_agent) . '">' .
            staff_profile_image($first_agent, ['staff-profile-image-small']) . '<br>' . $full_name . '</a>';

        $agentOutput .= '<span class="hide">' . $full_name . '</span>';

    }
    $row[] = $agentOutput;

    // Close Date
    $row[] = !empty($aRow['close_date']) ? _d($aRow['close_date']) : '-';

    // Date Created
    $row[] = '<span data-toggle="tooltip" data-title="' . _dt($aRow['datecreated']) . '" class="text-has-action is-date">' . time_ago($aRow['datecreated']) . '</span>';

    $row['DT_RowClass'] = 'has-row-options';

    $output['aaData'][] = $row;
}
