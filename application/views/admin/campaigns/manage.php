<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
//take get variables values
$sdate = $this->input->get('sdate') ? $this->input->get('sdate') : '';
$edate = $this->input->get('edate') ? $this->input->get('edate') : '';
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <?php if (is_admin()) { ?>
                    <a href="<?php echo admin_url('campaigns/create'); ?>" class="btn btn-primary tw-mb-2 sm:tw-mb-4">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('campaigns_new'); ?>
                    </a>
                <?php } ?>
                <a class="btn btn-warning tw-mb-2 sm:tw-mb-4 mleft5" href="javascript:void(0);"
                    onclick="reassign_expired_database();">
                    <i class="fa fa-refresh tw-mr-1"></i>Reassign Expired Database
                </a>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="row" id="call-logs-table">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="bold"><?php echo _l('filter_by'); ?></p>
                                        </div>
                                        <div class="col-md-4">
                                            <?php echo render_date_input('view_periodfrom', '', $sdate, ['placeholder' => 'Start Date']); ?>
                                        </div>
                                        <div class="col-md-4">
                                            <?php echo render_date_input('view_periodto', '', $edate, ['placeholder' => 'End Date']); ?>
                                        </div>
                                        <div class="col-md-4">
                                            <a class="btn btn-primary" href="javascript:void(0);"
                                                onclick="javascript:searchCamapignReports();">Apply Filter</a>
                                            <a class="btn btn-danger" href="<?php echo admin_url('campaigns'); ?>">Clear
                                                Filters</a>
                                        </div>
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <table class="table dt-table" id="campaign_dt_table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Assigned</th>
                                                <th>Total Records</th>
                                                <!-- <th>Pending Calls</th> -->
                                                <th>Date</th>
                                                <th>Database Expiry</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($campaigns as $camp) { ?>
                                                <tr>
                                                    <td><?php echo $camp->campaign_id; ?></td>
                                                    <td>
                                                        <a><?php echo $camp->campaign_name; ?></a>
                                                        <div class="row-options">
                                                            <!-- <a href="<?php echo admin_url() . 'campaigns/view_reports/?id=' . $camp->campaign_id; ?>">View Reports </a> | 
                                                        <a href="<?php echo admin_url() . 'campaigns/view_data/?id=' . $camp->campaign_id; ?>">View Data</a> | 
                                                        <a href="<?php echo admin_url() . 'campaigns/add_campaign_users/?id=' . $camp->campaign_id; ?>" class="text-primary">Add Users</a> | -->
                                                            <a href="<?php echo admin_url() . 'campaigns/remove_campaign_user/?id=' . $camp->campaign_id; ?>"
                                                                class="text-danger">Remove Users</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $users = explode(',', $camp->assigned);
                                                        $staff = '';
                                                        foreach ($users as $u) {
                                                            $staff .= $staff_name[$u] . ', ';
                                                        }
                                                        echo rtrim($staff, ', ');
                                                        $this->db->where('campaign_id', $camp->campaign_id);
                                                        $total_records = $this->db->get(db_prefix() . 'db_leads')->num_rows();
                                                        ?>
                                                    </td>
                                                    <td><?php echo $total_records; ?></td>
                                                    <!-- <td>
                                                    <?php
                                                    $this->db->reset_query();
                                                    $this->db->cache_off();
                                                    $this->db->where('campaign_id', $camp->campaign_id);
                                                    $total_calls = $this->db->get(db_prefix() . 'campaign_report')->num_rows();

                                                    echo intval($camp->total_data - $total_calls);
                                                    ?>
                                                </td> -->
                                                    <td><?php echo _d($camp->dateadded); ?></td>
                                                <td><?php echo !empty($camp->database_expiry) ? _dt($camp->database_expiry) : '-'; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php init_tail(); ?>
    </body>

    <script>
        function reassign_expired_database() {
            alert_float('info', 'Processing expired database leads... Please wait.');

            $.ajax({
                url: '<?php echo site_url("ExpireLeads/expire_ajax"); ?>',
                type: 'POST',
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        alert_float('success', response.message);
                    } else {
                        alert_float('warning', response.message);
                    }
                },
                error: function (xhr, status, error) {
                    alert_float('danger', 'Error processing expired leads: ' + error);
                }
            });
        }
    </script>

    </html>