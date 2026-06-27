<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="whatsapp-message" tabindex="-1" role="dialog">
   <div class="modal-dialog">
      <?php echo form_open("", ['id' => 'leads-whatsapp-message-form']); ?>
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">
               <span class="add-title"><?php echo _l('whatsapp_message'); ?></span>
            </h4>
         </div>
         <div class="modal-body">
            <div class="row">
               <input type="hidden" name="mob_number" id="mob_number" value="">
               <div class="col-md-12">
                <label for="canned_messages"><?php echo _l('template_name'); ?></label>
                   <?php
                        echo render_select('canned_mess', $canned_messages, [ 'id', 'template_name'], '', '', ['data-width' => '100%', 'onchange' => 'get_canned_message_content(this.value);','data-none-selected-text' => _l('canned_messages')]);
                    ?>
               </div>
               <div class="col-md-12">
                  <?php echo render_textarea('whatsapp_message', 'message', '', ['rows' => 1, 'style' => 'height:100px;font-size:100%;']); ?>
               </div>
               <div class="col-md-12">
                    <p><b>Note: </b></p>
                    <span class="col-md-6">(1) Use *Your text* to make bold.</span>
                    <span class="col-md-6">(2) Use _Your text_ to make italic.</span>

                    <span class="col-md-6">(3) Use %0A After/Before Text to add blank line.</span>
                    <span class="col-md-6">(4) Use %20 After/Before to add space.</span>
                </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
            <button type="submit" class="btn btn-primary"><?php echo _l('estimate_status_sent'); ?></button>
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
    appValidateForm($("body").find('#leads-whatsapp-message-form'), {
        whatsapp_message: 'required',
    }, manage_canned_messages);
    $('#whatsapp-message').on("hidden.bs.modal", function (event) {
        $('#whatsapp-message #mob_number').val('');
        $('#whatsapp-message #whatsapp_message').val('');
        $("#whatsapp-message #canned_mess").selectpicker("val","");
    });
});

// Form handler function for leads status
function manage_canned_messages(form) {

    //for whatsapp message
    var _mnum   = $('#whatsapp-message #mob_number').val();
    var _text   = $('#whatsapp-message #whatsapp_message').val();
    var _url    = 'https://web.whatsapp.com/send?phone=+'+_mnum+'&text='+_text;

    if(_mnum!= "" && _text!= ""){
        $("#whatsapp-message").modal('hide');
        window.open(_url, '_blank')
    }
    else{
        alert('Error! Please add Message.');
    }
}

//get the template message content
function get_canned_message_content(id)
{
    var _id = parseInt(id);
    var data = {};
    data.t_id = _id;
    $.post(admin_url + 'leads/get_canned_message_content/', data).done(function(response) {
      response = JSON.parse(response);
      if (response.success) {
        $("#whatsapp-message #whatsapp_message").val(response.c_message);
      }
    });
}
</script>
