<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
    .canvasjs-chart-credit {
      display: none !important;
    }
</style>
<?php 
    $start_date = date('Y-m-d H:i:s',strtotime($sdate. ' 00:00:00'));
    $end_date   = date('Y-m-d H:i:s',strtotime($edate. ' 23:59:00'));
?>
<div id="wrapper">
    <div class="content">
        <div class="row tw-mb-2">
           <div class="quick-stats-invoices col-xs-12 col-md-6 col-sm-6 col-lg-4 mbot5">
              <div class="top_stats_wrapper bg-dash-dark-blue">
                <div class="tw-text-neutral-800 tw-flex tw-items-center tw-justify-between">
                    <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                       <img src="<?php echo base_url().'uploads/company/telephone-call.png' ?>" height="35px" width="35px">
                    </div>
                </div>
                <h2 class="text-white"><?php echo $total_masking_data; ?></h2>
                <h4 class="tw-font-semibold tw-text-neutral-600 tw-shrink-0 text-white">Calls To Make</h4>
              </div>
           </div>
           <div class="quick-stats-invoices col-xs-12 col-md-6 col-sm-6 col-lg-4 mbot5">
              <div class="top_stats_wrapper bg-dash-light-purple">
                <div class="tw-text-neutral-800 tw-flex tw-items-center tw-justify-between">
                    <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                       <img src="<?php echo base_url().'uploads/company/reminder.png' ?>" height="35px" width="35px">
                    </div>
                   <a class="btn btn-bg-2" href="#team_calendar">View Reminders</a>
                </div>
                <h2 class="text-white"><?php echo $r_count; ?></h2>
                <h4 class="tw-font-semibold tw-text-neutral-600 tw-shrink-0 text-white">Today's Reminders</h4>
              </div>
           </div>
           <div class="quick-stats-invoices col-xs-12 col-md-6 col-sm-6 col-lg-4 mbot5">
              <div class="top_stats_wrapper bg-dash-dark-purple">
                <div class="tw-text-neutral-800 tw-flex tw-items-center tw-justify-between">
                    <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                       <img src="<?php echo base_url().'uploads/company/to-do-list.png' ?>" height="35px" width="35px">
                    </div>
                   <a class="btn btn-bg-3" href="#widget-todos">View ToDo's</a>
                </div>
                <h2 class="text-white"><?php echo $t_count; ?></h2>
                <h4 class="tw-font-semibold tw-text-neutral-600 tw-shrink-0 text-white">Today's ToDo's</h4>
              </div>
           </div>
        </div>
        <div class="row tw-mb-2">
            <div class="col-md-8" data-container="right-6">
                <div class="widget" id="widget-call_chart" data-name="call_chart">
                    <div class="clearfix"></div>
                    <div class="panel_s">
                        <div class="panel-body">
                            <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>

                                <span class="tw-text-neutral-700">
                                    <?php echo _l('funnel_view'); ?>
                                </span>
                            </p>
                            <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                            <div id="agent_funnel_chart"></div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
            <div class="col-md-4" data-container="right-6">
                <div class="widget" id="widget-call_chart" data-name="call_chart">
                    <div class="clearfix"></div>
                    <div class="panel_s">
                        <div class="panel-body">
                            <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>

                                <span class="tw-text-neutral-700">
                                    <?php echo _l('last_7_days_update'); ?>
                                </span>
                            </p>
                            <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                            <div id="call_performance_chart"></div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="widget" id="widget-3">
                    <div class="panel_s">
                        <div class="panel-body">
                            <div class="_buttons tw-mb-2 sm:tw-mb-4">
                                <div class="tw-mt-2 sm:tw-mt-0 tw-mb-4 sm:tw-mb-0">
                                    <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                                        <i class="fa-solid fa-phone"></i>&nbsp;&nbsp;
                                        <?php echo _l('team_todays_call_masking_report'); ?>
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
                            <div class="tab-content">
                                <div class="row mtop10" id="call-logs-table">
                                    <div class="col-md-6">
                                        <div id="chartContainer" style="height: 300px; width: 100%;"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <div id="chartContainer2" style="height: 300px; width: 100%;"></div>
                                    </div>
                                    <div class="col-md-12 mtop10"> 
                                        <table class="table dt-table" id="campaign_data_dt_table">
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
            <div class="col-md-8" data-container="left-8">
                <div class="widget" id="widget-1" data-name="<?php echo _l('calendar'); ?>">
                    <div class="clearfix"></div>
                    <div class="panel_s">
                        <div class="panel-body">
                            <div id="team_calendar"></div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
            <div class="col-md-4" data-container="right-4">
                <!-- Need to load all todos for today. -->
                <div class="widget" id="widget-2" data-name="<?php echo _l('home_team_todo_items'); ?>">
                    <div class="panel_s todo-panel">
                        <div class="panel-body padding-10">
                            <div class="tw-flex tw-justify-between tw-items-center tw-p-1.5">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>

                                    <span class="tw-text-neutral-700">
                                        <?php echo _l('home_team_todo_items'); ?>
                                    </span>
                                </p>
                                <div class="tw-divide-x tw-divide-solid tw-divide-neutral-300 tw-space-x-2">
                                    <a href="<?php echo admin_url('teams/team_todos
                                    '); ?>" class="tw-text-sm tw-mb-0">
                                        <?php echo _l('home_widget_view_all'); ?>
                                    </a>
                                </div>
                            </div>

                            <hr class="-tw-mx-3 tw-mt-2 tw-mb-6">

                            <?php $total_todos = count($todos); ?>
                            <h4 class="todo-title text-warning tw-text-lg -tw-mt-2">
                                <i class="fa fa-warning"></i>
                                <?php echo _l('home_latest_todos'); ?>
                            </h4>
                            <ul class="list-unstyled todo unfinished-todos todos-sortable sortable">
                                <?php foreach ($todos as $todo) { ?>
                                <li>
                                    <?php echo form_hidden('todo_order', $todo['item_order']); ?>
                                    <?php echo form_hidden('finished', 0); ?>
                                    <div class="media tw-mt-2">
                                        <div class="media-body">
                                            <p class="todo-description read-more no-padding-left"
                                                data-todo-description="<?php echo $todo['todoid']; ?>">
                                                <?php echo $staff_name_1[$todo['staffid']].' - '; ?>
                                                <?php echo $todo['description']; ?>
                                            </p>
                                            <span class="todo-date tw-text-sm tw-text-neutral-500">
                                                <?php echo $todo['dateadded']; ?>
                                            </span>
                                        </div>
                                    </div>
                                </li>
                                <?php } ?>
                                <li class="padding no-todos ui-state-disabled <?php if ($total_todos > 0) {
                                        echo 'hide';
                                    } ?>"><?php echo _l('home_no_latest_todos'); ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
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

    var options_2 = {
          series: [{
          name: 'Confirmation Of Interest',
          data: <?php echo json_encode($confirmation_array); ?>
        }, {
          name: 'Reminder',
          data: <?php echo json_encode($reminder_array); ?>
        }, {
          name: 'Arranging Meeting',
          data: <?php echo json_encode($meeting_array); ?>
        }],
          chart: {
          type: 'bar',
          height: 350
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded'
          },
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          show: true,
          width: 2,
          colors: ['transparent']
        },
        xaxis: {
          categories: <?php echo json_encode($date_array); ?>,
        },
        yaxis: {
          title: {
            text: 'Contacts'
          }
        },
        fill: {
          opacity: 1
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + " Contacts"
            }
          }
        }
        };

    var chart_2 = new ApexCharts(document.querySelector("#call_performance_chart"), options_2);
    chart_2.render();


    var options_3 = {
          series: <?php echo json_encode($sales_funnels); ?>,
          chart: {
          type: 'bar',
          height: 350,
          stacked: true,
        },
        plotOptions: {
          bar: { 
            horizontal: true,
            dataLabels: {
              total: {
                enabled: true,
                offsetX: 0,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        title: {
          text: 'Sales Funnel'
        },
        xaxis: {
          categories: ['Confirmation Of Interest','Reminder', 'Arranging Meeting', 'Having A Meeting', 'Scheduled a videomeeting','Had videomeeting','Decision'],
          labels: {
            formatter: function (val) {
              return val
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

        var chart_3 = new ApexCharts(document.querySelector("#agent_funnel_chart"), options_3);
        chart_3.render();

});
</script>

</body>

</html>