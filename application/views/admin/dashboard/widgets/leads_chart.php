<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
// Load teams and staff data for filters (admin only)
if (is_admin()) {
    $CI = &get_instance();
    $leads_chart_teams = $CI->db->get(db_prefix() . 'teams')->result_array();
    if (!class_exists('staff_model')) {
        $CI->load->model('staff_model');
    }
    $leads_chart_staff = $CI->staff_model->get('', ['active' => 1]);
}
?>
<div class="widget<?php if (!is_staff_member()) {
    echo ' hide';
} ?>" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('s_chart', _l('leads')); ?>">
    <?php if (is_staff_member()) { ?>
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body padding-10">
                        <div class="widget-dragger"></div>

                        <p
                            class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse tw-p-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                            </svg>

                            <span class="tw-text-neutral-700">
                                <?php echo _l('home_lead_overview'); ?>
                            </span>
                        </p>

                        <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">

                        <?php if (is_admin()) { ?>
                            <!-- Filter Section -->
                            <div class="row mbot15">
                                <div class="col-md-6">
                                    <select name="leads_datetype" id="leads_datetype" class="selectpicker form-control"
                                        data-width="100%">
                                        <option value="lastcontact" selected>Last Contacted</option>
                                        <option value="dateadded">Created Date</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select name="leads_team" id="leads_team" class="selectpicker form-control"
                                        data-width="100%" data-live-search="true">
                                        <option value="">All Teams</option>
                                        <?php foreach ($leads_chart_teams as $team) { ?>
                                            <option value="<?php echo $team['team_id']; ?>">
                                                <?php echo $team['team_name']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row mbot15">
                                <div class="col-md-4">
                                    <?php echo render_date_input('leads_periodfrom', '', '', ['placeholder' => 'Start Date']); ?>
                                </div>
                                <div class="col-md-4">
                                    <?php echo render_date_input('leads_periodto', '', '', ['placeholder' => 'End Date']); ?>
                                </div>
                                <div class="col-md-4">
                                    <select name="leads_agent" id="leads_agent" class="selectpicker form-control"
                                        data-width="100%" data-live-search="true">
                                        <option value="">All Agents</option>
                                        <?php foreach ($leads_chart_staff as $member) { ?>
                                            <option value="<?php echo $member['staffid']; ?>">
                                                <?php echo $member['firstname'] . ' ' . $member['lastname']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row mbot15">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="refresh_leads_chart();">
                                        <i class="fa fa-filter"></i> Apply Filter
                                    </button>
                                    <button type="button" class="btn btn-default btn-sm" onclick="clear_leads_filters();">
                                        <i class="fa fa-times"></i> Clear
                                    </button>
                                </div>
                            </div>
                        <?php } ?>

                        <div id="leads_status_stats_wrapper" class="relative" style="height:350px;">
                            <canvas class="chart" height="350" id="leads_status_stats"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>