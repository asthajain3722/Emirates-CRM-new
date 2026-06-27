<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
            aria-hidden="true">&times;</span></button>
    <h4 class="modal-title">
        <?php if (isset($lead)) {
            echo '#' . $lead->id . ' - ' . $lead->full_name;
        } else {
            echo _l('add_new', _l('db_lead'));
        }
        ?>
    </h4>
</div>
<div class="modal-body">
    <div class="row">
        <div class="col-md-12">
            <?php if (isset($lead)) {
                echo form_hidden('db_lead_id', $lead->id);
            } ?>
            <div class="top-db-lead-menu">
                <?php if (isset($lead)) { ?>
                    <div class="horizontal-scrollable-tabs preview-tabs-top panel-full-width-tabs tw-mb-3">
                        <div class="scroller arrow-left"><i class="fa fa-angle-left"></i></div>
                        <div class="scroller arrow-right"><i class="fa fa-angle-right"></i></div>
                        <div class="horizontal-tabs">
                            <ul class="nav-tabs-horizontal nav nav-tabs" role="tablist">
                                <li role="presentation" class="active">
                                    <a href="#tab_db_lead_profile" aria-controls="tab_db_lead_profile" role="tab"
                                        data-toggle="tab">
                                        <?php echo _l('db_lead_profile'); ?>
                                    </a>
                                </li>
                                <?php if (isset($lead)) { ?>
                                    <li role="presentation">
                                        <a href="#db_lead_notes" aria-controls="db_lead_notes" role="tab" data-toggle="tab">
                                            <?php echo _l('staff_add_edit_notes'); ?>
                                        </a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#db_lead_activity" aria-controls="db_lead_activity" role="tab"
                                            data-toggle="tab">
                                            <?php echo _l('lead_add_edit_activity'); ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="tab_db_lead_profile">
                    <?php

                    $controller = isset($controller_name) ? $controller_name : 'db_leads';
                    $isViewMode = isset($lead) && !$openEdit;
                    ?>
                    <?php if (!$isViewMode) { ?>
                        <?php echo form_open(admin_url($controller . '/db_lead' . (isset($lead) ? '/' . $lead->id : '')), ['id' => 'db_lead_form', 'autocomplete' => 'off']); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <?php $value = (isset($lead) ? $lead->full_name : ''); ?>
                                <?php echo render_input('full_name', 'db_lead_full_name', $value, 'text'); ?>

                                <?php $value = (isset($lead) ? $lead->mobile_number : ''); ?>
                                <?php
                                if (is_admin() || !isset($lead) || (isset($lead) && $lead->assigned == get_staff_user_id())) {

                                    echo render_input('mobile_number', 'db_lead_mobile', $value, 'text', ['required' => true]);
                                }

                                ?>

                                <?php $value = (isset($lead) ? $lead->email : ''); ?>
                                <?php
                                if (is_admin() || !isset($lead) || (isset($lead) && $lead->assigned == get_staff_user_id())) {

                                    echo render_input('email', 'db_lead_email', $value, 'email');
                                }
                                ?>

                                <?php
                                $countries = get_all_countries();
                                $selected = '';
                                if (isset($lead)) {
                                    $selected = $lead->country;
                                }
                                echo render_select('country', $countries, ['country_id', 'short_name'], 'lead_country', $selected);
                                ?>

                                <?php
                                $languages_array = [];
                                foreach ($this->app->get_available_languages() as $availableLanguage) {
                                    $languages_array[] = ['id' => $availableLanguage, 'name' => ucfirst($availableLanguage)];
                                }
                                $selected = '';
                                if (isset($lead)) {
                                    $selected = $lead->language;
                                }
                                echo render_select('language', $languages_array, ['id', 'name'], 'form_lang_validation', $selected);
                                ?>

                                <?php $value = (isset($lead) ? $lead->area : ''); ?>
                                <?php echo render_input('area', 'Area', $value, 'text'); ?>



                                <?php $value = (isset($lead) ? $lead->unit_number : ''); ?>
                                <?php echo render_input('unit_number', 'Unit Number', $value, 'text'); ?>

                                <?php
                                $selected = '';
                                if (isset($lead)) {
                                    $selected = $lead->source;
                                }

                                echo render_select('source', $sources, ['id', 'name'], 'db_lead_source', $selected, ['required' => true]);
                                ?>

                                <?php
                                $property_types = [
                                    ['id' => 'off-plan', 'name' => 'Off-plan'],
                                    ['id' => 'secondary', 'name' => 'Secondary'],
                                ];
                                $selected = '';
                                if (isset($lead)) {
                                    $selected = $lead->property_status;
                                }
                                echo render_select('property_status', $property_types, ['id', 'name'], 'Property Status', $selected);
                                ?>

                                <?php
                                $selected = '';
                                if (isset($lead)) {
                                    $selected = $lead->unit_type;
                                }
                                echo render_select('unit_type', $unit_types, ['name', 'name'], 'db_lead_unit_type', $selected);
                                ?>

                                <div class="form-group">
                                    <label for="budget"><?php echo _l('db_lead_budget'); ?></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="budget_display" placeholder="0">
                                        <input type="hidden" name="budget" id="budget" value="<?php if (isset($lead)) {
                                            echo $lead->budget;
                                        } ?>">
                                        <div class="input-group-addon">
                                            AED
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <?php $value = (isset($lead) ? $lead->city : ''); ?>
                                <?php echo render_input('city', 'City', $value, 'text'); ?>

                                <?php $value = (isset($lead) ? $lead->observer : ''); ?>
                                <?php echo render_input('observer', 'Observer', $value, 'text'); ?>

                                <?php $value = (isset($lead) ? $lead->bedroom : ''); ?>
                                <?php echo render_input('bedroom', 'Bedroom', $value, 'number'); ?>
                                <?php
                                $selected = $status_id;
                                if (isset($lead)) {
                                    $selected = $lead->status;
                                }
                                echo render_select('status', $statuses, ['id', 'name'], 'db_lead_status', $selected);
                                ?>

                                <?php
                                // if ($can_change_assigned && $openEdit) {
                                //     $assigned_attrs = [];
                                //     $selected = (isset($lead) ? $lead->assigned : get_staff_user_id());
                                //     // if (
                                //     //     isset($lead)
                                //     //     && $lead->assigned == get_staff_user_id()
                                //     //     && $lead->addedfrom != get_staff_user_id()
                                //     //     && !is_admin($lead->assigned)
                                //     //     && !has_permission('leads', '', 'view')
                                //     // ) {
                                //     //     $assigned_attrs['disabled'] = true;
                                //     // }
                                //     echo render_select('assigned', $members, ['staffid', ['firstname', 'lastname']], 'lead_add_edit_assigned', intval($selected), $assigned_attrs);
                                // }
                                ?>

                                <?php
                                if (is_admin() || ($can_change_assigned && $openEdit)) {

                                    $assigned_attrs = [];
                                    $selected = (isset($lead) ? $lead->assigned : get_staff_user_id());

                                    // Remove staff with ID 1
                                    $members = array_filter($members, function ($member) {
                                        return $member['staffid'] != 1;
                                    });

                                    echo render_select(
                                        'assigned',
                                        $members,
                                        ['staffid', ['firstname', 'lastname']],
                                        'lead_add_edit_assigned',
                                        $selected,
                                        $assigned_attrs
                                    );
                                }
                                ?>

                                <?php $value = (isset($lead) ? $lead->location_preference : ''); ?>
                                <?php echo render_textarea('location_preference', 'db_lead_location', $value, ['rows' => 3]); ?>

                                <!-- <?php $value = (isset($lead) ? $lead->notes : ''); ?>
                                <?php echo render_textarea('notes', 'db_lead_notes', $value, ['rows' => 4]); ?> -->

                                <?php
                                $selected = '';
                                if (isset($lead)) {
                                    $selected = $lead->developer_id;
                                }
                                echo render_select('developer_id', $developers, ['id', 'name'], 'Developer', $selected);
                                ?>

                                <?php
                                $selected = '';
                                if (isset($lead)) {
                                    $selected = $lead->project_id;
                                }
                                echo render_select('project_id', $projects, ['id', 'name'], 'Project', $selected);
                                ?>

                                <div class="form-group">
                                    <label for="custom_fields">Custom Fields</label>
                                    <div id="custom-fields-container">
                                        <?php
                                        $custom_fields = [];
                                        if (isset($lead) && !empty($lead->custom_fields)) {
                                            $custom_fields = json_decode($lead->custom_fields, true);
                                            if (!is_array($custom_fields)) {
                                                $custom_fields = [];
                                            }
                                        }
                                        foreach ($custom_fields as $index => $field) {
                                            ?>
                                            <div class="custom-field-row" style="margin-bottom: 10px;">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control" name="custom_field_key[]"
                                                            placeholder="Field Name"
                                                            value="<?php echo htmlspecialchars($field['key']); ?>">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control" name="custom_field_value[]"
                                                            placeholder="Field Value"
                                                            value="<?php echo htmlspecialchars($field['value']); ?>">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm remove-custom-field"><i
                                                                class="fa fa-minus"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                    <button type="button" class="btn btn-success btn-sm mtop10" id="add-custom-field"><i
                                            class="fa fa-plus"></i> Add Custom Field</button>
                                </div>

                                <?php if (isset($lead)) { ?>
                                    <div class="checkbox checkbox-primary">
                                        <input type="checkbox" name="is_public" id="is_public" <?php echo ($lead->is_public == 1 ? 'checked' : ''); ?>>
                                        <label for="is_public"><?php echo _l('lead_public'); ?></label>
                                    </div>
                                <?php } else { ?>
                                    <div class="checkbox checkbox-primary">
                                        <input type="checkbox" name="is_public" id="is_public">
                                        <label for="is_public"><?php echo _l('lead_public'); ?></label>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default"
                                data-dismiss="modal"><?php echo _l('close'); ?></button>
                            <button type="submit"
                                class="btn btn-primary db-lead-save-btn"><?php echo _l('submit'); ?></button>
                        </div>
                        <?php echo form_close(); ?>
                    <?php } else { ?>
                        <!-- View Mode: Read-only display (styled like leads profile.php) -->
                        <div class="row mbot15" style="margin-top:12px;">
                            <hr class="no-margin" />
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-xs-12 lead-information-col">
                                <div class="lead-info-heading">
                                    <h4><?php echo _l('db_lead_full_name'); ?></h4>
                                </div>
                                <dl>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('db_lead_full_name'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->full_name) ? htmlspecialchars($lead->full_name) : '-'; ?>
                                    </dd>
                                    <?php if (is_admin() || (isset($lead) && $lead->assigned == get_staff_user_id())) { ?>
                                        <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                            <?php

                                            echo _l('db_lead_mobile'); ?>
                                        </dt>

                                        <dd class="tw-text-neutral-900 tw-mt-1">
                                            <?php


                                            echo !empty($lead->mobile_number) ? '<a href="tel:' . htmlspecialchars($lead->mobile_number) . '">' . htmlspecialchars($lead->mobile_number) . '</a>' : '-';


                                            ?>
                                        </dd>
                                    <?php } ?>
                                    <?php if (is_admin() || (isset($lead) && $lead->assigned == get_staff_user_id())) { ?>
                                        <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                            <?php echo _l('db_lead_email'); ?>
                                        </dt>
                                        <dd class="tw-text-neutral-900 tw-mt-1">
                                            <?php echo !empty($lead->email) ? '<a href="mailto:' . htmlspecialchars($lead->email) . '">' . htmlspecialchars($lead->email) . '</a>' : '-'; ?>
                                        </dd>
                                    <?php } ?>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('lead_country'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->country) ? get_country_short_name($lead->country) : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('form_lang_validation'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->language) ? ucfirst($lead->language) : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">Area</dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->area) ? htmlspecialchars($lead->area) : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">City</dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->city) ? htmlspecialchars($lead->city) : '-'; ?>
                                    </dd>
                                </dl>
                            </div>
                            <div class="col-md-4 col-xs-12 lead-information-col">
                                <div class="lead-info-heading">
                                    <h4><?php echo _l('db_lead_status'); ?></h4>
                                </div>
                                <dl>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500 no-mtop">
                                        <?php echo _l('db_lead_status'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-2 mbot15">
                                        <?php
                                        $_status_name = '-';
                                        $_status_color = '';
                                        if (!empty($lead->status) && isset($statuses)) {
                                            foreach ($statuses as $_st) {
                                                if ($_st['id'] == $lead->status) {
                                                    $_status_name = $_st['name'];
                                                    $_status_color = isset($_st['color']) ? $_st['color'] : '';
                                                    break;
                                                }
                                            }
                                        }
                                        if ($_status_color != '') {
                                            echo '<span class="label" style="color:' . $_status_color . ';border:1px solid ' . $_status_color . ';background:' . adjust_hex_brightness($_status_color, 0.04) . ';">' . htmlspecialchars($_status_name) . '</span>';
                                        } else {
                                            echo htmlspecialchars($_status_name);
                                        }
                                        ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('db_lead_source'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                                        <?php
                                        $_source_name = '-';
                                        if (!empty($lead->source) && isset($sources)) {
                                            foreach ($sources as $_s) {
                                                if ($_s['id'] == $lead->source) {
                                                    $_source_name = $_s['name'];
                                                    break;
                                                }
                                            }
                                        }
                                        echo htmlspecialchars($_source_name);
                                        ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('lead_add_edit_assigned'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                                        <?php echo !empty($lead->assigned) ? get_staff_full_name($lead->assigned) : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">Property Status</dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                                        <?php echo !empty($lead->property_status) ? ucfirst($lead->property_status) : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('db_lead_budget'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                                        <?php echo !empty($lead->budget) ? number_format((float) $lead->budget, 2) . ' AED' : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('lead_public'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                                        <?php echo ($lead->is_public == 1) ? _l('lead_is_public_yes') : _l('lead_is_public_no'); ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">Observer</dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->observer) ? htmlspecialchars($lead->observer) : '-'; ?>
                                    </dd>
                                </dl>
                            </div>
                            <div class="col-md-4 col-xs-12 lead-information-col">
                                <div class="lead-info-heading">
                                    <h4>Property & Extra</h4>
                                </div>
                                <dl>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500 no-mtop">
                                        <?php echo _l('db_lead_unit_type'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->unit_type) ? htmlspecialchars($lead->unit_type) : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">Unit Number</dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->unit_number) ? htmlspecialchars($lead->unit_number) : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">Bedroom</dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->bedroom) ? htmlspecialchars($lead->bedroom) : '-'; ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">Developer</dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php
                                        $_dev_name = '-';
                                        if (!empty($lead->developer_id) && isset($developers)) {
                                            foreach ($developers as $_d) {
                                                if ($_d['id'] == $lead->developer_id) {
                                                    $_dev_name = $_d['name'];
                                                    break;
                                                }
                                            }
                                        }
                                        echo htmlspecialchars($_dev_name);
                                        ?>
                                    </dd>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">Project</dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php
                                        $_proj_name = '-';
                                        if (!empty($lead->project_id) && isset($projects)) {
                                            foreach ($projects as $_p) {
                                                if ($_p['id'] == $lead->project_id) {
                                                    $_proj_name = $_p['name'];
                                                    break;
                                                }
                                            }
                                        }
                                        echo htmlspecialchars($_proj_name);
                                        ?>
                                    </dd>
                                    <?php
                                    $_custom_fields_view = [];
                                    if (!empty($lead->custom_fields)) {
                                        $_custom_fields_view = json_decode($lead->custom_fields, true);
                                        if (!is_array($_custom_fields_view))
                                            $_custom_fields_view = [];
                                    }
                                    if (!empty($_custom_fields_view)) {
                                        foreach ($_custom_fields_view as $_cf) { ?>
                                            <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                                <?php echo htmlspecialchars($_cf['key']); ?>
                                            </dt>
                                            <dd class="tw-text-neutral-900 tw-mt-1"><?php echo htmlspecialchars($_cf['value']); ?>
                                            </dd>
                                        <?php }
                                    } ?>
                                </dl>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-md-12">
                                <dl>
                                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('db_lead_location'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->location_preference) ? nl2br(htmlspecialchars($lead->location_preference)) : '-'; ?>
                                    </dd>
                                    <!-- <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                                        <?php echo _l('db_lead_notes'); ?>
                                    </dt>
                                    <dd class="tw-text-neutral-900 tw-mt-1">
                                        <?php echo !empty($lead->notes) ? nl2br(htmlspecialchars($lead->notes)) : '-'; ?>
                                    </dd> -->
                                </dl>
                            </div>
                        </div>
                        <!-- <div class="modal-footer">
                            <button type="button" class="btn btn-default"
                                data-dismiss="modal"><?php echo _l('close'); ?></button>
                            <button type="button" class="btn btn-primary"
                                onclick="<?php echo ($controller == 'db_leads_contacts') ? 'init_db_lead_contacts' : 'init_db_lead'; ?>(<?php echo $lead->id; ?>, true); return false;">
                                <i class="fa fa-pencil tw-mr-1"></i> <?php echo _l('edit'); ?>
                            </button>
                        </div> -->
                    <?php } ?>
                </div>

                <?php if (isset($lead)) { ?>
                    <div role="tabpanel" class="tab-pane" id="db_lead_activity">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="activity-feed">
                                    <?php
                                    if (!isset($activity_log)) {
                                        $activity_log = [];
                                    }
                                    foreach ($activity_log as $activity) { ?>
                                        <div class="feed-item">
                                            <div class="date">
                                                <span class="text-has-action" data-toggle="tooltip"
                                                    data-title="<?php echo _dt($activity['date']); ?>">
                                                    <?php echo time_ago($activity['date']); ?>
                                                </span>
                                            </div>
                                            <div class="text">
                                                <?php if (empty($activity['full_name'])) { ?>
                                                    <span
                                                        class="text-dark"><?php echo _l($activity['description'], $activity['additional_data'] ? unserialize($activity['additional_data']) : ''); ?></span>
                                                <?php } else { ?>
                                                    <span class="text-dark"><?php echo $activity['full_name']; ?></span> -
                                                    <?php
                                                    if (!empty($activity['custom_activity'])) {
                                                        echo $activity['description'];
                                                    } else {
                                                        echo _l($activity['description'], $activity['additional_data'] ? unserialize($activity['additional_data']) : '');
                                                    }
                                                    ?>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mtop15">
                            <?php echo render_textarea('db_lead_activity_textarea', '', '', ['placeholder' => _l('enter_activity')], [], 'mtop15'); ?>
                            <div class="text-right">
                                <button id="db_lead_enter_activity"
                                    class="btn btn-primary"><?php echo _l('submit'); ?></button>
                            </div>
                        </div>
                    </div>

                    <div role="tabpanel" class="tab-pane" id="db_lead_notes">
                        <?php echo form_open(admin_url($controller . '/add_note/' . $lead->id), ['id' => 'db-lead-notes']); ?>
                        <div class="form-group">
                            <textarea id="db_lead_note_description" name="db_lead_note_description" class="form-control"
                                rows="4"></textarea>
                        </div>
                        <div class="db-lead-select-date-contacted hide">
                            <?php echo render_datetime_input('custom_contact_date', 'lead_add_edit_datecontacted', '', ['data-date-end-date' => date('Y-m-d')]); ?>
                        </div>
                        <div class="radio radio-primary">
                            <input type="radio" name="contacted_indicator" id="contacted_indicator_yes" value="yes">
                            <label
                                for="contacted_indicator_yes"><?php echo _l('lead_add_edit_contacted_this_lead'); ?></label>
                        </div>
                        <div class="radio radio-primary">
                            <input type="radio" name="contacted_indicator" id="contacted_indicator_no" value="no" checked>
                            <label for="contacted_indicator_no"><?php echo _l('lead_not_contacted'); ?></label>
                        </div>
                        <button type="submit"
                            class="btn btn-primary pull-right"><?php echo _l('lead_add_edit_add_note'); ?></button>
                        <?php echo form_close(); ?>
                        <div class="clearfix"></div>
                        <hr />
                        <div id="db-lead-notes-list">
                            <?php
                            if (!isset($notes)) {
                                $notes = [];
                            }
                            $len = count($notes);
                            $i = 0;
                            foreach ($notes as $note) { ?>
                                <div class="media db-lead-note">
                                    <a href="<?php echo admin_url('profile/' . $note['addedfrom']); ?>" target="_blank">
                                        <?php echo staff_profile_image($note['addedfrom'], ['staff-profile-image-small', 'pull-left mright10']); ?>
                                    </a>
                                    <div class="media-body">
                                        <?php if ($note['addedfrom'] == get_staff_user_id() || is_admin()) { ?>
                                            <a href="#" class="pull-right text-danger"
                                                onclick="delete_db_lead_note(this,<?php echo $note['id']; ?>, <?php echo $lead->id; ?>);return false;">

                                                <i class="fa fa fa-times"></i></a>
                                            <a href="#" class="pull-right mright5"
                                                onclick="toggle_edit_db_lead_note(<?php echo $note['id']; ?>);return false;">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            <?php } ?>

                                            <a href="<?php echo admin_url('profile/' . $note['addedfrom']); ?>" target="_blank">
                                                <h5 class="media-heading tw-font-semibold tw-mb-0">
                                                    <?php if (!empty($note['date_contacted'])) { ?>
                                                        <span data-toggle="tooltip"
                                                            data-title="<?php echo _dt($note['date_contacted']); ?>">
                                                            <i class="fa fa-phone-square text-success" aria-hidden="true"></i>
                                                        </span>
                                                    <?php } ?>
                                                    <?php echo get_staff_full_name($note['addedfrom']); ?>
                                                </h5>
                                                <span class="tw-text-sm tw-text-neutral-500">
                                                    <?php echo _l('lead_note_date_added', _dt($note['dateadded'])); ?>
                                                </span>
                                            </a>

                                            <div data-note-description="<?php echo $note['id']; ?>" class="text-muted mtop10">
                                                <?php echo check_for_links(app_happy_text($note['description'])); ?>
                                            </div>
                                            <div data-note-edit-textarea="<?php echo $note['id']; ?>" class="hide mtop15">
                                                <?php echo render_textarea('note', '', $note['description']); ?>
                                                <div class="text-right">
                                                    <button type="button" class="btn btn-default"
                                                        onclick="toggle_edit_db_lead_note(<?php echo $note['id']; ?>);return false;"><?php echo _l('cancel'); ?></button>
                                                    <button type="button" class="btn btn-primary"
                                                        onclick="edit_db_lead_note(<?php echo $note['id']; ?>);"><?php echo _l('update_note'); ?></button>
                                                </div>
                                            </div>
                                    </div>
                                    <?php if ($i >= 0 && $i != $len - 1) {
                                        echo '<hr />';
                                    }
                                    ?>
                                </div>
                                <?php $i++;
                            } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleAssignmentFields() {
        var sourceText = $('#source option:selected').text();

        if (sourceText && sourceText.toLowerCase().includes('campaign')) {
            $('#campaign_assignment').show();
            $('#agent_assignment').hide();
        } else {
            $('#agent_assignment').show();
            $('#campaign_assignment').hide();
            $('#campaign_id').val('').selectpicker('refresh');
        }
    }

    $(function () {
        toggleAssignmentFields();

        // Listen to source changes
        $('#source').on('change', function () {
            toggleAssignmentFields();
        });

        // Add custom field functionality
        $('#add-custom-field').on('click', function () {
            var fieldHtml = '<div class="custom-field-row" style="margin-bottom: 10px;">' +
                '<div class="row">' +
                '<div class="col-md-5">' +
                '<input type="text" class="form-control" name="custom_field_key[]" placeholder="Field Name">' +
                '</div>' +
                '<div class="col-md-5">' +
                '<input type="text" class="form-control" name="custom_field_value[]" placeholder="Field Value">' +
                '</div>' +
                '<div class="col-md-2">' +
                '<button type="button" class="btn btn-danger btn-sm remove-custom-field"><i class="fa fa-minus"></i></button>' +
                '</div>' +
                '</div>' +
                '</div>';
            $('#custom-fields-container').append(fieldHtml);
        });

        // Remove custom field functionality
        $(document).off('click.dbLeadCustomField').on('click.dbLeadCustomField', '.remove-custom-field', function () {
            $(this).closest('.custom-field-row').remove();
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
            var $project = $('#project_id');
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
        $('#developer_id').on('change', function () {
            var dev = $(this).val();
            filterProjectsByDeveloper(dev);
        });

        // Initialize filtering on load
        filterProjectsByDeveloper($('#developer_id').val());

        // Number formatting for budget
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        function unformatNumber(str) {
            return str.replace(/,/g, '');
        }

        // Initialize budget display
        var budgetHidden = $('#budget');
        var budgetDisplay = $('#budget_display');

        if (budgetHidden.val()) {
            budgetDisplay.val(formatNumber(budgetHidden.val()));
        }

        // Update hidden field on input
        budgetDisplay.on('input', function () {
            var unformatted = unformatNumber($(this).val());
            // Allow only numbers
            unformatted = unformatted.replace(/[^0-9]/g, '');
            budgetHidden.val(unformatted);
            $(this).val(formatNumber(unformatted));
        });

        // Notes functionality - unbind previous delegated handlers to prevent duplicates when modal is reopened
        $(document).off('submit.dbLeadNotes').on('submit.dbLeadNotes', '#db-lead-notes', function (e) {
            e.preventDefault();
            var form = $(this);
            var data = form.serialize();
            var $btn = form.find('[type="submit"]');
            var originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + originalText);

            $.post(form.attr('action'), data).done(function (response) {
                response = JSON.parse(response);
                if (response.success) {
                    $('#db_lead_note_description').val('');
                    $('input[name="contacted_indicator"]').prop('checked', false);
                    $('#contacted_indicator_no').prop('checked', true);
                    $('.db-lead-select-date-contacted').addClass('hide');
                    $('#custom_contact_date').val('');

                    // Reload only the notes list section
                    if (response.leadView) {
                        var notesListSection = $(response.leadView.data).find('#db-lead-notes-list');
                        $('#db-lead-notes-list').html(notesListSection.html());
                    }
                    alert_float('success', response.message || 'Note added successfully');
                } else {
                    alert_float('danger', response.message || 'Error adding note');
                }
            }).fail(function () {
                alert_float('danger', 'Error adding note');
            }).always(function () {
                $btn.prop('disabled', false).html(originalText);
            });
        });

        $(document).off('change.dbLeadNotes').on('change.dbLeadNotes', 'input[name="contacted_indicator"]', function () {
            var val = $(this).val();
            if (val == 'yes') {
                $('.db-lead-select-date-contacted').removeClass('hide');
            } else {
                $('.db-lead-select-date-contacted').addClass('hide');
            }
        });

        // Activity log - manually enter activity
        $(document).off('click.dbLeadActivity').on('click.dbLeadActivity', '#db_lead_enter_activity', function () {
            var message = $('#db_lead_activity_textarea').val();
            var leadId = $('input[name="db_lead_id"]').val();
            if (!message || message === '') {
                return;
            }
            var $btn = $(this);
            var originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
            $.post(admin_url + '<?php echo $controller; ?>/add_activity', {
                leadid: leadId,
                activity: message
            }).done(function (response) {
                response = JSON.parse(response);
                $('#db_lead_activity_textarea').val('');
                if (response.leadView) {
                    var activitySection = $(response.leadView.data).find('#db_lead_activity');
                    $('#db_lead_activity').html(activitySection.html());
                }
                alert_float('success', 'Activity added successfully');
            }).fail(function () {
                alert_float('danger', 'Error adding activity');
            }).always(function () {
                $btn.prop('disabled', false).html(originalText);
            });
        });

    });

    function toggle_edit_db_lead_note(id) {
        $('[data-note-description="' + id + '"]').toggleClass('hide');
        $('[data-note-edit-textarea="' + id + '"]').toggleClass('hide');
    }

    function edit_db_lead_note(id) {
        var note = $('[data-note-edit-textarea="' + id + '"] textarea').val();
        if (note === '') {
            return;
        }

        var $btn = $('[data-note-edit-textarea="' + id + '"] button.btn-primary');
        var originalText = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + originalText);
        var $cancelBtn = $('[data-note-edit-textarea="' + id + '"] button.btn-default');
        $cancelBtn.prop('disabled', true);

        $.post(admin_url + '<?php echo $controller; ?>/edit_note/' + id, {
            note: note
        }).done(function (response) {
            response = JSON.parse(response);
            if (response.success) {
                $('[data-note-description="' + id + '"]').html(response.description);
                toggle_edit_db_lead_note(id);
                alert_float('success', response.message || 'Note updated successfully');
            }
        }).always(function () {
            $btn.prop('disabled', false).html(originalText);
            $cancelBtn.prop('disabled', false);
        });
    }

    function delete_db_lead_note(e, id, lead_id) {
        if (confirm_delete()) {
            var $deleteBtn = $(e);
            var $icon = $deleteBtn.find('i');
            $deleteBtn.prop('disabled', true);
            $icon.removeClass().addClass('fa fa-spinner fa-spin');
            requestGetJSON('<?php echo $controller; ?>/delete_note/' + id + '/' + lead_id).done(function (response) {
                if (response.success) {
                    $deleteBtn.closest('.db-lead-note').remove();
                    alert_float('success', response.message || 'Note deleted successfully');
                } else {
                    alert_float('danger', response.message || 'Error deleting note');
                    $deleteBtn.prop('disabled', false);
                    $icon.removeClass().addClass('fa fa fa-times');
                }
            }).fail(function () {
                alert_float('danger', 'Error deleting note');
                $deleteBtn.prop('disabled', false);
                $icon.removeClass().addClass('fa fa fa-times');
            });
        }
        return false;
    }
</script>