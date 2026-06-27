<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <h4 class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                    <?php echo $title; ?>
                </h4>
                <?php echo form_open(admin_url('campaigns/store_campaign'), ['id' => 'campaign-form']); ?>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row" id="filter_block">
                            <div class="col-md-12">
                                <div class="lead-info-heading">
                                    <h4>
                                        <?php echo _l('filter_by'); ?>
                                    </h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <?php
                                $staff = array_filter($staff, function ($staff) {
                                    return $staff['staffid'] != 1;
                                });
                                echo render_select('view_assigned', $staff, ['staffid', ['firstname', 'lastname']], '', '', ['onchange' => 'searchContactTotal();', 'data-width' => '100%', 'data-none-selected-text' => _l('leads_dt_assigned')], [], 'no-mbot'); ?>
                            </div>
                            <div class="col-md-3 leads-filter-column">
                                <?php
                                $selected = [];
                                if ($this->input->get('status')) {
                                    $selected[] = $this->input->get('status');
                                } else {
                                    foreach ($statuses as $key => $status) {
                                        if ($status['isdefault'] == 0) {
                                            $selected[] = $status['id'];
                                        } else {
                                            $statuses[$key]['option_attributes'] = ['data-subtext' => _l('leads_converted_to_client')];
                                        }
                                    }
                                }
                                echo '<div id="leads-filter-status">';
                                echo render_select('view_status[]', $statuses, ['id', 'name'], '', $selected, ['onchange' => 'searchContactTotal();', 'data-width' => '100%', 'data-none-selected-text' => _l('leads_all'), 'multiple' => true, 'data-actions-box' => true], [], 'no-mbot', '', false);
                                echo '</div>';
                                ?>
                            </div>
                            <div class="col-md-3">
                                <?php
                                echo render_select('view_source', $sources, ['id', 'name'], '', '', ['onchange' => 'searchContactTotal();', 'data-width' => '100%', 'data-none-selected-text' => _l('leads_source')], [], 'no-mbot');
                                ?>
                            </div>
                            <div class="col-md-3">
                                <?php
                                $countries = get_all_countries();
                                echo render_select('view_country', $countries, ['country_id', ['short_name']], '', '', ['onchange' => 'searchContactTotal();', 'data-width' => '100%', 'data-none-selected-text' => _l('lead_country')]);
                                ?>
                            </div>
                        </div>
                        <div class="row" id="filter_block_2">
                            <div class="col-md-3">
                                <select name="view_language" data-live-search="true" onchange="searchContactTotal();"
                                    id="view_language" class="form-control selectpicker"
                                    title="<?php echo _l('form_lang_validation'); ?>">
                                    <option value=""></option>
                                    <?php foreach ($this->app->get_available_languages() as $availableLanguage) { ?>
                                        <option value="<?php echo $availableLanguage; ?>">
                                            <?php echo ucfirst($availableLanguage); ?>
                                        </option>
                                        <?php
                                    } ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <?php echo render_input('view_area', '', '', 'text', ['onchange' => 'searchContactTotal();', 'placeholder' => 'Area'], [], '', 'no-mbot'); ?>
                            </div>
                            <div class="col-md-3">
                                <?php echo render_date_input('view_periodfrom', '', '', ['onchange' => 'searchContactTotal();', 'placeholder' => 'Start Date']); ?>
                            </div>
                            <div class="col-md-3">
                                <?php echo render_date_input('view_periodto', '', '', ['onchange' => 'searchContactTotal();', 'placeholder' => 'End Date']); ?>
                            </div>
                            <input type="hidden" name="view_datetype" value="dateadded">
                        </div>
                        <div class="row hide" id="campaign_details">
                            <div class="col-md-12">
                                <div class="lead-info-heading">
                                    <h4>
                                        Campaign Information
                                    </h4>
                                </div>
                            </div>
                            <!-- <div class="col-md-12 hide" id="total-records-block"> -->
                            <!-- <h4 id="total-records"></h4> -->
                            <!-- </div> -->
                            <div class="col-md-6">
                                <?php echo render_input('name', 'campaigns_name', ''); ?>
                            </div>
                            <div class="col-md-6">
                                <?php
                                echo render_select('assign_to_contacts_bulk[]', $staff, ['staffid', ['firstname', 'lastname']], 'leads_dt_assigned', '', ['multiple' => true, 'data-actions-box' => true], [], '', '', false);
                                ?>

                            </div>
                            <div class="col-md-12">
                                <?php echo render_textarea('description', 'lead_description', ); ?>
                            </div>
                            <div class="col-md-6">
                                <?php echo render_input('expires_after', 'Expires After (Hours)', '', 'number', ['min' => '0', 'step' => '1', 'placeholder' => 'Enter hours']); ?>
                                <small class="text-muted">Leave empty for no expiration</small>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="checkbox checkbox-primary">
                                    <input type="checkbox" name="keep_assigned" id="keep_assigned" value="yes">
                                    <label for="keep_assigned">
                                        Keep current assignments (don't reassign to campaign staff)                            
                                    </label>
                                </div>
                            </div> -->
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="tw-flex tw-justify-between tw-items-center">
                            <!-- <button type="button" onclick="javascript:searchContactTotal();" class="btn btn-primary" id="nextsbtn"><?php echo 'Next'; ?></button> -->
                            <button type="submit" class="btn btn-primary hide" id="submitbtn">Create Campaign</button>
                            <h4 id="total-records"></h4>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
    $(function () {
        appValidateForm($("body").find('#campaign-form'), {
            name: 'required',
            'assign_to_contacts_bulk[]': 'required'
        });
    });
</script>
</body>

</html>