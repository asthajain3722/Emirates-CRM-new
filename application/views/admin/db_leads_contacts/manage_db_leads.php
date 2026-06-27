<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<!-- custom style for hiding the export buttons -->
<?php if (!is_admin()) { ?>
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
                    <a href="#" onclick="init_db_lead_contacts(); return false;"
                        class="btn btn-primary mright5 pull-left display-block">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('new_db_lead'); ?>
                    </a>
                    <?php if (is_admin() || get_option('allow_non_admin_members_to_import_leads') == '1') { ?>
                        <a href="<?php echo admin_url('db_leads/import'); ?>"
                            class="btn btn-primary pull-left display-block hidden-xs">
                            <i class="fa-solid fa-upload tw-mr-1"></i>
                            <?php echo _l('import'); ?>
                        </a>
                    <?php } ?>
                    <div class="row">
                        <div class="col-sm-5 ">
                            <a href="#" class="btn btn-default btn-with-tooltip" data-toggle="tooltip"
                                data-title="<?php echo _l('db_leads_summary'); ?>" data-placement="top"
                                onclick="slideToggle('.db-leads-overview'); return false;"><i
                                    class="fa fa-bar-chart"></i></a>
                        </div>
                        <div class="col-sm-4 col-xs-12 pull-right db-leads-search">
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="db-leads-overview tw-mt-2 sm:tw-mt-4 tw-mb-4 sm:tw-mb-0">
                        <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                            <?php echo _l('db_leads_summary'); ?>
                        </h4>
                        <div class="tw-flex tw-flex-wrap tw-flex-col md:tw-flex-row tw-w-full tw-gap-6">
                            <?php foreach ($summary as $status) { ?>
                                <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0"
                                    id="summary-status-<?php echo $status['id'] ?>">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <?php echo $status['total']; ?>
                                    </span>
                                    <span style="color:<?php echo $status['color']; ?>">
                                        <?php echo $status['name']; ?>
                                    </span>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="row" id="db-leads-table">
                                <div class="col-md-12 ">
                                    <div class="row" style="margin-bottom: 15px;">
                                        <div class="col-md-12">
                                            <p class="bold"><?php echo _l('filter_by'); ?></p>
                                        </div>
                                        <?php if (isset($is_team_manager) && $is_team_manager) { ?>
                                            <div class="col-md-3 leads-filter-column">
                                                <?php echo render_select('view_assigned', $staff, ['staffid', ['firstname', 'lastname']], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('assigned_agent')], [], 'no-mbot'); ?>
                                            </div>
                                        <?php } ?>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php
                                            $selected = [];
                                            $filtered_statuses = [];
                                            foreach ($statuses as $key => $status) {
                                                // Exclude "Qualified" status from filters
                                                if (strtolower($status['name']) !== 'closed deal') {
                                                    $filtered_statuses[] = $status;
                                                    if ($status['isdefault'] == 0) {
                                                        $selected[] = $status['id'];
                                                    }
                                                }
                                            }
                                            echo '<div id="db-leads-filter-status">';
                                            echo render_select('view_status[]', $filtered_statuses, ['id', 'name'], '', $selected, ['data-width' => '100%', 'data-none-selected-text' => _l('db_lead_status'), 'multiple' => true, 'data-actions-box' => true], [], 'no-mbot', '', false);
                                            echo '</div>';
                                            ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php echo render_select('view_source', $sources, ['id', 'name'], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('db_lead_source')], [], 'no-mbot'); ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php echo render_select('view_campaign', $campaigns, ['campaign_id', 'campaign_name'], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('campaign')], [], 'no-mbot'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3 leads-filter-column">
                                            <?php echo render_input('view_area', '', '', 'text', ['placeholder' => _l('area')], [], 'no-mbot'); ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php echo render_date_input('view_periodfrom', '', '', ['placeholder' => 'Start Date'], [], 'no-mbot'); ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php echo render_date_input('view_periodto', '', '', ['placeholder' => 'End Date'], [], 'no-mbot'); ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <a class="btn btn-danger btn-block" href="javascript:void(0);"
                                                onclick="clear_db_leads_contacts_filters();">Clear Filters</a>
                                        </div>
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                                <div class="clearfix"></div>

                                <div class="col-md-12">
                                    <?php if ($this->session->userdata('staff_team_id') != 0) { ?>
                                        <a href="#" data-toggle="modal" data-table=".table-db_leads_contacts"
                                            data-target="#db_leads_contacts_bulk_actions"
                                            class="hide bulk-actions-btn table-btn">Bulk Assign</a>
                                        <div class="modal fade bulk_actions" id="db_leads_contacts_bulk_actions"
                                            tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close"><span
                                                                aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title">Bulk Assign</h4>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div id="bulk_change">
                                                            <?php echo render_select('assign_to_db_leads_contacts_bulk[]', $staff, ['staffid', ['firstname', 'lastname']], 'leads_dt_assigned', '', ['multiple' => true, 'data-actions-box' => true], [], '', '', false); ?>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default"
                                                            data-dismiss="modal"><?php echo _l('close'); ?></button>
                                                        <a href="#" class="btn btn-primary"
                                                            onclick="db_leads_contacts_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <?php
                                    // Check if current user is a team manager
                                    $this->db->select('COUNT(*) as count');
                                    $this->db->from(db_prefix() . 'teams');
                                    $this->db->where('team_manager', get_staff_user_id());
                                    $is_team_manager = $this->db->get()->row()->count > 0;

                                    $table_data = [];
                                    $_table_data = [
                                        // Checkbox column hidden to disable bulk actions
                                        '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="db_leads_contacts"><label></label></div>',
                                        [
                                            'name' => _l('the_number_sign'),
                                            'th_attrs' => ['class' => 'toggleable', 'id' => 'th-number'],
                                        ],
                                        [
                                            'name' => _l('db_lead_full_name'),
                                            'th_attrs' => ['class' => 'toggleable', 'id' => 'th-name'],
                                        ],
                                        [
                                            'name' => _l('db_lead_property_type'),
                                            'th_attrs' => ['class' => 'toggleable', 'id' => 'th-property-type'],
                                        ],
                                        [
                                            'name' => _l('area'),
                                            'th_attrs' => ['class' => 'toggleable', 'id' => 'th-area'],
                                        ],
                                        [
                                            'name' => _l('db_lead_budget'),
                                            'th_attrs' => ['class' => 'toggleable', 'id' => 'th-budget'],
                                        ],
                                    ];

                                    // Only add assigned column if user is team manager
                                    if ($is_team_manager) {
                                        $_table_data[] = [
                                            'name' => _l('db_lead_assigned'),
                                            'th_attrs' => ['class' => 'toggleable', 'id' => 'th-assigned'],
                                        ];
                                    }

                                    $_table_data[] = [
                                        'name' => _l('db_lead_status'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-status'],
                                    ];
                                    $_table_data[] = [
                                        'name' => _l('db_lead_source'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-source'],
                                    ];
                                    $_table_data[] = [
                                        'name' => _l('db_lead_created'),
                                        'th_attrs' => ['class' => 'date-created toggleable', 'id' => 'th-date-created'],
                                    ];

                                    foreach ($_table_data as $_t) {
                                        array_push($table_data, $_t);
                                    }
                                    $table_data = hooks()->apply_filters('db_leads_contacts_table_columns', $table_data);
                                    ?>
                                    <div class="panel-table-full">
                                        <?php
                                        render_datatable(
                                            $table_data,
                                            'db_leads_contacts',
                                            ['customizable-table number-index-2'],
                                            [
                                                'id' => 'table-db_leads_contacts',
                                                'data-last-order-identifier' => 'db_leads_contacts',
                                                'data-default-order' => get_table_last_order('db_leads_contacts'),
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

<?php init_tail(); ?>
<style>
    /* Columns are now dynamically managed - no hardcoded hiding needed */
</style>
<script src="<?php echo base_url('assets/js/db_leads_contacts.js'); ?>"></script>
<?php include_once(APPPATH . 'views/admin/leads/whatsapp-message.php'); ?>
<script>
    var openLeadID = '<?php echo $leadid; ?>';
</script>
</body>

</html>