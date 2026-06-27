<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<!-- custom style for hiding the buttons -->
<?php if(!is_admin()){ ?>
    <style type="text/css">
        .btn.btn-default.buttons-collection.btn-sm.btn-default-dt-options {
          display: none;
        }
    </style>
<?php } ?> 
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                    <div class="row">
                        <div class="col-sm-5 ">
                            <a href="#" class="btn btn-default btn-with-tooltip" data-toggle="tooltip"
                                data-title="<?php echo _l('leads_summary'); ?>" data-placement="top"
                                onclick="slideToggle('.leads-overview'); return false;"><i
                                    class="fa fa-bar-chart"></i>
                            </a>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="leads-overview tw-mt-2 sm:tw-mt-4 tw-mb-4 sm:tw-mb-0">
                        <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                            <?php echo _l('leads_summary'); ?>
                        </h4>
                        <div class="tw-flex tw-flex-wrap tw-flex-col md:tw-flex-row tw-w-full tw-gap-6">
                            <?php
                           foreach ($summary as $status) { if( $status['id'] != 2 && $status['id'] != 17 ){ ?>
                            <div
                                class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0" id="summary-status-<?php echo $status['id'] ?>">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                    <?php
                                          if (isset($status['percent'])) {
                                              echo '<span data-toggle="tooltip" data-title="' . $status['total'] . '">' . $status['percent'] . '%</span>';
                                          } else {
                                              // Is regular status
                                              echo $status['total'];
                                          }
                                       ?>
                                </span>
                                <span style="color:<?php echo $status['color']; ?>"
                                    class="<?php echo isset($status['junk']) || isset($status['lost']) ? 'text-danger' : ''; ?>">
                                    <?php echo $status['name']; ?>
                                </span>
                            </div>
                            <?php } } ?>
                        </div>
                    </div>
                </div>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="row" id="leads-table">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="bold"><?php echo _l('filter_by'); ?></p>
                                        </div>
                                        <?php if (get_staff_team_id()) { ?>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php echo render_select('view_assigned', $staff, ['staffid', ['firstname', 'lastname']], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('leads_dt_assigned')], [], 'no-mbot'); ?>
                                        </div>
                                        <?php } ?>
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
                                                echo render_select('view_status[]', $statuses, ['id', 'name'], '', $selected, ['data-width' => '100%', 'data-none-selected-text' => _l('leads_all'), 'multiple' => true, 'data-actions-box' => true], [], 'no-mbot', '', false);
                                                echo '</div>';
                                            ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php
                                                echo render_select('view_source', $sources, ['id', 'name'], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('leads_source')], [], 'no-mbot');
                                                ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                                        <?php
                                                            $countries                = get_all_countries();
                                                            echo render_select('view_country', $countries, [ 'country_id', [ 'short_name']], '', '', ['data-width' => '100%','data-none-selected-text' => _l('lead_country')]);
                                                ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <?php if(is_staff_member() && !has_permission('leads', '', 'view')){ ?>
                                            <div class="col-md-3 leads-filter-column">
                                                <select name="view_language" data-live-search="true" id="view_language" class="form-control selectpicker" title="<?php echo _l('form_lang_validation'); ?>">
                                                        <option value=""></option>
                                                        <?php foreach ($this->app->get_available_languages() as $availableLanguage) { ?>
                                                        <option value="<?php echo $availableLanguage; ?>">
                                                            <?php echo ucfirst($availableLanguage); ?></option>
                                                        <?php
                                                        } ?>
                                                    </select>
                                            </div>
                                        <?php } ?>
                                        <div class="col-md-2">
                                            <select name="view_datetype" title="<?php echo _l('date_type'); ?>" id="view_datetype" class="selectpicker" data-width="100%" onchange="pass_teamleadscontactfilter_dates();">
                                                <option value="lastcontact" selected>Last Contacted</option>
                                                <option value="dateadded">Created Date</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <?php echo render_date_input('view_periodfrom','','',['placeholder'=>'Start Date','onchange'=>'pass_teamleadscontactfilter_dates();']); ?>
                                        </div>
                                        <div class="col-md-2">
                                            <?php echo render_date_input('view_periodto','','',['placeholder'=>'End Date','onchange'=>'pass_teamleadscontactfilter_dates();']); ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <div class="select-placeholder">
                                                <select name="custom_view"
                                                    title="<?php echo _l('additional_filters'); ?>" id="custom_view"
                                                    class="selectpicker" data-width="100%">
                                                    <option value=""></option>
                                                    <option value="public"><?php echo _l('lead_public'); ?></option>
                                                    <option value="contacted_today">
                                                        <?php echo _l('lead_add_edit_contacted_today'); ?></option>
                                                    <option value="created_today"><?php echo _l('created_today'); ?>
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mbot10">
                                        <div class="col-md-3">
                                            <a class="btn btn-danger" href="javascript:void(0);" onclick="clear_search_filters(2);">Clear Filters</a>
                                        </div>
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                                <div class="clearfix"></div>

                                <div class="col-md-12">
                                    <?php

                                              $table_data  = [];
                                              // checkbox code hide it from contact addresses
                                               // '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="leads"><label></label></div>',
                                              $_table_data = [

                                               '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="leads"><label></label></div>',
                                                [
                                                 'name'     => _l('the_number_sign'),
                                                 'th_attrs' => ['class' => 'toggleable', 'id' => 'th-number'],
                                               ],
                                                [
                                                 'name'     => _l('leads_dt_name'),
                                                 'th_attrs' => ['class' => 'toggleable', 'id' => 'th-name'],
                                               ],
                                              ];
                                              if (is_gdpr() && get_option('gdpr_enable_consent_for_leads') == '1') {
                                                  $_table_data[] = [
                                                    'name'     => _l('gdpr_consent') . ' (' . _l('gdpr_short') . ')',
                                                    'th_attrs' => ['id' => 'th-consent', 'class' => 'not-export'],
                                                 ];
                                              }
                                              $_table_data[] = [
                                               'name'     => _l('lead_company'),
                                               'th_attrs' => ['class' => 'toggleable', 'id' => 'th-company'],
                                              ];
                                              if (is_admin()){
                                                  $_table_data[] = [
                                                   'name'     => _l('leads_dt_email'),
                                                   'th_attrs' => ['class' => 'toggleable', 'id' => 'th-email'],
                                                  ];
                                              }

                                              $_table_data[] = [
                                               'name'     => _l('leads_dt_phonenumber'),
                                               'th_attrs' => ['class' => 'toggleable', 'id' => 'th-phone'],
                                              ];
                                              $_table_data[] = [
                                                 'name'     => _l('leads_dt_lead_value'),
                                                 'th_attrs' => ['class' => 'toggleable', 'id' => 'th-lead-value'],
                                                ];
                                              $_table_data[] = [
                                               'name'     => _l('tags'),
                                               'th_attrs' => ['class' => 'toggleable', 'id' => 'th-tags'],
                                              ];
                                              $_table_data[] = [
                                               'name'     => _l('leads_dt_assigned'),
                                               'th_attrs' => ['class' => 'toggleable', 'id' => 'th-assigned'],
                                              ];
                                              $_table_data[] = [
                                               'name'     => _l('leads_dt_status'),
                                               'th_attrs' => ['class' => 'toggleable', 'id' => 'th-status'],
                                              ];
                                              $_table_data[] = [
                                               'name'     => _l('leads_source'),
                                               'th_attrs' => ['class' => 'toggleable', 'id' => 'th-source'],
                                              ];
                                              $_table_data[] = [
                                               'name'     => _l('leads_dt_last_contact'),
                                               'th_attrs' => ['class' => 'toggleable', 'id' => 'th-last-contact'],
                                              ];
                                              $_table_data[] = [
                                                'name'     => _l('leads_dt_datecreated'),
                                                'th_attrs' => ['class' => 'date-created toggleable', 'id' => 'th-date-created'],
                                              ];
                                              foreach ($_table_data as $_t) {
                                                  array_push($table_data, $_t);
                                              }
                                              $custom_fields = get_custom_fields('leads', ['show_on_table' => 1]);
                                              foreach ($custom_fields as $field) {
                                                  array_push($table_data, [
                                                   'name'     => $field['name'],
                                                   'th_attrs' => ['data-type' => $field['type'], 'data-custom-field' => 1],
                                                ]);
                                              }
                                              $table_data = hooks()->apply_filters('leads_table_columns', $table_data);
                                               ?>
                                                    <div class="panel-table-full">
                                                        <?php
                                                 render_datatable(
                                                   $table_data,
                                                   'team-contact-cards',
                                                   ['customizable-table number-index-2'],
                                                   [
                                                    'id'                         => 'table-team-contact-cards',
                                                    'data-last-order-identifier' => 'team-contact-cards',
                                                    'data-default-order'         => get_table_last_order('team-contact-cards'),
                                                 ]
                                               );
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script id="hidden-columns-table-leads" type="text/json">
<?php echo get_staff_meta(get_staff_user_id(), 'hidden-columns-table-leads'); ?>
</script>
<?php include_once(APPPATH . 'views/admin/leads/status.php'); ?>
<?php include_once(APPPATH . 'views/admin/leads/whatsapp-message.php'); ?>
<?php include_once(APPPATH . 'views/admin/contact_cards/call_feedback.php'); ?>
<?php init_tail(); ?>
</body>

</html>