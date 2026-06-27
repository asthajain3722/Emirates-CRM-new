<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="call_followup_model" tabindex="-1" role="dialog">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"
                aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><?php echo _l('follow_up_call_reminder'); ?></h4>
        </div>
        <div class="modal-body">
            <input type="hidden" name="lead_id" id="lead_id" value="0">
            <div class="row">
                <div class="col-md-12">
                    <p id="reminder_text"></p>
                </div>
            </div>
        </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
            <button type="button" id="followup_view_btn" class="btn btn-primary">View Profile</button>
            <button type="button" id="followup_complete_btn" class="btn btn-success">Mark as Complete</button>
         </div>
      </div>
      <!-- /.modal-content -->
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
