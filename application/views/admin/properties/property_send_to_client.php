<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade email-template" data-editor-id=".<?php echo 'tinymce-property-' . $property->id; ?>"
    id="property_send_to_client_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <?php echo form_open('admin/properties/send_to_email/' . $property->id, ['id' => 'property_send_to_client_form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">
                    Send Property to Email
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <?php
                            if ($template_disabled) {
                                echo '<div class="alert alert-danger">';
                                echo 'The email template <b><a href="' . admin_url('emails/email_template/' . $template_id) . '" target="_blank">' . $template_system_name . '</a></b> is disabled. Click <a href="' . admin_url('emails/email_template/' . $template_id) . '" target="_blank">here</a> to enable the email template in order to be sent successfully.';
                                echo '</div>';
                            }
                            
                            // Get unique email addresses and names from leads
                            $CI =& get_instance();
                            $CI->db->distinct();
                            $CI->db->select('email, name');
                            $CI->db->from(db_prefix() . 'leads');
                            $CI->db->where('email !=', '');
                            $CI->db->where('email IS NOT NULL', null, false);

                            // If user is not admin, only show leads assigned to them
                            if (!is_admin()) {
                                $CI->db->where('assigned', get_staff_user_id());
                            }

                            $CI->db->order_by('name', 'ASC');
                            $leads_data = $CI->db->get()->result_array();

                            $email_options = [];
                            $leads_map = [];
                            foreach ($leads_data as $lead) {
                                $display_label = $lead['name'] . ' (' . $lead['email'] . ')';
                                $email_options[] = [
                                    'id' => $lead['email'],
                                    'label' => $display_label
                                ];
                                // Store name mapping for JS
                                $leads_map[$lead['email']] = $lead['name'];
                            }

                            echo render_select('sent_to[]', $email_options, ['id', 'label'], 'Send To', [], ['multiple' => true, 'data-actions-box' => true], [], '', '', false);
                            ?>
                        </div>
                        <hr />
                        <div class="checkbox checkbox-primary">
                            <input type="checkbox" name="attach_pdf" id="attach_property_pdf" checked>
                            <label for="attach_property_pdf">Attach Property PDF</label>
                        </div>
                        <hr />
                        <h5 class="bold"><?php echo _l('property_send_to_client_preview_template'); ?></h5>
                        <hr />
                        <?php 
                        $template_message = $template && !empty($template->message) ? $template->message : "Dear {client_name},\n\nPlease find attached the property details for " . ($property->project_name ?: 'your review') . ".\n\nBest regards";
                        echo render_textarea('email_template_custom', '', $template_message, [], [], '', 'tinymce-property-' . $property->id); 
                        ?>
                        <?php echo form_hidden('template_name', $template_name); ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" autocomplete="off" data-loading-text="<?php echo _l('wait_text'); ?>"
                    class="btn btn-primary"><?php echo _l('send'); ?></button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<script>
    $(function () {
        $('#property_send_to_client_form').submit(function (e) {
            e.preventDefault();

            var form = $(this);
            var data = form.serialize();
            var submitBtn = form.find('button[type="submit"]');
            var originalText = submitBtn.text();

            submitBtn.prop('disabled', true).text('<?php echo _l('wait_text'); ?>');

            $.post(form.attr('action'), data, function (response) {
                submitBtn.prop('disabled', false).text(originalText);

                if (response.success) {
                    alert_float('success', response.message);
                    $('#property_send_to_client_modal').modal('hide');
                } else {
                    alert_float('danger', response.message || 'Failed to send email');
                }
            }, 'json').fail(function () {
                submitBtn.prop('disabled', false).text(originalText);
                alert_float('danger', 'Failed to send email');
            });

            return false;
        });
    });
</script>