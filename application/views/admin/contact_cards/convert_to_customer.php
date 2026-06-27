<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="convert_lead_to_client_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <?php echo form_open('admin/contact_cards/convert_to_deal', ['id' => 'lead_to_client_form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">
                    <?php echo _l('lead_convert_to_client'); ?>
                </h4>
            </div>
            <div class="modal-body">
                <?php echo form_hidden('leadid', $lead->id); ?>
                <?php
                // Build full name from lead
                $full_name = trim($lead->name);
                ?>
                <?php echo form_hidden('default_language', $lead->default_language); ?>
                <?php echo render_input('deal_name', 'Deal Name', $lead->company ? $lead->company : $full_name); ?>
                <!-- <?php echo render_input('deal_source', 'Deal Source', ''); ?> -->
                <!-- <?php echo render_input('deal_status', 'Deal Status', $lead->status_name); ?> -->
                <?php echo render_input('client_name', 'Client Name', $full_name); ?>
                <?php echo render_input('client_phone', 'Phone', $lead->phonenumber); ?>
                <?php echo render_input('client_email', 'Email', $lead->email); ?>
                <?php
                $countries = get_all_countries();
                $customer_default_country = get_option('customer_default_country');
                $selected = ($lead->country != 0 ? $lead->country : $customer_default_country);
                echo render_select('client_country', $countries, ['country_id', ['short_name']], 'Country', $selected, ['data-none-selected-text' => _l('dropdown_non_selected_tex')]);
                ?>

                <?php echo form_hidden('original_lead_email', $lead->email); ?>

                <!-- fake fields are a workaround for chrome autofill getting the wrong fields -->
                <!-- <input type="text" class="fake-autofill-field" name="fakeusernameremembered" value='' tabindex="-1" />
                <input type="password" class="fake-autofill-field" name="fakepasswordremembered" value=''
                    tabindex="-1" />

                <div class="client_password_set_wrapper">
                    <label for="password" class="control-label"><?php echo _l('client_password'); ?></label>
                    <div class="input-group">
                        <input type="password" class="form-control password" name="password" autocomplete="off"
                            required>
                        <span class="input-group-addon tw-border-l-0">
                            <a href="#password" class="show_password"
                                onclick="showPassword('password');return false;"><i class="fa fa-eye"></i></a>
                        </span>
                        <span class="input-group-addon">
                            <a href="#" class="generate_password" onclick="generatePassword(this);return false;"><i
                                    class="fa fa-refresh"></i></a>
                        </span>
                    </div>
                </div> -->
                <?php if (total_rows(db_prefix() . 'notes', ['rel_type' => 'lead', 'rel_id' => $lead->id]) > 0) { ?>
                    <div class="checkbox checkbox-primary">
                        <input type="checkbox" name="transfer_notes" id="transfer_notes">
                        <label for="transfer_notes"><?php echo _l('transfer_lead_notes_to_customer'); ?></label>
                    </div>
                <?php } ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default"
                    onclick="init_lead(<?php echo $lead->id; ?>); return false;"
                    data-dismiss="modal"><?php echo _l('back_to_lead'); ?></button>
                <button type="submit" data-form="#lead_to_client_form" autocomplete="off"
                    data-loading-text="<?php echo _l('wait_text'); ?>"
                    class="btn btn-primary"><?php echo _l('submit'); ?></button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>
<script>
    // validate_lead_convert_to_client_form(); 
    // Replaced global validation with specific validation for this modified form
    // var rules_convert_deal = {
    //     client_name: "required",
    //     deal_name: "required",
    //     deal_status: "required",
    //     password: "required",
    //     client_email: {
    //         required: true,
    //         email: true,
    //         remote: {
    //             url: admin_url + "misc/contact_email_exists",
    //             type: "post",
    //             data: {
    //                 email: function () {
    //                     return $('#lead_to_client_form input[name="client_email"]').val();
    //                 },
    //                 userid: ""
    //             }
    //         }
    //     }
    // };
    // appValidateForm($("#lead_to_client_form"), rules_convert_deal);
    // init_selectpicker();

     validate_lead_convert_to_client_form();
    init_selectpicker();
</script>