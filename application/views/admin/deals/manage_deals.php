<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                    <a href="<?php echo admin_url('deals/deal'); ?>" class="btn btn-primary pull-left display-block">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('new_deal'); ?>
                    </a>
                    <div class="clearfix"></div>
                </div>

                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row" id="deals-table">
                            <div class="col-md-12">
                                <div class="row" style="margin-bottom: 15px;">
                                    <div class="col-md-12">
                                        <p class="bold" style="color: #333;"><?php echo _l('filter_by'); ?></p>
                                    </div>
                                   
                                    <div class="col-md-3 leads-filter-column">
                                        <?php
                                        $selected_deal_statuses = [];
                                        $status_from_query = $this->input->get('status');

                                        if (!empty($status_from_query)) {
                                            if (is_array($status_from_query)) {
                                                foreach ($status_from_query as $status_id) {
                                                    $status_id = trim((string) $status_id);
                                                    if ($status_id !== '') {
                                                        $selected_deal_statuses[] = $status_id;
                                                    }
                                                }
                                            } else {
                                                $selected_deal_statuses[] = trim((string) $status_from_query);
                                            }
                                        }

                                        echo render_select(
                                            'view_deal_status[]',
                                            $statuses,
                                            ['id', 'name'],
                                            '',
                                            $selected_deal_statuses,
                                            [
                                                'data-width' => '100%',
                                                'data-none-selected-text' => _l('deal_status'),
                                                'multiple' => true,
                                                'data-actions-box' => true,
                                            ],
                                            [],
                                            'no-mbot',
                                           
                                        );
                                        ?>
                                   </div>
                                    <?php if (is_admin() || (isset($is_team_manager) && $is_team_manager)) { ?>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php
                                            // Exclude staff ID 1
                                            $filtered_staff = array_filter($staff, function ($member) {
                                                return $member['staffid'] != 1;
                                            });

                                        echo render_select(
                                                'view_agent',
                                                $filtered_staff,
                                                ['staffid', ['firstname', 'lastname']],
                                                '',
                                                '',
                                                [
                                                    'data-width' => '100%',
                                                    'data-none-selected-text' => _l('agent')
                                                ],
                                                [],
                                                'no-mbot'
                                            );
                                            ?>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-3 leads-filter-column">
                                        <?php echo render_date_input('view_date_created_from', '', '', ['placeholder' => _l('date_created_from')], [], 'no-mbot'); ?>
                                    </div>
                                    <div class="col-md-3 leads-filter-column">
                                        <?php echo render_date_input('view_date_created_to', '', '', ['placeholder' => _l('date_created_to')], [], 'no-mbot'); ?>
                                    </div>
                                    </div>
                                <div class="row" style="margin-bottom: 15px;">
                                    <div class="col-md-3 leads-filter-column">
                                        <a class="btn btn-danger btn-block" href="javascript:void(0);"
                                            onclick="clear_deals_filters(); return false;"><?php echo _l('clear_filters'); ?></a>
                                    </div>
                                

                                </div>
                                <hr class="hr-panel-separator">
                                <div class="clearfix"></div>
   <?php if (is_admin()) { ?>
                                <a href="#" data-toggle="modal" data-table=".table-deals"
                                    data-target="#deals_bulk_actions"
                                    class="hide bulk-actions-btn table-btn"><?php echo _l('bulk_actions'); ?></a>
                                       <?php }?>
                                <div class="modal fade bulk_actions" id="deals_bulk_actions" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                <h4 class="modal-title"><?php echo _l('bulk_actions'); ?></h4>
                                            </div>
                                            <div class="modal-body">
                                                <?php if (is_admin()) { ?>
                                                    <div class="checkbox checkbox-danger">
                                                        <input type="checkbox" name="mass_delete" id="deals_mass_delete">
                                                        <label for="deals_mass_delete"><?php echo _l('mass_delete'); ?></label>
                                                    </div>
                                                    <hr class="mass_delete_separator" />
                                                <?php } ?>
                                                <div id="deals_bulk_change">
                                                    <?php
                                                    $filtered_staff = isset($staff) ? array_filter($staff, function ($m) {
                                                        return $m['staffid'] != 1;
                                                    }) : [];
                                                    ?>
                                                    <div class="form-group">
                                                        <label class="control-label">Assign To</label>
                                                        <select id="bulk_assign_addedfrom" class="form-control">
                                                            <option value="">- Select Agent -</option>
                                                            <?php foreach ($filtered_staff as $m): ?>
                                                                <option value="<?php echo $m['staffid']; ?>">
                                                                    <?php echo htmlspecialchars($m['firstname'] . ' ' . $m['lastname']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal"><?php echo _l('close'); ?></button>
                                                <a href="#" class="btn btn-primary"
                                                    onclick="deals_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php
                                $table_data = [
                                    '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="deals"><label></label></div>',
                                    [
                                        'name' => _l('the_number_sign'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-number']
                                    ],
                                    [
                                        'name' => _l('deal_name'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-deal-name']
                                    ],
                                    [
                                        'name' => _l('client_name'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-client-name']
                                    ],
                                    [
                                        'name' => _l('deal_status'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-deal-status']
                                    ],
                                    [
                                        'name' => _l('deal_type'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-deal-type']
                                    ],
                                    [
                                        'name' => _l('unit_price'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-unit-price']
                                    ],
                                    [
                                        'name' => _l('total_commission'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-total-commission']
                                    ],
                                    [
                                        'name' => _l('agent'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-agent']
                                    ],
                                    [
                                        'name' => _l('close_date'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-close-date']
                                    ],
                                    [
                                        'name' => _l('date_created'),
                                        'th_attrs' => ['class' => 'date-created toggleable', 'id' => 'th-date-created']
                                    ],
                                ];
                                render_datatable($table_data, 'deals', ['customizable-table number-index-2'], [
                                    'id' => 'table-deals',
                                    'data-last-order-identifier' => 'deals',
                                    'data-default-order' => get_table_last_order('deals')
                                ]);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>

<script src="<?php echo base_url('assets/js/deals.js'); ?>"></script>

<script>
    $(function () {
        // Initialize filters
        $('#view_deal_status, #view_agent, #view_date_created_from, #view_date_created_to').on('change', function () {
            $('.table-deals').DataTable().ajax.reload();
        });
    });

    function clear_deals_filters() {
         $('#view_deal_status').val([]).selectpicker('refresh');
        $('#view_agent').val('').selectpicker('refresh');
        $('#view_date_created_from').val('');
        $('#view_date_created_to').val('');
        $('.table-deals').DataTable().ajax.reload();
    }
</script>