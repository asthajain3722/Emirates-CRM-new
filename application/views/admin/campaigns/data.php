<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style type="text/css">
    .canvasjs-chart-credit {
      display: none;
    }
</style>
<?php 
    //take get variables values
    $ext      = $this->input->get('ext')?$this->input->get('ext'):0;
    $sdate    = $this->input->get('sdate')?$this->input->get('sdate'):'';
    $edate    = $this->input->get('edate')?$this->input->get('edate'):'';
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="bold"><?php echo _l('filter_by'); ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <select id="view_extension" name="view_extension" class="selectpicker" data-width="100%" data-none-selected-text="Assigned" data-live-search="true" tabindex="-98">
                                                <option value=""></option>
                                                <?php 
                                                    foreach($staff as $s)
                                                    {   
                                                        if(in_array($s['staffid'],$assigned_users)){
                                                            $sel=""; if($ext == $s['staffid'])$sel = "selected";
                                                            echo '<option value="'.$s['staffid'].'" '.$sel.'>'.$s['firstname'].' '.$s['lastname'].' ('.$s['extension'].')</option>';
                                                        }
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <?php echo render_date_input('view_periodfrom','',$sdate,['placeholder'=>'Start Date']); ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php echo render_date_input('view_periodto','',$edate,['placeholder'=>'End Date']); ?>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="hidden" name="campaign_id" id="campaign_id" value="<?php echo $campaign_id; ?>">
                                            <a class="btn btn-primary" href="javascript:searchCamapignDataReport();" >Apply Filter</a>
                                            <a class="btn btn-danger" href="<?php echo admin_url('campaigns/view_data/?id='.$campaign_id); ?>">Clear Filters</a>
                                        </div>
                                    </div>
                                    <div class="row mbot10">
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                                <div class="clearfix"></div>
                            <div class="row" id="funnels-view-campaign-data">
                                <div class="col-md-12">
                                    <div id="chartContainer"  class="text-center" style="height: 500px; width: 100%;"></div>
                                </div>
                            </div>
                            <div class="row mtop10" id="call-logs-table">
                                <div class="col-md-12"> 
                                    <table class="table dt-table" id="campaign_data_dt_table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Source</th>
                                                <th>Status</th>
                                                <th>Last Contact</th>
                                                <th>Created</th>
                                                <th>Value</th>
                                                <th>Assigned</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($campaign_data as $row){ ?>
                                                <tr>
                                                    <td><?php echo $row->id; ?></td>
                                                    <td><?php echo $row->name; ?></td>
                                                    <td><?php echo $row->phonenumber; ?></td>
                                                    <td><?php echo $sources[$row->source]; ?></td>
                                                    <td><?php echo $statuses[$row->status]; ?></td>
                                                    <td>
                                                        <?php 
                                                            if($row->lastcontact != '0000-00-00 00:00:00' || is_date($row->lastcontact))
                                                            {
                                                                echo time_ago($row->lastcontact);
                                                            }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                            if($row->dateadded != '0000-00-00 00:00:00' || is_date($row->dateadded))
                                                            {
                                                                echo time_ago($row->dateadded);
                                                            }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $row->lead_value; ?></td>
                                                    <td><?php echo $staff_name[$row->campaign_assigned]; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php init_tail(); ?>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <script>
        $(function() {
            CanvasJS.addColorSet("ChartCustomColor",<?php echo json_encode($funnel_chart_color); ?>);
            var chart = new CanvasJS.Chart("chartContainer", {
            // backgroundColor: "#F5DEB3",
            // subtitles:[
            // {
            //     text: "Contacts Funnel View",
            //     fontColor: "red",
            //     fontSize: 18
            // }
            // ],
            animationEnabled: true,
            exportEnabled: true,
            exportFileName: "Contact-Address-Funnel",
            colorSet: "ChartCustomColor",
            title: {
                text: "Campaign Funnel",
                fontSize: 15
            },
            data: [{
                type: "funnel",
                indexLabelFontSize: 16,
                indexLabel: "{label} - {y}",
                yValueFormatString: "#,##0",
                neckHeight: 0,
                showInLegend: true,
                legendText: "{label}",
                dataPoints: <?php echo json_encode($funnel_chart_data, JSON_NUMERIC_CHECK); ?>
            }]
        });
        chart.render();
    });
    </script>
    </body>

    </html>