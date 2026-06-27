<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style type="text/css">
    .canvasjs-chart-credit {
      display: none;
    }
</style>
<?php 
    //take get variables values
    $assigned = $this->input->get('assigned')?$this->input->get('assigned'):0;
    $sdate    = $this->input->get('sdate')?$this->input->get('sdate'):'';
    $edate    = $this->input->get('edate')?$this->input->get('edate'):'';
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="bold"><?php echo _l('filter_by'); ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <select id="view_extension" name="view_extension" class="selectpicker" data-width="100%" data-none-selected-text="Assigned" data-live-search="true" tabindex="-98">
                                                <option value=""></option>
                                                <?php 
                                                    foreach($staff as $s)
                                                    {   
                                                        $sel=""; if($assigned == $s['staffid'])$sel = "selected";
                                                        echo '<option value="'.$s['staffid'].'" '.$sel.'>'.$s['firstname'].' '.$s['lastname'].' ('.$s['extension'].')</option>';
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
                                            <input type="hidden" name="campaign_id" id="campaign_id" value="<?php echo $campaign_id; ?>">
                                            <a class="btn btn-primary" href="javascript:searchContactApproval();" >Apply Filter</a>
                                            <a class="btn btn-danger" href="<?php echo admin_url('campaigns/contacts_approval/'); ?>">Clear Filters</a>
                                        </div>
                                    </div>
                                    <div class="row mbot10">
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                            <div class="row mtop10" id="call-logs-table">
                                <div class="col-md-12"> 
                                    <table class="table dt-table" id="campaign_data_dt_table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Source</th>
                                                <th>Status</th>
                                                <th>Last Contact</th>
                                                <th>Created</th>
                                                <th>Assigned</th>
                                                <th>Recording</th>
                                                <th>Approval</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($contacts_approval_data as $row){ ?>
                                                <tr>
                                                    <td><?php echo $row->id; ?></td>
                                                    <td><?php echo $row->name; ?></td>
                                                    <td><?php echo $row->phonenumber; ?></td>
                                                    <td><?php echo $sources[$row->source]; ?></td>
                                                    <td><?php echo $statuses[$row->status]; ?></td>
                                                    <td>
                                                        <?php 
                                                            if($row->lastcontact != '0000-00-00 00:00:00' || is_date($row->lastcontact))
                                                            {
                                                                echo time_ago($row->lastcontact);
                                                            }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                            if($row->dateadded != '0000-00-00 00:00:00' || is_date($row->dateadded))
                                                            {
                                                                echo time_ago($row->dateadded);
                                                            }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $staff_name[$row->campaign_assigned]; ?></td>
                                                    <td>
                                                        <!--<a href="#" tabindex="0" class="btn btn-primary new-contact mbot15" id="append-audio-<?php echo $row->id; ?>" onclick="load_campagin_audio_file(<?php echo str_replace(" ","",$row->phonenumber); ?>,<?php echo $row->campaign_id; ?>,<?php echo $row->lead_id; ?>);return false;">-->
                                                        <!--    <i class="fa-solid fa-play menu-icon"></i>-->
                                                        <!--</a>-->
                                                        <?php if(is_admin()){ ?>
                                                            <a href="https://crm.invesq.com/new-crm/admin/leads/index/.<?php echo $row->lead_id; ?>" onclick="init_lead(<?php echo $row->lead_id; ?>);return false;">View Profile</a>
                                                        <?php }else{ ?>
                                                            <a href="https://crm.invesq.com/new-crm/admin/leads/index/.<?php echo $row->lead_id; ?>" onclick="init_contact_lead(<?php echo $row->lead_id; ?>);return false;">View Profile</a>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if($row->is_approved == 0 && $row->campaign_assigned > 0){ ?>
                                                        <a href="#" class="btn btn-primary" id="task-single-mark-complete-btn" onclick="mark_contact_approved(this,<?php echo $row->id; ?>); return false;" data-toggle="tooltip" title="" data-original-title="Mark as Approved">
                                                            <i class="fa fa-check"></i>
                                                        </a>
                                                        <a href="#" class="btn btn-danger" id="task-single-mark-complete-btn" autocomplete="off" onclick="mark_contact_decline(this,<?php echo $row->id; ?>); return false;" data-toggle="tooltip" title="" data-original-title="Mark as Declined">
                                                            <i class="fa fa-times-circle"></i>
                                                        </a>
                                                        <?php }else if($row->is_approved == 1){ ?>
                                                            <span class="label" style="color:#84cc16;border:1px solid #ceeba2;background: #fafdf6;" task-status-table="2">
                                                                Approved
                                                            </span>
                                                        <?php }else{ ?>
                                                            <span class="label" style="color:#f60028;border:1px solid #fb99a9;background: #fff5f7;" task-status-table="2">
                                                                Declined
                                                            </span>
                                                        <?php } ?>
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
    <?php init_tail(); ?>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    </body>

    </html>