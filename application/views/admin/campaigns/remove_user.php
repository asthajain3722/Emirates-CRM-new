<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <h4 class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                    <?php echo $title; ?>
                </h4>
                <?php echo form_open(admin_url('campaigns/remove_user_from_campaign'), ['id' => 'campaign-remove-form']); ?>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row" id="filter_block">
                            <div class="col-md-9">
                                <input type="hidden" name="campaign_id" id="campaign_id" value="<?php echo $campaign_id; ?>">
                                <select id="view_users" name="view_users[]" class="selectpicker" data-width="100%" data-none-selected-text="Assigned" multiple="1" data-actions-box="1" data-live-search="true">
                                        <?php
                                            $campaign_assigned  = explode(',',$campaign_data->assigned);
                                            foreach($campaign_assigned as $assigned)
                                            {
                                                echo '<option value="'.$assigned.'">'.$staff_name[$assigned].'</option>';
                                            }
                                        ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="tw-flex tw-justify-between tw-items-center">
                                    <button type="submit" class="btn btn-danger" id="submitbtn">Remove User</button>
                                </div>
                            </div>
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
$(function() {
    appValidateForm($("body").find('#campaign-remove-form'), {
        'view_users[]':'required'
    });
});
</script>
</body>

</html>