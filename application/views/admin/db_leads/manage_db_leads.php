<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="init_db_lead(); return false;"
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
                            <!-- <a href="<?php echo admin_url('db_leads/switch_kanban/' . $switch_kanban); ?>"
                                class="btn btn-default mleft5 hidden-xs" data-toggle="tooltip" data-placement="top"
                                data-title="<?php echo $switch_kanban == 1 ? _l('switch_to_kanban') : _l('switch_to_list_view'); ?>">
                                <?php if ($switch_kanban == 1) { ?>
                                <i class="fa-solid fa-grip-vertical"></i>
                                <?php } else { ?>
                                <i class="fa-solid fa-table-list"></i>
                                <?php }
                                ; ?>
                            </a> -->
                        </div>
                        <div class="col-sm-4 col-xs-12 pull-right db-leads-search">
                            <?php if ($this->session->userdata('db_leads_kanban_view') == 'true') { ?>
                                <div data-toggle="tooltip" data-placement="top"
                                    data-title="<?php echo _l('search_by_tags'); ?>">
                                    <?php echo render_input('search', '', '', 'search', ['data-name' => 'search', 'onkeyup' => 'db_leads_kanban();', 'placeholder' => _l('db_leads_search')], [], 'no-margin') ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="db-leads-overview tw-mt-2 sm:tw-mt-4 tw-mb-4 sm:tw-mb-0">
                        <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                            <?php echo _l('db_leads_summary'); ?>
                        </h4>
                        <div class="tw-flex tw-flex-wrap tw-flex-col md:tw-flex-row tw-w-full tw-gap-6">
                            <?php foreach ($summary as $status) { ?>
                                <div class="tw-border-r btn btn-default tw-border-solid tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0"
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
                <div class="<?php echo $isKanBan ? '' : 'panel_s'; ?>">
                    <div class="<?php echo $isKanBan ? '' : 'panel-body'; ?>">
                        <div class="tab-content">
                            <?php if ($isKanBan) { ?>
                                <div class="active kan-ban-tab" id="kan-ban-tab" style="overflow:auto;">
                                    <div class="row">
                                        <div class="container-fluid db-leads-kan-ban">
                                            <div id="kan-ban"></div>
                                        </div>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <div class="row" id="db-leads-table">
                                    <div class="col-md-12 ">
                                        <div class="row" style="margin-bottom: 15px;">
                                            <div class="col-md-12">
                                                <p class="bold"><?php echo _l('filter_by'); ?></p>
                                            </div>
                                            <?php if (has_permission('leads', '', 'view')) { ?>
                                                <div class="col-md-3 leads-filter-column">
                                                    <?php
                                                    // Exclude staff ID 1
                                                    $filtered_staff = array_filter($staff, function ($member) {
                                                        return $member['staffid'] != 1;
                                                    });

                                                    echo render_select(
                                                        'view_assigned',
                                                        $filtered_staff,
                                                        ['staffid', ['firstname', 'lastname']],
                                                        '',
                                                        '',
                                                        [
                                                            'data-width' => '100%',
                                                            'data-none-selected-text' => _l('assigned_agent')
                                                        ],
                                                        [],
                                                        'no-mbot'
                                                    );
                                                    ?>
                                                </div>
                                            <?php } ?>
                                            <div class="col-md-3 leads-filter-column">
                                                <?php
                                                $selected = [];
                                                $status_from_query = $this->input->get('status');
                                                $filtered_statuses = [];
                                                foreach ($statuses as $key => $status) {
                                                    // Exclude "Qualified" status from filters
                                                    if (strtolower($status['name']) !== 'closed deal') {
                                                        $filtered_statuses[] = $status;
                                                        if (!empty($status_from_query)) {
                                                            if (is_array($status_from_query) && in_array((string) $status['id'], array_map('strval', $status_from_query), true)) {
                                                                $selected[] = $status['id'];
                                                            } elseif ((string) $status_from_query === (string) $status['id']) {
                                                                $selected[] = $status['id'];
                                                            }
                                                        } elseif ($status['isdefault'] == 0) {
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
                                                    onclick="clear_db_leads_filters();">Clear Filters</a>
                                            </div>
                                        </div>
                                        <hr class="hr-panel-separator" />
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="col-md-12">
                                        <a href="#" data-toggle="modal" data-table=".table-db_leads"
                                            data-target="#db_leads_bulk_actions"
                                            class="hide bulk-actions-btn table-btn"><?php echo _l('bulk_actions'); ?></a>
                                        <div class="modal fade bulk_actions" id="db_leads_bulk_actions" tabindex="-1"
                                            role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close"><span
                                                                aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title"><?php echo _l('bulk_actions'); ?></h4>
                                                    </div>
                                                    <div class="modal-body">
                                                        <?php if (has_permission('leads', '', 'delete')) { ?>
                                                            <div class="checkbox checkbox-danger">
                                                                <input type="checkbox" name="mass_delete" id="mass_delete">
                                                                <label
                                                                    for="mass_delete"><?php echo _l('mass_delete'); ?></label>
                                                            </div>
                                                            <hr class="mass_delete_separator" />
                                                        <?php } ?>
                                                        <div id="bulk_change">
                                                            <?php echo render_select('move_to_status_db_leads_bulk', $statuses, ['id', 'name'], 'db_lead_status'); ?>
                                                            <?php echo render_select('move_to_source_db_leads_bulk', $sources, ['id', 'name'], 'db_lead_source'); ?>
                                                            <?php // echo render_select('assign_to_leads_bulk', $staff, ['staffid', ['firstname', 'lastname']], 'leads_dt_assigned', '', ['multiple' => true, 'data-actions-box' => true], [], '', '', false); ?>
                                                            <?php
                                                            $staff = array_filter($staff, function ($staff) {
                                                                return $staff['staffid'] != 1;
                                                            });
                                                            echo render_select(
                                                                'assign_to_leads_bulk[]',  // <-- important
                                                                $staff,
                                                                ['staffid', ['firstname', 'lastname']],
                                                                'leads_dt_assigned',
                                                                '',
                                                                ['multiple' => true, 'data-actions-box' => true],
                                                                [],
                                                                '',
                                                                '',
                                                                false
                                                            );
                                                            ?>
                                                            <hr />
                                                            <div class="form-group no-mbot">
                                                                <div class="radio radio-primary radio-inline">
                                                                    <input type="radio" name="db_leads_bulk_visibility"
                                                                        id="db_leads_bulk_public" value="public">
                                                                    <label for="db_leads_bulk_public">
                                                                        <?php echo _l('lead_public'); ?>
                                                                    </label>
                                                                </div>
                                                                <div class="radio radio-primary radio-inline">
                                                                    <input type="radio" name="db_leads_bulk_visibility"
                                                                        id="db_leads_bulk_private" value="private">
                                                                    <label for="db_leads_bulk_private">
                                                                        <?php echo _l('private'); ?>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default"
                                                            data-dismiss="modal"><?php echo _l('close'); ?></button>
                                                        <a href="#" class="btn btn-primary"
                                                            onclick="db_leads_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $table_data = [];
                                        $_table_data = [
                                            '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="db_leads"><label></label></div>',
                                            [
                                                'name' => _l('the_number_sign'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-number'],
                                            ],
                                            [
                                                'name' => _l('db_lead_full_name'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-name'],
                                            ],
                                            [
                                                'name' => _l('area'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-area'],
                                            ],
                                            [
                                                'name' => _l('db_lead_mobile'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-mobile'],
                                            ],
                                            [
                                                'name' => _l('db_lead_email'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-email'],
                                            ],
                                            [
                                                'name' => _l('db_lead_property_type'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-property-type'],
                                            ],

                                            [
                                                'name' => _l('db_lead_budget'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-budget'],
                                            ],
                                            [
                                                'name' => _l('db_lead_assigned'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-assigned'],
                                            ],
                                            [
                                                'name' => _l('campaign'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-campaign'],
                                            ],
                                            [
                                                'name' => _l('db_lead_status'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-status'],
                                            ],
                                            [
                                                'name' => _l('db_lead_source'),
                                                'th_attrs' => ['class' => 'toggleable', 'id' => 'th-source'],
                                            ],
                                            [
                                                'name' => _l('db_lead_created'),
                                                'th_attrs' => ['class' => 'date-created toggleable', 'id' => 'th-date-created'],
                                            ],
                                        ];
                                        foreach ($_table_data as $_t) {
                                            array_push($table_data, $_t);
                                        }
                                        $table_data = hooks()->apply_filters('db_leads_table_columns', $table_data);
                                        ?>
                                        <div class="panel-table-full">
                                            <?php
                                            render_datatable(
                                                $table_data,
                                                'db_leads',
                                                ['customizable-table number-index-2'],
                                                [
                                                    'id' => 'table-db-leads',
                                                    'data-last-order-identifier' => 'db_leads',
                                                    'data-default-order' => get_table_last_order('db_leads'),
                                                ]
                                            );
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>
<style>
    /* Hide campaign column in DB Leads table */
    #table-db-leads th#th-campaign,
    #table-db-leads td:nth-child(10) {
        display: none !important;
    }
</style>
<script src="<?php echo base_url('assets/js/db_leads.js'); ?>"></script>
<?php include_once(APPPATH . 'views/admin/leads/whatsapp-message.php'); ?>
<script>
    var openLeadID = '<?php echo $leadid; ?>';

    $(function () {
        if (typeof db_leads_kanban === 'function') {
            db_leads_kanban();
        }
    });
</script>
</body>

</html>