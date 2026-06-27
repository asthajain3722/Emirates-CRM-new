<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
    .lead-info-heading
    {
        background: #c6c6c6 !important;
    }
    .lead-status-block input, .lead-status-block input, .lead-status-block input{
        display: none;
    }
    /* HIDE RADIO */
    .custom-label{
        position: relative;
        color: #fff;
        background-color: #2b9ad6;
        font-size: 12px;
        text-align: center;
        height: 40px;
        line-height: 30px;
        display: block;
        cursor: pointer;
        border: 3px solid transparent;
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
        box-sizing: border-box;
    }

    .lead-status-block input:checked + .custom-label, .lead-status-block input:checked + .custom-label, .lead-status-block input:checked + .custom-label{
        border: 2px solid #333;
        background-color: #2b9ad6;
    }

    .lead-status-block input:checked + .custom-label:after, .lead-status-block input:checked + .custom-label:after, .lead-status-block input:checked + .custom-label:after{
        content: "\2713";
        width: 25px;
        height: 25px;
        line-height: 20px;
        border-radius: 100%;
        border: 1px solid #333;
        background-color: #2b9ad6;
        z-index: 999;
        position: absolute;
        top: -10px;
        right: -10px;
    }
    .custom-label.bg-btn1
    {
        background-color: #008080 !important;
    }
    .custom-label.bg-btn2
    {
        background-color: #B76E79 !important;
    }
    .custom-label.bg-btn3
    {
        background-color: #001F3F !important;
    }
    .custom-label.bg-btn4
    {
        background-color: #EC8F4B !important;
    }
    .custom-label.bg-btn5
    {
        background-color: #F54545 !important;
    }
    .custom-label.bg-btn6
    {
        background-color: #8B0000 !important;
    }
    #name {
      background-color: #fefeff;
      color: #090909;
    }
</style>
<?php  
    $ext_classes = $this->session->userdata('show_script')?'':'hide';
    // echo $ext_classes;
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="col-md-4">
                                        <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                                            <i class="fa-solid fa-phone"></i>&nbsp;&nbsp;
                                            Welcome <?php echo get_staff_full_name(get_staff_user_id()).' - '; ?> 
                                            <?php echo _l('als_callmasking_submenu'); ?>
                                        </h4>
                                    </div>
                                    <div class="col-md-8 text-right">
                                        <?php if($this->session->userdata('start_calling')){ ?>
                                        <?php if($this->session->userdata('show_script')){ ?>
                                            <a href="javascript:void(0);" onclick="javascript:showScript();" id="hide_script_btn" class="mbot10 btn btn-warning">
                                                Hide Script              
                                            </a>
                                            <a href="javascript:void(0);" onclick="javascript:showScript();" id="show_script_btn" class="mbot10 btn btn-primary hide">
                                                Show Script                
                                            </a>
                                        <?php }else{ ?>
                                            <a href="javascript:void(0);" onclick="javascript:showScript();" id="hide_script_btn" class="mbot10 btn btn-warning hide">
                                                Hide Script              
                                            </a>
                                            <a href="javascript:void(0);" onclick="javascript:showScript();" id="show_script_btn" class="mbot10 btn btn-primary">
                                                Show Script                
                                            </a>
                                        <?php } ?>
                                            <a href="<?php echo admin_url().'call_masking/stop_calling/'; ?>" class="mbot10 btn btn-danger">
                                                <i class="fa-regular fa-clock"></i> Stop Calling
                                            </a>
                                        <?php }else{ ?>
                                            <a href="<?php echo admin_url().'call_masking/start_calling/'; ?>" class="mbot10 btn btn-primary">
                                                <i class="fa-regular fa-clock"></i> Start Calling                
                                            </a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>

                            <hr class="no-mtop mbot15">
                            <div class="clearfix"></div>

                            <?php if(!empty($lead_data)){ ?>

                            <?php echo form_open(admin_url('call_masking/store_callmasking_feedback'), ['id' => 'call-masking-feedback-form']); ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <div class="lead-info-heading">
                                            <h4>Contact Information</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group" app-field-wrapper="name">
                                            <input type="hidden" name="lead_id" id="lead_id" value="<?php echo $lead_data['id']; ?>">
                                            <input type="hidden" name="lead_name" id="lead_name" value="<?php echo $lead_data['name']; ?>">
                                            <input type="hidden" name="campaign_id" id="campaign_id" value="<?php echo $lead_data['campaign_id']; ?>">
                                            <input type="hidden" name="call_id" id="call_id" value="0">
                                            <input type="hidden" name="campaign_assigned" id="campaign_assigned" value="<?php echo $lead_data['campaign_assigned']; ?>">
                                            <input type="hidden" name="lead_old_status" id="lead_old_status" value="<?php echo $lead_data['status']; ?>">
                                            <input type="hidden" name="no_answer_count" id="no_answer_count" value="<?php echo $lead_data['no_answer_count']; ?>">
                                            <label for="name" class="control-label"> <?php echo _l('lead_add_edit_name'); ?></label>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo $lead_data['name']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('lead_company'); ?></label>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo ($lead_data['company'] != '' ? $lead_data['company'] : '-'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('contact_position'); ?></label>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo ($lead_data['title'] != '' ? $lead_data['title'] : '-'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('lead_value'); ?></label>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo $lead_data['lead_value']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('lead_country'); ?></label>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo ($lead_data['country'] != 0 ? get_country($lead_data['country'])->short_name : '-'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('lead_city'); ?></label>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo ($lead_data['city'] != '' ? $lead_data['city'] : '-'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="lead-info-heading">
                                            <h4>General Information</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('lead_source'); ?></label>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo $sources[$lead_data['source']]; ?>">
                                        </div>
                                    </div>
                                    <!--<div class="col-md-4">-->
                                    <!--    <div class="form-group" app-field-wrapper="name">-->
                                    <!--        <label for="name" class="control-label"> <?php echo _l('tags'); ?></label>-->
                                            <?php
                                                //   if (isset($lead_data)) {
                                                //       $tags = get_tags_in($lead_data['id'], 'lead');
                                                //       if (count($tags) > 0) {
                                                //           $lead_tags = render_tags($tags);
                                                //           echo '<div class="clearfix"></div>';
                                                //       } else {
                                                //           $lead_tags = '-';
                                                //       }
                                                //   }
                                            ?>
                                    <!--        <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo $lead_tags; ?>">-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    <div class="col-md-6">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('leads_dt_last_contact'); ?></label>
                                            <?php $last_contact = (isset($lead_data) && $lead_data['lastcontact'] != '' ? time_ago($lead_data['lastcontact']) : '-') ?>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo $last_contact; ?>">
                                            
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('lead_description'); ?></label>
                                            <textarea class="form-control" id="lead_desc" name="lead_desc"><?php echo (isset($lead_data) && $lead_data['description'] != '' ? strip_tags($lead_data['description']) : '-'); ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="name" class="control-label"> <?php echo _l('call_feedback_popup'); ?></label>
                                            <textarea class="form-control" id="name" readonly><?php if(!empty($feed_back))echo $feed_back['feedback_notes'];else echo '-'; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <div class="lead-info-heading">
                                            <h4><?php echo _l('call_masking_feedback'); ?></h4>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <?php //echo render_textarea('feedback_notes', 'call_feedback'); ?>
                                        <div class="form-group" app-field-wrapper="name">
                                            <label for="feedback_notes" class="control-label"> <?php echo _l('call_feedback'); ?></label>
                                            <textarea class="form-control" id="feedback_notes" name="feedback_notes"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 lead-status-block">
                                        <div class="form-group no-mbot" app-field-wrapper="name">
                                            <label for="lead_status"><?php echo _l('lead_add_edit_status'); ?></label>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="radio" name="lead_status" id="lead_status1" value="3"><label class="custom-label bg-btn1" for="lead_status1"><img src="<?php echo base_url().'/assets/images/customer.png' ?>" height="25px" width="25px"> &nbsp;Interested</label>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="radio" name="lead_status" id="lead_status6" value="4"><label class="custom-label bg-btn3" for="lead_status6"><img src="<?php echo base_url().'/assets/images/conversation.png' ?>" height="25px" width="25px"> &nbsp;Meeting </label>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="radio" name="lead_status" id="lead_status4" value="13"><label class="custom-label bg-btn4" for="lead_status4"><img src="<?php echo base_url().'/assets/images/calendar.png' ?>" height="25px" width="25px"> &nbsp;Reminder</label>
                                        </div>
                                        <div class="col-md-4 mtop5">
                                            <input type="radio" name="lead_status" id="lead_status2" value="17"><label class="custom-label bg-btn2" for="lead_status2"><img src="<?php echo base_url().'/assets/images/no_intrest.png' ?>" height="25px" width="25px"> &nbsp;Not Interested</label>
                                        </div>
                                        <div class="col-md-4 mtop5">
                                            <input type="radio" name="lead_status" id="lead_status3" value="16"><label class="custom-label bg-btn5" for="lead_status3"><img src="<?php echo base_url().'/assets/images/no_entry.png' ?>" height="25px" width="25px"> &nbsp;No Answer</label>
                                        </div>
                                        <div class="col-md-4 mtop5">
                                            <input type="radio" name="lead_status" id="lead_status5" value="0"><label class="custom-label bg-btn6" for="lead_status5"><img src="<?php echo base_url().'/assets/images/phone.png' ?>" height="25px" width="25px"> &nbsp;Wrong Number</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 hide" id="reminder_fields" >
                                        <div class="mtop10">
                                            <?php echo render_datetime_input('date','set_reminder_date','',array('data-date-min-date'=>_d(date('Y-m-d')), 'data-step'=>30)); ?>
                                            <?php //echo render_textarea('description','reminder_description'); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-12 hide" id="followback_fields" >
                                        <div class="mtop10">
                                            <?php echo render_datetime_input('followback_date','set_followup_date','',array('data-date-min-date'=>_d(date('Y-m-d')), 'data-step'=>30)); ?>
                                            <?php //echo render_textarea('description','reminder_description'); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-12 text-center mtop20" style="border-top:1px solid #eee;">
                                            <?php if($lead_data['lead_feedback'] == 0){ ?>
                                            <a class="btn btn-success mtop10" style="width: 15%;" id="call_btn" href="javascript:void(0);" onclick="javascript:makeCallfromMasking(<?php echo str_replace(" ", "", $lead_data['phonenumber']); ?>,<?php echo $lead_data['id']; ?>);"><i class="fa fa-phone" aria-hidden="true"></i> Call</a>
                                            <a class="btn btn-danger hide mtop10" style="width: 15%;" id="hangup_btn" href="javascript:void(0);" onclick="javascript:hangupCallfromMasking();">Hang up</a>
                                            <a class="btn btn-success mtop10 hide" style="width: 15%;" id="recall_btn" href="javascript:void(0);" onclick="javascript:makeCallfromMasking(<?php echo str_replace(" ", "", $lead_data['phonenumber']); ?>,<?php echo $lead_data['id']; ?>);"><i class="fa fa-phone" aria-hidden="true"></i> Re Call</a>
                                            <button type="submit" style="width: 15%;" id="next_btn" class="btn btn-primary mtop10 hide">Next <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                                            <?php }else{ ?>
                                                <a class="btn btn-success mtop10" style="width: 15%;" id="recall_btn" href="javascript:void(0);" onclick="javascript:makeCallfromMasking(<?php echo str_replace(" ", "", $lead_data['phonenumber']); ?>,<?php echo $lead_data['id']; ?>);"><i class="fa fa-phone" aria-hidden="true"></i> Re Call</a>
                                                <a class="btn btn-danger hide mtop10" style="width: 15%;" id="hangup_btn" href="javascript:void(0);" onclick="javascript:hangupCallfromMasking();">Hang up</a>
                                                <button type="submit" style="width: 15%;" class="btn btn-primary mtop10">Next <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- old code  -->
                            <!-- <div class="row">
                                <div class="col-md-12">
                                    <div class="col-md-10">
                                        <div class="form-group" app-field-wrapper="name">
                                            <input type="hidden" name="lead_id" id="lead_id" value="<?php echo $lead_data['id']; ?>">
                                            <input type="hidden" name="lead_old_status" id="lead_old_status" value="<?php echo $lead_data['status']; ?>">
                                            <label for="name" class="control-label"> <?php echo _l('lead_add_edit_name'); ?></label>
                                            <input type="text" id="name" name="name" class="form-control" readonly value="<?php echo $lead_data['name']; ?>">
                                        </div>
                                    </div>
                                    <?php if($lead_data['lead_feedback'] == 0){ ?>
                                    <div class="col-md-2 mtop20">
                                        <a class="btn btn-success" id="call_btn" href="javascript:void(0);" onclick="javascript:makeCallfromMasking(<?php echo str_replace(" ", "", $lead_data['phonenumber']); ?>,<?php echo $lead_data['id']; ?>);">Call</a>
                                        <a class="btn btn-danger hide" id="hangup_btn" href="javascript:void(0);" onclick="javascript:hangupCallfromMasking();">Hang up</a>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div> -->

                            <!-- <div class="<?php if($lead_data['lead_feedback'] == 0)echo 'hide'; ?> update-feedback-info">
                                <hr class="mtop10 mbot15">
                                <div class="clearfix"></div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-4">
                                            <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                                                <i class="fa-solid fa-list"></i>&nbsp;&nbsp;
                                                <?php echo _l('call_masking_feedback'); ?>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mtop10">
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <?php echo render_textarea('feedback_notes', 'call_feedback'); ?>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group" app-field-wrapper="name">
                                                        <label for="lead_status"><?php echo _l('lead_add_edit_status'); ?></label>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="radio" name="lead_status" id="lead_status" value="3"> Confirmation Of Interest
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="radio" name="lead_status" id="lead_status" value="17"> Not Interested
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="radio" name="lead_status" id="lead_status" value="16"> No Answer
                                                    </div>
                                                </div>
                                            </div>

                                            <label for="reminder_switch" class="mtop15">Set Reminder</label>
                                            <div class="onoffswitch" data-toggle="tooltip">
                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="reminder_switch" value="yes" onchange="javascript:setReminderfields();">
                                                <label class="onoffswitch-label" for="reminder_switch"></label>
                                            </div>

                                        </div>
                                        <div class="col-md-6">
                                            <div class="hide reminder_fields mtop10" id="reminder_fields">
                                                <?php echo render_datetime_input('date','set_reminder_date','',array('data-date-min-date'=>_d(date('Y-m-d')), 'data-step'=>30)); ?>
                                                <?php echo render_textarea('description','reminder_description'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="mbot15">
                                <div class="clearfix"></div>
                                
                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
                                    </div>
                                </div>

                            </div> -->

                            <?php echo form_close(); ?>
                            <?php }elseif($this->session->userdata('start_calling')){
                                echo '<p>Masking Data Is Over! Contact to Admin.</p>';
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 <?php echo $ext_classes; ?>" id="script-block">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                                        <i class="fa-solid fa-list-alt"></i>&nbsp;&nbsp;
                                        Pre-Script
                                    </h4>
                                </div>
                            </div>

                            <hr class="no-mtop mbot15">
                            <div class="clearfix"></div>

                            <div class="row">
                                <div class="col-md-12">
                                    <p style="font-size: 14px;">Hello this is ________ speaking.<br>________<br> Is it okay that i am calling you ? <br>________<br> Can you help me ? <br>________<br> So, I got your number from Online Request, regarding Real Estate Investment, Can you remember ?<br> Did you find something already ?</p>
                                </div >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>

<script>
    var _recall = 0;
    var _hangup_timer = <?php echo $hangup_time; ?>;
    window.addEventListener('load', function () {
        appValidateForm($("body").find('#call-masking-feedback-form'), {
            lead_status: 'required',
            feedback_notes: 'required',
        }, store_call_feedback);
    });


$('input[type=radio][name=lead_status]').change(function() {
    if(this.value == 16 || this.value == 17 || this.value == 0)
    {
        $("#reminder_fields").addClass('hide');
        $("#followback_fields").addClass('hide');
        appValidateForm($("body").find('#call-masking-feedback-form'), {
            lead_status: 'required'
        }, store_call_feedback);
    }
    else{
        if(this.value == 13 || this.value == 4)
        {
            $("#reminder_fields").removeClass('hide');
            $("#followback_fields").addClass('hide');
            appValidateForm($("body").find('#call-masking-feedback-form'), {
                lead_status: 'required',
                date: 'required',
                feedback_notes: 'required'
            }, store_call_feedback);
        }
        else if(this.value == 3)
        {
            $("#reminder_fields").addClass('hide');
            $("#followback_fields").removeClass('hide');
            appValidateForm($("body").find('#call-masking-feedback-form'), {
                lead_status: 'required',
                followback_date: 'required',
                feedback_notes: 'required'
            }, store_call_feedback);
        }
        else{
            $("#reminder_fields").addClass('hide');
            $("#followback_fields").addClass('hide');
            appValidateForm($("body").find('#call-masking-feedback-form'), {
                lead_status: 'required',
                feedback_notes: 'required'
            }, store_call_feedback);
        }
    }
});

// Form handler function for call feedback
function store_call_feedback(form) {
    var data = $(form).serialize();
    var url = form.action;
    $.post(url, data).done(function (response) {
        response = JSON.parse(response);
        if (response.success) {
            alert_float('success', response.message);
            window.location.href=admin_url + 'call_masking/start_calling/';
        }
        else
        {
            alert_float('error', response.message);
            window.location.href=admin_url + 'call_masking/start_calling/';
        }
    });
    // $.post(url, data);
}

function setReminderfields(){
    if($("#reminder_switch").is(":checked")) {
        $("#reminder_fields").removeClass('hide');
        appValidateForm($("body").find('#call-masking-feedback-form'), {
            lead_status: 'required',
            feedback_notes: 'required',
            date: 'required',
            description: 'required',
        }, store_call_feedback);
    }
    else
    {
        $("#reminder_fields").addClass('hide');
        appValidateForm($("body").find('#call-masking-feedback-form'), {
            lead_status: 'required',
            feedback_notes: 'required',
        }, store_call_feedback);
    }
}

function showScript()
{
    $.get(admin_url + 'call_masking/showScript/').done(function (response) {
        response = JSON.parse(response);
        if (response.success) {
            $("#script-block").removeClass('hide');
            $("#show_script_btn").addClass('hide');
            $("#hide_script_btn").removeClass('hide');
        }
        else
        {
            $("#script-block").addClass('hide');
            $("#hide_script_btn").addClass('hide');
            $("#show_script_btn").removeClass('hide');

        }
    });
}
</script>
</body>

</html>