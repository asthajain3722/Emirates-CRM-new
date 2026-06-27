<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper" class="deal_profile">
    <div class="content">
       
        <div class="row">
            <div class="col-md-12">
                <?php if (isset($deal)) { ?>
                    <h4 class="tw-text-lg tw-font-semibold tw-text-neutral-800 tw-mt-0">
                        <div class="tw-space-x-3 tw-flex tw-items-center">
                            <a href="<?php echo admin_url('deals'); ?>" class="btn btn-default mbot15">
                                <i class="fa fa-arrow-left "></i> 
                            </a>
                            <span class="tw-truncate tw-mb-3">
                                #<?php echo $deal->id . ' ' . $title; ?>
                            </span>
                        </div>
                        <?php if (isset($deal) && $deal->leadid != null) { ?>
                            <small class="tw-block">
                                <b>Converted from Lead</b>
                            </small>
                        <?php } ?>
                    </h4>
                <?php } ?>
            </div>
        </div>

        <div class="row">
            <!-- COLUMN 1: Deal Overview + Client Information -->
            <div class="col-md-4">
                <!-- Deal Overview -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-briefcase"></i> Deal Overview</div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label class="control-label">Deal Name</label>
                            <p class="form-control-static"><?php echo !empty($deal->deal_name) ? $deal->deal_name : '-'; ?></p>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Close Date</label>
                            <p class="form-control-static"><?php echo !empty($deal->close_date) ? _d($deal->close_date) : '-'; ?></p>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Status</label>
                            <p class="form-control-static">
                                <?php
                                $status_name = '-';
                                if (!empty($deal->deal_status) && isset($statuses)) {
                                    foreach ($statuses as $s) {
                                        if ($s['id'] == $deal->deal_status) {
                                            $status_name = $s['name'];
                                            break;
                                        }
                                    }
                                }
                                echo $status_name;
                                ?>
                            </p>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Deal Type</label>
                            <p class="form-control-static">
                                <?php
                                $type_name = '-';
                                if (!empty($deal->deal_type) && isset($types)) {
                                    foreach ($types as $t) {
                                        if ($t['id'] == $deal->deal_type) {
                                            $type_name = $t['name'];
                                            break;
                                        }
                                    }
                                }
                                echo $type_name;
                                ?>
                            </p>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Deal Source</label>
                            <p class="form-control-static">
                                <?php
                                $source_name = '-';
                                if (!empty($deal->deal_source) && isset($sources)) {
                                    foreach ($sources as $src) {
                                        if ($src['id'] == $deal->deal_source) {
                                            $source_name = $src['name'];
                                            break;
                                        }
                                    }
                                }
                                echo $source_name;
                                ?>
                            </p>
                        </div>
                        <?php if (!empty($deal->addedfrom) && $deal->addedfrom != 1 ) { ?>
                            <div class="form-group">
                                <label class="control-label">Added From</label>
                                <p class="form-control-static">
                                    <?php echo  get_staff_full_name($deal->addedfrom); ?>
                                </p>
                            </div>
                        <?php } else{?>
                        <div class="form-group">
                                <label class="control-label">Added From</label>
                                <p class="form-control-static">
                                    <?php echo  "-"; ?>
                                </p>
                            </div>
                        <?php     
                        }
                        
                        
                        ?>
                    </div>
                </div>

                <!-- Client Information -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-user"></i> Client Information</div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label class="control-label">Client Name</label>
                            <p class="form-control-static"><?php echo !empty($deal->client_name) ? $deal->client_name : '-'; ?></p>
                        </div>
                            <?php 
                           $agent_ids = array_filter(array_map('trim', explode(',', $deal->agent)));
                           if (is_admin() || in_array(get_staff_user_id(), $agent_ids)){?>
                        <div class="form-group">
                            <label class="control-label">Phone</label>
                            <p class="form-control-static"><?php echo !empty($deal->client_phone) ? $deal->client_phone : '-'; ?></p>
                        </div>
                        <?php } ?>
                        <div class="form-group">
                            <label class="control-label">Email</label>
                            <p class="form-control-static"><?php echo !empty($deal->client_email) ? $deal->client_email : '-'; ?></p>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Classification</label>
                            <p class="form-control-static">
                                <?php
                                $class_name = '-';
                                if (!empty($deal->client_classification) && isset($classifications)) {
                                    foreach ($classifications as $c) {
                                        if ($c['id'] == $deal->client_classification) {
                                            $class_name = $c['name'];
                                            break;
                                        }
                                    }
                                }
                                echo $class_name;
                                ?>
                            </p>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Activity</label>
                            <p class="form-control-static">
                                <?php
                                $activity_name = '-';
                                if (!empty($deal->client_activity) && isset($activities)) {
                                    foreach ($activities as $a) {
                                        if ($a['id'] == $deal->client_activity) {
                                            $activity_name = $a['name'];
                                            break;
                                        }
                                    }
                                }
                                echo $activity_name;
                                ?>
                            </p>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Country</label>
                            <p class="form-control-static">
                                <?php echo !empty($deal->client_country) ? get_country_short_name($deal->client_country) : '-'; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- COLUMN 2: Property & Financials + Agent Commission -->
            <div class="col-md-4">
                <!-- Property Details -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-building"></i> Property Details</div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Unit Number</label>
                                    <p class="form-control-static"><?php echo !empty($deal->unit_number) ? $deal->unit_number : '-'; ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Unit Type</label>
                                    <p class="form-control-static"><?php echo !empty($deal->unit_type) ? ucwords(str_replace('-', ' ', $deal->unit_type)) : '-'; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Unit Price</label>
                                    <p class="form-control-static"><?php echo !empty($deal->unit_price) ? number_format((float)$deal->unit_price, 2) . ' AED' : '-'; ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Building Number</label>
                                    <p class="form-control-static"><?php echo !empty($deal->building_number) ? $deal->building_number : '-'; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Floor Number</label>
                                    <p class="form-control-static"><?php echo !empty($deal->floor_number) ? $deal->floor_number : '-'; ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Project</label>
                                    <p class="form-control-static">
                                        <?php
                                        $project_name = '-';
                                        if (!empty($deal->project) && isset($projects)) {
                                            foreach ($projects as $p) {
                                                if ($p['id'] == $deal->project) {
                                                    $project_name = $p['name'];
                                                    break;
                                                }
                                            }
                                        }
                                        echo $project_name;
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Developer</label>
                                    <p class="form-control-static">
                                        <?php
                                        $dev_name = '-';
                                        if (!empty($deal->developers) && isset($developers)) {
                                            foreach ($developers as $d) {
                                                if ($d['id'] == $deal->developers) {
                                                    $dev_name = $d['name'];
                                                    break;
                                                }
                                            }
                                        }
                                        echo $dev_name;
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial Details -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-dollar"></i> Financial Details</div>
                    <div class="panel-body">
                        <?php
                        $financial_fields = [
                            'Down Payment' => $deal->down_payment ?? '',
                            'DLD Fee' => $deal->dld_fee ?? '',
                            'Total Commission' => $deal->total_commission ?? '',
                            'Company Commission' => $deal->company_commission ?? '',
                            'Outside Commission' => $deal->outside_commission ?? '',
                            'Received Amount' => $deal->resolved_amount ?? '',
                        ];
                        foreach ($financial_fields as $label => $val) { ?>
                            <div class="row tw-mb-2">
                                <div class="col-md-6">
                                    <span class="tw-font-medium text-muted"><?php echo $label; ?></span>
                                </div>
                                <div class="col-md-6 text-right">
                                    <span class="bold"><?php echo ($val !== '' && $val !== null) ? number_format((float)$val, 2) . ' AED' : '-'; ?></span>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- Agent Commission -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-percent"></i> Agent Commission</div>
                   
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Agent</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Commission</label>
                                </div>
                            </div>
                        </div>
                        <?php
                        $agents_data = [];
                        if (!empty($deal->agent)) {
                            $decoded = json_decode($deal->agent, true);
                            if (is_array($decoded)) {
                                $agents_data = $decoded;
                            }
                        }
                        
                        if (!empty($agents_data)):
                            foreach ($agents_data as $entry):
                                $aid = isset($entry['staffid']) ? $entry['staffid'] : '';
                                $acomm = isset($entry['commission']) ? $entry['commission'] : '';
                                $aname = $aid ? get_staff_full_name($aid) : '-';
                        ?>
                        <div class="row">
                            <div class="col-md-6">
                                    <p class="f"><?php echo htmlspecialchars($aname); ?></p>
                            </div>
                            <div class="col-md-6">
                                    <p class=""><?php echo ($acomm !== '' && $acomm !== null) ? number_format((float)$acomm, 2) . ' AED' : '-'; ?></p>
                            </div>
                        </div>
                        <?php
                            endforeach;
                        else:
                        ?>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="">-</p>
                            </div>
                            <div class="col-md-6">
                                <p class="">-</p>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="row tw-mt-5">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Deal Value</label>
                                    <p class="form-control-static"><?php echo !empty($deal->deal_value) ? number_format((float)$deal->deal_value, 2) . ' AED' : '-'; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- COLUMN 3: Deal Summary + Attachments -->
            <div class="col-md-4">
                <!-- Deal Summary -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-bar-chart"></i> Deal Summary</div>
                    <div class="panel-body">
                        <?php
                        $summary_display = [
                            'Unit Price' => $deal->unit_price ?? '',
                            'Down Payment' => $deal->down_payment ?? '',
                            'DLD Fee' => $deal->dld_fee ?? '',
                            'Total Commission' => $deal->total_commission ?? '',
                            'Company Commission' => $deal->company_commission ?? '',
                            'Outside Commission' => $deal->outside_commission ?? '',
                            'Deal Value' => $deal->deal_value ?? '',
                            'Agent Commission' => $deal->agent_commission ?? '',
                        ];
                        foreach ($summary_display as $label => $val) { ?>
                            <div class="row tw-mb-2">
                                <div class="col-md-6">
                                    <span class="tw-font-medium text-muted"><?php echo $label; ?></span>
                                </div>
                                <div class="col-md-6 text-right">
                                    <span class="bold"><?php echo ($val !== '' && $val !== null) ? number_format((float)$val, 2) : '-'; ?></span>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        <?php } ?>

                        <hr class="tw-my-3" />

                        <div class="row tw-mb-2">
                            <div class="col-md-6"><span class="tw-font-medium text-muted">Admin Fee</span></div>
                            <div class="col-md-6 text-right">
                                <span class="bold"><?php echo !empty($deal->admin_fee) ? number_format((float)$deal->admin_fee, 2) . ' AED' : '-'; ?></span>
                            </div>
                        </div>
                        <div class="row tw-mb-2">
                            <div class="col-md-6"><span class="tw-font-medium text-muted">Paid Amount</span></div>
                            <div class="col-md-6 text-right">
                                <span class="bold"><?php echo !empty($deal->paid_amount) ? number_format((float)$deal->paid_amount, 2) . ' AED' : '-'; ?></span>
                            </div>
                        </div>
                        <div class="row tw-mb-2">
                            <div class="col-md-6"><span class="tw-font-medium text-muted">Unpaid Amount</span></div>
                            <div class="col-md-6 text-right">
                                <span class="bold"><?php echo !empty($deal->unpaid_amount) ? number_format((float)$deal->unpaid_amount, 2) . ' AED' : '-'; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KYC Documents -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-paperclip"></i> KYC Documents (Attachments)</div>
                    <div class="panel-body">
                        <?php if (!empty($deal->attachments)) {
                            $deal_files = json_decode($deal->attachments, true);
                            if (is_array($deal_files) && count($deal_files) > 0) { ?>
                                <div class="row">
                                    <?php foreach ($deal_files as $file) {
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    ?>
                                        <div class="col-md-6 mbot10">
                                            <div class="thumbnail-wrapper">
                                                <?php if ($is_image) { ?>
                                                    <a href="<?php echo $file; ?>" data-lightbox="kyc-gallery" data-title="<?php echo basename($file); ?>">
                                                        <img src="<?php echo $file; ?>" class="img-thumbnail"
                                                            style="width: 100%; height: 140px; object-fit: cover; cursor: pointer;">
                                                    </a>
                                                <?php } else { ?>
                                                    <div class="text-center" style="padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                        <i class="fa fa-file-pdf fa-2x text-danger tw-mb-3"></i>
                                                        <p class="small no-margin mtop5 tw-font-medium" style="word-break: break-all;"><?php echo basename($file); ?></p>
                                                        <div class="mtop5">
                                                            <a href="<?php echo $file; ?>" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-eye"></i></a>
                                                            <a href="<?php echo $file; ?>" download class="btn btn-default btn-xs"><i class="fa fa-download"></i></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } else { ?>
                                <p class="text-muted">No documents uploaded</p>
                            <?php }
                        } else { ?>
                            <p class="text-muted">No documents uploaded</p>
                        <?php } ?>
                    </div>
                </div>

                <!-- Personal Documents -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-id-card"></i> Personal Documents (Passport, Emirates ID)</div>
                    <div class="panel-body">
                        <?php if (!empty($deal->personal_documents)) {
                            $pd_files = json_decode($deal->personal_documents, true);
                            if (is_array($pd_files) && count($pd_files) > 0) { ?>
                                <div class="row">
                                    <?php foreach ($pd_files as $file) {
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    ?>
                                        <div class="col-md-4 mbot10">
                                            <div class="thumbnail-wrapper">
                                                <?php if ($is_image) { ?>
                                                    <a href="<?php echo $file; ?>" data-lightbox="personal-gallery" data-title="<?php echo basename($file); ?>">
                                                        <img src="<?php echo $file; ?>" class="img-thumbnail"
                                                            style="width: 100%; height: 140px; object-fit: cover; cursor: pointer;">
                                                    </a>
                                                <?php } else { ?>
                                                    <div class="text-center" style="padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                        <i class="fa fa-file-pdf-o fa-2x text-danger"></i>
                                                        <p class="small no-margin mtop5 tw-font-medium" style="word-break: break-all;"><?php echo basename($file); ?></p>
                                                        <div class="mtop5">
                                                            <a href="<?php echo $file; ?>" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-eye"></i></a>
                                                            <a href="<?php echo $file; ?>" download class="btn btn-default btn-xs"><i class="fa fa-download"></i></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } else { ?>
                                <p class="text-muted">No documents uploaded</p>
                            <?php }
                        } else { ?>
                            <p class="text-muted">No documents uploaded</p>
                        <?php } ?>
                    </div>
                </div>

                <!-- Finance Documents -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-money"></i> Finance Documents (Cheque, Bank Transfer, Receipts)</div>
                    <div class="panel-body">
                        <?php if (!empty($deal->finance_documents)) {
                            $fd_files = json_decode($deal->finance_documents, true);
                            if (is_array($fd_files) && count($fd_files) > 0) { ?>
                                <div class="row">
                                    <?php foreach ($fd_files as $file) {
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    ?>
                                        <div class="col-md-4 mbot10">
                                            <div class="thumbnail-wrapper">
                                                <?php if ($is_image) { ?>
                                                    <a href="<?php echo $file; ?>" data-lightbox="finance-gallery" data-title="<?php echo basename($file); ?>">
                                                        <img src="<?php echo $file; ?>" class="img-thumbnail"
                                                            style="width: 100%; height: 140px; object-fit: cover; cursor: pointer;">
                                                    </a>
                                                <?php } else { ?>
                                                    <div class="text-center" style="padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                        <i class="fa fa-file-pdf-o fa-2x text-danger"></i>
                                                        <p class="small no-margin mtop5 tw-font-medium" style="word-break: break-all;"><?php echo basename($file); ?></p>
                                                        <div class="mtop5">
                                                            <a href="<?php echo $file; ?>" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-eye"></i></a>
                                                            <a href="<?php echo $file; ?>" download class="btn btn-default btn-xs"><i class="fa fa-download"></i></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } else { ?>
                                <p class="text-muted">No documents uploaded</p>
                            <?php }
                        } else { ?>
                            <p class="text-muted">No documents uploaded</p>
                        <?php } ?>
                    </div>
                </div>

                <!-- Property Documents -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-file-text"></i> Property Documents (Title Deed, Site Plan)</div>
                    <div class="panel-body">
                        <?php if (!empty($deal->property_documents)) {
                            $prd_files = json_decode($deal->property_documents, true);
                            if (is_array($prd_files) && count($prd_files) > 0) { ?>
                                <div class="row">
                                    <?php foreach ($prd_files as $file) {
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    ?>
                                        <div class="col-md-6 mbot10">
                                            <div class="thumbnail-wrapper">
                                                <?php if ($is_image) { ?>
                                                    <a href="<?php echo $file; ?>" data-lightbox="property-gallery" data-title="<?php echo basename($file); ?>">
                                                        <img src="<?php echo $file; ?>" class="img-thumbnail"
                                                            style="width: 100%; height: 140px; object-fit: cover; cursor: pointer;">
                                                    </a>
                                                <?php } else { ?>
                                                    <div class="text-center" style="padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                        <i class="fa fa-file-pdf-o fa-2x text-danger"></i>
                                                        <p class="small no-margin mtop5 tw-font-medium" style="word-break: break-all;"><?php echo basename($file); ?></p>
                                                        <div class="mtop5">
                                                            <a href="<?php echo $file; ?>" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-eye"></i></a>
                                                            <a href="<?php echo $file; ?>" download class="btn btn-default btn-xs"><i class="fa fa-download"></i></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } else { ?>
                                <p class="text-muted">No documents uploaded</p>
                            <?php }
                        } else { ?>
                            <p class="text-muted">No documents uploaded</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
    $(function() {
        appLightbox();
    });
</script>
</body>
</html>
