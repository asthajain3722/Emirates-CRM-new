<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget" id="widget-<?php echo create_widget_id(); ?>" data-name="Leads Funnel">
    <div class="row">
        <div class="col-md-12">

            <div class="clearfix"></div>

            <div class="panel_s sales_pie_chart">
                <div class="panel-body padding-10" style="height:auto; max-height:700px;">
                    <div class="widget-dragger"></div>
                    <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                            <!-- Outer Circle for Donut Chart -->
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" fill="none" />

                            <!-- Inner Circle (Hole) -->
                            <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.5" fill="none" />

                            <!-- Donut Slice 1 -->
                            <path d="M12 3a9 9 0 0 0-9 9h9z" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <span class="tw-text-neutral-700">
                            <?php echo 'Leads Funnel'; ?>
                        </span>
                    </p>
                    <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">

                    <!-- Filter Section -->
                    <div class="row  tw-px-4  md:tw-flex" style="gap: 10px;">
                        <div class="tw-hidden">
                            <select name="pie_datetype hidden" id="pie_datetype" class="selectpicker form-control"
                                data-width="100%">
                                <option value="lastcontact">Last Contacted</option>
                                <option value="dateadded" selected>Created Date</option>
                            </select>
                        </div>
                        <div class="col-md-3 tw-mb-3" style=" padding-right: 0; padding-left: 0;">
                            <select name="pie_team" id="pie_team" class="selectpicker form-control" data-width="100%"
                                data-live-search="true">
                                <option value="">All Teams</option>
                                <?php foreach ($teams as $team) { ?>
                                    <option value="<?php echo $team['team_id']; ?>">
                                        <?php echo $team['team_name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-3 tw-mb-3" style=" padding-right: 0; padding-left: 0;">
                            <select name="pie_agent" id="pie_agent" class="selectpicker form-control" data-width="100%"
                                data-live-search="true">
                                <option value="">All Agents</option>
                                <?php
                                // Filter out staff with ID 1
                                $filtered_staff = array_filter($staff, function ($member) {
                                    return $member['staffid'] != 1;
                                });

                                foreach ($filtered_staff as $member) { ?>
                                    <option value="<?php echo $member['staffid']; ?>">
                                        <?php echo $member['firstname'] . ' ' . $member['lastname']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>


                        <div class="col-md-2 " style=" padding-right: 0; padding-left: 0;">
                            <?php echo render_date_input('pie_periodfrom', '', '', ['placeholder' => 'Start']); ?>
                        </div>
                        <div class="col-md-2 " style=" padding-right: 0; padding-left: 0;">
                            <?php echo render_date_input('pie_periodto', '', '', ['placeholder' => 'End']); ?>
                        </div>
                        <div class="col-md-2 tw-flex tw-items-start "
                            style="justify-content: end;padding-right:0;padding-left: 0px;">
                            <button type="button" class="btn btn-primary btn-sm tw-mr-1" onclick="refresh_pie_chart();">
                                <i class="fa fa-filter"></i>
                            </button>
                            <button type="button" class="btn btn-default btn-sm " onclick="clear_pie_filters();">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>
                    </div>



                    <div class="text-center" style="max-height:330px;" id="agent_funnel_pie_chart"></div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>