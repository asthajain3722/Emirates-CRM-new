<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="call_feedback_model" tabindex="-1" role="dialog">
   <div class="modal-dialog">
      <?php echo form_open(admin_url('contact_cards/store_call_feedback'), ['id' => 'call-feedback-form']); ?>
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"
                aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><?php echo _l('call_feedback_popup'); ?></h4>
        </div>
        <div class="modal-body">
            <input type="hidden" name="lead_id" id="lead_id" value="0">
            <input type="hidden" name="old_status" id="old_status" value="0">
            <input type="hidden" name="addedfrom" id="addedfrom" value="<?php echo get_staff_user_id(); ?>">
            <?php echo render_select('feedback_status', $form_statuses, ['id', 'name'], 'ticket_single_change_status','',['onchange'=>'setFields();']); ?>
            <div class="form-group">
                <?php echo render_textarea('feedback_notes', 'call_feedback'); ?>
            </div>

            <!-- switch for setup the reminder -->
            <!-- <label for="reminder_switch">Set Reminder</label>
            <div class="onoffswitch" data-toggle="tooltip">
                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="reminder_switch" value="yes" onchange="javascript:setReminderfields();">
                <label class="onoffswitch-label" for="reminder_switch"></label>
            </div> -->

            <div class="hide reminder_fields mtop10" id="reminder_fields">
                <?php echo render_datetime_input('date','set_reminder_date','',array('data-date-min-date'=>_d(date('Y-m-d')), 'data-step'=>30)); ?>
                <?php echo render_textarea('description','reminder_description'); ?>
            </div>
            <div class="hide call_back_fields mtop10" id="call_back_fields">
                <?php echo render_datetime_input('fdate','set_reminder_date','',array('data-date-min-date'=>_d(date('Y-m-d')), 'data-step'=>30)); ?>
            </div>
        </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
            <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
         </div>
      </div>
      <!-- /.modal-content -->
      <?php echo form_close(); ?>
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<script>
  window.addEventListener('load', function () {
    appValidateForm($("body").find('#call-feedback-form'), {
        feedback_status: 'required',
        feedback_notes: 'required',
    }, store_call_feedback);
    $('#call_feedback_model').on("hidden.bs.modal", function (event) {
        $('#additional').html('');
        $("#call_feedback_model #feedback_status").selectpicker("val","");
        $('#call_feedback_model #feedback_notes').val('');
        $('#call_feedback_model #date').val('');
        $('#call_feedback_model #description').val('');
    });
});

function setFields()
{
    var _status = $("#feedback_status").val();
    _status = parseInt(_status);
    if(_status == 3)
    {
        $("#reminder_fields").addClass('hide');
        $("#call_back_fields").removeClass('hide');
        appValidateForm($("body").find('#call-feedback-form'), {
            feedback_status: 'required',
            feedback_notes: 'required',
            fdate: 'required'
        }, store_call_feedback);
    }
    else if(_status == 13)
    {
        $("#call_back_fields").addClass('hide');
        $("#reminder_fields").removeClass('hide');
        appValidateForm($("body").find('#call-feedback-form'), {
            feedback_status: 'required',
            feedback_notes: 'required',
            date: 'required',
            description: 'required',
        }, store_call_feedback);
    }
    else
    {
        $("#call_back_fields").addClass('hide');
        $("#reminder_fields").addClass('hide');
        appValidateForm($("body").find('#call-feedback-form'), {
            feedback_status: 'required',
            feedback_notes: 'required',
        }, store_call_feedback);
    }
}

// Form handler function for call feedback
function store_call_feedback(form) {
    var data = $(form).serialize();
    var url = form.action;
    $.post(url, data).done(function (response) {
        response = JSON.parse(response);
        $("#call_feedback_model").modal('hide');
        if (response.success) {
            alert_float('success', response.message);
        }
        table_contact_cards.DataTable().ajax.reload();
    });
    return false;
}

function setReminderfields(){
    if($("#reminder_switch").is(":checked")) {
        $("#reminder_fields").removeClass('hide');
        appValidateForm($("body").find('#call-feedback-form'), {
            feedback_status: 'required',
            feedback_notes: 'required',
            date: 'required',
            description: 'required',
        }, store_call_feedback);
    }
    else
    {
        $("#reminder_fields").addClass('hide');
        appValidateForm($("body").find('#call-feedback-form'), {
            feedback_status: 'required',
            feedback_notes: 'required',
        }, store_call_feedback);
    }
}
</script>
