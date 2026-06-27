<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php
$fb_token        = get_option('fb_access_token');
$fb_expires_at   = get_option('fb_token_expires_at');
$fb_is_connected = !empty($fb_token) && (empty($fb_expires_at) || strtotime($fb_expires_at) >= time());
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">

                <?php if (!$fb_is_connected) : ?>
                    <?php $this->load->view('admin/_fb_connect_prompt'); ?>
                <?php else : ?>

                <div class="tw-flex tw-justify-between tw-items-center tw-mb-4">

                    <h4 class="tw-font-semibold tw-text-lg tw-mb-0">
                         Campaigns
                    </h4>

                    <div class="tw-flex tw-items-center tw-gap-2">
                        <select id="ad_account_filter" class="form-control" style="width:280px;display:none;">
                        </select>
                        <?php if (has_permission('social_media_report', '', 'create')) { ?>
                            <a href="#"
                               id="sync_data_btn"
                               class="btn btn-primary"
                               style="display:none;">
                                <i class="fa fa-refresh"></i> Sync Data
                            </a>
                        <?php } ?>
                    </div>

                </div>

                <div id="ad_accounts_empty" class="panel_s" style="display:none;">
                    <div class="panel-body text-center" style="padding:40px;">
                        <i class="fa fa-info-circle" style="font-size:36px;color:#888;margin-bottom:12px;"></i>
                        <h5 id="ad_accounts_empty_msg" class="text-muted">No Facebook Ad Accounts found for the connected account.</h5>
                    </div>
                </div>

                <div id="campaigns_main_panel" class="panel_s" style="display:none;">
                    <div class="panel-body">

                        <ul class="nav nav-tabs" role="tablist">
                            <li class="active">
                                <a href="#details" data-toggle="tab">Details</a>
                            </li>
                            <li>
                                <a href="#results" data-toggle="tab">Results</a>
                            </li>
                        </ul>

                        <div class="tab-content tw-2">

                            <div class="tab-pane active" id="details">
                                <?php $this->load->view('admin/fb_campaigns/tabs/details'); ?>
                            </div>

                            <div class="tab-pane" id="results">
                                <?php $this->load->view('admin/fb_campaigns/tabs/results'); ?>
                            </div>

                        </div>

                    </div>
                </div>

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>

<style>
.content { padding-top: 0px !important; }
.dataTables_wrapper { width: 100% !important; }
.dataTables_wrapper .row { width: 100% !important; }
.nav-tabs { margin-bottom: 10px !important; }
.tab-content { margin-top: 5px !important; }
.btn-primary { position: relative; z-index: 1000; }
.tw-flex { position: relative; z-index: 1000; }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
var performanceChart;
var SOCIAL_MEDIA_BASE = '<?php echo SOCIAL_MEDIA_MODULE_NAME; ?>/fb_campaigns/';
var FB_AD_ACCOUNTS_URL = '<?php echo admin_url('social_media/fb_auth/ad_accounts'); ?>';
var currentAdAccountId = '';

function loadPerformanceChart() {
    var type     = $('#performance_type').val();
    var filter   = $('#date_filter').val();
    var from     = $('#from_date').val();
    var to       = $('#to_date').val();
    var campaign = $('#campaign_filter').val();

    $.post(admin_url + SOCIAL_MEDIA_BASE + 'get_performance_chart_data', {
        type: type,
        filter: filter,
        from: from,
        to: to,
        campaign_id: campaign,
        ad_account_id: currentAdAccountId
    }, function(response){
        var data = JSON.parse(response);

        if (performanceChart) {
            performanceChart.destroy();
        }

        var ctx = document.getElementById('performanceChart').getContext('2d');
        var gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(34,197,94,0.4)');
        gradient.addColorStop(1, 'rgba(34,197,94,0)');

        performanceChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: type.charAt(0).toUpperCase() + type.slice(1),
                    data: data.values,
                    fill: true,
                    tension: 0.4,
                    borderColor: '#16a34a',
                    backgroundColor: gradient,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    });
}

function loadSummary() {
    var filter   = $('#date_filter').val();
    var from     = $('#from_date').val();
    var to       = $('#to_date').val();
    var campaign = $('#campaign_filter').val();

    $.post(admin_url + SOCIAL_MEDIA_BASE + 'get_summary_data', {
        filter: filter,
        from: from,
        to: to,
        campaign_id: campaign,
        ad_account_id: currentAdAccountId
    }, function(response){
        var data = JSON.parse(response);

        $('#total_leads').text(data.total_leads ?? 0);
        $('#avg_cpl').text(parseFloat(data.avg_cpl ?? 0).toFixed(2));
        $('#total_spent').text(parseFloat(data.total_spent ?? 0).toFixed(2));
        $('#total_reach').text(parseInt(data.total_reach ?? 0).toLocaleString());
        $('#total_impressions').text(parseInt(data.total_impressions ?? 0).toLocaleString());
    });
}

function loadCampaignResultsTable() {
    var filter   = $('#date_filter').val();
    var from     = $('#from_date').val();
    var to       = $('#to_date').val();
    var campaign = $('#campaign_filter').val();

    $.post(admin_url + SOCIAL_MEDIA_BASE + 'get_campaign_results_table', {
        filter: filter,
        from: from,
        to: to,
        campaign_id: campaign,
        ad_account_id: currentAdAccountId
    }, function(response){
        var data = JSON.parse(response);

        if ($.fn.DataTable.isDataTable('#campaignResultsTable')) {
            $('#campaignResultsTable').DataTable().destroy();
        }

        $('#campaignResultsTable').DataTable({
            data: data.data,
            columns: [
                { title: "Campaign" },
                { title: "Developer" },
                { title: "Source" },
                { title: "Total Spend" },
                { title: "Total Leads" },
                { title: "CPL" },
                { title: "Reach" },
                { title: "Impressions" }
            ],
            ordering: false,
            searching: false,
            paging: true,
            lengthChange: false,
            pageLength: 10,
            processing: false,
            deferRender: false,
            language: {
                emptyTable:  'No campaign results yet. Click "Sync Data" to pull insights from Facebook.',
                zeroRecords: 'No campaigns match the current filters.',
                processing:  ''
            },
            initComplete: function () {
                $(this).closest('.table-loading').removeClass('table-loading');
            }
        });
    });
}

function loadCampaignsDropdown(callback) {
    $.post(admin_url + SOCIAL_MEDIA_BASE + 'get_campaigns_dropdown', {
        ad_account_id: currentAdAccountId
    }, function(response){
        var data = JSON.parse(response);
        var $sel = $('#campaign_filter');

        $sel.empty().append('<option value="">All Campaigns</option>');
        (data.campaigns || []).forEach(function(c){
            $sel.append('<option value="' + c.campaign_id + '">' + (c.name || 'Unknown') + '</option>');
        });

        $sel.trigger('change.select2');

        if (typeof callback === 'function') callback();
    });
}

function loadAllCampaignData() {
    loadPerformanceChart();
    loadSummary();
    loadCampaignResultsTable();

    if ($.fn.DataTable.isDataTable('.table-campaign-breakdown')) {
        $('.table-campaign-breakdown').DataTable().ajax.url(
            admin_url + SOCIAL_MEDIA_BASE + 'get_campaign_breakdown_table?ad_account_id=' + encodeURIComponent(currentAdAccountId)
        ).load();
    } else {
        $('.table-campaign-breakdown').DataTable({
            ajax: {
                url: admin_url + SOCIAL_MEDIA_BASE + 'get_campaign_breakdown_table?ad_account_id=' + encodeURIComponent(currentAdAccountId),
                type: 'GET'
            },
            serverSide: false,
            responsive:  true,
            autoWidth:   false,
            processing:  false,
            deferRender: false,
            language:    {
                emptyTable:  'No campaign breakdown yet. Click "Sync Data" to pull insights from Facebook.',
                zeroRecords: 'No campaigns match the current filters.',
                processing:  ''
            },
            initComplete: function () {
                $(this).closest('.table-loading').removeClass('table-loading');
            }
        });
    }
}

function updateSyncButton() {
    var $btn = $('#sync_data_btn');
    if (!$btn.length) return;
    $btn.attr('href', admin_url + SOCIAL_MEDIA_BASE + 'sync?ad_account_id=' + encodeURIComponent(currentAdAccountId));
}

function bootAdAccounts() {
    $.ajax({
        url: FB_AD_ACCOUNTS_URL,
        method: 'GET',
        dataType: 'json',
        xhrFields: { withCredentials: true }
    }).done(function(data){
        if (!data || data.status !== 'success') {
            $('#ad_accounts_empty_msg').text(data && data.message ? data.message : 'Failed to load ad accounts.');
            $('#ad_accounts_empty').show();
            return;
        }

        var accounts = data.accounts || [];
        if (accounts.length === 0) {
            $('#ad_accounts_empty_msg').text('No Facebook Ad Accounts found for the connected account.');
            $('#ad_accounts_empty').show();
            return;
        }

        var $sel = $('#ad_account_filter');
        accounts.forEach(function(acc){
            var aid  = acc.account_id || (acc.id || '').replace('act_', '');
            var curr = acc.currency ? ', ' + acc.currency : '';
            $sel.append('<option value="' + aid + '">' + (acc.name || aid) + ' (' + aid + curr + ')</option>');
        });

        currentAdAccountId = $sel.val();
        $sel.show();
        $('#sync_data_btn').show();
        $('#campaigns_main_panel').show();

        $('#campaign_filter').select2({
            placeholder: "Search campaigns...",
            allowClear: true,
            width: '250px'
        });

        updateSyncButton();
        loadCampaignsDropdown(loadAllCampaignData);

        $sel.on('change', function(){
            currentAdAccountId = $(this).val();
            updateSyncButton();
            loadCampaignsDropdown(loadAllCampaignData);
        });
    }).fail(function(){
        $('#ad_accounts_empty_msg').text('Failed to load ad accounts.');
        $('#ad_accounts_empty').show();
    });
}

$(function(){
    if (!document.getElementById('ad_account_filter')) {
        return;
    }

    bootAdAccounts();

    $('#performance_type, #date_filter, #campaign_filter').on('change', function(){
        var filter = $('#date_filter').val();

        if (filter == 'custom') {
            $('#from_date, #to_date').show();
            $('#from_date, #to_date').val('');
        } else {
            $('#from_date, #to_date').hide();
            loadPerformanceChart();
            loadSummary();
            loadCampaignResultsTable();
        }
    });

    $('#from_date, #to_date').on('change', function(){
        var from = $('#from_date').val();
        var to   = $('#to_date').val();

        if (from !== '' && to !== '') {
            loadPerformanceChart();
            loadSummary();
            loadCampaignResultsTable();
        }
    });
});
</script>
