<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
    .canvasjs-chart-credit {
      display: none !important;
    }
</style>
<?php 
    //take get variables values
    $campaign_id = $this->input->get('campaign_id')?$this->input->get('campaign_id'):0; 
    $ext         = $this->input->get('ext')?$this->input->get('ext'):0;
    $sdate       = $this->input->get('sdate')?$this->input->get('sdate'):date('Y-m-d');
    $edate       = $this->input->get('edate')?$this->input->get('edate'):date('Y-m-d');
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                    <div class="row">
                        <div class="col-sm-5">
                            <!-- <h4 class="tw-mt-0 tw-font-semibold tw-text-lg tw-flex tw-items-center">
                                <i class="fa-solid fa-phone"></i>&nbsp;&nbsp;
                                <span> 
                                    Call Logs Summary  
                                </span>
                            </h4> -->
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="tw-mt-2 sm:tw-mt-4 tw-mb-4 sm:tw-mb-0">
                        <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                            <i class="fa-solid fa-phone"></i>&nbsp;&nbsp;
                            <?php echo _l('call_masking_report'); ?>
                        </h4>
                        <div class="tw-flex tw-flex-wrap tw-flex-col md:tw-flex-row tw-w-full tw-gap-6">
                            <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                    <?php echo array_sum(array_column($tbl_data, 't_calls')); ?>
                                </span>
                                <span style="color:#418bff">Total Calls</span>
                            </div>
                            <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                    <?php echo array_sum(array_column($tbl_data, 'i_calls')); ?>
                                </span>
                                <span style="color:#19661e">Confirmation Of Interest</span>
                            </div>
                            <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                    <?php echo array_sum(array_column($tbl_data, 'm_calls')); ?>
                                </span>
                                <span style="color:#19661e">Meeting</span>
                            </div>
                            <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_sum(array_column($tbl_data, 'r_calls')); ?></span>
                                <span style="color:#2714dc">Reminder</span>
                            </div>
                            <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_sum(array_column($tbl_data, 'ni_calls')); ?></span>
                                <span style="color:#058524">Not Interested</span>
                            </div>
                            <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_sum(array_column($tbl_data, 'no_calls')); ?></span>
                                <span style="color:#03a9f4">No Answer</span>
                            </div>
                            <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_sum(array_column($tbl_data, 'w_calls')); ?></span>
                                <span style="color:#1edf1d">Wrong Number</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="row" id="call-logs-table">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="bold"><?php echo _l('filter_by'); ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <select id="view_campaign" name="view_campaign" class="selectpicker" data-width="100%" data-none-selected-text="Campaigns" data-live-search="true" tabindex="-98">
                                                <option value=""></option>
                                                <?php 
                                                    foreach($campaign_list as $s)
                                                    {   
                                                        $sel=""; if($campaign_id == $s->campaign_id)$sel = "selected";
                                                        echo '<option value="'.$s->campaign_id.'" '.$sel.'>'.$s->campaign_name.'</option>';
                                                    }

                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <select id="view_extension" name="view_extension" class="selectpicker" data-width="100%" data-none-selected-text="User Extensions" data-live-search="true" tabindex="-98">
                                                <option value=""></option>
                                                <?php 
                                                    foreach($staff as $s)
                                                    {   
                                                        if($s['extension'] > 0)
                                                        {
                                                            $sel=""; if($ext == $s['staffid'])$sel = "selected";
                                                            echo '<option value="'.$s['staffid'].'" '.$sel.'>'.$s['firstname'].' '.$s['lastname'].' ('.$s['extension'].')</option>';
                                                        }
                                                    }

                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <?php echo render_date_input('view_periodfrom','',$sdate,['placeholder'=>'Start Date']); ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php echo render_date_input('view_periodto','',$edate,['placeholder'=>'End Date']); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <a class="btn btn-success"  href="javascript:searchCCallReports();" >Apply Filter</a>
                                            <a class="btn btn-danger" href="<?php echo admin_url('calllogs/contacts_call_reports'); ?>">Clear Filters</a>
                                        </div>
                                    </div>
                                    <div class="row mbot10">
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div id="chartContainer" style="height: 500px; width: 100%;"></div>
                                </div>
                                <div class="col-md-12 mtop10"> 
                                    <table class="table dt-table" id="campaign_data_dt_table">
                                        <thead>
                                            <tr>
                                                <th>Assigned</th>
                                                <th>Total Calls</th>
                                                <th>Interested</th>
                                                <th>Meeting</th>
                                                <th>Reminder</th>
                                                <th>Not Interested</th>
                                                <th>No Answer</th>
                                                <th>Invalid Number</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach($tbl_data as $row){
                                            ?>
                                                <tr>
                                                    <td><?php echo $row['username']; ?></td>
                                                    <td><?php echo $row['t_calls']; ?></td>
                                                    <td><?php echo $row['i_calls']; ?></td>
                                                    <td><?php echo $row['m_calls']; ?></td>
                                                    <td><?php echo $row['r_calls']; ?></td>
                                                    <td><?php echo $row['ni_calls']; ?></td>
                                                    <td><?php echo $row['no_calls']; ?></td>
                                                    <td><?php echo $row['w_calls']; ?></td>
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
</div>

<?php init_tail(); ?>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
    $(function() {
        
    var total_calls = <?php echo array_sum(array_column($tbl_data, 't_calls')); ?>;
    var i_calls = <?php echo array_sum(array_column($tbl_data, 'i_calls')); ?>;
    var m_calls = <?php echo array_sum(array_column($tbl_data, 'm_calls')); ?>;
    var r_calls = <?php echo array_sum(array_column($tbl_data, 'r_calls')); ?>;
    var ni_calls = <?php echo array_sum(array_column($tbl_data, 'ni_calls')); ?>;
    var no_calls = <?php echo array_sum(array_column($tbl_data, 'no_calls')); ?>;
    var w_calls = <?php echo array_sum(array_column($tbl_data, 'w_calls')); ?>;
    
    var chart = new CanvasJS.Chart("chartContainer", {
        theme: "light1", // "light1", "light2", "dark1", "dark2"
        exportEnabled: true,
        animationEnabled: true,
        // title:{
        //         text: "Call Report",
        //         fontSize: 20
        //     },
            data: [{
                type: "pie",
                startAngle: 25,
                toolTipContent: "<b>{label}</b>:  #percent%",
                showInLegend: "true",
                legendText: "{label}",
                indexLabelFontSize: 16,
                indexLabel: "{label} - {y}",
                dataPoints: [
                    // { y: total_calls, label: "Total Calls" },
                    { y: i_calls, label: "Interested" },
                    { y: m_calls, label: "Meeting" },
                    { y: r_calls, label: "Reminder" },
                    { y: ni_calls, label: "Not Interested" },
                    { y: no_calls, label: "No Answer" },
                    { y: w_calls, label: "Wrong Number" }
                ]
            }]
        });
    chart.render();
});
</script>
</body>

</html>