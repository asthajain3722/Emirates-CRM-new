<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <!-- <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                    </div>
                </div>
            </div>
        </div> -->
        <h4 class="tw-mt-0 tw-font-semibold tw-text-lg"><?php echo _l('leads_report'); ?></h4>

        <!-- Leads Funnel and Overview Row -->
        <div class="row">
            <div class="col-md-6">
                <div class="panel_s">
                    <div class="panel-body" style="height:auto; max-height:480px;">
                        <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" fill="none" />
                                <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.5" fill="none" />
                                <path d="M12 3a9 9 0 0 0-9 9h9z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="tw-text-neutral-700">Leads Funnel</span>
                        </p>
                        <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">

                        <!-- Filter Section -->
                        <div class="row g-0" style="row-gap: 0;">
                            <div class="col-md-3">
                                <select name="report_pie_team" id="report_pie_team" class="selectpicker form-control"
                                    data-width="100%" data-live-search="true">
                                    <option value="">All Teams</option>
                                    <?php foreach ($teams as $team) { ?>
                                        <option value="<?php echo $team['team_id']; ?>"><?php echo $team['team_name']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3" style="padding-left: 2px;">
                                <select name="report_pie_agent" id="report_pie_agent"
                                    class="selectpicker form-control"
                                    data-width="100%"
                                    data-live-search="true">

                                    <option value="">All Agents</option>

                                    <?php
                                    // Exclude staff ID 1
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
                            <div class="col-md-2" style="padding-right:8px; padding-left: 2px;">
                                <?php echo render_date_input('report_pie_periodfrom', '', '', ['placeholder' => 'Start Date']); ?>
                            </div>
                            <div class="col-md-2 " style="padding-right:10px; padding-left: 8px; min-width: 150px;">
                                <?php echo render_date_input('report_pie_periodto', '', '', ['placeholder' => 'End Date']); ?>
                            </div>

                            <div class="col-md-auto">
                                <button type="button" class="btn btn-primary btn-sm"
                                    onclick="refresh_report_pie_chart();"><i class="fa fa-filter"></i></button>
                                <button type="button" class="btn btn-default btn-sm"
                                    onclick="clear_report_pie_filters();"><i class="fa fa-times"></i> Clear</button>
                            </div>
                        </div>

                        <div style="max-height:330px;" id="report_leads_funnel_pie_chart"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="clearfix"></div>
                <div class="panel_s counter_chart">
                    <div class="panel-body" style="height:auto; min-height:480px;overflow-y: auto;">
                        <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                                <!-- Outer Circle for user icon -->
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" fill="none" />
                                <!-- User Head -->
                                <circle cx="12" cy="9" r="2" stroke="currentColor" stroke-width="1.5" fill="none" />
                                <!-- User Body -->
                                <path d="M9 16c0-1.5 1.5-2 3-2s3 .5 3 2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                            <span class="tw-text-neutral-700">
                                <?php echo 'Leads Overview'; ?>
                            </span>
                        </p>
                        <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                        <div class="row">
                            <?php
                            // Define card CSS classes for variety (cycle through them)
                            $card_classes = ['coi_s', 'am_s', 'hm_s', 'sv_s', 'sfv_s', 'ssv_s', 'hmm_s'];
                            $class_index = 0;

                            foreach ($contact_counts as $status):
                                $partial_link = is_admin() ? 'leads?status=' . $status['id'] : 'contact_cards?status=' . $status['id'];
                                $card_class = $card_classes[$class_index % count($card_classes)];
                                $class_index++;
                                ?>
                                <a target="_blank" href="<?php echo admin_url() . $partial_link; ?>">
                                    <div class="card <?php echo $card_class; ?>">
                                        <h1><?php echo $status['count']; ?></h1>
                                        <p><?php echo htmlspecialchars($status['name']); ?></p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="row"></div>
        <!-- <div class="col-md-12">
                <div class="tw-flex tw-items-center tw-space-x-4 tw-mb-4">
                    <a href="<?php echo admin_url('reports/leads?type=staff'); ?>" class="btn btn-success">
                        <?php echo _l('switch_to_general_report'); ?>
                    </a>
                    <p class="text-info inline-block" data-placement="bottom" data-toggle="tooltip"
                        data-title="<?php echo _l('leads_report_converted_notice'); ?>">
                        <i class="fa-regular fa-circle-question fa-lg"></i>
                    </p>
                </div>
            </div> -->
        <!-- <div class="col-md-6 animated fadeIn">
                <div class="panel_s">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo _l('report_this_week_leads_conversions'); ?></h3>
                    </div>
                    <div class="panel-body">
                        <canvas class="leads-this-week" height="150" id="leads-this-week"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animated fadeIn">
                <div class="panel_s">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo _l('report_leads_sources_conversions'); ?></h3>
                    </div>
                    <div class="panel-body">
                        <canvas class="leads-sources-report" height="150" id="leads-sources-report"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-12 animated fadeIn">
                <div class="panel_s">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo _l('report_leads_monthly_conversions'); ?></h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-3">
                                <?php
                                echo '<select name="month" class="selectpicker" data-none-selected-text="' . _l('dropdown_non_selected_tex') . '">' . PHP_EOL;
                                for ($m = 1; $m <= 12; $m++) {
                                    $_selected = '';
                                    if ($m == date('m')) {
                                        $_selected = ' selected';
                                    }
                                    echo '  <option value="' . $m . '"' . $_selected . '>' . _l(date('F', mktime(0, 0, 0, $m, 1))) . '</option>' . PHP_EOL;
                                }
                                echo '</select>' . PHP_EOL;
                                ?>
                            </div>
                        </div>
                        <div class="relative" style="max-height:400px;">
                            <canvas class="leads-monthly chart mtop20" id="leads-monthly" height="400"></canvas>
                        </div>
                    </div>
                </div>
            </div> -->
    </div>
</div>
</div>
<?php init_tail(); ?>
<script>
    var MonthlyLeadsChart;
    $(function () {
        $.get(admin_url + 'reports/leads_monthly_report/' + $('select[name="month"]').val(), function (response) {
            var ctx = $('#leads-monthly').get(0).getContext('2d');
            MonthlyLeadsChart = new Chart(ctx, {
                'type': 'bar',
                data: response,
                options: {
                    responsive: true,
                    legend: {
                        display: false,
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                            }
                        }]
                    },
                },
            });
        }, 'json');
        $('select[name="month"]').on('change', function () {
            MonthlyLeadsChart.destroy();
            $.get(admin_url + 'reports/leads_monthly_report/' + $('select[name="month"]').val(), function (
                response) {
                var ctx = $('#leads-monthly').get(0).getContext('2d');
                MonthlyLeadsChart = new Chart(ctx, {
                    'type': 'bar',
                    data: response,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: {
                            display: false,
                        },
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true,
                                }
                            }]
                        },
                    },
                });
            }, 'json');
        });

        new Chart($("#leads-this-week"), {
            type: 'pie',
            data: <?php echo $leads_this_week_report; ?>,
            option: {
                responsive: true
            }
        });

        new Chart($('#leads-sources-report'), {
            type: 'bar',
            data: <?php echo $leads_sources_report; ?>,
            options: {
                responsive: true,
                legend: {
                    display: false,
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                        }
                    }]
                },
            },
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script type="text/javascript">
    // Teams-Agent client-side filtering
    var teams_members_map = <?php echo json_encode($teams_members_map); ?>;

    function filterAgentsByTeam(teamSelectId, agentSelectId) {
        var team_id = $(teamSelectId).val();
        var $agentSelect = $(agentSelectId);

        $agentSelect.find('option').show();

        if (team_id && teams_members_map[team_id]) {
            var members = teams_members_map[team_id];
            $agentSelect.find('option').each(function () {
                var val = $(this).val();
                if (val !== '' && members.indexOf(val) === -1) {
                    $(this).hide();
                }
            });
            var currentVal = $agentSelect.val();
            if (currentVal && members.indexOf(currentVal) === -1) {
                $agentSelect.selectpicker('val', '');
            }
        }
        $agentSelect.selectpicker('refresh');
    }

    $('#report_pie_team').on('changed.bs.select', function () { filterAgentsByTeam('#report_pie_team', '#report_pie_agent'); });

    // Leads Pie Chart
    var report_leads_pie_funnels = {
        series: [<?php echo implode(', ', array_column($contact_counts, 'count')); ?>],
        chart: { height: 330, type: 'donut' },
        colors: [<?php echo implode(', ', array_map(function ($s) {
            return "'" . $s['color'] . "'";
        }, $contact_counts)); ?>],
        labels: [<?php echo implode(', ', array_map(function ($s) {
            return "'" . addslashes($s['name']) . "'";
        }, $contact_counts)); ?>],
        plotOptions: { pie: { startAngle: -90, endAngle: 270 } },
        dataLabels: { enabled: false },
        fill: {},
        legend: {
            formatter: function (val, opts) {
                return val + " - " + opts.w.globals.series[opts.seriesIndex]
            }
        },
        title: { text: '' },
        responsive: [{ breakpoint: 480, options: { chart: { width: 200 }, legend: { position: 'bottom' } } }]
    };

    var _report_leads_pie_funnels;
    var leadsPieTotal = report_leads_pie_funnels.series.reduce(function (a, b) { return a + b; }, 0);
    if (leadsPieTotal === 0) {
        $('#report_leads_funnel_pie_chart').html('<div class="text-center mtop50"><i class="fa fa-info-circle fa-3x text-muted"></i><p class="mtop15 text-muted">No leads data available</p></div>');
    } else {
        _report_leads_pie_funnels = new ApexCharts(document.querySelector("#report_leads_funnel_pie_chart"), report_leads_pie_funnels);
        _report_leads_pie_funnels.render();
    }

    function refresh_report_pie_chart() {
        var date_from = $('#report_pie_periodfrom').val();
        var date_to = $('#report_pie_periodto').val();
        var team_id = $('#report_pie_team').val();
        var agent_id = $('#report_pie_agent').val();

        if (!date_from && !date_to && !team_id && !agent_id) {
            alert_float('warning', 'Please select at least one filter');
            return;
        }

        $.ajax({
            url: admin_url + 'reports/get_leads_report_pie_chart_data',
            type: 'GET',
            data: { date_from: date_from, date_to: date_to, date_type: 'lastcontact', team_id: team_id, agent_id: agent_id },
            beforeSend: function () {
                $('#report_leads_funnel_pie_chart').html('<div class="text-center mtop50"><i class="fa fa-spinner fa-pulse fa-3x"></i></div>');
            },
            success: function (response) {
                response = JSON.parse(response);
                if (response.success) {
                    if (!response.has_data) {
                        $('#report_leads_funnel_pie_chart').html('<div class="text-center mtop50"><i class="fa fa-info-circle fa-3x text-muted"></i><p class="mtop15 text-muted">No leads found for the selected filters</p></div>');
                        return;
                    }
                    if (_report_leads_pie_funnels && _report_leads_pie_funnels.destroy) {
                        _report_leads_pie_funnels.destroy();
                    }
                    var series = response.contact_counts.map(function (c) { return c.count; });
                    var colors = response.contact_counts.map(function (c) { return c.color; });
                    var labels = response.contact_counts.map(function (c) { return c.name; });
                    var opts = {
                        series: series, chart: { height: 330, type: 'donut' }, colors: colors, labels: labels,
                        plotOptions: { pie: { startAngle: -90, endAngle: 270 } },
                        dataLabels: { enabled: false }, fill: {},
                        legend: { formatter: function (val, o) { return val + " - " + o.w.globals.series[o.seriesIndex] } },
                        title: { text: '' },
                        responsive: [{ breakpoint: 480, options: { chart: { width: 200 }, legend: { position: 'bottom' } } }]
                    };
                    _report_leads_pie_funnels = new ApexCharts(document.querySelector("#report_leads_funnel_pie_chart"), opts);
                    _report_leads_pie_funnels.render();
                } else {
                    alert_float('danger', response.message || 'Failed to load data');
                    reset_report_pie_chart_to_default();
                }
            },
            error: function () {
                alert_float('danger', 'An error occurred while fetching data');
                reset_report_pie_chart_to_default();
            }
        });
    }

    function reset_report_pie_chart_to_default() {
        $('#report_pie_periodfrom').val('');
        $('#report_pie_periodto').val('');
        $('#report_pie_team').selectpicker('val', '');
        $('#report_pie_agent').selectpicker('val', '');
        $('#report_leads_funnel_pie_chart').html('');
        var leadsPieTotal = report_leads_pie_funnels.series.reduce(function (a, b) { return a + b; }, 0);
        if (leadsPieTotal === 0) {
            $('#report_leads_funnel_pie_chart').html('<div class="text-center mtop50"><i class="fa fa-info-circle fa-3x text-muted"></i><p class="mtop15 text-muted">No leads data available</p></div>');
        } else {
            _report_leads_pie_funnels = new ApexCharts(document.querySelector("#report_leads_funnel_pie_chart"), report_leads_pie_funnels);
            _report_leads_pie_funnels.render();
        }
    }

    function clear_report_pie_filters() {
        reset_report_pie_chart_to_default();
    }
</script>
</body>

</html>