<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget" id="widget-<?php echo create_widget_id(); ?>" data-name="Source Funnel">
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix"></div>

            <div class="panel_s sales_bar_Chart">
                <div class="panel-body padding-10" style="height:auto; min-height:480px;">
                    <div class="widget-dragger"></div>
                    <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                            <!-- List Item 1 -->
                            <path d="M4 6h16" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="3" cy="6" r="1" stroke="currentColor" stroke-width="1.5" fill="none" />

                            <!-- List Item 2 -->
                            <path d="M4 12h16" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="3" cy="12" r="1" stroke="currentColor" stroke-width="1.5" fill="none" />

                            <!-- List Item 3 -->
                            <path d="M4 18h16" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="3" cy="18" r="1" stroke="currentColor" stroke-width="1.5" fill="none" />
                        </svg>

                        <span class="tw-text-neutral-700">
                            <?php echo 'Source Funnel'; ?>
                        </span>
                    </p>
                    <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">

                    <!-- Date Filter Section -->
                    <div class="row mbot15">
                        <div class="col-md-3">
                            <select name="funnel_datetype" id="funnel_datetype" class="selectpicker form-control"
                                data-width="100%">
                                <option value="lastcontact" selected>Last Contacted</option>
                                <option value="dateadded">Created Date</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <?php echo render_date_input('funnel_periodfrom', '', '', ['placeholder' => 'Start Date']); ?>
                        </div>
                        <div class="col-md-3">
                            <?php echo render_date_input('funnel_periodto', '', '', ['placeholder' => 'End Date']); ?>
                        </div>
                        <div class="col-md-3">

                            <div>
                                <button type="button" class="btn btn-primary" onclick="refresh_funnel_chart();">
                                    <i class="fa fa-filter"></i> Apply Filter
                                </button>
                                <button type="button" class="btn btn-default" onclick="clear_funnel_filters();">
                                    <i class="fa fa-times"></i> Clear
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="agent_funnel_chart_admin"></div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>