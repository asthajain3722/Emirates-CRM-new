<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head();

$can_view_deals_contact = has_permission('deals_contact', '', 'view') || ($staff_team_id > 0 && has_permission('deals_contact', '', 'view_manager'));
?>
<div id="wrapper" class="deal_profile">
    <div class="content">
        <div class="row">

            <?php if (!isset($deal)) { ?>
                <div class="col-md-6">
                    <a href="<?php echo admin_url('deals'); ?>" class="btn btn-default mbot15">
                        <i class="fa fa-arrow-left tw-mr-1"></i> <?php echo _l('back_to_deals'); ?>
                    </a>
                </div>

            <?php } ?>
            <?php
            $action = isset($deal) ? admin_url('deals/deal/' . $deal->id) : admin_url('deals/deal');
            echo form_open_multipart($action, ['id' => 'deal-form']);
            ?>
            <div class="col-md-6">
                <?php if (isset($deal)) { ?>
                    <h4 class="tw-text-lg tw-font-semibold tw-text-neutral-800 tw-mt-0">
                        <div class="tw-space-x-3 tw-flex tw-items-center">
                            <a href="<?php echo admin_url('deals'); ?>" class="btn btn-default mbot15">
                                <i class="fa fa-arrow-left "></i>
                            </a>
                            <span class="tw-truncate tw-mb-3">
                                #<?php echo $deal->id . ' ' . $title; ?>
                            </span>
                            <!-- <?php if (is_admin()) { ?>
                                <div class="btn-group">
                                    <a href="#" class="dropdown-toggle btn-link" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <span class="caret"></span>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-right">
                                        <li>
                                            <a href="<?php echo admin_url('deals/delete/' . $deal->id); ?>"
                                                class="text-danger delete-text _delete"><i class="fa fa-remove"></i>
                                                <?php echo _l('delete'); ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            <?php } ?> -->

                        </div>

                        <?php if (isset($deal) && $deal->leadid != null) { ?>
                            <small class="tw-block">
                                <b>Converted from Lead</b>
                            </small>
                        <?php } ?>
                    </h4>
                <?php } ?>
            </div>
            <div class="col-md-6 text-right tw-mb-3">
                <!-- Submit -->
                <button type="submit" class="btn  btn-primary deal-form-submiter">
                    <?php echo _l('submit'); ?>
                </button>
            </div>
        </div>



        <?php if (isset($deal)) { ?>
            <?php echo form_hidden('isedit'); ?>
            <?php echo form_hidden('id', $deal->id); ?>
        <?php } ?>

        <div class="row">
            <!-- COLUMN 1: Deal Overview + Client Information -->
            <div class="col-md-4">
                <!-- Deal Overview -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-briefcase"></i> Deal Overview</div>
                    <div class="panel-body">
                        <?php $v = (isset($deal) ? $deal->deal_name : ''); ?>
                        <?php echo render_input('deal_name', 'Deal Name', $v); ?>

                        <?php $v = (isset($deal) ? $deal->close_date : ''); ?>
                        <?php echo render_date_input('close_date', 'Close Date', $v); ?>

                        <?php
                        $selected = (isset($deal) ? $deal->deal_status : '');
                        echo render_select('deal_status', $statuses, ['id', ['name']], 'Status', $selected, ['data-none-selected-text' => '- Select Status -']);
                        ?>

                        <?php
                        $selected = (isset($deal) ? $deal->deal_type : '');
                        echo render_select('deal_type', $types, ['id', ['name']], 'Deal Type', $selected, ['data-none-selected-text' => '- Select Type -']);
                        ?>

                        <?php
                        $selected = (isset($deal) ? $deal->deal_source : '');
                        echo render_select('deal_source', $sources, ['id', ['name']], 'Deal Source', $selected, ['data-none-selected-text' => '- Select Source -']);
                        ?>
                        <?php
                        $filtered_members = isset($members) ? array_filter($members, function ($m) {
                            return $m['staffid'] != 1;
                        }) : [];
                        $selected = (isset($deal) ? $deal->addedfrom : '');
                        echo render_select(
                            'addedfrom',
                            $filtered_members,
                            ['staffid', ['firstname', 'lastname']],
                            'Added From',
                            $selected,
                            ['required' => true]
                        );
                        ?>
                    </div>
                </div>

                <!-- Client Information -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-user"></i> Client Information</div>
                    <div class="panel-body">
                        <?php $v = (isset($deal) ? $deal->client_name : ''); ?>
                        <?php echo render_input('client_name', 'Client Name', $v); ?>

                        <?php
                        $deal_agent_ids = [];
                        if (!empty($deal->agent)) {
                            $aj = json_decode($deal->agent, true);
                            if (is_array($aj)) {
                                foreach ($aj as $e) {
                                    if (!empty($e['staffid']))
                                        $deal_agent_ids[] = (string) $e['staffid'];
                                }
                            }
                        }

                        if (is_admin() || in_array(get_staff_user_id(), $deal_agent_ids) || !isset($deal) || $can_view_deals_contact) {
                            $v = (isset($deal) ? $deal->client_phone : '');
                            echo render_input('client_phone', 'Phone', $v);
                        }
                        ?>

                        <?php $v = (isset($deal) ? $deal->client_email : ''); ?>
                        <?php echo render_input('client_email', 'Email', $v, 'email'); ?>

                        <?php
                        $selected = (isset($deal) ? $deal->client_classification : '');
                        echo render_select('client_classification', $classifications, ['id', ['name']], 'Classification', $selected, ['data-none-selected-text' => '- Select Classification -']);
                        ?>

                        <?php
                        $selected = (isset($deal) ? $deal->client_activity : '');
                        echo render_select('client_activity', $activities, ['id', ['name']], 'Activity', $selected, ['data-none-selected-text' => '- Select Activity -']);
                        ?>

                        <?php
                        $countries = get_all_countries();
                        $selected = (isset($deal) ? $deal->client_country : '');
                        echo render_select('client_country', $countries, ['country_id', ['short_name']], 'Country', $selected, ['data-none-selected-text' => _l('dropdown_non_selected_tex')]);
                        ?>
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
                                <?php $v = (isset($deal) ? $deal->unit_number : ''); ?>
                                <?php echo render_input('unit_number', 'Unit Number', $v); ?>
                            </div>
                            <div class="col-md-6">
                                <?php
                                $unit_types = [
                                    ['id' => 'apartment', 'name' => 'Apartment'],
                                    ['id' => 'duplex', 'name' => 'Duplex'],
                                    ['id' => 'full-floor', 'name' => 'Full Floor'],
                                    ['id' => 'half-floor', 'name' => 'Half Floor'],
                                    ['id' => 'penthouse', 'name' => 'Penthouse'],
                                    ['id' => 'hotel-apartment', 'name' => 'Hotel Apartment'],
                                    ['id' => 'villa', 'name' => 'Villa'],
                                    ['id' => 'townhouse', 'name' => 'Townhouse'],
                                    ['id' => 'bungalow', 'name' => 'Bungalow'],
                                    ['id' => 'compound', 'name' => 'Compound'],
                                    ['id' => 'whole-building', 'name' => 'Whole Building'],
                                    ['id' => 'bulk-rent-unit', 'name' => 'Bulk Rent Unit'],
                                    ['id' => 'bulk-sale-unit', 'name' => 'Bulk Sale Unit'],
                                    ['id' => 'labor-camp', 'name' => 'Labor Camp'],
                                    ['id' => 'office-space', 'name' => 'Office Space'],
                                    ['id' => 'retail', 'name' => 'Retail'],
                                    ['id' => 'shop', 'name' => 'Shop'],
                                    ['id' => 'showroom', 'name' => 'Showroom'],
                                    ['id' => 'warehouse', 'name' => 'Warehouse'],
                                    ['id' => 'factory', 'name' => 'Factory'],
                                    ['id' => 'business-center', 'name' => 'Business Center'],
                                    ['id' => 'co-working-space', 'name' => 'Co-Working Space'],
                                    ['id' => 'staff-accommodation', 'name' => 'Staff Accommodation'],
                                    ['id' => 'land', 'name' => 'Land'],
                                    ['id' => 'farm', 'name' => 'Farm'],
                                ];
                                $selected = (isset($deal) ? $deal->unit_type : '');
                                echo render_select('unit_type', $unit_types, ['id', ['name']], 'Unit Type', $selected, ['data-none-selected-text' => '- Select Unit Type -']);
                                ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->unit_price : ''); ?>
                                <div class="form-group">
                                    <label for="unit_price_display" class="control-label">Unit Price</label>
                                    <div class="input-group">
                                        <input type="text" id="unit_price_display" class="form-control"
                                            placeholder="Unit Price">
                                        <span class="input-group-addon">AED</span>
                                    </div>
                                    <input type="hidden" id="unit_price" name="unit_price" value="<?php echo $v; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->building_number : ''); ?>
                                <?php echo render_input('building_number', 'Building Number', $v); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->floor_number : ''); ?>
                                <?php echo render_input('floor_number', 'Floor Number', $v); ?>
                            </div>
                            <div class="col-md-6">
                                <?php
                                $selected = (isset($deal) ? $deal->developers : '');
                                echo render_select('developers', $developers, ['id', ['name']], 'Developer', $selected, ['data-none-selected-text' => '- Select Developer -', 'data-live-search' => 'true']);
                                ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <?php
                                $selected = (isset($deal) ? $deal->project : '');
                                echo render_select('project', $projects, ['id', ['name']], 'Project', $selected, ['data-none-selected-text' => '- Select Project -', 'data-live-search' => 'true']);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial Details -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-dollar"></i> Financial Details</div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->down_payment : ''); ?>
                                <div class="form-group">
                                    <label for="down_payment_display" class="control-label">Down Payment</label>
                                    <div class="input-group">
                                        <input type="text" id="down_payment_display" class="form-control"
                                            placeholder="Down Payment">
                                        <span class="input-group-addon">AED</span>
                                    </div>
                                    <input type="hidden" id="down_payment" name="down_payment"
                                        value="<?php echo $v; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->dld_fee : ''); ?>
                                <div class="form-group">
                                    <label for="dld_fee_display" class="control-label">DLD Fee</label>
                                    <div class="input-group">
                                        <input type="text" id="dld_fee_display" class="form-control"
                                            placeholder="DLD Fee">
                                        <span class="input-group-addon">AED</span>
                                    </div>
                                    <input type="hidden" id="dld_fee" name="dld_fee" value="<?php echo $v; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->total_commission : ''); ?>
                                <div class="form-group">
                                    <label for="total_commission_display" class="control-label">Total Commission</label>
                                    <div class="input-group">
                                        <input type="text" id="total_commission_display" class="form-control"
                                            placeholder="Total Commission">
                                        <span class="input-group-addon">AED</span>
                                    </div>
                                    <input type="hidden" id="total_commission" name="total_commission"
                                        value="<?php echo $v; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->company_commission : ''); ?>
                                <div class="form-group">
                                    <label for="company_commission_display" class="control-label">Company
                                        Commission</label>
                                    <div class="input-group">
                                        <input type="text" id="company_commission_display" class="form-control"
                                            placeholder="Company Commission">
                                        <span class="input-group-addon">AED</span>
                                    </div>
                                    <input type="hidden" id="company_commission" name="company_commission"
                                        value="<?php echo $v; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->outside_commission : ''); ?>
                                <div class="form-group">
                                    <label for="outside_commission_display" class="control-label">Outside
                                        Commission</label>
                                    <div class="input-group">
                                        <input type="text" id="outside_commission_display" class="form-control"
                                            placeholder="Outside Commission">
                                        <span class="input-group-addon">AED</span>
                                    </div>
                                    <input type="hidden" id="outside_commission" name="outside_commission"
                                        value="<?php echo $v; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <?php $v = (isset($deal) ? $deal->resolved_amount : ''); ?>
                                <div class="form-group">
                                    <label for="resolved_amount_display" class="control-label">Received Amount</label>
                                    <div class="input-group">
                                        <input type="text" id="resolved_amount_display" class="form-control"
                                            placeholder="Received Amount">
                                        <span class="input-group-addon">AED</span>
                                    </div>
                                    <input type="hidden" id="resolved_amount" name="resolved_amount"
                                        value="<?php echo $v; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Agent Commission -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-percent"></i> Agent Commission</div>
                    <div class="panel-body">
                        <?php
                        $saved_agents = [];
                        if (isset($deal) && !empty($deal->agent)) {
                            $decoded = json_decode($deal->agent, true);
                            if (is_array($decoded)) {
                                $saved_agents = $decoded;
                            }
                        }
                        // Exclude staff ID 1
                        $saved_agents = array_filter($saved_agents, function ($member) {
                            return $member['staffid'] != 1;
                        });
                        ?>
                        <div id="deal-agents-container">
                            <?php foreach ($saved_agents as $entry):
                                $aid = isset($entry['staffid']) ? $entry['staffid'] : '';
                                $acomm = isset($entry['commission']) ? $entry['commission'] : '';
                                ?>
                                <div class="deal-agent-row" style="margin-bottom: 10px;">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <select class="form-control selectpicker" name="agent_staffid[]"
                                                data-live-search="true" data-none-selected-text="- Select Agent -">
                                                <option value="">- Select Agent -</option>
                                                <?php if (isset($members) && is_array($members)): ?>
                                                    <?php foreach ($members as $m): ?>
                                                        <?php if ($m['staffid'] != 1) { ?>
                                                            <option value="<?php echo $m['staffid']; ?>" <?php echo ($m['staffid'] == $aid) ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($m['firstname'] . ' ' . $m['lastname']); ?>
                                                            </option>
                                                        <?php } ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="input-group">
                                                <input type="text" class="form-control deal-agent-commission-display"
                                                    placeholder="Commission"
                                                    value="<?php echo $acomm !== '' ? number_format((float) $acomm, 0, '.', ',') : ''; ?>">
                                                <span class="input-group-addon">AED</span>
                                            </div>
                                            <input type="hidden" name="agent_commission[]"
                                                class="deal-agent-commission-hidden"
                                                value="<?php echo htmlspecialchars($acomm); ?>">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger btn-sm remove-deal-agent-row"><i
                                                    class="fa fa-minus"></i></button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-success btn-sm mtop10" id="add-deal-agent-btn"><i
                                class="fa fa-plus"></i> Add Agent</button>

                        <div class="row mtop15">
                            <div class="col-md-12">
                                <?php $v = (isset($deal) ? $deal->deal_value : ''); ?>
                                <div class="form-group">
                                    <label for="deal_value_display" class="control-label">Deal Value</label>
                                    <div class="input-group">
                                        <input type="text" id="deal_value_display" class="form-control"
                                            placeholder="Deal Value">
                                        <span class="input-group-addon">AED</span>
                                    </div>
                                    <input type="hidden" id="deal_value" name="deal_value" value="<?php echo $v; ?>">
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
                        // Read-only display values from other sections
                        $summary_display = [
                            'Unit Price' => isset($deal) ? $deal->unit_price : '',
                            'Down Payment' => isset($deal) ? $deal->down_payment : '',
                            'DLD Fee' => isset($deal) ? $deal->dld_fee : '',
                            'Total Commission' => isset($deal) ? $deal->total_commission : '',
                            'Company Commission' => isset($deal) ? $deal->company_commission : '',
                            'Outside Commission' => isset($deal) ? $deal->outside_commission : '',
                            'Deal Value' => isset($deal) ? $deal->deal_value : '',
                        ];
                        foreach ($summary_display as $label => $val) { ?>
                            <div class="row tw-mb-2">
                                <div class="col-md-6">
                                    <span class="tw-font-medium text-muted"><?php echo $label; ?></span>
                                </div>
                                <div class="col-md-6 text-right">
                                    <span
                                        class="bold"><?php echo ($val !== '' && $val !== null) ? number_format((float) $val, 2) : '-'; ?></span>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        <?php } ?>

                        <hr class="tw-my-3" />

                        <?php $v = (isset($deal) ? $deal->admin_fee : ''); ?>
                        <div class="form-group">
                            <label for="admin_fee_display" class="control-label">Admin Fee</label>
                            <div class="input-group">
                                <input type="text" id="admin_fee_display" class="form-control" placeholder="Admin Fee">
                                <span class="input-group-addon">AED</span>
                            </div>
                            <input type="hidden" id="admin_fee" name="admin_fee" value="<?php echo $v; ?>">
                        </div>

                        <?php $v = (isset($deal) ? $deal->paid_amount : ''); ?>
                        <div class="form-group">
                            <label for="paid_amount_display" class="control-label">Paid Amount</label>
                            <div class="input-group">
                                <input type="text" id="paid_amount_display" class="form-control"
                                    placeholder="Paid Amount">
                                <span class="input-group-addon">AED</span>
                            </div>
                            <input type="hidden" id="paid_amount" name="paid_amount" value="<?php echo $v; ?>">
                        </div>

                        <?php $v = (isset($deal) ? $deal->unpaid_amount : ''); ?>
                        <div class="form-group">
                            <label for="unpaid_amount_display" class="control-label">Unpaid Amount</label>
                            <div class="input-group">
                                <input type="text" id="unpaid_amount_display" class="form-control"
                                    placeholder="Unpaid Amount">
                                <span class="input-group-addon">AED</span>
                            </div>
                            <input type="hidden" id="unpaid_amount" name="unpaid_amount" value="<?php echo $v; ?>">
                        </div>
                    </div>
                </div>

                <!-- KYC Documents (Attachments) -->
                <div class="panel_s">
                    <div class="panel-heading">
                        <i class="fa fa-paperclip"></i> KYC Documents (Attachments)
                        <span class="text-danger">*</span>
                        <small class="text-muted">(At least one document required)</small>
                    </div>
                    <div class="panel-body">
                        <div id="deal-attachments-form" class="dropzone dropzone-manual"
                            style="min-height: 150px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 20px;">
                            <div id="dealAttachmentsDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-3x" style="margin-top: 20px; color: #999;"></i></p>
                                <p style="font-size: 14px; color: #666;">Drag & drop files here or click to upload</p>
                            </div>
                            <div class="deal-attachments-previews"></div>
                        </div>

                        <?php if (isset($deal) && !empty($deal->attachments)) {
                            $deal_files = json_decode($deal->attachments, true);
                            if (is_array($deal_files) && count($deal_files) > 0) { ?>
                                <div class="row mtop15">
                                    <?php foreach ($deal_files as $file) {
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        ?>
                                        <div class="col-md-6 mbot10" data-file-url="<?php echo $file; ?>">
                                            <div class="thumbnail-wrapper" style="position: relative;">
                                                <?php if ($is_image) { ?>
                                                    <a href="<?php echo $file; ?>" data-lightbox="kyc-gallery"
                                                        data-title="<?php echo basename($file); ?>">
                                                        <img src="<?php echo $file; ?>" class="img-thumbnail"
                                                            style="width: 100%; height: 140px; object-fit: cover; cursor: pointer; transition: opacity 0.3s ease;"
                                                            onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                                    </a>
                                                <?php } else { ?>
                                                    <div class="text-center"
                                                        style="padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                        <i class="fa fa-file-pdf fa-2x text-danger tw-mb-3"></i>
                                                        <p class="small no-margin mtop5 tw-font-medium" style="word-break: break-all;">
                                                            <?php echo basename($file); ?>
                                                        </p>
                                                        <div class="mtop5">
                                                            <a href="<?php echo $file; ?>" target="_blank"
                                                                class="btn btn-default btn-xs" data-toggle="tooltip" title="View"><i
                                                                    class="fa fa-eye"></i></a>
                                                            <a href="<?php echo $file; ?>" download class="btn btn-default btn-xs"
                                                                data-toggle="tooltip" title="Download"><i
                                                                    class="fa fa-download"></i></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <div class="delete-icon"
                                                    style="position: absolute; width: 20px; height: 20px; top: 7px; right: 7px; cursor: pointer; background: rgba(255,255,255,0.8); padding: 5px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2;"
                                                    onclick="delete_deal_attachment(<?php echo $deal->id; ?>, '<?php echo $file; ?>', this, 'attachments')">
                                                    <i class="fa fa-times text-danger"></i>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php }
                        } ?>
                    </div>
                </div>

                <!-- Personal Documents (Passport, Emirates ID) -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-id-card"></i> Personal Documents (Passport, Emirates ID)
                    </div>
                    <div class="panel-body">
                        <div id="personal-documents-form" class="dropzone dropzone-manual"
                            style="min-height: 120px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 15px;">
                            <div id="personalDocsDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-2x" style="margin-top: 10px; color: #999;"></i></p>
                                <p style="font-size: 13px; color: #666;">Upload personal documents</p>
                            </div>
                            <div class="personal-documents-previews"></div>
                        </div>

                        <?php if (isset($deal) && !empty($deal->personal_documents)) {
                            $pd_files = json_decode($deal->personal_documents, true);
                            if (is_array($pd_files) && count($pd_files) > 0) { ?>
                                <div class="row mtop15">
                                    <?php foreach ($pd_files as $file) {
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        ?>
                                        <div class="col-md-4 mbot10" data-file-url="<?php echo $file; ?>">
                                            <div class="thumbnail-wrapper" style="position: relative;">
                                                <?php if ($is_image) { ?>
                                                    <a href="<?php echo $file; ?>" data-lightbox="personal-gallery"
                                                        data-title="<?php echo basename($file); ?>">
                                                        <img src="<?php echo $file; ?>" class="img-thumbnail"
                                                            style="width: 100%; height: 140px; object-fit: cover; cursor: pointer; transition: opacity 0.3s ease;"
                                                            onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                                    </a>
                                                <?php } else { ?>
                                                    <div class="text-center"
                                                        style="padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                        <i class="fa fa-file-pdf-o fa-2x text-danger"></i>
                                                        <p class="small no-margin mtop5 tw-font-medium" style="word-break: break-all;">
                                                            <?php echo basename($file); ?>
                                                        </p>
                                                        <div class="mtop5">
                                                            <a href="<?php echo $file; ?>" target="_blank"
                                                                class="btn btn-default btn-xs" data-toggle="tooltip" title="View"><i
                                                                    class="fa fa-eye"></i></a>
                                                            <a href="<?php echo $file; ?>" download class="btn btn-default btn-xs"
                                                                data-toggle="tooltip" title="Download"><i
                                                                    class="fa fa-download"></i></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <div class="delete-icon"
                                                    style="position: absolute; width: 20px; height: 20px; top: 7px; right: 7px; cursor: pointer; background: rgba(255,255,255,0.8); padding: 5px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2;"
                                                    onclick="delete_deal_attachment(<?php echo $deal->id; ?>, '<?php echo $file; ?>', this, 'personal_documents')">
                                                    <i class="fa fa-times text-danger"></i>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php }
                        } ?>
                    </div>
                </div>

                <!-- Finance Documents (Cheque, Bank Transfer, Receipts) -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-money"></i> Finance Documents (Cheque, Bank Transfer,
                        Receipts)</div>
                    <div class="panel-body">
                        <div id="finance-documents-form" class="dropzone dropzone-manual"
                            style="min-height: 120px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 15px;">
                            <div id="financeDocsDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-2x" style="margin-top: 10px; color: #999;"></i></p>
                                <p style="font-size: 13px; color: #666;">Upload finance documents</p>
                            </div>
                            <div class="finance-documents-previews"></div>
                        </div>

                        <?php if (isset($deal) && !empty($deal->finance_documents)) {
                            $fd_files = json_decode($deal->finance_documents, true);
                            if (is_array($fd_files) && count($fd_files) > 0) { ?>
                                <div class="row mtop15">
                                    <?php foreach ($fd_files as $file) {
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        ?>
                                        <div class="col-md-4 mbot10" data-file-url="<?php echo $file; ?>">
                                            <div class="thumbnail-wrapper" style="position: relative;">
                                                <?php if ($is_image) { ?>
                                                    <a href="<?php echo $file; ?>" data-lightbox="finance-gallery"
                                                        data-title="<?php echo basename($file); ?>">
                                                        <img src="<?php echo $file; ?>" class="img-thumbnail"
                                                            style="width: 100%; height: 140px; object-fit: cover; cursor: pointer; transition: opacity 0.3s ease;"
                                                            onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                                    </a>
                                                <?php } else { ?>
                                                    <div class="text-center"
                                                        style="padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                        <i class="fa fa-file-pdf-o fa-2x text-danger"></i>
                                                        <p class="small no-margin mtop5 tw-font-medium" style="word-break: break-all;">
                                                            <?php echo basename($file); ?>
                                                        </p>
                                                        <div class="mtop5">
                                                            <a href="<?php echo $file; ?>" target="_blank"
                                                                class="btn btn-default btn-xs" data-toggle="tooltip" title="View"><i
                                                                    class="fa fa-eye"></i></a>
                                                            <a href="<?php echo $file; ?>" download class="btn btn-default btn-xs"
                                                                data-toggle="tooltip" title="Download"><i
                                                                    class="fa fa-download"></i></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <div class="delete-icon"
                                                    style="position: absolute; width: 20px; height: 20px; top: 7px; right: 7px; cursor: pointer; background: rgba(255,255,255,0.8); padding: 5px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2;"
                                                    onclick="delete_deal_attachment(<?php echo $deal->id; ?>, '<?php echo $file; ?>', this, 'finance_documents')">
                                                    <i class="fa fa-times text-danger"></i>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php }
                        } ?>
                    </div>
                </div>

                <!-- Property Documents (Title Deed, Site Plan) -->
                <div class="panel_s">
                    <div class="panel-heading"><i class="fa fa-file-text"></i> Property Documents (Title Deed, Site
                        Plan)</div>
                    <div class="panel-body">
                        <div id="property-documents-form" class="dropzone dropzone-manual"
                            style="min-height: 120px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 15px;">
                            <div id="propertyDocsDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-2x" style="margin-top: 10px; color: #999;"></i></p>
                                <p style="font-size: 13px; color: #666;">Upload property documents</p>
                            </div>
                            <div class="property-documents-previews"></div>
                        </div>

                        <?php if (isset($deal) && !empty($deal->property_documents)) {
                            $prd_files = json_decode($deal->property_documents, true);
                            if (is_array($prd_files) && count($prd_files) > 0) { ?>
                                <div class="row mtop15">
                                    <?php foreach ($prd_files as $file) {
                                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        ?>
                                        <div class="col-md-6 mbot10" data-file-url="<?php echo $file; ?>">
                                            <div class="thumbnail-wrapper" style="position: relative;">
                                                <?php if ($is_image) { ?>
                                                    <a href="<?php echo $file; ?>" data-lightbox="property-gallery"
                                                        data-title="<?php echo basename($file); ?>">
                                                        <img src="<?php echo $file; ?>" class="img-thumbnail"
                                                            style="width: 100%; height: 140px; object-fit: cover; cursor: pointer; transition: opacity 0.3s ease;"
                                                            onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                                    </a>
                                                <?php } else { ?>
                                                    <div class="text-center"
                                                        style="padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                        <i class="fa fa-file-pdf-o fa-2x text-danger"></i>
                                                        <p class="small no-margin mtop5 tw-font-medium" style="word-break: break-all;">
                                                            <?php echo basename($file); ?>
                                                        </p>
                                                        <div class="mtop5">
                                                            <a href="<?php echo $file; ?>" target="_blank"
                                                                class="btn btn-default btn-xs" data-toggle="tooltip" title="View"><i
                                                                    class="fa fa-eye"></i></a>
                                                            <a href="<?php echo $file; ?>" download class="btn btn-default btn-xs"
                                                                data-toggle="tooltip" title="Download"><i
                                                                    class="fa fa-download"></i></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <div class="delete-icon"
                                                    style="position: absolute; width: 20px; height: 20px; top: 7px; right: 7px; cursor: pointer; background: rgba(255,255,255,0.8); padding: 5px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2;"
                                                    onclick="delete_deal_attachment(<?php echo $deal->id; ?>, '<?php echo $file; ?>', this, 'property_documents')">
                                                    <i class="fa fa-times text-danger"></i>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php }
                        } ?>
                    </div>
                </div>


            </div>
        </div>

        <?php echo form_close(); ?>
    </div>
</div>
<?php init_tail(); ?>
<style>
    /* Override default Dropzone hover styles for deal document previews */
    #deal-attachments-form .dz-preview .dz-details,
    #personal-documents-form .dz-preview .dz-details,
    #finance-documents-form .dz-preview .dz-details,
    #property-documents-form .dz-preview .dz-details {
        height: 50px;
        position: static !important;
        opacity: 1 !important;
        background: none !important;
        padding: 0 !important;
        color: inherit !important;
    }

    .dropzone .dz-preview .dz-details .dz-size {
        font-size: 12px !important;
    }

    #deal-attachments-form .dz-preview:hover .dz-details,
    #personal-documents-form .dz-preview:hover .dz-details,
    #finance-documents-form .dz-preview:hover .dz-details,
    #property-documents-form .dz-preview:hover .dz-details {
        height: 50px;

        background: none !important;
        opacity: 1 !important;
    }

    #deal-attachments-form .dz-preview .dz-image,
    #personal-documents-form .dz-preview .dz-image,
    #finance-documents-form .dz-preview .dz-image,
    #property-documents-form .dz-preview .dz-image {
        border-radius: 6px !important;
        overflow: hidden !important;
    }

    #deal-attachments-form .dz-preview:hover .dz-image img,
    #personal-documents-form .dz-preview:hover .dz-image img,
    #finance-documents-form .dz-preview:hover .dz-image img,
    #property-documents-form .dz-preview:hover .dz-image img {
        filter: none !important;
        transform: none !important;
    }

    #deal-attachments-form .dz-preview .dz-success-mark,
    #deal-attachments-form .dz-preview .dz-error-mark,
    #deal-attachments-form .dz-preview .dz-progress,
    #personal-documents-form .dz-preview .dz-success-mark,
    #personal-documents-form .dz-preview .dz-error-mark,
    #personal-documents-form .dz-preview .dz-progress,
    #finance-documents-form .dz-preview .dz-success-mark,
    #finance-documents-form .dz-preview .dz-error-mark,
    #finance-documents-form .dz-preview .dz-progress,
    #property-documents-form .dz-preview .dz-success-mark,
    #property-documents-form .dz-preview .dz-error-mark,
    #property-documents-form .dz-preview .dz-progress {
        display: none !important;
    }

    #deal-attachments-form .dz-preview .dz-remove,
    #personal-documents-form .dz-preview .dz-remove,
    #finance-documents-form .dz-preview .dz-remove,
    #property-documents-form .dz-preview .dz-remove {
        margin-bottom: 15px;
        position: relative;
        z-index: 30;
    }
</style>
<script>
    Dropzone.autoDiscover = false;
    var dealAttachmentsDropzone;
    var personalDocsDropzone;
    var financeDocsDropzone;
    var propertyDocsDropzone;

    // ============ AGENT ROWS WIDGET — global scope ============
    function buildAgentRowHtml() {
        var membersHtml = '<option value="">- Select Agent -</option>';
        <?php if (isset($members) && is_array($members)): ?>
            <?php foreach ($members as $m): ?>
                <?php if ($m['staffid'] != 1) { ?>
                    membersHtml += '<option value="<?php echo $m['staffid']; ?>"><?php echo addslashes($m['firstname'] . ' ' . $m['lastname']); ?></option>';
                <?php } ?>
            <?php endforeach; ?>
        <?php endif; ?>

        var html = '<div class="deal-agent-row" style="margin-bottom: 10px;">';
        html += '<div class="row">';
        html += '<div class="col-md-5">';
        html += '<select class="form-control selectpicker" name="agent_staffid[]" data-live-search="true" data-none-selected-text="- Select Agent -">' + membersHtml + '</select>';
        html += '</div>';
        html += '<div class="col-md-5">';
        html += '<div class="input-group"><input type="text" class="form-control deal-agent-commission-display" placeholder="Commission"><span class="input-group-addon">AED</span></div>';
        html += '<input type="hidden" name="agent_commission[]" class="deal-agent-commission-hidden" value="">';
        html += '</div>';
        html += '<div class="col-md-2"><button type="button" class="btn btn-danger btn-sm remove-deal-agent-row"><i class="fa fa-minus"></i></button></div>';
        html += '</div></div>';
        return html;
    }

    function syncAgentEmptyState() {
        if ($('#deal-agents-container .deal-agent-row').length === 0) {
            if ($('#deal-agents-empty').length === 0) {
                $('#deal-agents-container').after('<p id="deal-agents-empty" class="text-muted" style="margin:6px 0 4px;">No agents added.</p>');
            }
        } else {
            $('#deal-agents-empty').remove();
        }
    }

    function refreshAgentDropdowns() {
        // Collect all currently selected staffids
        var selected = {};
        $('#deal-agents-container .deal-agent-row').each(function () {
            var val = $(this).find('select[name="agent_staffid[]"]').val();
            if (val) { selected[val] = true; }
        });
        // For each row, disable options selected in OTHER rows
        $('#deal-agents-container .deal-agent-row').each(function () {
            var $select = $(this).find('select[name="agent_staffid[]"]');
            var thisVal = $select.val();
            $select.find('option').each(function () {
                var optVal = $(this).val();
                if (!optVal) { return; }
                $(this).prop('disabled', selected[optVal] && optVal !== thisVal);
            });
            $select.selectpicker('refresh');
        });
    }
    // ============ END AGENT ROWS WIDGET ============

    $(function () {
        init_datepicker();
        init_selectpicker();
        appLightbox();

        syncAgentEmptyState();
        refreshAgentDropdowns();

        $('#add-deal-agent-btn').on('click', function () {
            var $row = $(buildAgentRowHtml());
            $('#deal-agents-container').append($row);
            $row.find('.selectpicker').selectpicker();
            syncAgentEmptyState();
            refreshAgentDropdowns();
        });

        $(document).on('click', '.remove-deal-agent-row', function () {
            $(this).closest('.deal-agent-row').remove();
            syncAgentEmptyState();
            refreshAgentDropdowns();
        });

        $(document).on('change', 'select[name="agent_staffid[]"]', function () {
            refreshAgentDropdowns();
        });

        $(document).on('input', '.deal-agent-commission-display', function () {
            var unformatted = $(this).val().replace(/,/g, '').replace(/[^0-9.]/g, '');
            var parts = unformatted.split('.');
            if (parts.length > 2) { unformatted = parts[0] + '.' + parts.slice(1).join(''); }
            $(this).closest('.deal-agent-row').find('.deal-agent-commission-hidden').val(unformatted);
            $(this).css('border-color', '');
            $(this).val(parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',') + (parts.length > 1 ? '.' + parts[1] : ''));
        });


        // Custom preview template — no progress bar since autoProcessQueue is off
        var dzPreviewTemplate = '<div class="dz-preview dz-file-preview" style="display:inline-block; width:120px; margin:8px; vertical-align:top; text-align:center; position:relative;">'
            + '<div class="dz-image" style="width:120px; height:100px; overflow:hidden; border-radius:6px; border:1px solid #ddd; background:#f5f5f5; display:flex; align-items:center; justify-content:center;">'
            + '<img data-dz-thumbnail style="max-width:100%; max-height:100%; object-fit:cover;" />'
            + '</div>'
            + '<div class="dz-details" style="margin-top:4px;">'
            + '<div class="dz-filename" style="font-size:11px; color:#555; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:120px;" data-dz-name></div>'
            + '<div class="dz-size" style="font-size:10px; color:#999;" data-dz-size></div>'
            + '</div>'
            + '<a class="dz-remove" href="javascript:void(0);" data-dz-remove style="font-size:11px; color:#c0392b; display:block; margin-top:2px;">Remove</a>'
            + '</div>';

        var dzConfig = {
            url: admin_url + 'deals/deal',
            paramName: 'file',
            addRemoveLinks: false,
            autoProcessQueue: false,
            acceptedFiles: 'image/*,.pdf',
            previewTemplate: dzPreviewTemplate
        };

        // KYC Documents
        if ($('#deal-attachments-form').length > 0) {
            dealAttachmentsDropzone = new Dropzone("#deal-attachments-form", $.extend({}, dzConfig, {
                clickable: '#dealAttachmentsDragArea',
                previewsContainer: '.deal-attachments-previews'
            }));
        }

        // Personal Documents
        if ($('#personal-documents-form').length > 0) {
            personalDocsDropzone = new Dropzone("#personal-documents-form", $.extend({}, dzConfig, {
                clickable: '#personalDocsDragArea',
                previewsContainer: '.personal-documents-previews'
            }));
        }

        // Finance Documents
        if ($('#finance-documents-form').length > 0) {
            financeDocsDropzone = new Dropzone("#finance-documents-form", $.extend({}, dzConfig, {
                clickable: '#financeDocsDragArea',
                previewsContainer: '.finance-documents-previews'
            }));
        }

        // Property Documents
        if ($('#property-documents-form').length > 0) {
            propertyDocsDropzone = new Dropzone("#property-documents-form", $.extend({}, dzConfig, {
                clickable: '#propertyDocsDragArea',
                previewsContainer: '.property-documents-previews'
            }));
        }

        // For non-image files (PDFs), replace empty thumbnail with a file icon
        function addPdfIconHandler(dzInstance) {
            if (!dzInstance) return;
            dzInstance.on('addedfile', function (file) {
                if (!file.type.match(/image.*/)) {
                    var imgEl = file.previewElement.querySelector('.dz-image');
                    if (imgEl) {
                        imgEl.innerHTML = '<i class="fa fa-file-pdf" style="font-size:40px; color:#c0392b;"></i>';
                    }
                }
            });
        }
        addPdfIconHandler(dealAttachmentsDropzone);
        addPdfIconHandler(personalDocsDropzone);
        addPdfIconHandler(financeDocsDropzone);
        addPdfIconHandler(propertyDocsDropzone);

        // Custom form submission with Dropzone files
        var dealValidationRules = {
            deal_name: 'required',
            close_date: 'required',
            deal_status: 'required',
            addedfrom: 'required'
        };

        appValidateForm($('#deal-form'), dealValidationRules, deal_form_handler);

        // Number formatting functions (similar to profile.php lead_value)
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        function unformatNumber(str) {
            return str.replace(/,/g, '');
        }

        // Initialize all price fields with formatting
        var priceFields = [
            'unit_price', 'down_payment', 'dld_fee', 'total_commission',
            'company_commission', 'outside_commission', 'resolved_amount',
            'deal_value', 'admin_fee', 'paid_amount', 'unpaid_amount'
        ];

        priceFields.forEach(function (fieldName) {
            var hiddenField = $('#' + fieldName);
            var displayField = $('#' + fieldName + '_display');

            // Initialize display value with formatting
            if (hiddenField.val()) {
                displayField.val(formatNumber(hiddenField.val()));
            }

            // Update hidden field on input
            displayField.on('input', function () {
                var unformatted = unformatNumber($(this).val());
                // Allow only numbers and decimal point
                unformatted = unformatted.replace(/[^0-9.]/g, '');
                // Ensure only one decimal point
                var parts = unformatted.split('.');
                if (parts.length > 2) {
                    unformatted = parts[0] + '.' + parts.slice(1).join('');
                }
                hiddenField.val(unformatted);
                $(this).val(formatNumber(parts[0]) + (parts.length > 1 ? '.' + parts[1] : ''));
            });
        });

        // Build project->developer mapping and filter projects when developer changes
        <?php
        $proj_map = [];
        if (isset($projects) && is_array($projects)) {
            foreach ($projects as $p) {
                $proj_map[$p['id']] = isset($p['developer_id']) ? $p['developer_id'] : '';
            }
        }
        ?>
        var projectDevelopers = <?php echo json_encode($proj_map); ?> || {};

        function filterProjectsByDeveloper(developerId) {
            var $project = $('#project');
            if (!$project.length) return;
            var currentVal = $project.val();

            $project.find('option').each(function () {
                var val = $(this).attr('value');
                if (!val) {
                    $(this).show();
                    return;
                }
                var dev = projectDevelopers[val] ? projectDevelopers[val].toString() : '';
                if (!developerId || developerId === '' || dev === '' || dev === developerId.toString()) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });

            // If currently selected project does not belong to selected developer, clear it
            if (currentVal && projectDevelopers[currentVal] && projectDevelopers[currentVal].toString() !== (developerId ? developerId.toString() : '')) {
                $project.val('');
            }

            // Refresh selectpicker if present
            if ($project.selectpicker) {
                $project.selectpicker('refresh');
            }
        }

        // On developer change, filter projects
        $('#developers').on('change', function () {
            var dev = $(this).val();
            filterProjectsByDeveloper(dev);
        });

        // Initialize filtering on load
        filterProjectsByDeveloper($('#developers').val());
    });

    function deal_form_handler(form) {
        form = $(form);

        // Validate agent rows — both agent and commission must be filled
        var agentValid = true;
        $('#deal-agents-container .deal-agent-row').each(function () {
            var staffid = $(this).find('select[name="agent_staffid[]"]').val();
            var commission = $(this).find('input.deal-agent-commission-hidden').val();
            var $select = $(this).find('select[name="agent_staffid[]"]');
            var $commInput = $(this).find('input.deal-agent-commission-display');

            // Reset borders
            $select.closest('.bootstrap-select').css('border', '');
            $commInput.css('border-color', '');

            if (!staffid && !commission) {
                // Both empty — highlight both
                $select.closest('.bootstrap-select').css('border', '1px solid #e74c3c');
                $commInput.css('border-color', '#e74c3c');
                agentValid = false;
            } else if (!staffid) {
                $select.closest('.bootstrap-select').css('border', '1px solid #e74c3c');
                agentValid = false;
            } else if (!commission) {
                $commInput.css('border-color', '#e74c3c');
                agentValid = false;
            }
        });
        if (!agentValid) {
            alert('Please fill in both Agent and Commission for all agent rows, or remove incomplete rows.');
            return false;
        }
        // Validate KYC attachments - at least one is mandatory for new deals
        var isEdit = $('input[name="isedit"]').length > 0;
        if (!isEdit) {
            var hasExistingAttachments = false;
            var hasQueuedAttachments = false;

            // Check if there are queued files in dropzone
            if (typeof dealAttachmentsDropzone !== 'undefined' && dealAttachmentsDropzone) {
                hasQueuedAttachments = dealAttachmentsDropzone.getQueuedFiles().length > 0;
            }

            if (!hasQueuedAttachments) {
                alert_float('danger', 'At least one KYC document is required');
                $('.deal-form-submiter').removeClass('disabled');
                // Scroll to KYC section
                $('html, body').animate({
                    scrollTop: $('#deal-attachments-form').offset().top - 100
                }, 500);
                return false;
            }
        } else {
            // For edit mode, check if at least one attachment exists (existing or new)
            var hasExistingAttachments = $('[data-file-url]').length > 0;
            var hasQueuedAttachments = false;

            if (typeof dealAttachmentsDropzone !== 'undefined' && dealAttachmentsDropzone) {
                hasQueuedAttachments = dealAttachmentsDropzone.getQueuedFiles().length > 0;
            }

            if (!hasExistingAttachments && !hasQueuedAttachments) {
                alert_float('danger', 'At least one KYC document is required');
                $('.deal-form-submiter').removeClass('disabled');
                // Scroll to KYC section
                $('html, body').animate({
                    scrollTop: $('#deal-attachments-form').offset().top - 100
                }, 500);
                return false;
            }
        }

        var formData = new FormData(form[0]);

        // Selectpicker hides original selects — re-append their values to FormData
        var selectFields = ['deal_status', 'deal_type', 'deal_source', 'addedfrom',
            'client_classification', 'client_activity', 'client_country', 'project', 'developers'];
        $.each(selectFields, function (i, fieldName) {
            var val = $('#' + fieldName).val();
            if (val !== null && val !== undefined && val !== '') {
                formData.delete(fieldName);
                formData.append(fieldName, val);
            }
        });

        // Agent rows — re-append both staffid and commission explicitly
        formData.delete('agent_staffid[]');
        formData.delete('agent_commission[]');
        $('#deal-agents-container .deal-agent-row').each(function () {
            var staffid = $(this).find('select[name="agent_staffid[]"]').val();
            var commission = $(this).find('.deal-agent-commission-hidden').val();
            // If hidden field empty, read from display field
            if (!commission) {
                commission = $(this).find('.deal-agent-commission-display').val();
                if (commission) {
                    commission = commission.replace(/,/g, '').replace(/[^0-9.]/g, '');
                }
            }
            formData.append('agent_staffid[]', staffid || '');
            formData.append('agent_commission[]', commission || '');
        });

        // KYC attachments
        if (typeof dealAttachmentsDropzone !== 'undefined' && dealAttachmentsDropzone) {
            var files = dealAttachmentsDropzone.getQueuedFiles();
            for (var i = 0; i < files.length; i++) {
                formData.append('attachments[]', files[i]);
            }
        }

        // Personal documents
        if (typeof personalDocsDropzone !== 'undefined' && personalDocsDropzone) {
            var files = personalDocsDropzone.getQueuedFiles();
            for (var i = 0; i < files.length; i++) {
                formData.append('personal_documents[]', files[i]);
            }
        }

        // Finance documents
        if (typeof financeDocsDropzone !== 'undefined' && financeDocsDropzone) {
            var files = financeDocsDropzone.getQueuedFiles();
            for (var i = 0; i < files.length; i++) {
                formData.append('finance_documents[]', files[i]);
            }
        }

        // Property documents
        if (typeof propertyDocsDropzone !== 'undefined' && propertyDocsDropzone) {
            var files = propertyDocsDropzone.getQueuedFiles();
            for (var i = 0; i < files.length; i++) {
                formData.append('property_documents[]', files[i]);
            }
        }

        $('.deal-form-submiter').addClass('disabled');
        // ///log formdata items
        // for(var pair of formData.entries()) {
        //     console.log(pair[0]+ ': ' + pair[1]);
        // }
        // return

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                response = typeof response === 'string' ? JSON.parse(response) : response;

                if (response.success) {
                    if (response.url) {
                        window.location.href = response.url;
                    } else {
                        window.location.reload();
                    }
                } else {
                    alert_float('danger', response.message || 'An error occurred');
                    $('.deal-form-submiter').removeClass('disabled');
                }
            },
            error: function () {
                alert_float('danger', 'An error occurred. Please try again.');
                $('.deal-form-submiter').removeClass('disabled');
            }
        });

        return false;
    }

    function delete_deal_attachment(deal_id, file_url, element, field) {
        if (confirm_delete()) {
            $.post(admin_url + 'deals/delete_attachment', {
                deal_id: deal_id,
                file_url: file_url,
                field: field,
                <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
            }).done(function (response) {
                response = JSON.parse(response);
                if (response.success) {
                    $(element).closest('[data-file-url]').remove();
                    alert_float('success', 'Attachment deleted');
                } else {
                    alert_float('warning', 'Failed to delete attachment');
                }
            });
        }
    }
</script>
</body>

</html>