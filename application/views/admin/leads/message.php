<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="message" tabindex="-1" role="dialog">
   <div class="modal-dialog">
      <?php echo form_open(admin_url('leads/canned_message'), ['id' => 'leads-message-form']); ?>
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">
               <span class="edit-title"><?php echo _l('edit_canned_message'); ?></span>
               <span class="add-title"><?php echo _l('new_canned_message'); ?></span>
            </h4>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-12">
                  <div id="additional"></div>
                  <?php echo render_input('template_name', 'template_name', ''); ?>
                  <?php echo render_textarea('message', 'message', '', ['rows' => 1, 'style' => 'height:100px;font-size:100%;']); ?>
                    <p><b>Note: </b></p>
                    <span class="col-md-6">(1) Use *Your text* to make bold.</span>
                    <span class="col-md-6">(2) Use _Your text_ to make italic.</span>

                    <span class="col-md-6">(3) Use %0A After/Before Text to add blank line.</span>
                    <span class="col-md-6">(4) Use %20 After/Before to add space.</span>

                  <div class="form-group" app-field-wrapper="is_public">
                     <label for="is_public" class="control-label mtop15"><?php echo _l('task_public'); ?></label>
                     <select name="is_public" title="<?php echo _l('task_public'); ?>" id="is_public" class="selectpicker" data-width="100%">
                         <option value="1">Yes</option>
                         <option value="0" selected>No</option>
                     </select>
                  </div>
               </div>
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
    appValidateForm($("body").find('#leads-message-form'), {
        message: 'required',
        is_public: 'required',
        template_name: 'required'
    }, manage_canned_messages);
    $('#message').on("hidden.bs.modal", function (event) {
        $('#additional').html('');
        $('#message #message').val('');
        $('#message #template_name').val('');
        $("#message #is_public").selectpicker("val","0");
        $('.add-title').removeClass('hide');
        $('.edit-title').removeClass('hide');
    });
});

// Create lead new status
function new_message() {
    $('#message').modal('show');
    $('.edit-title').addClass('hide');
}

// Edit status function which init the data to the modal
function edit_status(invoker, id) {
    $('#additional').append(hidden_input('id', id));
    $('#message #message').val('');
    $('#message #template_name').val('');
    $("#message #is_public").selectpicker("refresh");

    $('#message #message').val($(invoker).data('message'));
    $('#message #template_name').val($(invoker).data('template'));
    $("#message #is_public").selectpicker("val",$(invoker).data('ispublic'));
    $('#message').modal('show');
    $('.add-title').addClass('hide');
}

// Form handler function for leads status
function manage_canned_messages(form) {
    var data = $(form).serialize();
    var url = form.action;
    $.post(url, data).done(function (response) {
        window.location.reload();
    });
    return false;
}
</script>
