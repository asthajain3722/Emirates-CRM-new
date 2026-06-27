<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
    .canvasjs-chart-credit {
      display: none !important;
    }
</style>
<?php 
    //take get variables values
    $ext   = $this->input->get('ext')?$this->input->get('ext'):'';
    $sdate     = $this->input->get('sdate')?$this->input->get('sdate'):date('Y-m-d');
    $edate    = $this->input->get('edate')?$this->input->get('edate'):date('Y-m-d');
    $status   = $this->input->get('ctype')?$this->input->get('ctype'):'';
    
    
    $start_date = date('Y-m-d H:i:s',strtotime($sdate. ' 00:00:00'));
    $end_date   = date('Y-m-d H:i:s',strtotime($edate. ' 23:59:00'));
    if($ext == ''){
        // find the total confirmation contacts based on data only.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where(array('status'=>3,'source'=>'3'));
        $this->db->where('lastcontact >=',$start_date);
        $this->db->where('lastcontact <=',$end_date);
        $this->db->where_in('assigned',explode(',',$team_members));
        $t_count = $this->db->get(db_prefix().'leads')->num_rows();
        
        // find the total meeting contacts based on data only.
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where(array('status'=>4,'source'=>'3'));
        $this->db->where('lastcontact >=',$start_date);
        $this->db->where('lastcontact <=',$end_date);
        $this->db->where_in('assigned',explode(',',$team_members));
        $tm_count = $this->db->get(db_prefix().'leads')->num_rows();
        
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where(array('status'=>13,'source'=>'3'));
        $this->db->where('lastcontact >=',$start_date);
        $this->db->where('lastcontact <=',$end_date);
        $this->db->where_in('assigned',explode(',',$team_members));
        $tr_count = $this->db->get(db_prefix().'leads')->num_rows();
    }
    else
    {
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where(array('status'=>3,'source'=>'3','assigned'=>$staff_id[$ext]));
        $this->db->where('lastcontact >=',$start_date);
        $this->db->where('lastcontact <=',$end_date);
        $t_count = $this->db->get(db_prefix().'leads')->num_rows();
        
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where(array('status'=>4,'source'=>'3','assigned'=>$staff_id[$ext]));
        $this->db->where('lastcontact >=',$start_date);
        $this->db->where('lastcontact <=',$end_date);
        $tm_count = $this->db->get(db_prefix().'leads')->num_rows();
        
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where(array('status'=>13,'source'=>'3','assigned'=>$staff_id[$ext]));
        $this->db->where('lastcontact >=',$start_date);
        $this->db->where('lastcontact <=',$end_date);
        $tr_count = $this->db->get(db_prefix().'leads')->num_rows();
    }
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                    <div class="row">
                        <div class="col-sm-5 ">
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
                                <?php echo _l('als_call_reports_submenu'); ?>
                            </h4>
                            <div class="tw-flex tw-flex-wrap tw-flex-col md:tw-flex-row tw-w-full tw-gap-6">
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php echo array_sum(array_column($call_report_data, 'answered_calls')) + array_sum(array_column($call_report_data, 'no_answer_calls')) + array_sum(array_column($call_report_data, 'busy_calls')) + array_sum(array_column($call_report_data, 'failed_calls')); ?>
                                    </span>
                                    <span style="color:#418bff">Total Calls</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php echo $t_count; ?>
                                    </span>
                                    <span style="color:#19661e">Confirmation Of Interest</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php echo $tm_count; ?>
                                    </span>
                                    <span style="color:#19661e">Meeting</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php echo $tr_count; ?>
                                    </span>
                                    <span style="color:#19661e">Reminder</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_sum(array_column($call_report_data, 'answered_calls')); ?></span>
                                    <span style="color:#2714dc">Answered</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_sum(array_column($call_report_data, 'no_answer_calls')); ?></span>
                                    <span style="color:#058524">No Answered</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_sum(array_column($call_report_data, 'busy_calls')); ?></span>
                                    <span style="color:#03a9f4">Busy</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_sum(array_column($call_report_data, 'failed_calls')); ?></span>
                                    <span style="color:#1edf1d">Failed</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php
                                            $total = 0;
                                            foreach ($call_report_data as $time) {
                                                $time = explode(':', gmdate('H:i:s', $time['total_holding_time']));
                                                $time = $time[0] * 3600 + $time[1] * 60 + $time[2];
                                                $total += $time;
                                            }
                                            $hour = floor($total / 3600);
                                            $minute = strval(floor(($total % 3600) / 60));
                                            if ($minute == 0) {
                                                $minute = "00";
                                            } else {
                                                $minute = $minute;
                                            }
                                            $total = $hour . ":" . $minute;
                                            echo $total;
                                        ?>

                                    </span>
                                    <span style="color:#000000">Total Holding Time</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-12">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php
                                            $total = 0;
                                            foreach ($call_report_data as $time) {
                                                $time = explode(':', gmdate('H:i:s', $time['total_talking_time']));
                                                $time = $time[0] * 3600 + $time[1] * 60 + $time[2];
                                                $total += $time;
                                            }
                                            $hour = floor($total / 3600);
                                            $minute = strval(floor(($total % 3600) / 60));
                                            if ($minute == 0) {
                                                $minute = "00";
                                            } else {
                                                $minute = $minute;
                                            }
                                            $total = $hour . ":" . $minute;
                                            echo $total;
                                        ?>

                                    </span>
                                    <span style="color:#000000">Total Talk Time</span>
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
                                            <select id="view_extension" name="view_extension" class="selectpicker" data-width="100%" data-none-selected-text="User Extensions" data-live-search="true" tabindex="-98">
                                                <option value=""></option>
                                                <?php 
                                                    foreach($staff as $s)
                                                    {   
                                                        if($s['extension'] > 0)
                                                        {
                                                            $sel=""; if($ext == $s['extension'])$sel = "selected";
                                                            echo '<option value="'.$s['extension'].'" '.$sel.'>'.$s['firstname'].' '.$s['lastname'].' ('.$s['extension'].')</option>';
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
                                        <div class="col-md-3">
                                            <select id="view_status" name="view_status" class="selectpicker" data-width="100%" data-none-selected-text="Communcation Type" data-live-search="true" tabindex="-98">
                                                <option value=""></option>
                                                <option value="Inbound" <?php if($status == "Inbound")echo "selected"; ?>>Inbound</option>
                                                <option value="Outbound" <?php if($status == "Outbound")echo "selected"; ?>>Outbound</option>
                                                <option value="Internal" <?php if($status == "Internal")echo "selected"; ?>>Internal</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mbot10">
                                        <div class="col-md-4">
                                            <a class="btn btn-primary" href="javascript:searchCallReportsNewTeams();" >Apply Filter</a>
                                            <a class="btn btn-danger" href="<?php echo admin_url('teams/team_call_reports'); ?>">Clear Filters</a>
                                        </div>
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-6">
                                    <div id="chartContainer" style="height: 500px; width: 100%;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div id="chartContainer2" style="height: 500px; width: 100%;"></div>
                                </div>
                                <div class="col-md-12"> 
                                    <table class="table dt-table" id="call_logs_dt_table">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Total Calls</th>
                                                <th>Confirmation Of Interest</th>
                                                <th>Meeting</th>
                                                <th>Reminder</th>
                                                <th>Answered</th>
                                                <th>No Answered</th>
                                                <th>Busy</th>
                                                <th>Failed</th>
                                                <th>Total Ring Duration (H:M)</th>
                                                <th>Total Talk Duration (H:M)</th>
                                                <!-- <th></th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sales_calls = [];
                                            $counter = 0;
                                            $colors  = array("#008ffb","#00e396","#feb019","#ff4560","#775dd0","#44c2ff");
                                            foreach ($call_report_data as $call_report) { ?>
                                            <tr>
                                                <td>
                                                    <?php 
                                                        if(array_key_exists($call_report['ext_num'],$staff_name))
                                                        {
                                                            echo $staff_name[$call_report['ext_num']].' ('.$call_report['ext_num'].')';
                                                            $sales_calls[] = array(
                                                                'y'     => $call_report['answered_calls']+$call_report['no_answer_calls']+$call_report['busy_calls']+$call_report['failed_calls'],
                                                                'label' => $staff_name[$call_report['ext_num']],
                                                                'color' => $colors[$counter]
                                                            );
                                                            $counter++;
                                                            if($counter == 6)
                                                            {
                                                                $counter = 0;
                                                            }
                                                        }
                                                        else
                                                        {
                                                            echo $call_report['ext_num'];
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php echo $call_report['answered_calls']+$call_report['no_answer_calls']+$call_report['busy_calls']+$call_report['failed_calls'];  ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        if(array_key_exists($call_report['ext_num'],$staff_id))
                                                        {
                                                            $this->db->reset_query(); $this->db->cache_off();
                                                            $this->db->where(array('status'=>3,'source'=>'3','assigned'=>$staff_id[$call_report['ext_num']]));
                                                            $this->db->where('lastcontact >=',$start_date);
                                                            $this->db->where('lastcontact <=',$end_date);
                                                            $t_count = $this->db->get(db_prefix().'leads')->num_rows();
                                                            echo $t_count;
                                                        }
                                                        else
                                                        {
                                                            echo 0;
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        if(array_key_exists($call_report['ext_num'],$staff_id))
                                                        {
                                                            $this->db->reset_query(); $this->db->cache_off();
                                                            $this->db->where(array('status'=>4,'source'=>'3','assigned'=>$staff_id[$call_report['ext_num']]));
                                                            $this->db->where('lastcontact >=',$start_date);
                                                            $this->db->where('lastcontact <=',$end_date);
                                                            $t_count = $this->db->get(db_prefix().'leads')->num_rows();
                                                            echo $t_count;
                                                        }
                                                        else
                                                        {
                                                            echo 0;
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        if(array_key_exists($call_report['ext_num'],$staff_id))
                                                        {
                                                            $this->db->reset_query(); $this->db->cache_off();
                                                            $this->db->where(array('status'=>13,'source'=>'3','assigned'=>$staff_id[$call_report['ext_num']]));
                                                            $this->db->where('lastcontact >=',$start_date);
                                                            $this->db->where('lastcontact <=',$end_date);
                                                            $t_count = $this->db->get(db_prefix().'leads')->num_rows();
                                                            echo $t_count;
                                                        }
                                                        else
                                                        {
                                                            echo 0;
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php echo $call_report['answered_calls'];  ?>
                                                </td>
                                                <td>
                                                    <?php echo $call_report['no_answer_calls'];  ?>
                                                </td>
                                                <td>
                                                    <?php echo $call_report['busy_calls'];  ?>
                                                </td>
                                                <td>
                                                    <?php echo $call_report['failed_calls'];  ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        $total = 0;
                                                        $time = explode(':', gmdate('H:i:s', $call_report['total_holding_time']));
                                                        $time = $time[0] * 3600 + $time[1] * 60 + $time[1];
                                                        $total += $time;
                                                        
                                                        $hour = floor($total / 3600);
                                                        $minute = strval(floor(($total % 3600) / 60));
                                                        if ($minute == 0) {
                                                            $minute = "00";
                                                        } else {
                                                            $minute = $minute;
                                                        }
                                                        $total = $hour . ":" . $minute;
                                                        echo $total;
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        $total = 0;
                                                        $time = explode(':', gmdate('H:i:s', $call_report['total_talking_time']));
                                                        $time = $time[0] * 3600 + $time[1] * 60 + $time[1];
                                                        $total += $time;
                                                        
                                                        $hour = floor($total / 3600);
                                                        $minute = strval(floor(($total % 3600) / 60));
                                                        if ($minute == 0) {
                                                            $minute = "00";
                                                        } else {
                                                            $minute = $minute;
                                                        }
                                                        $total = $hour . ":" . $minute;
                                                        echo $total;
                                                    ?>
                                                </td>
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
        
    var ans_calls = <?php echo array_sum(array_column($call_report_data, 'answered_calls')); ?>;
    var noans_calls = <?php echo array_sum(array_column($call_report_data, 'no_answer_calls')); ?>;
    var busy_calls = <?php echo array_sum(array_column($call_report_data, 'busy_calls')); ?>;
    var failed_calls = <?php echo array_sum(array_column($call_report_data, 'failed_calls')); ?>;
    
    var chart = new CanvasJS.Chart("chartContainer", {
        theme: "light2", // "light1", "light2", "dark1", "dark2"
        exportEnabled: true,
        animationEnabled: true,
        title:{
            text: "Call Report",
            fontSize: 20
        },
        data: [{
            type: "pie",
            startAngle: 25,
            toolTipContent: "<b>{label}</b>:  #percent%",
            showInLegend: "true",
            legendText: "{label}",
            indexLabelFontSize: 16,
            indexLabel: "{label} - {y}",
            dataPoints: [
                { y: ans_calls, label: "Answered",color:"#008ffb" },
                { y: noans_calls, label: "No Answered",color:"#00e396" },
                { y: busy_calls, label: "Busy",color:"#feb019" },
                { y: failed_calls, label: "Failed",color:"#ff4560" }
            ]
        }]
    });
    chart.render();
    
    var chart_2 = new CanvasJS.Chart("chartContainer2", {
        theme: "light2", // "light1", "light2", "dark1", "dark2"
        exportEnabled: true,
        animationEnabled: true,
        title:{
            text: "Sales Call Report",
            fontSize: 20
        },
        data: [{
            type: "pie",
            startAngle: 25,
            toolTipContent: "<b>{label}</b>:  #percent%",
            showInLegend: "true",
            legendText: "{label}",
            indexLabelFontSize: 16,
            indexLabel: "{label} - {y}",
            dataPoints: <?php echo json_encode($sales_calls); ?>
        }]
    });
    chart_2.render();
});
</script>
</body>

</html>