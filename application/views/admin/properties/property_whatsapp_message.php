<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="property-whatsapp-message" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open("", ['id' => 'property-whatsapp-message-form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="add-title"><?php echo _l('whatsapp_message'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="mob_number" id="property_mob_number" value="">
                    <input type="hidden" name="property_id" id="property_whatsapp_id" value="">
                    <div class="col-md-12">
                        <label for="property_phone_select"><?php echo _l('send_to'); ?></label>
                        <?php
                        // Get unique phone numbers from leads
                        $CI =& get_instance();
                        $CI->db->distinct();
                        $CI->db->select('phonenumber, name');
                        $CI->db->from(db_prefix() . 'leads');
                        $CI->db->where('phonenumber !=', '');
                        $CI->db->where('phonenumber IS NOT NULL', null, false);

                        // If user is not admin, only show leads assigned to them
                        if (!is_admin()) {
                            $CI->db->where('assigned', get_staff_user_id());
                        }

                        $CI->db->order_by('name', 'ASC');
                        $leads_phones = $CI->db->get()->result_array();

                        $phone_options = [];
                        foreach ($leads_phones as $lead) {
                            $phone_options[] = [
                                'id' => $lead['phonenumber'],
                                'label' => $lead['name'] . ' (' . $lead['phonenumber'] . ')'
                            ];
                        }

                        echo render_select('property_phone_select', $phone_options, ['id', 'label'], '', '', ['data-width' => '100%', 'onchange' => 'update_property_phone_number(this.value);', 'data-none-selected-text' => 'Select Phone Number']);
                        ?>
                    </div>
                    <div class="col-md-12">
                        <label for="property_canned_messages"><?php echo _l('template_name'); ?></label>
                        <?php
                        echo render_select('property_canned_mess', $canned_messages, ['id', 'template_name'], '', '', ['data-width' => '100%', 'onchange' => 'get_property_canned_message_content(this.value);', 'data-none-selected-text' => _l('canned_messages')]);
                        ?>
                    </div>
                    <div class="col-md-12">
                        <?php echo render_textarea('property_whatsapp_message', 'message', '', ['rows' => 1, 'style' => 'height:100px;font-size:100%;']); ?>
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
        appValidateForm($("body").find('#property-whatsapp-message-form'), {
            property_whatsapp_message: 'required',
            property_phone_select: 'required'
        }, manage_property_whatsapp_messages);
        $('#property-whatsapp-message').on("hidden.bs.modal", function (event) {
            $('#property-whatsapp-message #property_mob_number').val('');
            $('#property-whatsapp-message #property_whatsapp_id').val('');
            $('#property-whatsapp-message #property_whatsapp_message').val('');
            $("#property-whatsapp-message #property_canned_mess").selectpicker("val", "");
            $("#property-whatsapp-message #property_phone_select").selectpicker("val", "");
        });
    });

    // Update hidden phone number field when dropdown changes
    function update_property_phone_number(phone) {
        $('#property-whatsapp-message #property_mob_number').val(phone);
    }

    // Form handler function for property whatsapp
    function manage_property_whatsapp_messages(form) {
        var _mnum = $('#property-whatsapp-message #property_mob_number').val();
        var _text = $('#property-whatsapp-message #property_whatsapp_message').val();
        var _propId = $('#property-whatsapp-message #property_whatsapp_id').val();

        // Append property PDF link to message
        var pdfLink = '<?php echo site_url(); ?>' + 'admin/properties/pdf/' + _propId;
        _text += '%0A%0AProperty%20PDF:%20' + encodeURIComponent(pdfLink);

        var _url = 'https://web.whatsapp.com/send?phone=+' + _mnum + '&text=' + _text;

        if (_mnum != "" && _text != "") {
            $("#property-whatsapp-message").modal('hide');
            window.open(_url, '_blank')
        }
        else {
            alert('Error! Please add Message and select a phone number.');
        }
    }

    // Get the template message content
    function get_property_canned_message_content(id) {
        var _id = parseInt(id);
        var data = {};
        data.t_id = _id;
        $.post(admin_url + 'leads/get_canned_message_content/', data).done(function (response) {
            response = JSON.parse(response);
            if (response.success) {
                $("#property-whatsapp-message #property_whatsapp_message").val(response.c_message);
            }
        });
    }
</script>