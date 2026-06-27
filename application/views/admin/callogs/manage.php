<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
    .text-green td {
      color: green !important;
    }
</style>
<?php 
    //take get variables values
    $ext   = $this->input->get('ext')?$this->input->get('ext'):'';
    $sdate     = $this->input->get('sdate')?$this->input->get('sdate'):date('Y-m-d');
    $edate    = $this->input->get('edate')?$this->input->get('edate'):date('Y-m-d');
    $status   = $this->input->get('status')?$this->input->get('status'):'';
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
                                <?php echo _l('als_calllog_submenu'); ?>
                            </h4>
                            <div class="tw-flex tw-flex-wrap tw-flex-col md:tw-flex-row tw-w-full tw-gap-6">
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-2">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo $total_calls; ?></span>
                                    <span style="color:#2714dc">Total Calls</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-3">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_count_values(array_column($call_logs_data, 'disposition'))['ANSWERED']; ?></span>
                                    <span style="color:#058524">Answered Calls</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-4">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_count_values(array_column($call_logs_data, 'call_type'))['Outbound']; ?></span>
                                    <span style="color:#03a9f4">Outbound Calls</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-6">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_count_values(array_column($call_logs_data, 'call_type'))['Inbound']; ?></span>
                                    <span style="color:#1edf1d">Inbound Calls</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-8">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg"><?php echo array_count_values(array_column($call_logs_data, 'call_type'))['Internal']; ?></span>
                                    <span style="color:#058524">Internal Calls</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-12">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php
                                            $total = 0;
                                            foreach ($call_logs_data as $time) {
                                                $time = explode(':', gmdate('H:i:s', $time['ring_duration']));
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
                                    <span style="color:#000000">Total Ring Time</span>
                                </div>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-12">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php
                                            $total = 0;
                                            foreach ($call_logs_data as $time) {
                                                $time = explode(':', gmdate('H:i:s', $time['talk_duration']));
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
                                                        if($s['extension'] > 0){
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
                                            <select id="view_status" name="view_status" class="selectpicker" data-width="100%" data-none-selected-text="Status" data-live-search="true" tabindex="-98">
                                                <option value=""></option>
                                                <option value="ANSWERED" <?php if($status == "ANSWERED")echo "selected"; ?>>ANSWERED</option>
                                                <option value="NO ANSWER" <?php if($status == "NO ANSWER")echo "selected"; ?>>NO ANSWER</option>
                                                <option value="BUSY" <?php if($status == "BUSY")echo "selected"; ?>>BUSY</option>
                                                <option value="FAILED" <?php if($status == "FAILED")echo "selected"; ?>>FAILED</option>
                                                <option value="VOICEMAIL" <?php if($status == "VOICEMAIL")echo "selected"; ?>>VOICEMAIL</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mbot10">
                                        <div class="col-md-4">
                                            <a class="btn btn-primary" href="javascript:void(0);" onclick="javascript:searchcalllogsReport();">Apply Filter</a>
                                            <a class="btn btn-danger" href="<?php echo admin_url('calllogs/'); ?>">Clear Filters</a>
                                        </div>
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                                <div class="clearfix"></div>

                                <div class="col-md-12"> 
                                    <table class="table dt-table" id="call_logs_dt_table">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <?php echo _l('call_logs_report_id'); ?>
                                                </th>
                                                <th>
                                                    <?php echo _l('call_logs_report_time'); ?>
                                                </th>
                                                <th>
                                                    <?php echo _l('call_logs_report_callfrom'); ?>
                                                </th>
                                                <th>
                                                    <?php echo _l('call_logs_report_callto'); ?>
                                                </th>
                                                <th>
                                                    <?php echo _l('call_logs_report_dst_trunk'); ?>
                                                </th>
                                                <th>
                                                    <?php echo _l('call_logs_report_duration'); ?>
                                                </th>
                                                <th>
                                                    <?php echo _l('call_logs_report_talktime'); ?>
                                                </th>
                                                <th>
                                                    <?php echo _l('call_logs_report_call_type'); ?>
                                                </th>
                                                <th>
                                                    <?php echo _l('call_logs_report_disposition'); ?>
                                                </th>
                                                <th>Status</th>
                                                <th>
                                                    <?php echo _l('call_logs_report_recording'); ?>
                                                </th>
                                                <!-- <th></th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                // $call_logs_data = array_splice($call_logs_data,0,1000);
                                                $new = array_filter($call_logs_data, function ($var) {
                                                            return ($var['disposition'] == 'ANSWERED');
                                                        });
                                                // $new = array_splice($new,0,400);
                                                foreach ($new as $call_log) {
                                                ?>
                                            <?php
                                                $class = "";
                                                $rdata = 0;
                                                // if($call_log['call_to'] != "" && $call_log['disposition'] == "ANSWERED" && $call_log['call_type'] == "Outbound")
                                                // {
                                                //     $this->db->reset_query(); $this->db->cache_off();
                                                //     $this->db->where('status',3);
                                                //     $this->db->like('phonenumber', intval($call_log['call_to']), 'both');
                                                //     $rdata = $this->db->get(db_prefix().'leads')->num_rows();
                                                    
                                                //     if($rdata > 0)
                                                //     {
                                                //         $lead_data = $rdata->row(); 
                                                //         $class = 'text-green';
                                                //     }
                                                // }
                                            ?>
                                            <tr class="<?php echo $class; ?>">
                                                <td style="width: 5%;">
                                                    <?php echo $call_log['id']; ?>
                                                </td>
                                                <td style="width: 15%;">
                                                    <?php echo _dt($call_log['time']); ?>
                                                </td>
                                                <td style="width: 10%;">
                                                    <?php 
                                                        if(array_key_exists($call_log['dod_number'],$staff_name))
                                                        {
                                                            echo $staff_name[$call_log['dod_number']];
                                                            if($call_log['call_to'] != "" && $call_log['disposition'] == "ANSWERED" && $call_log['call_type'] == "Outbound")
                                                            {
                                                                $this->db->reset_query(); $this->db->cache_off();
                                                                $this->db->like('phonenumber', intval($call_log['call_to']), 'both');
                                                                $ndata = $this->db->get(db_prefix().'leads');
                                                                
                                                                if($ndata->num_rows() > 0)
                                                                {
                                                                    $lead_data = $ndata->row();
                                                                    echo ' | <a href="https://crm.invesq.com/new-crm/admin/leads/index/'.$lead_data->id.'" onclick="init_lead('.$lead_data->id.');return false;">View Profile</a>';
                                                                }
                                                                else
                                                                {
                                                                    echo '-';
                                                                }
                                                            }
                                                        }
                                                        else
                                                        {
                                                            echo $call_log['call_from'];
                                                        }
                                                    ?>
                                                    <?php //echo $call_log['call_from']; ?>
                                                </td>
                                                <td style="width: 10%;">
                                                    <?php echo $call_log['call_to']; ?>
                                                </td>
                                                <td style="width: 5%;">
                                                    <?php echo $call_log['dst_trunk']; ?>
                                                </td>
                                                <td style="width: 5%;">
                                                    <?php echo gmdate('H:i:s', $call_log['duration']); ?>
                                                </td>
                                                <td style="width: 5%;">
                                                    <?php echo gmdate('H:i:s', $call_log['talk_duration']); ?>
                                                </td>
                                                <td style="width: 5%;">
                                                    <?php echo $call_log['call_type']; ?>
                                                </td>
                                                <td style="width: 10%;">
                                                    <?php echo ucwords(strtolower($call_log['disposition'])); ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        if($rdata > 0)
                                                        {
                                                            echo 'Confirmation Of Interest';
                                                        }
                                                        else
                                                        {
                                                            echo '-';
                                                        }
                                                    ?>
                                                </td>
                                                <td style="width: 5%;">
                                                    <a href="#" tabindex="0" class="btn btn-primary new-contact mbot15" id="append-audio-<?php echo $call_log['id'];  ?>" onclick="load_audio_file(<?php echo $call_log['id']; ?>);return false;">
                                                        <i class="fa-solid fa-play menu-icon"></i>
                                                    </a>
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
</body>

</html>