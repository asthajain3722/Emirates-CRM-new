<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
            aria-hidden="true">&times;</span></button>
    <h4 class="modal-title">
        <span class="edit-title"><?php echo _l('edit_property'); ?></span>
        <span class="add-title"><?php echo _l('add_new_property'); ?></span>
    </h4>
</div>

<?php
$controller = isset($controller_name) ? $controller_name : 'properties';
echo form_open_multipart(admin_url($controller . '/property'), ['id' => 'property-form']);
?>
<div class="modal-body">
    <div class="row">
        <div class="col-md-12">
            <?php
            $property_id = (isset($property) ? $property->id : '');
            echo form_hidden('id', $property_id);
            ?>

            <!-- Basic Information Section -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3"><?php echo _l('basic_information'); ?></h5>

            <div class="row">
                <div class="col-md-6">
                    <?php
                    $value = (isset($property) ? $property->project_name : '');
                    echo render_input('project_name', 'project_name', $value, 'text', ['required' => 'required']);
                    ?>
                </div>
                <div class="col-md-6">
                    <?php
                    $ref_attrs = isset($property) ? ['disabled' => 'disabled', 'required' => 'required'] : ['required' => 'required'];
                    $value = (isset($property) ? $property->property_reference : '');
                    echo render_input('property_reference', 'property_reference', $value, 'text', $ref_attrs);
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?php
                    $selected = (isset($property) ? $property->category : '');
                    echo render_select('category', $categories, ['value', 'label'], 'category', $selected, ['required' => true, 'data-none-selected-text' => '- Select -']);
                    ?>
                </div>

                <div class="col-md-3">
                    <?php
                    $selected = (isset($property) ? $property->listing_type : '');
                    echo render_select('listing_type', $listing_types, ['value', 'label'], 'listing_type', $selected, ['required' => true]);
                    ?>
                </div>
                <div class="col-md-3">
                    <?php
                    $selected = (isset($property) ? $property->purpose : '');
                    echo render_select('purpose', $purposes, ['value', 'label'], 'purpose', $selected, ['required' => 'required']);
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?php
                    $value = (isset($property) ? $property->developer : '');
                    echo render_input('developer', 'developer', $value, 'text', ['required' => 'required']);
                    ?>
                </div>
                <div class="col-md-6">
                    <?php
                    $value = (isset($property) ? $property->owner_name : '');
                    echo render_input('owner_name', 'owner_name', $value, 'text');
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?php
                    $selected = (isset($property) ? $property->unit_type : '');
                    echo render_select('unit_type', $unit_types, ['value', 'label'], 'unit_type', $selected, ['required' => 'required']);
                    ?>
                </div>
                <div class="col-md-3">
                    <?php
                    $value = (isset($property) ? $property->owner_phone_2 : '');
                    echo render_input('owner_phone_2', 'Owner Phone 2', $value, 'text', ['placeholder' => '+971 XX XXX XXXX']);
                    ?>
                </div>

                <div class="col-md-3">
                    <?php
                    $value = (isset($property) ? $property->owner_phone_1 : '');
                    echo render_input('owner_phone_1', 'Owner Phone 1', $value, 'text', ['placeholder' => '+971 XX XXX XXXX', 'required' => 'required']);
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?php
                    $value = (isset($property) ? $property->email : '');
                    echo render_input('email', 'Owner Email', $value, 'email', ['placeholder' => 'contact@example.com', 'required' => 'required']);
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="price"><?php echo _l('price'); ?> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="price_display" placeholder="0" required>
                            <input type="hidden" name="price" id="price"
                                value="<?php echo (isset($property) ? $property->price : ''); ?>" required>
                            <div class="input-group-addon">AED</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <?php
                    $value = (isset($property) ? $property->area : '');
                    echo render_input('area', 'area_sqft', $value, 'number', ['step' => '0.01', 'required' => 'required']);
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <?php
                    $value = (isset($property) ? $property->bedrooms : '');
                    echo render_input('bedrooms', 'bedrooms', $value, 'number', ['min' => '0', 'required' => 'required']);
                    ?>
                </div>
                <div class="col-md-3">
                    <?php
                    $value = (isset($property) ? $property->bathrooms : '');
                    echo render_input('bathrooms', 'bathrooms', $value, 'number', ['min' => '0', 'required' => 'required']);
                    ?>
                </div>
                <div class="col-md-3">
                    <?php
                    $furnishing_options = [
                        ['value' => 'furnished', 'label' => _l('furnished')],
                        ['value' => 'unfurnished', 'label' => _l('unfurnished')],
                        ['value' => 'semi-furnished', 'label' => _l('semi_furnished')]
                    ];
                    $selected = (isset($property) ? $property->furnishing : '');
                    echo render_select('furnishing', $furnishing_options, ['value', 'label'], 'furnishing', $selected, ['required' => 'required']);
                    ?>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="parking_availability"><?php echo _l('parking_availability'); ?></label>
                        <div class="checkbox checkbox-primary">
                            <?php
                            $checked = (isset($property) && $property->parking_availability == 1) ? 'checked' : '';
                            ?>
                            <input type="checkbox" name="parking_availability" id="parking_availability" value="1" <?php echo $checked; ?>>
                            <label for="parking_availability"><?php echo _l('has_parking'); ?></label>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row">


                <div class="col-md-3">
                    <?php
                    $value = (isset($property) ? $property->latitude : '');
                    echo render_input('latitude', 'latitude', $value, 'text', ['required' => 'required']);
                    ?>
                </div>
                <div class="col-md-3">
                    <?php
                    $value = (isset($property) ? $property->longitude : '');
                    echo render_input('longitude', 'longitude', $value, 'text', ['required' => 'required']);
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?php
                    $value = (isset($property) && $property->handover_date ? _d($property->handover_date) : '');
                    echo render_date_input('handover_date', 'handover_date', $value);
                    ?>
                </div>
                <div class="col-md-6">
                    <?php
                    $selected = (isset($property) ? $property->property_status : 'Available');
                    echo render_select('property_status', $property_statuses, ['value', 'label'], 'property_status', $selected, ['required' => true]);
                    ?>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <?php
                    $value = (isset($property) ? $property->youtube_video_link : '');
                    echo render_input('youtube_video_link', 'youtube_video_link', $value, 'text', ['placeholder' => 'https://www.youtube.com/watch?v=...']);
                    ?>
                </div>
                <!-- <div class="col-md-6">

                    <?php
                    $value = (isset($property) ? $property->trakheesi_permit_number : '');
                    echo render_input('trakheesi_permit_number', 'trakheesi_permit_number', $value, 'text');
                    ?>
                    <p class="text-muted tw-mb-3"><small>
                            <?php echo _l('trakheesi_permit_note'); ?>
                        </small></p>

                </div> -->
                <!-- <div class="col-md-6"> -->
                <?php
                // $controller = isset($controller_name) ? $controller_name : 'properties';
                // if ($controller != 'properties_staff') {
                //     // Admin controller - show all staff
                //     $selected = (isset($property) ? $property->assigned_agent : '');
                //     echo render_select('assigned_agent', $members, ['staffid', ['firstname', 'lastname']], 'assigned_agent', $selected, ['required' => 'required']);
                // } else {
                //     // Properties_staff controller
                //     if (isset($is_team_manager) && $is_team_manager) {
                //         // Team manager - show dropdown with team members
                //         $selected = (isset($property) ? $property->assigned_agent : get_staff_user_id());
                //         echo render_select('assigned_agent', $members, ['staffid', ['firstname', 'lastname']], 'assigned_agent', $selected, ['required' => 'required']);
                //     } else {
                //         // Regular staff - hide field and use current user
                //         echo form_hidden('assigned_agent', get_staff_user_id());
                //     }
                // }
                ?>
                <!-- </div> -->



                <div class="col-md-6">
                    <?php
                    $controller = isset($controller_name) ? $controller_name : 'properties';

                    // Filter out staff ID 1
                    if (!is_admin()) {
                        $filtered_members = array_filter($members, function ($member) {
                            return $member['staffid'] != 1;
                        });
                    } else {
                        $filtered_members = $members;
                    }

                    if ($controller != 'properties_staff') {
                        // Admin controller - show all staff except ID 1
                        $selected = (isset($property) ? $property->assigned_agent : '');
                        echo render_select(
                            'assigned_agent',
                            $filtered_members,
                            ['staffid', ['firstname', 'lastname']],
                            'assigned_agent',
                            $selected,
                            ['required' => 'required']
                        );
                    } else {
                        // Properties_staff controller
                        if (isset($is_team_manager) && $is_team_manager) {
                            // Team manager - show dropdown with team members except ID 1
                            $selected = (isset($property) ? $property->assigned_agent : get_staff_user_id());
                            echo render_select(
                                'assigned_agent',
                                $filtered_members,
                                ['staffid', ['firstname', 'lastname']],
                                'assigned_agent',
                                $selected,
                                ['required' => 'required']
                            );
                        } else {
                            // Regular staff - hide field and use current user
                            echo form_hidden('assigned_agent', get_staff_user_id());
                        }
                    }
                    ?>
                </div>


            </div>
            <div class="row">
                <div class="col-md-6 rent-duration-field" style="display: none;">
                    <?php
                    $rent_duration_options = [
                        ['value' => 'yearly', 'label' => _l('yearly')],
                        ['value' => 'monthly', 'label' => _l('monthly')],
                        ['value' => 'weekly', 'label' => _l('weekly')],
                        ['value' => 'daily', 'label' => _l('daily')]
                    ];
                    $selected = (isset($property) ? $property->rent_duration : 'monthly');
                    echo render_select('rent_duration', $rent_duration_options, ['value', 'label'], 'rent_duration', $selected);
                    ?>
                </div>
            </div>


            <hr class="hr-panel-separator" />


            <!-- Property Finder Portal Fields (Optional) -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3 tw-mt-4">
                <?php echo _l('property_finder_portal_fields'); ?>

            </h5>
            <p class="text-muted tw-mb-3"><small>These fields are used when publishing to Bayut portal. Category and
                    amenities are fetched from the Bayut API.</small></p>
            <div class="row">
                <div class="col-md-6">
                    <?php
                    $selected = (isset($property) ? $property->property_type : '');
                    echo render_select('property_type', $property_types, ['value', 'label'], 'property_type', $selected, ['required' => true, 'data-none-selected-text' => '- Select -']);
                    ?>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="location" class="control-label">Property Finder Location</label>
                        <select name="location" id="location" class="form-control selectpicker" data-live-search="true"
                            data-none-selected-text="- Search PF Location -">
                            <?php
                            $pf_location_val = (isset($property) ? $property->location : '');
                            $pf_location_display = isset($pf_location_name) ? $pf_location_name : $pf_location_val;
                            // Only show if value is numeric (valid ID)
                            if (!empty($pf_location_val) && is_numeric($pf_location_val)) {
                                echo '<option value="' . htmlspecialchars($pf_location_val) . '" selected>' . htmlspecialchars($pf_location_display) . '</option>';
                            }
                            ?>
                        </select>
                        <input type="hidden" id="pf_location_search_url"
                            value="<?php echo admin_url((isset($controller_name) ? $controller_name : "properties") . '/search_pf_locations'); ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Amenities Section -->
                    <label class="control-label">
                        <?php echo _l('property_finder_amenities'); ?>
                    </label>
                    <div id="amenities-container" style="display: flex; flex-wrap: wrap; gap: 5px;">
                        <!-- Amenities will be rendered here by JavaScript -->
                    </div>
                    <button type="button" class="btn btn-success btn-sm" id="add-amenity-btn">
                        <i class="fa fa-plus"></i>
                        <?php echo _l('add_amenity'); ?>
                    </button>
                    <?php
                    $amenities_value = (isset($property) && $property->amenities) ? $property->amenities : '[]';
                    ?>
                    <input type="hidden" name="amenities" id="amenities_json"
                        value='<?php echo htmlspecialchars($amenities_value, ENT_QUOTES, 'UTF-8'); ?>'>
                    <p class="text-danger mtop5 amenities-error" style="display: none;"></p>
                </div>
            </div>
            <hr class="hr-panel-separator" />

            <!-- Bayut Portal Fields (Optional) -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3 tw-mt-4"><?php echo _l('bayut_portal_fields'); ?>
                <small class="text-muted">(<?php echo _l('optional'); ?>)</small>
            </h5>
            <p class="text-muted tw-mb-3"><small>These fields are used when publishing to Bayut portal. Category and
                    amenities are fetched from the Bayut API.</small></p>
            <div class="row tw-mb-5">
                <div class="col-md-6">
                    <?php
                    $saved_bayut_type = (isset($property) && !empty($property->bayut_property_type)) ? $property->bayut_property_type : '';

                    $bayut_options = [];
                    if (!empty($bayut_categories)) {
                        foreach ($bayut_categories as $cat) {
                            $catName = isset($cat['name']['en']) ? $cat['name']['en'] : (isset($cat['slug']) ? $cat['slug'] : '');
                            // Use subCategories as per the JSON structure
                            $subCats = isset($cat['subCategories']) ? $cat['subCategories'] : (isset($cat['children']) ? $cat['children'] : []);

                            if (!empty($subCats)) {
                                foreach ($subCats as $child) {
                                    $childName = isset($child['name']['en']) ? $child['name']['en'] : (isset($child['slug']) ? $child['slug'] : '');
                                    $childLabel = $childName . ' (' . $catName . ')';
                                    $bayut_options[] = [
                                        'id' => $child['id'],
                                        'name' => $childLabel
                                    ];
                                }
                            } else {
                                $bayut_options[] = [
                                    'id' => $cat['id'],
                                    'name' => $catName
                                ];
                            }
                        }
                    }

                    echo render_select(
                        'bayut_property_type',
                        $bayut_options,
                        ['id', 'name'],
                        'Bayut Category',
                        $saved_bayut_type,
                        ['data-live-search' => 'true', 'data-none-selected-text' => '- Select Bayut Category -']
                    );
                    ?>
                </div>
                <div class="col-md-6">
                    <div class="form-group">

                        <label for="bayut_location" class="control-label">Bayut Location</label>

                        <select name="bayut_location" id="bayut_location" class="form-control selectpicker"
                            data-live-search="true" data-none-selected-text="- Search Bayut Location IDs by name-">
                            <?php
                            $bayut_location_val = (isset($property) && !empty($property->bayut_location)) ? $property->bayut_location : '';
                            $bayut_location_display = (isset($property) && !empty($property->bayut_location_name)) ? $property->bayut_location_name : $bayut_location_val;
                            // Only show if value is numeric (valid ID)
                            if (!empty($bayut_location_val) && is_numeric($bayut_location_val)) {
                                echo '<option value="' . htmlspecialchars($bayut_location_val) . '" selected>' . htmlspecialchars($bayut_location_display) . ' </option>';
                            }
                            ?>
                        </select>
                        <input type="hidden" id="bayut_location_search_url"
                            value="<?php echo admin_url((isset($controller_name) ? $controller_name : "properties") . '/search_bayut_locations'); ?>">
                        <input type="hidden" name="bayut_location_name" id="bayut_location_name"
                            value="<?php echo isset($property->bayut_location_name) ? htmlspecialchars($property->bayut_location_name) : ''; ?>">

                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="bayut_amenities">Bayut Amenities</label>
                        <select name="bayut_amenities[]" id="bayut_amenities" class="form-control selectpicker"
                            multiple="multiple" data-live-search="true"
                            data-none-selected-text="- Select Bayut Amenities -">
                            <?php
                            $saved_bayut_amenities = [];
                            if (isset($property) && !empty($property->bayut_amenities)) {
                                $decoded = json_decode($property->bayut_amenities, true);
                                if (is_array($decoded)) {
                                    $saved_bayut_amenities = $decoded;
                                }
                            }
                            if (!empty($bayut_amenities_list)) {
                                foreach ($bayut_amenities_list as $am) {
                                    $selected = in_array($am['id'], $saved_bayut_amenities) ? ' selected' : '';
                                    echo '<option value="' . htmlspecialchars($am['id']) . '"' . $selected . '>' . htmlspecialchars($am['title']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <hr class="hr-panel-separator" />

            <!-- Reelly Portal Fields (Optional) -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3 tw-mt-4">Reelly Portal Fields
                <small class="text-muted">(<?php echo _l('optional'); ?>)</small>
            </h5>
            <p class="text-muted tw-mb-3"><small>These fields are used for the Reelly API integration. Unit types
                    are fetched from the Reelly API.</small></p>
            <div class="row tw-mb-5">
                <div class="col-md-6">
                    <?php
                    $saved_reelly_unit_type = (isset($property) && !empty($property->reelly_unit_type)) ? $property->reelly_unit_type : '';
                    $reelly_type_options = [];
                    if (!empty($reelly_unit_types)) {
                        foreach ($reelly_unit_types as $rut) {
                            $reelly_type_options[] = [
                                'value' => $rut,
                                'label' => $rut
                            ];
                        }
                    }
                    echo render_select(
                        'reelly_unit_type',
                        $reelly_type_options,
                        ['value', 'label'],
                        'Reelly Unit Type',
                        $saved_reelly_unit_type,
                        ['data-none-selected-text' => '- Select Reelly Unit Type -']
                    );
                    ?>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="reelly_amenities">Reelly Amenities</label>
                        <div id="reelly-amenities-container">
                            <?php
                            $saved_reelly_amenities = [];
                            if (isset($property) && !empty($property->reelly_amenities)) {
                                $saved_reelly_amenities = array_filter(explode(',', $property->reelly_amenities));
                            }
                            foreach ($saved_reelly_amenities as $amenity) {
                                ?>
                                <div class="reelly-amenity-row" style="margin-bottom: 8px;">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <input type="text" class="form-control reelly-amenity-input"
                                                placeholder="Amenity name"
                                                value="<?php echo htmlspecialchars(trim($amenity), ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger btn-sm remove-reelly-amenity"><i
                                                    class="fa fa-minus"></i></button>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <button type="button" class="btn btn-success btn-sm mtop10" id="add-reelly-amenity"><i
                                class="fa fa-plus"></i> Add Amenity</button>
                        <input type="hidden" name="reelly_amenities" id="reelly_amenities_hidden" value="">
                    </div>
                </div>
            </div>
            <hr class="hr-panel-separator" />

            <!-- Portal Compliance Fields (Optional) -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3 tw-mt-4"><?php echo _l('portal_compliance'); ?>
                <small class="text-muted">(<?php echo _l('optional'); ?>)</small>
            </h5>
            <p class="text-muted tw-mb-3"><small><?php echo _l('portal_compliance_note'); ?></small></p>
            <div class="row">
                <!-- <div class="col-md-4">
                    <?php
                    $value = (isset($property) ? $property->permit_type : '');
                    echo render_input('permit_type', 'permit_type', $value, 'text');
                    ?>
                </div> -->
                <div class="col-md-6">
                    <?php
                    $value = (isset($property) ? $property->permit_number : '');
                    echo render_input('permit_number', 'permit_number', $value, 'text');
                    ?>
                    <p class="text-muted" style="margin-top:-10px;"><small>
                            <i class="fa fa-info-circle"></i> Required for publishing to Bayut/Property Finder portal.
                        </small></p>
                </div>
                <div class="col-md-6">
                    <?php
                    $value = (isset($property) ? $property->license_number : '');
                    echo render_input('license_number', 'license_number', $value, 'text');
                    ?>
                    <p class="text-muted" style="margin-top:-10px;"><small>
                            <i class="fa fa-info-circle"></i> <?php echo _l('dubai_license_note'); ?>
                        </small></p>
                </div>

            </div>
            <hr class="hr-panel-separator" />




            <!-- Description Section -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3"><?php echo _l('description'); ?> <span
                    class="text-danger">*</span></h5>
            <div class="row">
                <div class="col-md-12">
                    <?php $contents = (isset($property) ? $property->description : ''); ?>
                    <?php echo render_textarea('description', '', $contents, [], [], '', 'tinymce'); ?>
                </div>
            </div>
            <p class="text-danger description-error" style="display: none;"></p>

            <hr class="hr-panel-separator" />

            <!-- Nearby Locations Section -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3"><?php echo _l('near_by_locations'); ?> <span
                    class="text-danger">*</span></h5>
            <div class="row">
                <div class="col-md-12">
                    <?php $contents = (isset($property) ? $property->near_by_locations : ''); ?>
                    <?php echo render_textarea('near_by_locations', '', $contents, [], [], '', 'tinymce'); ?>
                </div>
            </div>
            <p class="text-danger near-by-locations-error" style="display: none;"></p>

            <hr class="hr-panel-separator" />

            <!-- Remarks Section -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3">
                <?php echo _l('remarks'); ?>
            </h5>
            <div class="row">
                <div class="col-md-12">
                    <?php $contents = (isset($property) ? $property->remarks : ''); ?>
                    <?php echo render_textarea('remarks', '', $contents, ['rows' => 4]); ?>
                </div>
            </div>

            <hr class="hr-panel-separator" />

            <!-- Payment Plans Section -->
            <h5 class="tw-font-semibold tw-text-neutral-700 tw-mb-3"><?php echo _l('payment_plans'); ?></h5>
            <div id="payment-plans-container">
                <!-- Payment plans will be rendered here by JavaScript -->
            </div>
            <button type="button" class="btn btn-success btn-sm" id="add-payment-plan-btn">
                <i class="fa fa-plus"></i> <?php echo _l('add_payment_plan'); ?>
            </button>
            <?php
            $payment_plans_value = (isset($property) && $property->payment_plans) ? $property->payment_plans : '[]';
            ?>
            <input type="hidden" name="payment_plans" id="payment_plans_json"
                value='<?php echo htmlspecialchars($payment_plans_value, ENT_QUOTES, 'UTF-8'); ?>'>
            <p class="text-danger mtop5 payment-plans-error" style="display: none;"></p>

            <hr class="hr-panel-separator" />




            <!-- Thumbnail Image Dropzone -->
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="thumbnail"><?php echo _l('thumbnail_image'); ?>
                            <span class="text-danger">*</span></label>
                        <p class="text-muted" style="font-size: 12px; margin-top: 5px; margin-bottom: 10px;">
                            <i class="fa fa-info-circle"></i> Allowed formats: JPG, PNG, GIF. WebP format is not
                            supported.
                        </p>
                        <?php if (isset($property) && !empty($property->thumbnail)) { ?>
                            <div class="row mtop10 mbot10">
                                <div class="col-md-3">
                                    <div class="thumbnail-wrapper" style="position: relative; display: inline-block;">
                                        <img src="<?php echo $property->thumbnail; ?>" class="img-thumbnail"
                                            style="max-width: 200px; max-height: 200px;">
                                        <div class="delete-icon"
                                            style="position: absolute; width: 20px; height: 20px; top: 7px; right: 7px; cursor: pointer; background: rgba(255,255,255,0.8); padding: 5px; border-radius: 50%; display: flex; align-items: center; justify-content: center;"
                                            onclick="delete_single_image(<?php echo $property->id; ?>, '<?php echo $property->thumbnail; ?>', this, 'thumbnail')">
                                            <i class="fa fa-times text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <div id="thumbnail-form" class="dropzone dropzone-manual"
                            style="min-height: 200px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 20px;">
                            <div id="thumbnailDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-3x tw-m-4" style="margin-top: 50px;"></i></p>
                                <p style="font-size: 16px; color: #666;"><?php echo _l('drag_drop_thumbnail'); ?></p>
                            </div>
                            <div class="thumbnail-previews"></div>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-danger thumbnail-error" style="display: none;"></p>

            <!-- Master Plan Image Dropzone -->
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="master_plan_image"><?php echo _l('master_plan_image'); ?>
                            (<?php echo _l('optional'); ?>)</label>
                        <?php if (isset($property) && !empty($property->master_plan_image)) { ?>
                            <div class="row mtop10 mbot10">
                                <div class="col-md-3">
                                    <div class="thumbnail-wrapper" style="position: relative; display: inline-block;">
                                        <img src="<?php echo $property->master_plan_image; ?>" class="img-thumbnail"
                                            style="max-width: 200px; max-height: 200px;">
                                        <div class="delete-icon"
                                            style="position: absolute; width: 20px; height: 20px; top: 7px; right: 7px; cursor: pointer; background: rgba(255,255,255,0.8); padding: 5px; border-radius: 50%; display: flex; align-items: center; justify-content: center;"
                                            onclick="delete_single_image(<?php echo $property->id; ?>, '<?php echo $property->master_plan_image; ?>', this, 'master_plan_image')">
                                            <i class="fa fa-times text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <div id="masterplan-form" class="dropzone dropzone-manual"
                            style="min-height: 200px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 20px;">
                            <div id="masterplanDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-3x tw-m-4" style="margin-top: 50px;"></i></p>
                                <p style="font-size: 16px; color: #666;"><?php echo _l('drag_drop_masterplan'); ?></p>
                            </div>
                            <div class="masterplan-previews"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Architecture Images Dropzone -->
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="architecture_images"><?php echo _l('architecture_images'); ?>
                            (<?php echo _l('min_six_required'); ?>)</label>
                        <?php if (isset($property) && !empty($property->architecture_images)) {
                            $arch_images = json_decode($property->architecture_images, true);
                            if (is_array($arch_images) && count($arch_images) > 0) { ?>
                                <p class="text-muted" style="font-size: 12px; margin-top: 5px;"><i class="fa fa-arrows"></i>
                                    Drag and drop images to reorder them.</p>
                                <div class="row mtop10 mbot10" id="architecture-images-sortable"
                                    data-property-id="<?php echo $property->id; ?>">
                                    <?php foreach ($arch_images as $image) { ?>
                                        <div class="col-md-3 relative arch-sortable-item" data-image-url="<?php echo $image; ?>">
                                            <div class="thumbnail-wrapper" style="position: relative; cursor: grab;">
                                                <img src="<?php echo $image; ?>" class="img-thumbnail"
                                                    style="width: 100%; height: 150px; object-fit: cover;">
                                                <div class="delete-icon"
                                                    style="position: absolute;  width: 20px; height: 20px; top: 7px; right: 7px; cursor: pointer; background: rgba(255,255,255,0.8); padding: 5px; border-radius: 50%; display: flex; align-items: center; justify-content: center;"
                                                    onclick="delete_gallery_image(<?php echo $property->id; ?>, '<?php echo $image; ?>', this, 'architecture_images')">
                                                    <i class="fa fa-times text-danger"></i>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php }
                        } ?>

                        <div id="architecture-form" class="dropzone dropzone-manual"
                            style="min-height: 200px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 20px;">
                            <div id="architectureDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-3x tw-m-4" style="margin-top: 50px;"></i></p>
                                <p style="font-size: 16px; color: #666;"><?php echo _l('drag_drop_images'); ?></p>
                            </div>

                            <div class="architecture-previews"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lobby Images Dropzone -->
            <!-- <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="lobby_images"><?php echo _l('lobby_images'); ?>
                            (<?php echo _l('optional'); ?>)</label>
                        <?php if (isset($property) && !empty($property->lobby_images)) {
                            $lobby_images = json_decode($property->lobby_images, true);
                            if (is_array($lobby_images) && count($lobby_images) > 0) { ?>
                                <div class="row mtop10 mbot10">
                                    <?php foreach ($lobby_images as $image) { ?>
                                        <div class="col-md-3">
                                            <img src="<?php echo $image; ?>" class="img-thumbnail"
                                                style="width: 100%; object-fit: cover;">
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php }
                        } ?>
                        <div id="lobby-form" class="dropzone dropzone-manual"
                            style="min-height: 200px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 20px;">
                            <div id="lobbyDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-3x tw-m-4" style="margin-top: 50px;"></i></p>
                                <p style="font-size: 16px; color: #666;"><?php echo _l('drag_drop_images'); ?></p>
                            </div>
                            <div class="lobby-previews"></div>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Interior Images Dropzone -->
            <!-- <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="interior_images"><?php echo _l('interior_images'); ?>
                            (<?php echo _l('optional'); ?>)</label>
                        <?php if (isset($property) && !empty($property->interior_images)) {
                            $interior_images = json_decode($property->interior_images, true);
                            if (is_array($interior_images) && count($interior_images) > 0) { ?>
                                <div class="row mtop10 mbot10">
                                    <?php foreach ($interior_images as $image) { ?>
                                        <div class="col-md-3">
                                            <img src="<?php echo $image; ?>" class="img-thumbnail"
                                                style="width: 100%; object-fit: cover;">
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php }
                        } ?>
                        <div id="interior-form" class="dropzone dropzone-manual"
                            style="min-height: 200px; border: 2px dashed #ccc; border-radius: 5px; background: #f9f9f9; padding: 20px;">
                            <div id="interiorDragArea" class="dz-default dz-message"
                                style="text-align: center; cursor: pointer;">
                                <p><i class="fa fa-cloud-upload fa-3x tw-m-4" style="margin-top: 50px;"></i></p>
                                <p style="font-size: 16px; color: #666;"><?php echo _l('drag_drop_images'); ?></p>
                            </div>
                            <div class="interior-previews"></div>
                        </div>
                    </div>
                </div>
            </div> -->

        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
    <button type="submit" class="btn btn-primary save-property-btn"><?php echo _l('submit'); ?></button>
</div>
<?php echo form_close(); ?>

<script>
    Dropzone.autoDiscover = false;
    var thumbnailDropzone;
    var masterplanDropzone;
    var architectureDropzone;
    // var lobbyDropzone;
    // var interiorDropzone;
    var controller_base = '<?php echo isset($controller_name) ? $controller_name : "properties"; ?>';

    $(function () {
        <?php if (isset($property)) { ?>
            $('.add-title').hide();
            $('.edit-title').show();
        <?php } else { ?>
            $('.add-title').show();
            $('.edit-title').hide();
        <?php } ?>

        // Initialize TinyMCE for rich text editors
        if (typeof (tinymce) !== 'undefined') {
            tinymce.remove('#description');
            tinymce.remove('#near_by_locations');
            init_editor('#description');
            init_editor('#near_by_locations');
        }

        // AJAX location search for PropertyFinder
        (function () {
            var pfSearchUrl = $('#pf_location_search_url').val();
            var $pfSelect = $('#location');
            var pfTimer = null;
            var pfSearching = false;

            $pfSelect.closest('.bootstrap-select').on('keyup', '.bs-searchbox input', function () {
                var query = $(this).val();
                if (pfTimer) clearTimeout(pfTimer);
                if (query.length < 2) {
                    pfSearching = false;
                    return;
                }

                // Show loading indicator
                pfSearching = true;
                var currentVal = $pfSelect.val();
                $pfSelect.find('option').remove();
                $pfSelect.append('<option disabled>Searching...</option>');
                $pfSelect.selectpicker('refresh');

                pfTimer = setTimeout(function () {
                    $.get(pfSearchUrl, { search: query }, function (resp) {
                        pfSearching = false;
                        $pfSelect.find('option').remove();

                        if (resp.success && resp.data.length > 0) {
                            $.each(resp.data, function (i, loc) {
                                var selected = (loc.id == currentVal) ? ' selected' : '';
                                $pfSelect.append('<option value="' + loc.id + '"' + selected + '>' + loc.name + '</option>');
                            });
                        } else {
                            $pfSelect.append('<option disabled>No results found</option>');
                        }
                        $pfSelect.selectpicker('refresh');
                    }, 'json').fail(function () {
                        pfSearching = false;
                        $pfSelect.find('option').remove();
                        $pfSelect.append('<option disabled>Search failed</option>');
                        $pfSelect.selectpicker('refresh');
                    });
                }, 400);
            });
        })();

        // AJAX location search for Bayut
        (function () {
            var bayutSearchUrl = $('#bayut_location_search_url').val();
            var $bayutSelect = $('#bayut_location');
            var bayutTimer = null;
            var bayutSearching = false;

            $bayutSelect.closest('.bootstrap-select').on('keyup', '.bs-searchbox input', function () {
                var query = $(this).val();
                if (bayutTimer) clearTimeout(bayutTimer);
                if (query.length < 2) {
                    bayutSearching = false;
                    return;
                }

                // Show loading indicator
                bayutSearching = true;
                var currentVal = $bayutSelect.val();
                $bayutSelect.find('option').remove();
                $bayutSelect.append('<option disabled>Searching...</option>');
                $bayutSelect.selectpicker('refresh');

                bayutTimer = setTimeout(function () {
                    $.get(bayutSearchUrl, { search: query }, function (resp) {
                        bayutSearching = false;
                        $bayutSelect.find('option').remove();

                        if (resp.success && resp.data.length > 0) {
                            $.each(resp.data, function (i, loc) {
                                var selected = (loc.id == currentVal) ? ' selected' : '';
                                $bayutSelect.append('<option value="' + loc.id + '"' + selected + ' data-location-name="' + loc.name + '">' + loc.name + '</option>');
                            });
                        } else {
                            $bayutSelect.append('<option disabled>No results found</option>');
                        }
                        $bayutSelect.selectpicker('refresh');

                        // Manually update hidden field after refresh (selectpicker auto-selects first option but doesn't trigger change event)
                        var selectedOption = $bayutSelect.find('option:selected');
                        if (selectedOption.length && !selectedOption.is(':disabled')) {
                            var locationName = selectedOption.attr('data-location-name') || selectedOption.text();
                            $('#bayut_location_name').val(locationName);
                            console.log("Auto-updated Bayut location name to: " + locationName);
                        }
                    }, 'json').fail(function () {
                        bayutSearching = false;
                        $bayutSelect.find('option').remove();
                        $bayutSelect.append('<option disabled>Search failed</option>');
                        $bayutSelect.selectpicker('refresh');
                    });
                }, 400);
            });

            // Update hidden field when Bayut location is selected
            $bayutSelect.on('change', function () {
                var selectedOption = $(this).find('option:selected');
                console.log("Selected Bayut location option: " + selectedOption.val() + " - " + selectedOption.text());
                var locationName = selectedOption.attr('data-location-name') || selectedOption.text().split(' (id:')[0];
                $('#bayut_location_name').val(locationName);
            });
        })();

        // Reelly amenities: add row
        $(document).on('click', '#add-reelly-amenity', function () {
            var row = '<div class="reelly-amenity-row" style="margin-bottom: 8px;">' +
                '<div class="row">' +
                '<div class="col-md-10">' +
                '<input type="text" class="form-control reelly-amenity-input" placeholder="Amenity name">' +
                '</div>' +
                '<div class="col-md-2">' +
                '<button type="button" class="btn btn-danger btn-sm remove-reelly-amenity"><i class="fa fa-minus"></i></button>' +
                '</div></div></div>';
            $('#reelly-amenities-container').append(row);
        });

        // Reelly amenities: remove row
        $(document).on('click', '.remove-reelly-amenity', function () {
            $(this).closest('.reelly-amenity-row').remove();
        });

        // Show/hide rent duration field based on purpose
        function toggleRentDuration() {
            var purpose = $('#purpose').val();
            if (purpose === 'For Rent') {
                $('.rent-duration-field').show();
                $('#rent_duration').prop('required', true);
            } else {
                $('.rent-duration-field').hide();
                $('#rent_duration').prop('required', false);
            }
        }

        // Initialize on page load
        toggleRentDuration();

        // Toggle on purpose change
        $('#purpose').on('change', function () {
            toggleRentDuration();
        });

        // Initialize Thumbnail Dropzone (single image)
        if ($('#thumbnail-form').length > 0) {
            thumbnailDropzone = new Dropzone("#thumbnail-form", {
                url: admin_url + 'properties/upload_temp_image',
                paramName: 'file',
                clickable: '#thumbnailDragArea',
                previewsContainer: '.thumbnail-previews',
                addRemoveLinks: true,
                maxFiles: 1,
                acceptedFiles: 'image/*',
                autoProcessQueue: false,
                init: function () {
                    this.on("maxfilesexceeded", function (file) {
                        this.removeAllFiles();
                        this.addFile(file);
                    });
                }
            });
        }

        // Initialize Master Plan Dropzone (single image)
        if ($('#masterplan-form').length > 0) {
            masterplanDropzone = new Dropzone("#masterplan-form", {
                url: admin_url + 'properties/upload_temp_image',
                paramName: 'file',
                clickable: '#masterplanDragArea',
                previewsContainer: '.masterplan-previews',
                addRemoveLinks: true,
                maxFiles: 1,
                acceptedFiles: 'image/*',
                autoProcessQueue: false,
                init: function () {
                    this.on("maxfilesexceeded", function (file) {
                        this.removeAllFiles();
                        this.addFile(file);
                    });
                }
            });
        }

        // Initialize Architecture Images Dropzone (multiple images)
        if ($('#architecture-form').length > 0) {
            architectureDropzone = new Dropzone("#architecture-form", {
                url: admin_url + 'properties/upload_temp_image',
                paramName: 'file',
                clickable: '#architectureDragArea',
                previewsContainer: '.architecture-previews',
                addRemoveLinks: true,
                acceptedFiles: 'image/*',
                autoProcessQueue: false
            });
        }

        // Initialize sortable for architecture images
        if ($('#architecture-images-sortable').length > 0) {
            $('#architecture-images-sortable').sortable({
                items: '.arch-sortable-item',
                placeholder: 'col-md-3 arch-sort-placeholder',
                tolerance: 'pointer',
                cursor: 'grabbing',
                opacity: 0.7,
                update: function (event, ui) {
                    var newOrder = [];
                    $('#architecture-images-sortable .arch-sortable-item').each(function () {
                        newOrder.push($(this).data('image-url'));
                    });
                    var propertyId = $('#architecture-images-sortable').data('property-id');
                    $.post(admin_url + controller_base + '/reorder_architecture_images/' + propertyId, {
                        images: JSON.stringify(newOrder)
                    }).done(function (response) {
                        response = JSON.parse(response);
                        if (response.success) {
                            alert_float('success', response.message);
                        } else {
                            alert_float('warning', response.message);
                        }
                    });
                }
            });
        }

        // // Initialize Lobby Images Dropzone (multiple images)
        // if ($('#lobby-form').length > 0) {
        //     lobbyDropzone = new Dropzone("#lobby-form", {
        //         url: admin_url + 'properties/upload_temp_image',
        //         paramName: 'file',
        //         clickable: '#lobbyDragArea',
        //         previewsContainer: '.lobby-previews',
        //         addRemoveLinks: true,
        //         acceptedFiles: 'image/*',
        //         autoProcessQueue: false
        //     });
        // }

        // // Initialize Interior Images Dropzone (multiple images)
        // if ($('#interior-form').length > 0) {
        //     interiorDropzone = new Dropzone("#interior-form", {
        //         url: admin_url + 'properties/upload_temp_image',
        //         paramName: 'file',
        //         clickable: '#interiorDragArea',
        //         previewsContainer: '.interior-previews',
        //         addRemoveLinks: true,
        //         acceptedFiles: 'image/*',
        //         autoProcessQueue: false
        //     });
        // }

        // Initialize payment plans
        initPaymentPlans();

        // Initialize amenities
        initAmenities();


        // Number formatting for price
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        function unformatNumber(str) {
            return str.replace(/,/g, '');
        }

        // Initialize price display
        var priceHidden = $('#price');
        var priceDisplay = $('#price_display');

        if (priceHidden.val()) {
            priceDisplay.val(formatNumber(priceHidden.val()));
        }

        // Update hidden field on input
        priceDisplay.on('input', function () {
            var unformatted = unformatNumber($(this).val());
            unformatted = unformatted.replace(/[^0-9.]/g, '');
            var parts = unformatted.split('.');
            if (parts.length > 2) {
                unformatted = parts[0] + '.' + parts.slice(1).join('');
            }
            priceHidden.val(unformatted);
            if (parts.length > 1) {
                $(this).val(formatNumber(parts[0]) + '.' + parts[1]);
            } else {
                $(this).val(formatNumber(unformatted));
            }
        });

        // Collect JSON data before form submit (validation is in properties.js)
        $('#property-form').on('submit', function (e) {
            collectPaymentPlansData();
            collectAmenitiesData();
            collectReellyAmenities();
        });

        // Add payment plan button
        $('#add-payment-plan-btn').on('click', function () {
            addPaymentPlanRow();
        });

        // Add amenity button
        $('#add-amenity-btn').on('click', function () {
            addAmenityRow();
        });
    });

    // Delete gallery image function
    function delete_gallery_image(property_id, image_src, element, type) {
        if (confirm_delete()) {
            var controllerBase = controller_base;
            $.post(admin_url + controllerBase + '/delete_gallery_image/' + property_id, {
                image_src: image_src,
                type: type
            }).done(function (response) {
                response = JSON.parse(response);
                if (response.success) {
                    alert_float('success', response.message);
                    $(element).closest('.col-md-3').remove();
                } else {
                    alert_float('warning', response.message);
                }
            });
        }
    }

    // Delete single image (thumbnail, master_plan_image)
    function delete_single_image(property_id, image_src, element, type) {
        if (confirm_delete()) {
            var controllerBase = controller_base;
            $.post(admin_url + controllerBase + '/delete_single_image/' + property_id, {
                image_src: image_src,
                type: type
            }).done(function (response) {
                response = JSON.parse(response);
                if (response.success) {
                    alert_float('success', response.message);
                    $(element).closest('.row.mtop10').remove();
                } else {
                    alert_float('warning', response.message);
                }
            });
        }
    }

    // ============ PAYMENT PLANS ============
    var paymentPlanCounter = 0;

    function initPaymentPlans() {
        var container = $('#payment-plans-container');
        try {
            var data = JSON.parse($('#payment_plans_json').val() || '[]');
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(function (plan) {
                    addPaymentPlanRow(plan);
                });
            }
        } catch (e) {
            console.log('Error parsing payment plans:', e);
        }
    }

    function addPaymentPlanRow(planData) {
        planData = planData || { plan_name: '', EOI: '', condition: '', steps: [] };
        var planId = 'plan_' + paymentPlanCounter++;

        var html = '<div class="payment-plan-item panel panel-default" data-plan-id="' + planId + '" style="margin-bottom: 10px;">';
        html += '<div class="panel-heading">';
        html += '<div class="row">';
        html += '<div class="col-md-3"><input type="text" class="form-control plan-name" placeholder="<?php echo _l('plan_name'); ?> *" value="' + escapeHtml(planData.plan_name || '') + '"></div>';
        html += '<div class="col-md-3"><input type="text" class="form-control plan-eoi" placeholder="<?php echo _l('eoi'); ?>" value="' + escapeHtml(planData.EOI || '') + '"></div>';
        html += '<div class="col-md-4"><input type="text" class="form-control plan-condition" placeholder="<?php echo _l('condition'); ?>" value="' + escapeHtml(planData.condition || '') + '"></div>';
        html += '<div class="col-md-2"><button type="button" class="btn btn-danger btn-sm remove-plan-btn"><i class="fa fa-trash"></i></button></div>';
        html += '</div>';
        html += '</div>';
        html += '<div class="panel-body">';
        html += '<p class="text-muted small"><?php echo _l('payment_steps'); ?></p>';
        html += '<div class="payment-steps-container"></div>';
        html += '<button type="button" class="btn btn-info btn-xs mtop5 add-step-btn"><i class="fa fa-plus"></i> <?php echo _l('add_step'); ?></button>';
        html += '</div>';
        html += '</div>';

        var $plan = $(html);
        $('#payment-plans-container').append($plan);

        // Add existing steps
        if (planData.steps && planData.steps.length > 0) {
            planData.steps.forEach(function (step) {
                addPaymentStepRow($plan.find('.payment-steps-container'), step);
            });
        }

        // Bind events
        $plan.find('.remove-plan-btn').on('click', function () {
            $plan.remove();
        });

        $plan.find('.add-step-btn').on('click', function () {
            addPaymentStepRow($plan.find('.payment-steps-container'));
        });
    }

    function addPaymentStepRow($container, stepData) {
        stepData = stepData || { percentage: '', description: '' };

        var html = '<div class="payment-step-item row step-row" style="margin-bottom: 5px;">';
        html += '<div class="col-md-3"><input type="number" class="form-control step-percentage" placeholder="<?php echo _l('percentage'); ?> *" value="' + (stepData.percentage || '') + '"></div>';
        html += '<div class="col-md-7"><input type="text" class="form-control step-description" placeholder="<?php echo _l('step_description'); ?> *" value="' + escapeHtml(stepData.description || '') + '"></div>';
        html += '<div class="col-md-2"><button type="button" class="btn btn-danger btn-xs remove-step-btn"><i class="fa fa-times"></i></button></div>';
        html += '</div>';

        var $step = $(html);
        $container.append($step);

        $step.find('.remove-step-btn').on('click', function () {
            $step.remove();
        });
    }

    function collectPaymentPlansData() {
        var plans = [];
        $('#payment-plans-container .payment-plan-item').each(function () {
            var $plan = $(this);
            var plan = {
                plan_name: $plan.find('.plan-name').val() || '',
                EOI: $plan.find('.plan-eoi').val() || '',
                condition: $plan.find('.plan-condition').val() || '',
                steps: []
            };

            $plan.find('.payment-step-item').each(function () {
                var $step = $(this);
                plan.steps.push({
                    percentage: parseInt($step.find('.step-percentage').val()) || 0,
                    description: $step.find('.step-description').val() || ''
                });
            });

            plans.push(plan);
        });

        $('#payment_plans_json').val(JSON.stringify(plans));
    }

    // ============ AMENITIES ============
    var amenityCounter = 0;

    function initAmenities() {
        try {
            var data = JSON.parse($('#amenities_json').val() || '[]');
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(function (amenity) {
                    addAmenityRow(amenity);
                });
            }
        } catch (e) {
            console.log('Error parsing amenities:', e);
        }
    }

    function addAmenityRow(amenityData) {
        amenityData = amenityData || { name: '', image_url: '', description: '' };
        var amenityId = 'amenity_' + amenityCounter++;

        var html = '<div class="amenity-item " data-amenity-id="' + amenityId + '" style="margin-bottom: 15px; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">';
        html += '<div class="row"  style="width: 400px;">';
        html += '<div class="col-md-10">';
        html += '<label class="text-muted small"><?php echo _l('amenity_name'); ?> *</label>';
        html += '<select class="form-control amenity-name selectpicker" data-live-search="true">';
        html += '<option value="">- Select Amenity -</option>';

        var amenityOptions = [
            { name: 'Shared Gym', icon: 'fa-solid fa-dumbbell' },
            { name: 'Covered Parking', icon: 'fa-solid fa-square-parking' },
            // { name: 'Networked', icon: 'fa-solid fa-network-wired' }, // ❌ Not allowed
            { name: 'Shared Pool', icon: 'fa-solid fa-water' },
            // { name: 'Dining in Building', icon: 'fa-solid fa-utensils' }, // ❌ Not allowed
            // { name: 'Conference Room', icon: 'fa-solid fa-handshake' }, // ❌ Not allowed
            { name: 'Lobby in Building', icon: 'fa-solid fa-hotel' },
            { name: 'Vastu Compliant', icon: 'fa-solid fa-compass' },
            { name: 'Central AC', icon: 'fa-solid fa-fan' },
            { name: 'Built-in Wardrobes', icon: 'fa-solid fa-door-closed' },
            { name: 'Kitchen Appliances', icon: 'fa-solid fa-blender' },
            { name: 'Security', icon: 'fa-solid fa-shield-halved' },
            { name: 'Concierge', icon: 'fa-solid fa-bell-concierge' },
            { name: 'Maid Service', icon: 'fa-solid fa-broom' },
            { name: 'Balcony', icon: 'fa-solid fa-cloud-sun' },
            { name: 'Private Gym', icon: 'fa-solid fa-dumbbell' },
            { name: 'Private Jacuzzi', icon: 'fa-solid fa-hot-tub-person' },
            { name: 'Shared Spa', icon: 'fa-solid fa-spa' },
            { name: 'Maids Room', icon: 'fa-solid fa-bed' },
            { name: 'Study', icon: 'fa-solid fa-book-open' },
            { name: 'Children’s Play Area', icon: 'fa-solid fa-child-reaching' },
            { name: 'Pets Allowed', icon: 'fa-solid fa-paw' },
            { name: 'Barbecue Area', icon: 'fa-solid fa-burger' },
            { name: 'Children’s Pool', icon: 'fa-solid fa-person-swimming' },
            { name: 'Private Garden', icon: 'fa-solid fa-tree' },
            { name: 'Private Pool', icon: 'fa-solid fa-water' },
            { name: 'View of Water', icon: 'fa-solid fa-water' },
            { name: 'View of Landmark', icon: 'fa-solid fa-landmark' },
            { name: 'Walk-in Closet', icon: 'fa-solid fa-door-open' }
        ];

        amenityOptions.forEach(function (option) {
            var selected = (amenityData.name === option.name) ? 'selected' : '';
            html += '<option style="white-space: nowrap;" value="' + escapeHtml(option.name) + '" data-icon="' + option.icon + '" ' + selected + '>' + escapeHtml(option.name) + '</option>';
        });

        html += '</select>';
        html += '</div>';
        html += '<div class="col-md-4" style="display: none;">';
        html += '<label class="text-muted small"><?php echo _l('description'); ?></label>';
        html += '<input type="text" class="form-control amenity-description" value="' + escapeHtml(amenityData.description || '') + '">';
        html += '</div>';
        html += '<div class="col-md-4" style="display: none;">';
        html += '<label class="text-muted small"><?php echo _l('image'); ?></label>';
        html += '<div class="amenity-image-container tw-flex">';
        if (amenityData.image_url) {
            html += '<div class="existing-image" style="display: inline-block; margin-right: 10px;"><img src="' + amenityData.image_url + '" style="max-width: 60px; max-height: 60px;" class="img-thumbnail"><br><small class="text-muted">Current</small></div>';
        }
        html += '<div class="new-image-preview" style="display: none; margin-right: 10px;"><img src="" style="max-width: 60px; max-height: 60px;" class="img-thumbnail"><br><small class="text-success">New</small></div>';
        html += '<input type="file" class="amenity-image-input" accept="image/*" style="display: inline-block; width: auto;">';
        html += '<input type="hidden" class="amenity-image-url" value="' + escapeHtml(amenityData.image_url || '') + '">';
        html += '</div>';
        html += '</div>';
        html += '<div class="col-md-1">';
        html += '<label class="text-muted small">&nbsp;</label>';
        html += '<button type="button" class="btn btn-danger btn-sm remove-amenity-btn" style="display: block;"><i class="fa fa-trash"></i></button>';
        html += '</div>';
        html += '</div>';
        html += '</div>';

        var $amenity = $(html);
        $('#amenities-container').append($amenity);

        // Initialize selectpicker for the new element
        init_selectpicker();

        // Bind events
        $amenity.find('.remove-amenity-btn').on('click', function () {
            $amenity.remove();
        });

        // Image preview
        $amenity.find('.amenity-image-input').on('change', function (e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $amenity.find('.new-image-preview img').attr('src', e.target.result);
                    $amenity.find('.new-image-preview').show();
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function collectAmenitiesData() {
        var amenities = [];
        $('#amenities-container .amenity-item').each(function () {
            var $amenity = $(this);
            var name = ($amenity.find('select.amenity-name').val() || '').trim();
            var description = ($amenity.find('.amenity-description').val() || '').trim();
            var image_url = ($amenity.find('.amenity-image-url').val() || '').trim();

            if (name) {
                amenities.push({
                    name: name,
                    description: description,
                    image_url: image_url
                });
            }
        });

        $('#amenities_json').val(JSON.stringify(amenities));
    }

    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function delete_property_attachment(id, property_id) {
        if (confirm_delete()) {
            requestGetJSON('properties/delete_attachment/' + id + '/' + property_id).done(function (response) {
                if (response.success) {
                    $('[data-attachment-id="' + id + '"]').remove();
                    alert_float('success', response.message);
                }
            });
        }
        return false;
    }

    function collectReellyAmenities() {
        var amenities = [];
        $('.reelly-amenity-input').each(function () {
            var val = $.trim($(this).val());
            if (val !== '') {
                amenities.push(val);
            }
        });
        $('#reelly_amenities_hidden').val(amenities.join(','));
    }
</script>