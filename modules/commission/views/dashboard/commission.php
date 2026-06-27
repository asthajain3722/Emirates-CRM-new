<div class="widget" id="widget-<?php echo basename(__FILE__, ".php"); ?>" data-name="<?php echo _l('commission'); ?>">
   <div class="panel_s user-data">
      <div class="panel-body">
         <div class="widget-dragger"></div>
         <div class="row">
            <div class="col-md-12">
               <p class="text-dark text-uppercase bold"><?php echo _l('commission'); ?></p>
               <hr>
            </div>
            <?php
            $this->load->model('currencies_model');
            $this->load->model('staff_model');
            $currency = $this->currencies_model->get_base_currency();

            $dashboard_staffs = [];
            if (has_permission('commission', '', 'view')) {
               $dashboard_staffs = $this->staff_model->get('', ['active' => 1]);
               $dashboard_staffs = array_values(array_filter($dashboard_staffs, function ($member) {
                  return $member['staffid'] != 1;
               }));
            } else {
               $current_staff = $this->staff_model->get(get_staff_user_id());
               if ($current_staff) {
                  $dashboard_staffs[] = $current_staff;
               }
            }
            ?>
            <div class="col-lg-3 col-xs-12 col-md-6 total-column">
               <div class="panel_s">
                  <div class="panel-body tw-ml-3">
                     <h3 class="text-muted _total" id="dashboard_total_sales">
                        <?php echo app_format_money(0, $currency->name); ?>
                     </h3>
                     <span class="text-warning">Total sales</span>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-xs-12 col-md-6  total-column">
               <div class="panel_s">
                  <div class="panel-body tw-ml-3">
                     <h3 class="text-muted _total" id="dashboard_paid_commission">
                        <?php echo app_format_money(0, $currency->name); ?>
                     </h3>
                     <span class="text-success">Paid commission</span>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-xs-12 col-md-6 total-column">
               <div class="panel_s">
                  <div class="panel-body tw-ml-3">
                     <h3 class="text-muted _total" id="dashboard_unpaid_commission">
                        <?php echo app_format_money(0, $currency->name); ?>
                     </h3>
                     <span class="text-danger">Unpaid commission</span>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-xs-12 col-md-6 total-column">
               <div class="panel_s">
                  <div class="panel-body tw-ml-3">
                     <h3 class="text-muted _total" id="dashboard_company_profit">
                        <?php echo app_format_money(0, $currency->name); ?>
                     </h3>
                     <span class="text-primary">Company Profit</span>
                  </div>
               </div>
            </div>
            <div id="commission-chart">
               <div class="row mbot15 tw-px-4">
                  <div class="col-md-3">
                     <?php
                     echo render_select(
                        'dashboard_staff_filter',
                        $dashboard_staffs,
                        ['staffid', ['firstname', 'lastname']],
                        '',
                        '',
                        [
                           'data-width' => '100%',
                           'data-none-selected-text' => _l('agent'),
                           'multiple' => true,
                           'data-actions-box' => true,
                        ],
                        [],
                        'no-mbot',
                        '',
                        false
                     );
                     ?>
                  </div>
                  <div class="col-md-3">
                     <?php echo render_date_input('commission_periodfrom', '', '', ['placeholder' => 'Start Date']); ?>
                  </div>
                  <div class="col-md-3">
                     <?php echo render_date_input('commission_periodto', '', '', ['placeholder' => 'End Date']); ?>
                  </div>
                  <div class="col-md-3">
                     <button type="button" class="btn btn-primary btn-sm"
                        onclick="refresh_dashboard_commission_chart();">
                        <i class="fa fa-filter"></i> Apply Filter
                     </button>
                     <button type="button" class="btn btn-default btn-sm"
                        onclick="clear_dashboard_commission_filters();">
                        <i class="fa fa-times"></i> Clear
                     </button>
                  </div>
               </div>
               <div class="row">
                  <figure class="highcharts-figure col-md-12">
                     <div id="commission_chart"></div>
                  </figure>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>