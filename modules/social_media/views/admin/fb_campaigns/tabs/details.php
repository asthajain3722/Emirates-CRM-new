<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<div class="content">
    <div class="row">

        <div class="col-md-2">
            <div class="panel_s">
                <div class="panel-body text-center">
                    <h5 class="text-muted">Total Leads</h5>
                    <h3 class="bold" id="total_leads">0</h3>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="panel_s">
                <div class="panel-body text-center">
                    <h5 class="text-muted">Average CPL</h5>
                    <h3 class="bold" id="avg_cpl">0.00</h3>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="panel_s">
                <div class="panel-body text-center">
                    <h5 class="text-muted">Total Spent</h5>
                    <h3 class="bold" id="total_spent">0.00</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="panel_s">
                <div class="panel-body text-center">
                    <h5 class="text-muted">Total Reach</h5>
                    <h3 class="bold" id="total_reach">0</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="panel_s">
                <div class="panel-body text-center">
                    <h5 class="text-muted">Total Impressions</h5>
                    <h3 class="bold" id="total_impressions">0</h3>
                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="panel_s">
                <div class="panel-body">

                    <div class="tw-flex tw-justify-between tw-items-center tw-mb-3">
                        <h4 class="bold">Performance</h4>

                        <div class="tw-flex tw-gap-2">

                            <select id="campaign_filter" class="form-control" style="width:250px;">
                                <option value="">All Campaigns</option>
                            </select>

                            <select id="performance_type" class="form-control" style="width:150px;">
                                <option value="spend">Spend</option>
                                <option value="cpl">CPL</option>
                                <option value="leads">Leads</option>
                                <option value="reach">Reach</option>
                                <option value="impressions">Impressions</option>
                            </select>

                            <select id="date_filter" class="form-control" style="width:140px;">
                                <option value="week">This Week</option>
                                <option value="month" selected>This Month</option>
                                <option value="year">This Year</option>
                                <option value="custom">Custom</option>
                            </select>

                            <input type="date" id="from_date" class="form-control" style="display:none;">
                            <input type="date" id="to_date" class="form-control" style="display:none;">
                        </div>
                    </div>

                    <div style="height:300px;">
                        <canvas id="performanceChart"></canvas>
                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-12">
            <div class="panel_s">
                <div class="panel-body">

                    <h4 class="bold">Campaign Results</h4>
                    <hr class="hr-panel-separator" />

                    <table class="table table-campaign-results" id="campaignResultsTable">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Developer</th>
                                <th>Source</th>
                                <th>Total Spend</th>
                                <th>Total Leads</th>
                                <th>CPL</th>
                                <th>Reach</th>
                                <th>Impressions</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>

    </div>
</div>

<style>
.content { padding-top: 0px !important; }
.panel_s .panel-body { padding: 10px !important; }
</style>
