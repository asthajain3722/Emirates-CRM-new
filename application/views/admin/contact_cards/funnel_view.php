<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style type="text/css">
    .canvasjs-chart-credit {
      display: none;
    }
</style>
<?php 
    //take get variables values
    $assigned   = $this->input->get('sperson')?$this->input->get('sperson'):0;
    $source     = $this->input->get('source')?intval($this->input->get('source')):0;
    $country    = $this->input->get('country')?intval($this->input->get('country')):0;
    $language   = $this->input->get('language')?$this->input->get('language'):'';
    $datetype   = $this->input->get('datetype')?$this->input->get('datetype'):'';
    $sdate      = $this->input->get('sdate')?$this->input->get('sdate'):'';
    $edate      = $this->input->get('edate')?$this->input->get('edate'):'';
    $s_status   = $this->input->get('status')?explode(",",$this->input->get('status')):'';
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                    <div class="row">
                        <div class="col-sm-5 ">
                            <span class="tw-mt-0 tw-font-semibold tw-text-lg">Contact Addresses Funnel View</span>
                            <a href="<?php echo admin_url('contact_cards/switch_list_from_funnel'); ?>" class="btn btn-default mleft5 hidden-xs" data-toggle="tooltip" data-placement="top" data-title="<?php echo  _l('switch_to_list_view'); ?>">
                                <i class="fa-solid fa-table-list"></i>
                            </a>
                            <a href="<?php echo admin_url('contact_cards/switch_kanban_from_funnel'); ?>" class="btn btn-default mleft5 hidden-xs" data-toggle="tooltip" data-placement="top" data-title="<?php echo  _l('leads_switch_to_kanban'); ?>">
                                <i class="fa-solid fa-grip-vertical"></i>
                            </a>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="row" id="leads-table">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="bold"><?php echo _l('filter_by'); ?></p>
                                        </div>
                                        <?php if (has_permission('leads', '', 'view')) { ?>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php echo render_select('viewfunnel_assigned', $staff, ['staffid', ['firstname', 'lastname']], '', $assigned, ['data-width' => '100%', 'data-none-selected-text' => _l('leads_dt_assigned')], [], 'no-mbot'); ?>
                                        </div>
                                        <?php } ?>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php
                                                echo render_select('viewfunnel_source', $sources, ['id', 'name'], '', $source, ['data-width' => '100%','data-none-selected-text' => _l('leads_source')], [], 'no-mbot');
                                            ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php
                                            $countries                = get_all_countries();
                                            echo render_select('viewfunnel_country', $countries, [ 'country_id', [ 'short_name']], '', $country, ['data-width' => '100%','data-none-selected-text' => _l('lead_country')]);
                                            ?>
                                        </div>
                                        <div class="col-md-3 leads-filter-column">
                                            <select name="viewfunnel_language" data-live-search="true" id="viewfunnel_language" class="form-control selectpicker" title="<?php echo _l('form_lang_validation'); ?>">
                                                    <option value=""></option>
                                                    <?php foreach ($this->app->get_available_languages() as $availableLanguage) { 
                                                        $sel="";if($availableLanguage == $language)$sel="selected";
                                                    ?>
                                                    <option <?php echo $sel; ?> value="<?php echo $availableLanguage; ?>">
                                                        <?php echo ucfirst($availableLanguage); ?></option>
                                                    <?php
                                                } ?>
                                            </select>
                                        </div>
                                        <?php if (!has_permission('leads', '', 'view') && !is_admin()) { ?>
                                        <div class="col-md-3 leads-filter-column">
                                            <div id="leads-filter-status">
                                                <select name="viewfunnel_status[]" data-title="<?php echo _l('leads_all'); ?>" id="viewfunnel_status" multiple data-actions-box="true" class="selectpicker" data-width="100%">
                                                    
                                                    <?php 
                                                        foreach($statuses as $status)
                                                        {
                                                            $sel="";
                                                            if(!empty($s_status) && in_array($status['id'],$s_status))
                                                            {
                                                                $sel = "selected";
                                                            }

                                                            // if($status['show_kanban'] == 1){
                                                                echo '<option value="'.$status['id'].'" '.$sel.'>'.ucwords(strtolower($status['name'])).'</option>';
                                                            // }
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>  
                                        <?php } ?>
                                    </div>
                                    <div class="row">
                                        <?php if (has_permission('leads', '', 'view') && is_admin()) { ?>
                                        <div class="col-md-3 leads-filter-column">
                                            <div id="leads-filter-status">
                                                <select name="viewfunnel_status[]" data-title="<?php echo _l('leads_all'); ?>" id="viewfunnel_status" multiple data-actions-box="true" class="selectpicker" data-width="100%">
                                                    
                                                    <?php 
                                                        foreach($statuses as $status)
                                                        {
                                                            $sel="";
                                                            if(!empty($s_status) && in_array($status['id'],$s_status))
                                                            {
                                                                $sel = "selected";
                                                            }

                                                            // if($status['show_kanban'] == 1){
                                                                echo '<option value="'.$status['id'].'" '.$sel.'>'.ucwords(strtolower($status['name'])).'</option>';
                                                            // }
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <?php } ?>
                                        <div class="col-md-3">
                                            <select name="viewfunnel_datetype" title="<?php echo _l('date_type'); ?>" id="viewfunnel_datetype" class="selectpicker" data-width="100%">
                                                <option value="lastcontact" selected>Last Contacted</option>
                                                <option value="dateadded">Created Date</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <?php echo render_date_input('viewfunnel_periodfrom','',$sdate,['placeholder'=>'Start Date']); ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php echo render_date_input('viewfunnel_periodto','',$edate,['placeholder'=>'End Date']); ?>
                                        </div>
                                    </div>
                                    <div class="row mbot10">
                                        <div class="col-md-4">
                                            <a class="btn btn-primary" href="javascript:void(0);" onclick="javascript:searchcontactaddFunnelReport();">Apply Filter</a>
                                            <a class="btn btn-danger" href="<?php echo admin_url('contact_cards/switch_funnel/'); ?>">Clear Filters</a>
                                        </div>
                                    </div>
                                    <hr class="hr-panel-separator" />
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div id="chartContainer"  class="text-center" style="height: 500px; width: 100%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script id="hidden-columns-table-leads" type="text/json">
<?php echo get_staff_meta(get_staff_user_id(), 'hidden-columns-table-leads'); ?>
</script>
<?php include_once(APPPATH . 'views/admin/leads/status.php'); ?>
<?php init_tail(); ?>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
var openLeadID = '<?php echo $leadid; ?>';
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
        // title: {
        //     text: "Conatcts Funnel View"
        // },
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