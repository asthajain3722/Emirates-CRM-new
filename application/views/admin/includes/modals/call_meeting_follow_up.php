<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="meeting_feedback_form" tabindex="-1" role="dialog">
   <div class="modal-dialog">
    <?php echo form_open(admin_url('call_masking/store_meeting_feedbacks'), ['id' => 'meeting-feedback-form']); ?>
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><?php echo _l('follow_up_call_reminder'); ?></h4>
        </div>
        <div class="modal-body">
            <input type="hidden" name="lead_id" id="lead_id" value="0">
            <input type="hidden" name="todo_id" id="todo_id" value="0">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group" app-field-wrapper="name">
                        <label for="leadName" class="control-label">Name</label>
                        <input type="text" id="leadName" name="leadName" value="">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group" app-field-wrapper="name">
                        <label for="leadDesc" class="control-label">Call Feedback</label>
                        <textarea id="leadDesc" readonly></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group" app-field-wrapper="name">
                        <label for="lead_status" class="control-label">Status</label>
                        <?php 

                            $this->load->model('leads_model');
                            $statuses = $this->leads_model->get_status();
                            echo '<div id="leads-filter-status">';
                            echo render_select('lead_status', $statuses, ['id', 'name'], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('leads_all'), 'multiple' => true, 'data-actions-box' => true], [], 'no-mbot', '', false);
                            echo '</div>';
                        ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group" app-field-wrapper="name">
                        <label for="meeting_feedback" class="control-label">Meeting Feedback</label>
                        <textarea id="meeting_feedback" name="meeting_feedback"></textarea>
                    </div>
                </div>
            </div>
        </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
            <button type="button" id="followup_complete_btn" class="btn btn-success">Submit</button>
         </div>
      </div>
    <?php echo form_close(); ?>
      <!-- /.modal-content -->
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
