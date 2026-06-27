<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php if (isset($deal)) { ?>
    <h4 class="customer-profile-group-heading">Deal Profile</h4>
<?php } ?>

<div class="row">
    <?php echo form_open($this->uri->uri_string(), ['class' => 'deal-form', 'autocomplete' => 'off']); ?>
    <div class="col-md-12">
        <div role="tabpanel" class="tab-pane active" id="contact_info">
            <div class="row">
                <div class="col-md-12">
                    <?php $value = (isset($deal) ? $deal->firstname : ''); ?>
                    <?php echo render_input('firstname', 'lead_convert_to_client_firstname', $value); ?>
                    <?php $value = (isset($deal) ? $deal->lastname : ''); ?>
                    <?php echo render_input('lastname', 'lead_convert_to_client_lastname', $value); ?>
                    <?php $value = (isset($deal) ? $deal->title : ''); ?>
                    <?php echo render_input('title', 'contact_position', $value); ?>
                    <?php $value = (isset($deal) ? $deal->email : ''); ?>
                    <?php echo render_input('email', 'lead_convert_to_email', $value); ?>
                    <?php $value = (isset($deal) ? $deal->company : ''); ?>
                    <?php $attrs = (isset($deal) ? [] : ['autofocus' => true]); ?>
                    <?php echo render_input('company', 'lead_company', $value, 'text', $attrs); ?>
                    <?php $value = (isset($deal) ? $deal->phonenumber : ''); ?>
                    <?php echo render_input('phonenumber', 'client_phonenumber', $value); ?>
                    <?php $value = (isset($deal) ? $deal->website : ''); ?>
                    <?php echo render_input('website', 'client_website', $value); ?>

                    <hr />

                    <?php $value = (isset($deal) ? $deal->address : ''); ?>
                    <?php echo render_textarea('address', 'client_address', $value); ?>
                    <?php $value = (isset($deal) ? $deal->city : ''); ?>
                    <?php echo render_input('city', 'client_city', $value); ?>
                    <?php $value = (isset($deal) ? $deal->state : ''); ?>
                    <?php echo render_input('state', 'client_state', $value); ?>
                    <?php $value = (isset($deal) ? $deal->zip : ''); ?>
                    <?php echo render_input('zip', 'client_postal_code', $value); ?>
                    <?php $countries = get_all_countries();
                    $customer_default_country = get_option('customer_default_country');
                    $selected = (isset($deal) ? $deal->country : $customer_default_country);
                    echo render_select('country', $countries, ['country_id', ['short_name']], 'clients_country', $selected, ['data-none-selected-text' => _l('dropdown_non_selected_tex')]);
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>