<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script type="text/javascript">
    var weekly_payments_statistics;
    var monthly_payments_statistics;
    var user_dashboard_visibility = <?php echo $user_dashboard_visibility; ?>;
    $(function () {
        $("[data-container]").sortable({
            connectWith: "[data-container]",
            helper: 'clone',
            handle: '.widget-dragger',
            tolerance: 'pointer',
            forcePlaceholderSize: true,
            placeholder: 'placeholder-dashboard-widgets',
            start: function (event, ui) {
                $("body,#wrapper").addClass('noscroll');
                $('body').find('[data-container]').css('min-height', '20px');
            },
            stop: function (event, ui) {
                $("body,#wrapper").removeClass('noscroll');
                $('body').find('[data-container]').removeAttr('style');
            },
            update: function (event, ui) {
                if (this === ui.item.parent()[0]) {
                    var data = {};
                    $.each($("[data-container]"), function () {
                        var cId = $(this).attr('data-container');
                        data[cId] = $(this).sortable('toArray');
                        if (data[cId].length == 0) {
                            data[cId] = 'empty';
                        }
                    });
                    $.post(admin_url + 'staff/save_dashboard_widgets_order', data, "json");
                }
            }
        });

        // Read more for dashboard todo items
        $('.read-more').readmore({
            collapsedHeight: 150,
            moreLink: "<a href=\"#\"><?php echo _l('read_more'); ?></a>",
            lessLink: "<a href=\"#\"><?php echo _l('show_less'); ?></a>",
        });

        $('body').on('click', '#viewWidgetableArea', function (e) {
            e.preventDefault();

            if (!$(this).hasClass('preview')) {
                $(this).html("<?php echo _l('hide_widgetable_area'); ?>");
                $('[data-container]').append(
                    '<div class="placeholder-dashboard-widgets pl-preview"></div>');
            } else {
                $(this).html("<?php echo _l('view_widgetable_area'); ?>");
                $('[data-container]').find('.pl-preview').remove();
            }

            $('[data-container]').toggleClass('preview-widgets');
            $(this).toggleClass('preview');
        });

        var $widgets = $('.widget');
        var widgetsOptionsHTML = '';
        widgetsOptionsHTML += '<div id="dashboard-options">';
        widgetsOptionsHTML +=
            "<div class=\"tw-flex tw-space-x-4 tw-items-center\"><h4 class='tw-font-medium tw-text-neutral-600 tw-text-lg'><i class='fa-regular fa-circle-question' data-toggle='tooltip' data-placement=\"bottom\" data-title=\"<?php echo _l('widgets_visibility_help_text'); ?>\"></i> <?php echo _l('widgets'); ?></h4><a href=\"<?php echo admin_url('staff/reset_dashboard'); ?>\" class=\"tw-text-sm\"><?php echo _l('reset_dashboard'); ?></a>";

        widgetsOptionsHTML +=
            ' <a href=\"#\" id="viewWidgetableArea" class=\"tw-text-sm\"><?php echo _l('view_widgetable_area'); ?></a></div>';

        $.each($widgets, function () {
            var widget = $(this);
            var widgetOptionsHTML = '';
            if (widget.data('name') && widget.html().trim().length > 0) {
                widgetOptionsHTML += '<div class="checkbox">';
                var wID = widget.attr('id');
                wID = wID.split('widget-');
                wID = wID[wID.length - 1];
                var checked = ' ';
                var db_result = $.grep(user_dashboard_visibility, function (e) {
                    return e.id == wID;
                });
                if (db_result.length >= 0) {
                    // no options saved or really visible
                    if (typeof (db_result[0]) == 'undefined' || db_result[0]['visible'] == 1) {
                        checked = ' checked ';
                    }
                }
                widgetOptionsHTML += '<input type="checkbox" class="widget-visibility" value="' + wID +
                    '"' + checked + 'id="widget_option_' + wID + '" name="dashboard_widgets[' + wID + ']">';
                widgetOptionsHTML += '<label for="widget_option_' + wID + '">' + widget.data('name') +
                    '</label>';
                widgetOptionsHTML += '</div>';
            }
            widgetsOptionsHTML += widgetOptionsHTML;
        });

        $('.screen-options-area').append(widgetsOptionsHTML);
        $('body').find('#dashboard-options input.widget-visibility').on('change', function () {
            if ($(this).prop('checked') == false) {
                $('#widget-' + $(this).val()).addClass('hide');
            } else {
                $('#widget-' + $(this).val()).removeClass('hide');
            }

            var data = {};
            var options = $('#dashboard-options input[type="checkbox"]').map(function () {
                return {
                    id: this.value,
                    visible: this.checked ? 1 : 0
                };
            }).get();

            data.widgets = options;
            /*
                    if (typeof(csrfData) !== 'undefined') {
                        data[csrfData['token_name']] = csrfData['hash'];
                    }
            */
            $.post(admin_url + 'staff/save_dashboard_widgets_visibility', data).fail(function (data) {
                // Demo usage, prevent multiple alerts
                if ($('body').find('.float-alert').length == 0) {
                    alert_float('danger', data.responseText);
                }
            });
        });

        var tickets_chart_departments = $('#tickets-awaiting-reply-by-department');
        var tickets_chart_status = $('#tickets-awaiting-reply-by-status');
        var leads_chart = $('#leads_status_stats');
        var projects_chart = $('#projects_status_stats');

        if (tickets_chart_departments.length > 0) {
            // Tickets awaiting reply by department chart
            var tickets_dep_chart = new Chart(tickets_chart_departments, {
                type: 'doughnut',
                data: <?php echo $tickets_awaiting_reply_by_department; ?>,
            });
        }
        if (tickets_chart_status.length > 0) {
            // Tickets awaiting reply by department chart
            new Chart(tickets_chart_status, {
                type: 'doughnut',
                data: <?php echo $tickets_reply_by_status; ?>,
                options: {
                    onClick: function (evt) {
                        onChartClickRedirect(evt, this);
                    }
                },
            });
        }
        if (leads_chart.length > 0) {
            // Leads overview status
            var leads_status_chart = new Chart(leads_chart, {
                type: 'doughnut',
                data: <?php echo $leads_status_stats; ?>,
                options: {
                    maintainAspectRatio: false,
                    onClick: function (evt) {
                        onChartClickRedirect(evt, this);
                    }
                }
            });

            // Global variable to access the chart
            window.leads_status_chart = leads_status_chart;
        }
        if (projects_chart.length > 0) {
            // Projects statuses
            new Chart(projects_chart, {
                type: 'doughnut',
                data: <?php echo $projects_status_stats; ?>,
                options: {
                    maintainAspectRatio: false,
                    onClick: function (evt) {
                        onChartClickRedirect(evt, this);
                    }
                }
            });
        }

        if ($(window).width() < 500) {
            // Fix for small devices weekly payment statistics
            $('#payment-statistics').attr('height', '250');
        }

        fix_user_data_widget_tabs();
        $(window).on('resize', function () {
            $('.horizontal-scrollable-tabs ul.nav-tabs-horizontal').removeAttr('style');
            fix_user_data_widget_tabs();
        });
        // Payments statistics
        init_weekly_payment_statistics(<?php echo $weekly_payment_stats; ?>);

        $('select[name="currency"]').on('change', function () {
            let $activeChart = $('#Payment-chart-name').data('active-chart');

            if (typeof (weekly_payments_statistics) !== 'undefined') {
                weekly_payments_statistics.destroy();
            }

            if (typeof (monthly_payments_statistics) !== 'undefined') {
                monthly_payments_statistics.destroy();
            }

            if ($activeChart == 'weekly') {
                init_weekly_payment_statistics();
            } else if ($activeChart == 'monthly') {
                init_monthly_payment_statistics();
            }

        });
    });

    function fix_user_data_widget_tabs() {
        if ((app.browser != 'firefox' &&
            isRTL == 'false' && is_mobile()) || (app.browser == 'firefox' &&
                isRTL == 'false' && is_mobile())) {
            $('.horizontal-scrollable-tabs ul.nav-tabs-horizontal').css('margin-bottom', '26px');
        }
    }

    function init_weekly_payment_statistics(data) {
        if ($('#payment-statistics').length > 0) {

            if (typeof (weekly_payments_statistics) !== 'undefined') {
                weekly_payments_statistics.destroy();
            }
            if (typeof (data) == 'undefined') {
                var currency = $('select[name="currency"]').val();
                $.get(admin_url + 'dashboard/weekly_payments_statistics/' + currency, function (response) {
                    weekly_payments_statistics = new Chart($('#payment-statistics'), {
                        type: 'bar',
                        data: response,
                        options: {
                            responsive: true,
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
            } else {
                weekly_payments_statistics = new Chart($('#payment-statistics'), {
                    type: 'bar',
                    data: data,
                    options: {
                        responsive: true,
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true,
                                }
                            }]
                        },
                    },
                });
            }

        }
    }

    function init_monthly_payment_statistics() {
        if ($('#payment-statistics').length > 0) {

            if (typeof (monthly_payments_statistics) !== 'undefined') {
                monthly_payments_statistics.destroy();
            }

            var currency = $('select[name="currency"]').val();
            $.get(admin_url + 'dashboard/monthly_payments_statistics/' + currency, function (response) {
                monthly_payments_statistics = new Chart($('#payment-statistics'), {
                    type: 'bar',
                    data: response,
                    options: {
                        responsive: true,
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
        }
    }

    function update_payment_statistics(el) {
        let type = $(el).data('type');
        let $chartNameWrapper = $('#Payment-chart-name');
        $chartNameWrapper.data('active-chart', type);
        $chartNameWrapper.text($(el).text());

        if (typeof (weekly_payments_statistics) !== 'undefined') {
            weekly_payments_statistics.destroy();
        }

        if (typeof (monthly_payments_statistics) !== 'undefined') {
            monthly_payments_statistics.destroy();
        }

        console.log(type);

        if (type == 'weekly') {
            init_weekly_payment_statistics();
        } else if (type == 'monthly') {
            init_monthly_payment_statistics();
        }

    }

    function update_tickets_report_table(el) {
        var $el = $(el);
        var type = $el.data('type')
        $('#tickets-report-mode-name').text($el.text())

        $('#tickets-report-table-wrapper').load(admin_url + 'dashboard/ticket_widget/' + type, function (data) {
            $('.table-ticket-reports').dataTable().fnDestroy()
            initDataTableInline('.table-ticket-reports')
        });
        return false
    }

    // Function to refresh leads status chart with filters
    function refresh_leads_chart() {
        var date_from = $('#leads_periodfrom').val();
        var date_to = $('#leads_periodto').val();
        var date_type = $('#leads_datetype').val();
        var team_id = $('#leads_team').val();
        var agent_id = $('#leads_agent').val();

        // Validate: At least one filter must be selected
        if (!date_from && !date_to && !team_id && !agent_id) {
            alert_float('warning', 'Please select at least one filter');
            return;
        }

        $.ajax({
            url: admin_url + 'dashboard/get_leads_status_data',
            type: 'GET',
            data: {
                date_from: date_from,
                date_to: date_to,
                date_type: date_type,
                team_id: team_id,
                agent_id: agent_id
            },
            beforeSend: function () {
                $('#leads_status_stats_wrapper').html('<div class="text-center mtop50"><i class="fa fa-spinner fa-pulse fa-3x"></i></div>');
            },
            success: function (response) {
                response = JSON.parse(response);
                if (response.success) {
                    // Check if no data found
                    if (!response.has_data) {
                        $('#leads_status_stats_wrapper').html('<div class="text-center mtop50"><i class="fa fa-info-circle fa-3x text-muted"></i><p class="mtop15 text-muted">No leads found for the selected filters</p></div>');
                        return;
                    }

                    // Restore canvas
                    $('#leads_status_stats_wrapper').html('<canvas class="chart" height="350" id="leads_status_stats"></canvas>');

                    // Destroy existing chart if it exists
                    if (typeof window.leads_status_chart !== 'undefined') {
                        window.leads_status_chart.destroy();
                    }

                    // Create new chart with filtered data
                    var leads_chart = $('#leads_status_stats');
                    window.leads_status_chart = new Chart(leads_chart, {
                        type: 'doughnut',
                        data: response.leads_data,
                        options: {
                            maintainAspectRatio: false,
                            onClick: function (evt) {
                                onChartClickRedirect(evt, this);
                            }
                        }
                    });
                } else {
                    alert_float('danger', response.message || 'Failed to load data');
                    reset_leads_chart_to_default();
                }
            },
            error: function () {
                alert_float('danger', 'An error occurred while fetching data');
                reset_leads_chart_to_default();
            }
        });
    }

    // Function to restore leads chart to its default unfiltered state
    function reset_leads_chart_to_default() {
        // Reset filter inputs
        $('#leads_periodfrom').val('');
        $('#leads_periodto').val('');
        $('#leads_datetype').selectpicker('val', 'lastcontact');
        $('#leads_team').selectpicker('val', '');
        $('#leads_agent').selectpicker('val', '');

        // Restore canvas
        $('#leads_status_stats_wrapper').html('<canvas class="chart" height="350" id="leads_status_stats"></canvas>');

        // Recreate chart with original data
        var leads_chart = $('#leads_status_stats');
        window.leads_status_chart = new Chart(leads_chart, {
            type: 'doughnut',
            data: <?php echo $leads_status_stats; ?>,
            options: {
                maintainAspectRatio: false,
                onClick: function (evt) {
                    onChartClickRedirect(evt, this);
                }
            }
        });
    }

    // Function to clear leads chart filters
    function clear_leads_filters() {
        reset_leads_chart_to_default();
    }
</script>