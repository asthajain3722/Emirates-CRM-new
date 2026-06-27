<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <?php if(is_admin()){ ?>
    <div class="screen-options-area"></div>
    <div class="screen-options-btn">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="tw-w-5 tw-h-5 tw-mr-1">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>

        <?php echo _l('dashboard_options'); ?>
    </div>
    <?php } ?>
    <div class="content">
        <?php if(is_admin()){ ?>
            <div class="row">
                
            <div class="row tw-mb-2">
                <div class="col-md-12" data-container="right-6">
                    <div class="widget" id="widget-off_plan_map" data-name="off_plan_map">
                        <div class="clearfix"></div>
                        <div class="panel_s">
                            <div class="panel-body">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>
                                    <span class="tw-text-neutral-700">
                                        <?php echo _l('offplan_map'); ?>
                                    </span>
                                </p>
                                <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                <div class="col-md-12">
                                    <iframe style="height:500px;width:100%;border:0px" target="_blank" loading="lazy" referrerpolicy="same-origin" src="https://www.mapreelly.online/"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
                <div class="row mtop20">
                    <div class="col-md-12" data-container="right-6">
                        <div class="widget" id="widget-call_chart" data-name="call_chart">
                            <div class="clearfix"></div>
                            <div class="panel_s">
                                <div class="panel-body">
                                    <div class="tw-flex tw-justify-between tw-items-center">
                                        <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                                stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                            </svg>
                                            <span class="tw-text-neutral-700">
                                                <?php echo _l('points_view'); ?>
                                            </span>
                                        </p>
                                    </div>
                                    <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                    <div class="row tw-mb-4">
                                        <div class="col-md-4">
                                            <select name="sales_range" id="sales_range" onchange="javascript:handle_sales_change();"  class="selectpicker" data-width="100%">
                                                <option value="all" selected><?php echo _l('all_time'); ?></option>
                                                <option value="today"><?php echo _l('today'); ?></option>
                                                <option value="this_month">
                                                    <?php echo _l('staff_stats_this_month_total'); ?></option>
                                                <option value="last_month">
                                                    <?php echo _l('staff_stats_last_month_total'); ?></option>
                                                <option value="this_week">
                                                    <?php echo _l('staff_stats_this_week_total'); ?></option>
                                                <option value="last_week">
                                                    <?php echo _l('staff_stats_last_week_total'); ?></option>
                                                <option value="period"><?php echo _l('period_datepicker'); ?></option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 period hide">
                                            <?php echo render_date_input('period-from' ,'', '', ['onchange' => 'handle_sales_change();']); ?>
                                        </div>
                                        <div class="col-md-4 period hide">
                                            <?php echo render_date_input('period-to' ,'', '', ['onchange' => 'handle_sales_change();']); ?>
                                        </div>
                                    </div>
                                    <div id="sales_forcasting"></div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
                <?php $this->load->view('admin/includes/alerts'); ?>

                <?php hooks()->do_action('before_start_render_dashboard_content'); ?>

                <div class="clearfix"></div>

                <div class="col-md-12 mtop20" data-container="top-12">
                    <?php render_dashboard_widgets('top-12'); ?>
                </div>

                <?php hooks()->do_action('after_dashboard_top_container'); ?>

                <div class="col-md-6" data-container="middle-left-6">
                    <?php render_dashboard_widgets('middle-left-6'); ?>
                </div>
                <div class="col-md-6" data-container="middle-right-6">
                    <?php render_dashboard_widgets('middle-right-6'); ?>
                </div>

                <?php hooks()->do_action('after_dashboard_half_container'); ?>

                <div class="col-md-8" data-container="left-8">
                    <?php render_dashboard_widgets('left-8'); ?>
                </div>
                <div class="col-md-4" data-container="right-4">
                    <?php render_dashboard_widgets('right-4'); ?>
                </div>

                <div class="clearfix"></div>

                <div class="col-md-4" data-container="bottom-left-4">
                    <?php render_dashboard_widgets('bottom-left-4'); ?>
                </div>
                <div class="col-md-4" data-container="bottom-middle-4">
                    <?php render_dashboard_widgets('bottom-middle-4'); ?>
                </div>
                <div class="col-md-4" data-container="bottom-right-4">
                    <?php render_dashboard_widgets('bottom-right-4'); ?>
                </div>

                <?php hooks()->do_action('after_dashboard'); ?>
            </div>
        <?php } else{ ?>
            <!-- new code added by DC on 22-12-23 start -->
            <div class="row tw-mb-2">
               <div class="quick-stats-invoices col-xs-12 col-md-6 col-sm-6 col-lg-3 mbot5">
                  <div class="top_stats_wrapper bg-dash-dark-blue">
                    <div class="tw-text-neutral-800 tw-flex tw-items-center tw-justify-between">
                        <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                           <img src="<?php echo base_url().'uploads/company/telephone-call.png' ?>" height="35px" width="35px">
                        </div>
                       <a class="btn btn-bg-1" href="<?php echo admin_url().'call_masking/start_calling/'; ?>">Start Calling</a>
                    </div>
                    <h2 class="text-white"><?php echo $total_masking_data; ?></h2>
                    <h4 class="tw-font-semibold tw-text-neutral-600 tw-shrink-0 text-white">Calls To Make</h4>
                  </div>
               </div>
               <div class="quick-stats-invoices col-xs-12 col-md-6 col-sm-6 col-lg-3 mbot5">
                  <div class="top_stats_wrapper bg-dash-light-purple">
                    <div class="tw-text-neutral-800 tw-flex tw-items-center tw-justify-between">
                        <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                           <img src="<?php echo base_url().'uploads/company/reminder.png' ?>" height="35px" width="35px">
                        </div>
                       <a class="btn btn-bg-2" href="#calendar">View Reminders</a>
                    </div>
                    <h2 class="text-white"><?php echo $r_count; ?></h2>
                    <h4 class="tw-font-semibold tw-text-neutral-600 tw-shrink-0 text-white">Today's Reminders</h4>
                  </div>
               </div>
               <div class="quick-stats-invoices col-xs-12 col-md-6 col-sm-6 col-lg-3 mbot5">
                  <div class="top_stats_wrapper bg-dash-dark-purple">
                    <div class="tw-text-neutral-800 tw-flex tw-items-center tw-justify-between">
                        <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                           <img src="<?php echo base_url().'uploads/company/to-do-list.png' ?>" height="35px" width="35px">
                        </div>
                       <a class="btn btn-bg-3" href="#widget-todos">View ToDo's</a>
                    </div>
                    <h2 class="text-white"><?php echo $t_count; ?></h2>
                    <h4 class="tw-font-semibold tw-text-neutral-600 tw-shrink-0 text-white">Today's ToDo's</h4>
                  </div>
               </div>
               <div class="quick-stats-invoices col-xs-12 col-md-6 col-sm-6 col-lg-3 mbot5">
                  <div class="top_stats_wrapper bg-dash-light-blue">
                    <div class="tw-text-neutral-800 tw-flex tw-items-center tw-justify-between">
                        <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                           <img src="<?php echo base_url().'uploads/company/total_calls.png' ?>" height="35px" width="35px">
                        </div>
                       <a class="btn btn-bg-4" href="<?php echo admin_url('calllogs/staff_call_logs_reports/').'?ext=&sdate='.date('Y-m-d').'&edate='.date('Y-m-d').'&status='; ?>">View Calllogs</a>
                    </div>
                    <h2 class="text-white"><?php echo $total_calls; ?></h2>
                    <h4 class="tw-font-semibold tw-text-neutral-600 tw-shrink-0 text-white">Total Calls</h4>
                  </div>
               </div>
            </div>
            <div class="row tw-mb-2">
                <div class="col-md-8" data-container="right-6">
                    <div class="widget" id="widget-call_chart" data-name="call_chart">
                        <div class="clearfix"></div>
                        <div class="panel_s">
                            <div class="panel-body">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>

                                    <span class="tw-text-neutral-700">
                                        <?php echo _l('funnel_view'); ?>
                                    </span>
                                </p>
                                <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                <div id="agent_funnel_chart"></div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
                <div class="col-md-4" data-container="right-6">
                    <div class="widget" id="widget-call_chart" data-name="call_chart">
                        <div class="clearfix"></div>
                        <div class="panel_s">
                            <div class="panel-body">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>

                                    <span class="tw-text-neutral-700">
                                        <?php echo _l('last_7_days_update'); ?>
                                    </span>
                                </p>
                                <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                <div id="call_performance_chart"></div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
                <!-- <div class="col-md-4" data-container="left-6">
                    <div class="widget" id="widget-call_chart" data-name="call_chart">
                        <div class="clearfix"></div>
                        <div class="panel_s">
                            <div class="panel-body">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>
                                    <span class="tw-text-neutral-700">
                                        <?php echo _l('top_caller'); ?>
                                    </span>
                                </p>
                                <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="card card-bg-1"><?php echo staff_profile_image($current_user->staffid, ['img', 'img-responsive', 'staff-profile-image-small card-img-top', 'tw-ring-1 tw-ring-offset-2 tw-ring-primary-500 tw-mx-1 tw-mt-2.5']); ?>
                                          <div class="card-body">
                                            <br>
                                            <p class="card-text text-white">Darshan Chavda</p>
                                            <h2 class="card-title text-white">110</h2>
                                            <a href="#" class="btn text-white btn-1">1st</a>
                                          </div>
                                    </div>
                                </div>
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="card card-bg-2"><?php echo staff_profile_image($current_user->staffid, ['img', 'img-responsive', 'staff-profile-image-small card-img-top', 'tw-ring-1 tw-ring-offset-2 tw-ring-primary-500 tw-mx-1 tw-mt-2.5']); ?>
                                          <div class="card-body">
                                            <br>
                                            <p class="card-text text-white">Darshan Chavda</p>
                                            <h2 class="card-title text-white">110</h2>
                                            <a href="#" class="btn text-white btn-2">2nd</a>
                                          </div>
                                    </div>
                                </div>
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="card card-bg-3"><?php echo staff_profile_image($current_user->staffid, ['img', 'img-responsive', 'staff-profile-image-small card-img-top', 'tw-ring-1 tw-ring-offset-2 tw-ring-primary-500 tw-mx-1 tw-mt-2.5']); ?>
                                          <div class="card-body">
                                            <br>
                                            <p class="card-text text-white">Darshan Chavda</p>
                                            <h2 class="card-title text-white">110</h2>
                                            <a href="#" class="btn text-white btn-3">3rd</a>
                                          </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <br>
                                    <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                        </svg>
                                        <span class="tw-text-neutral-700">
                                            <?php echo _l('top_team'); ?>
                                        </span>
                                    </p>
                                    <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                </div>
                                <div class="col-md-6 top_caller mbot5">
                                    <div class="quick-stats-invoices">
                                       <div class="top_stats_wrapper card-bg-5">
                                          <div class="tw-text-neutral-800 mtop5 tw-flex tw-items-center tw-justify-between">
                                             <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                                                Wolves Q
                                             </div>
                                             <span class="tw-font-semibold tw-text-neutral-600 tw-shrink-0  text-white">1102</span>                  
                                          </div>
                                       </div>
                                    </div>
                                </div>
                                <div class="col-md-6 top_caller mbot5">
                                    <div class="quick-stats-invoices">
                                       <div class="top_stats_wrapper card-bg-6">
                                          <div class="tw-text-neutral-800 mtop5 tw-flex tw-items-center tw-justify-between">
                                             <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                                                 Falcon Fury 
                                             </div>
                                             <span class="tw-font-semibold tw-text-neutral-600 tw-shrink-0  text-white">900</span>                  
                                          </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div> -->
            </div>
            <div class="row tw-mb-2">
                <div class="col-md-6" data-container="left-6">
                    <div class="widget" id="widget-call_chart" data-name="call_chart">
                        <div class="clearfix"></div>
                        <div class="panel_s">
                            <div class="panel-body">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>
                                    <span class="tw-text-neutral-700">
                                        <?php echo _l('top_caller'); ?>
                                    </span>
                                </p>
                                <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="quick-stats-invoices">
                                       <div class="top_stats_wrapper card-bg-1">
                                          <div class="tw-text-neutral-800 mtop5 tw-flex tw-items-center tw-justify-between">
                                             <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                                                <?php 
                                                    if(array_key_exists($call_report_data[0]['ext_num'],$staff_name))
                                                    {
                                                        echo $staff_name[$call_report_data[0]['ext_num']];
                                                    }
                                                    else
                                                    {
                                                        echo $call_report_data[0]['ext_num'];
                                                    }
                                                ?>
                                             </div>
                                             <span class="tw-font-semibold tw-text-neutral-600 tw-shrink-0  text-white"><?php echo $call_report_data[0]['total_call_count']; ?></span>                  
                                          </div>
                                       </div>
                                    </div>
                                </div>
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="quick-stats-invoices">
                                       <div class="top_stats_wrapper card-bg-2">
                                          <div class="tw-text-neutral-800 mtop5 tw-flex tw-items-center tw-justify-between">
                                             <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                                                <?php 
                                                    if(array_key_exists($call_report_data[1]['ext_num'],$staff_name))
                                                    {
                                                        echo $staff_name[$call_report_data[1]['ext_num']];
                                                    }
                                                    else
                                                    {
                                                        echo $call_report_data[1]['ext_num'];
                                                    }
                                                ?>
                                             </div>
                                             <span class="tw-font-semibold tw-text-neutral-600 tw-shrink-0  text-white"><?php echo $call_report_data[1]['total_call_count']; ?></span>                  
                                          </div>
                                       </div>
                                    </div>
                                </div>
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="quick-stats-invoices">
                                       <div class="top_stats_wrapper card-bg-3">
                                          <div class="tw-text-neutral-800 mtop5 tw-flex tw-items-center tw-justify-between">
                                             <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                                                <?php 
                                                    if(array_key_exists($call_report_data[2]['ext_num'],$staff_name))
                                                    {
                                                        echo $staff_name[$call_report_data[2]['ext_num']];
                                                    }
                                                    else
                                                    {
                                                        echo $call_report_data[2]['ext_num'];
                                                    }
                                                ?>
                                             </div>
                                             <span class="tw-font-semibold tw-text-neutral-600 tw-shrink-0  text-white"><?php echo $call_report_data[2]['total_call_count']; ?></span>                  
                                          </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>

                <div class="col-md-6" data-container="left-6">
                    <div class="widget" id="widget-call_chart" data-name="call_chart">
                        <div class="clearfix"></div>
                        <div class="panel_s">
                            <div class="panel-body">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>
                                    <span class="tw-text-neutral-700">
                                        <?php echo _l('top_team'); ?>
                                    </span>
                                </p>
                                <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="quick-stats-invoices">
                                       <div class="top_stats_wrapper card-bg-4">
                                          <div class="tw-text-neutral-800 mtop5 tw-flex tw-items-center tw-justify-between">
                                             <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                                                <?php echo $team_result[0]['team_name']; ?>
                                             </div>
                                             <span class="tw-font-semibold tw-text-neutral-600 tw-shrink-0  text-white"><?php echo $team_result[0]['team_calls']; ?></span>                  
                                          </div>
                                       </div>
                                    </div>
                                </div>
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="quick-stats-invoices">
                                       <div class="top_stats_wrapper card-bg-5">
                                          <div class="tw-text-neutral-800 mtop5 tw-flex tw-items-center tw-justify-between">
                                             <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                                                <?php echo $team_result[1]['team_name']; ?>
                                             </div>
                                             <span class="tw-font-semibold tw-text-neutral-600 tw-shrink-0  text-white"><?php echo $team_result[1]['team_calls']; ?></span>                  
                                          </div>
                                       </div>
                                    </div>
                                </div>
                                <div class="col-md-4 top_caller mbot5">
                                    <div class="quick-stats-invoices">
                                       <div class="top_stats_wrapper card-bg-6">
                                          <div class="tw-text-neutral-800 mtop5 tw-flex tw-items-center tw-justify-between">
                                             <div class="tw-font-medium tw-inline-flex text-neutral-600 tw-items-center text-white">
                                                 <?php echo $team_result[2]['team_name']; ?> 
                                             </div>
                                             <span class="tw-font-semibold tw-text-neutral-600 tw-shrink-0  text-white"><?php echo $team_result[2]['team_calls']; ?></span>                  
                                          </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <div class="row tw-mb-2">
                <div class="col-md-12" data-container="right-6">
                    <div class="widget" id="widget-off_plan_map" data-name="off_plan_map">
                        <div class="clearfix"></div>
                        <div class="panel_s">
                            <div class="panel-body">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>
                                    <span class="tw-text-neutral-700">
                                        <?php echo _l('offplan_map'); ?>
                                    </span>
                                </p>
                                <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                <div class="col-md-12">
                                    <iframe style="height:500px;width:100%;border:0px" target="_blank" loading="lazy" referrerpolicy="same-origin" src="https://www.mapreelly.online/"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- new code added by DC on 22-12-23 end -->


            <div class="row">
                <div class="col-md-8" data-container="left-8">
                    <div class="widget" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('calendar'); ?>">
                          <div class="clearfix"></div>
                          <div class="panel_s">
                           <div class="panel-body">
                            <?php $this->load->view('admin/utilities/calendar_filters'); ?>
                            <div id="calendar"></div>
                          </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
                <div class="col-md-4" data-container="right-4">
                    <div class="widget" id="widget-todos" data-name="<?php echo _l('home_my_to do_items'); ?>">
                        <div class="panel_s todo-panel">
                            <div class="panel-body padding-10">
                                <!-- <div class="widget-dragger"></div> -->
                                <div class="tw-flex tw-justify-between tw-items-center tw-p-1.5">
                                    <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                        </svg>

                                        <span class="tw-text-neutral-700">
                                            <?php echo _l('home_my_todo_items'); ?>
                                        </span>
                                    </p>
                                    <div class="tw-divide-x tw-divide-solid tw-divide-neutral-300 tw-space-x-2">
                                        <a href="<?php echo admin_url('todo'); ?>" class="tw-text-sm tw-mb-0">
                                            <?php echo _l('home_widget_view_all'); ?>
                                        </a>
                                        <a href="#__todo" data-toggle="modal" class="tw-text-sm tw-mb-0 tw-pl-2">
                                            <?php echo _l('new_todo'); ?>
                                        </a>
                                    </div>
                                </div>

                                <hr class="-tw-mx-3 tw-mt-2 tw-mb-6">

                                <?php $total_todos = count($todos); ?>
                                <h4 class="todo-title text-warning tw-text-lg -tw-mt-2">
                                    <i class="fa fa-warning"></i>
                                    <?php echo _l('home_latest_todos'); ?>
                                </h4>
                                <ul class="list-unstyled todo unfinished-todos todos-sortable sortable">
                                    <?php foreach ($todos as $todo) { ?>
                                    <li>
                                        <?php echo form_hidden('todo_order', $todo['item_order']); ?>
                                        <?php echo form_hidden('finished', 0); ?>
                                        <div class="media tw-mt-2">
                                            <div class="media-left no-padding-right">
                                                <div class="dragger todo-dragger"></div>
                                                <div class="checkbox checkbox-default todo-checkbox">
                                                    <input type="checkbox" name="todo_id" value="<?php echo $todo['todoid']; ?>">
                                                    <label></label>
                                                </div>
                                            </div>
                                            <div class="media-body">
                                                <p class="todo-description read-more no-padding-left"
                                                    data-todo-description="<?php echo $todo['todoid']; ?>">
                                                    <?php echo $todo['description']; ?>
                                                </p>
                                                <a href="#" onclick="delete_todo_item(this,<?php echo $todo['todoid']; ?>); return false;"
                                                    class="pull-right text-muted">
                                                    <i class="fa fa-remove"></i>
                                                </a>
                                                <a href="#" onclick="edit_todo_item(<?php echo $todo['todoid']; ?>); return false;"
                                                    class="pull-right text-muted mright5">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <span class="todo-date tw-text-sm tw-text-neutral-500">
                                                    <?php echo $todo['dateadded']; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                    <?php } ?>
                                    <li class="padding no-todos ui-state-disabled <?php if ($total_todos > 0) {
                                echo 'hide';
                            } ?>"><?php echo _l('home_no_latest_todos'); ?></li>
                                        </ul>
                                        <?php $total_finished_todos = count($todos_finished); ?>
                                        <h4 class="todo-title text-success tw-mt-4 tw-text-lg tw-mb-2">
                                            <i class="fa fa-check"></i>
                                            <?php echo _l('home_latest_finished_todos'); ?>
                                        </h4>
                                        <ul class="list-unstyled todo finished-todos todos-sortable sortable">
                                            <?php foreach ($todos_finished as $todo_finished) { ?>
                                            <li>
                                                <?php echo form_hidden('todo_order', $todo_finished['item_order']); ?>
                                                <?php echo form_hidden('finished', 1); ?>
                                                <div class="media tw-mt-2">
                                                    <div class="media-left no-padding-right">
                                                        <div class="dragger todo-dragger"></div>
                                                        <div class="checkbox checkbox-default todo-checkbox">
                                                            <input type="checkbox" value="<?php echo $todo_finished['todoid']; ?>" name="todo_id"
                                                                checked>
                                                            <label></label>
                                                        </div>
                                                    </div>
                                                    <div class="media-body">
                                                        <p class="todo-description read-more line-throught no-padding-left">
                                                            <?php echo $todo_finished['description']; ?>
                                                        </p>
                                                        <a href="#"
                                                            onclick="delete_todo_item(this,<?php echo $todo_finished['todoid']; ?>); return false;"
                                                            class="pull-right text-muted"><i class="fa fa-remove"></i></a>
                                                        <a href="#" onclick="edit_todo_item(<?php echo $todo_finished['todoid']; ?>); return false;"
                                                            class="pull-right text-muted mright5">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>
                                                        <span class="todo-date todo-date-finished tw-text-sm tw-text-neutral-500">
                                                            <?php echo $todo_finished['datefinished']; ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </li>
                                            <?php } ?>
                                            <li class="padding no-todos ui-state-disabled <?php if ($total_finished_todos > 0) {
                                echo 'hide';
                            } ?>"><?php echo _l('home_no_finished_todos_found'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <?php $this->load->view('admin/todos/_todo.php'); ?>
                    </div>
                    <!-- <div class="widget" id="widget-staff_overview">
                        <div class="clearfix"></div>
                        <div class="panel_s">
                            <div class="panel-body">
                                <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                        </svg>
                                        <span class="tw-text-neutral-700">
                                            <?php echo _l('top_team'); ?>
                                        </span>
                                    </p>
                                    <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                                <div class="col-md-4">
                                    <p class="text-center"><i class="fa fa-phone" style="font-size:20px;color:#3498db;"></i> </p>
                                    <h4 class="text-center">(<?php echo $total_calls; ?>)<br>Today's <br>Calls</h4>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-center"><i class="fa fa-user" style="font-size:20px;color:#168200;"></i> </p>
                                    <h4 class="text-center">(<?php echo $i_calls; ?>)<br>Interested Clients</h4>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-center"><i class="fa fa-list" style="font-size:20px;color:#f00914;"></i> </p>
                                    <h4 class="text-center">(<?php echo $total_masking_data; ?>)<br>Remaining Call Data</h4>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<script>
app.calendarIDs = '<?php echo json_encode($google_ids_calendars); ?>';
</script>
<?php init_tail(); ?>
<?php //$this->load->view('admin/utilities/calendar_template'); ?>
<?php $this->load->view('admin/dashboard/dashboard_js'); ?>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<?php if(!is_admin()){ ?>
<script type="text/javascript">
    var options = {
          series: [{
          name: 'Confirmation Of Interest',
          data: <?php echo json_encode($confirmation_array); ?>
        }, {
          name: 'Reminder',
          data: <?php echo json_encode($reminder_array); ?>
        }, {
          name: 'Arranging Meeting',
          data: <?php echo json_encode($meeting_array); ?>
        }],
          chart: {
          type: 'bar',
          height: 350
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded'
          },
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          show: true,
          width: 2,
          colors: ['transparent']
        },
        xaxis: {
          categories: <?php echo json_encode($date_array); ?>,
        },
        yaxis: {
          title: {
            text: 'Contacts'
          }
        },
        fill: {
          opacity: 1
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + " Contacts"
            }
          }
        }
        };

    var chart = new ApexCharts(document.querySelector("#call_performance_chart"), options);
    chart.render();

    // var options_2 = {
    //   series: [
    //   {
    //     name: "Funnel Series",
    //     data: [171, 129, 18, 3, 1, 1],
    //   },
    // ],
    //   chart: {
    //   type: 'bar',
    //   height: 350,
    // },
    // plotOptions: {
    //   bar: {
    //     borderRadius: 0,
    //     horizontal: true,
    //     barHeight: '80%',
    //     isFunnel: true,
    //   },
    // },
    // dataLabels: {
    //   enabled: true,
    //   formatter: function (val, opt) {
    //     return opt.w.globals.labels[opt.dataPointIndex] + ':  ' + val
    //   },
    //   dropShadow: {
    //     enabled: true,
    //   },
    // },
    // xaxis: {
    //   categories: [
    //     'Confirmation Of Interest',
    //     'Reminder',
    //     'Arranging Meeting',
    //     'Having A Meeting',
    //     'Decision',
    //     'Signature/Closing'
    //   ],
    // },
    // legend: {
    //   show: false,
    // },
    // };

    // var chart_2 = new ApexCharts(document.querySelector("#agent_funnel_chart"), options_2);
    // chart_2.render();


    var options_3 = {
          series: <?php echo json_encode($sources_funnels); ?>,
          chart: {
          type: 'bar',
          height: 350,
          stacked: true,
        },
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              total: {
                enabled: true,
                offsetX: 0,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        title: {
          text: 'Sales Funnel'
        },
        xaxis: {
          categories: ['Confirmation Of Interest','Reminder', 'Arranging Meeting', 'Having A Meeting', 'Scheduled a videomeeting','Had videomeeting','Decision'],
          labels: {
            formatter: function (val) {
              return val
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

        var chart_3 = new ApexCharts(document.querySelector("#agent_funnel_chart"), options_3);
        chart_3.render();


</script>
<?php } ?>
<?php if(is_admin()){ ?>
<script>
    $(function(){
        get_chart_data();
    });
    
    function handle_sales_change()
    {
        var val = $("#sales_range").val();
        
        if(val == "period")
        {
            if($(".period").hasClass("hide"))
            {
                $(".period").removeClass("hide");
            }

            if($("#period-from").val() != "" && $("#period-to").val() != "")
            {
                get_chart_data();
            }
        }
        else
        {
            if(!$(".period").hasClass("hide"))
            {
                $(".period").addClass("hide");
            }
            get_chart_data();
        }
    }
    
    function get_chart_data()
    {
        var _sales_range = $("#sales_range").val();
        var _period_from = $("#period-from").val();
        var _period_to   = $("#period-to").val();
        
        $.get(admin_url + 'dashboard/get_points_data/?sales_range='+_sales_range+'&period_from='+_period_from+'&period_to='+_period_to).done(function(response) {
           response = JSON.parse(response);
           if(response.errcode == 0)
           {
                var options = {
                  series: [{
                  data: response.points
                }],
                  chart: {
                  height: 450,
                  type: 'bar',
                  events: {
                    click: function(chart, w, e) {
                      // console.log(chart, w, e)
                    }
                  }
                },
                // colors: colors,
                plotOptions: {
                  bar: {
                    columnWidth: '45%',
                    distributed: true,
                    borderRadius: 0,
                    horizontal: false,
                  },
                },
                dataLabels: {
                    enabled: true,
                    offsetX: 0,
                    offsetY: 0,
                    style: {
                      fontSize: '14px',
                      fontWeight: 900
                    }
                },
                legend: {
                  show: false
                },
                xaxis: {
                  categories: response.users,
                  labels: {
                    style: {
                    //   colors: colors,
                      fontSize: '12px'
                    }
                  }
                }
                };
                
                $("#sales_forcasting").html('');    
                var chart = new ApexCharts(document.querySelector("#sales_forcasting"), options);
                chart.render();
           }
       });
    }
</script>
<?php } ?>
</body>

</html>