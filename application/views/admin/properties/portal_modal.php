<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- Portal Modal (Bayut / Property Finder) -->
<div class="modal fade" id="property_portal_modal" tabindex="-1" role="dialog"
    aria-labelledby="propertyPortalModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="propertyPortalModalLabel">
                    <?php echo $portal_name . ' - ' . $city; ?>
                </h4>
            </div>
            <div class="modal-body">
                <!-- Property Information Display (similar to leads/profile.php) -->
                <div class="property-portal-view-wrapper">

                    <!-- Property Header with Thumbnail -->
                    <?php if (!empty($property->thumbnail)) { ?>
                        <div class="row">
                            <div class="col-md-12 text-center" style="margin-bottom: 20px;">
                                <img src="<?php echo $property->thumbnail; ?>" class="img-responsive"
                                    style="max-height: 300px; display: inline-block;" alt="Property Thumbnail">
                            </div>
                        </div>
                    <?php } ?>

                    <!-- Basic Information -->
                    <div class="panel_s">
                        <div class="panel-body">
                            <h4 class="bold"><?php echo _l('property_information'); ?></h4>
                            <hr class="hr-panel-separator" />

                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('property_id'); ?>:</span> <span
                                            class="text-muted">#<?php echo $property->id; ?></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('project_name'); ?>:</span> <span
                                            class="text-muted"><?php echo $property->project_name ?: '-'; ?></span></p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('category'); ?>:</span> <span
                                            class="text-muted"><?php echo $property->category ? ucfirst($property->category) : '-'; ?></span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <?php if ($portal === 'bayut') { ?>
                                        <p><span class="bold"><?php echo _l('bayut_property_type'); ?>:</span> <span
                                                class="text-muted"><?php echo !empty($category_name) ? htmlspecialchars($category_name) : '-'; ?></span>
                                        </p>
                                    <?php } else { ?>
                                        <p><span class="bold"><?php echo _l('property_type'); ?>:</span> <span
                                                class="text-muted"><?php echo ucfirst($property->property_type) ?: '-'; ?></span>
                                        </p>
                                    <?php } ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('listing_type'); ?>:</span> <span
                                            class="text-muted"><?php echo $property->listing_type ?: '-'; ?></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('unit_type'); ?>:</span> <span
                                            class="text-muted"><?php echo $property->unit_type ?: '-'; ?></span></p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('developer'); ?>:</span> <span
                                            class="text-muted"><?php echo $property->developer ?: '-'; ?></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('city'); ?>:</span> <span
                                            class="text-muted"><span
                                                class="label label-info"><?php echo $city; ?></span></span></p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('property_finder_location'); ?>:</span> <span
                                            class="text-muted"><?php
                                            if (!empty($pf_location_name)) {
                                                echo $pf_location_name;
                                            } elseif (!empty($property->location)) {
                                                echo 'Location ID: ' . $property->location;
                                            } else {
                                                echo '-';
                                            }
                                            ?></span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="bold">Bayut Location:</span> <span class="text-muted"><?php
                                    if (!empty($property->bayut_location_name)) {
                                        echo $property->bayut_location_name;
                                    } elseif (!empty($property->bayut_location)) {
                                        echo 'Location ID: ' . $property->bayut_location;
                                    } else {
                                        echo '-';
                                    }
                                    ?></span>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <p>
                                        <span class="bold"><?php echo _l('property_status'); ?>:</span>
                                        <?php
                                        $statusBadgeClass = 'default';
                                        if ($property->property_status == 'Available') {
                                            $statusBadgeClass = 'success';
                                        } elseif ($property->property_status == 'Sold') {
                                            $statusBadgeClass = 'danger';
                                        } elseif ($property->property_status == 'Reserved') {
                                            $statusBadgeClass = 'warning';
                                        }
                                        ?>
                                        <span
                                            class="label label-<?php echo $statusBadgeClass; ?>"><?php echo $property->property_status; ?></span>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('purpose'); ?>:</span> <span
                                            class="text-muted"><?php echo $property->purpose ?: '-'; ?></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('price'); ?>:</span> <span
                                            class="text-muted"><?php echo !empty($property->price) ? app_format_money($property->price, '') : '-'; ?></span>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('area'); ?> (Sqft):</span> <span
                                            class="text-muted"><?php echo !empty($property->area) ? number_format($property->area, 2) . ' Sqft' : '-'; ?></span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('assigned_agent'); ?>:</span> <span
                                            class="text-muted"><?php echo $assigned_agent; ?></span></p>
                                </div>
                            </div>
                            <div class="row">
                                <?php if ($portal === 'bayut') { ?>
                                    <div class="col-md-6">
                                        <p><span class="bold">Bayut Listing ID:</span> <span
                                                class="text-muted"><?php echo !empty($property->bayut_listing_id) ? $property->bayut_listing_id : '-'; ?></span>
                                        </p>
                                    </div>
                                <?php } else { ?>
                                    <div class="col-md-6">
                                        <p><span class="bold">Property Finder Listing ID:</span> <span
                                                class="text-muted"><?php echo !empty($property->propertyfinder_listing_id) ? $property->propertyfinder_listing_id : '-'; ?></span>
                                        </p>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="bold"><?php echo _l('property_reference'); ?>:</span> <span
                                            class="text-muted"><?php echo !empty($property->property_reference) ? $property->property_reference : '-'; ?></span>
                                    </p>
                                </div>

                            </div>

                            <?php if (!empty($property->handover_date)) { ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><span class="bold"><?php echo _l('handover_date'); ?>:</span> <span
                                                class="text-muted"><?php echo _d($property->handover_date); ?></span></p>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                    </div>

                    <!-- Description -->
                    <?php if (!empty($property->description)) { ?>
                        <div class="panel_s">
                            <div class="panel-body">
                                <h4 class="bold"><?php echo _l('description'); ?></h4>
                                <hr class="hr-panel-separator" />
                                <div class="text-muted">
                                    <?php echo $property->description; ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <!-- Payment Plans -->
                    <?php
                    $payment_plans = !empty($property->payment_plans) ? json_decode($property->payment_plans, true) : [];
                    if (!empty($payment_plans) && is_array($payment_plans)) {
                        ?>
                        <div class="panel_s">
                            <div class="panel-body">
                                <h4 class="bold"><?php echo _l('payment_plans'); ?></h4>
                                <hr class="hr-panel-separator" />
                                <?php foreach ($payment_plans as $plan) { ?>
                                    <div class="panel panel-default" style="margin-bottom: 10px;">
                                        <div class="panel-heading">
                                            <strong><?php echo htmlspecialchars($plan['plan_name'] ?? '-'); ?></strong>
                                            <?php if (!empty($plan['EOI'])) { ?>
                                                <span class="label label-info pull-right">EOI:
                                                    <?php echo htmlspecialchars($plan['EOI']); ?></span>
                                            <?php } ?>
                                        </div>
                                        <div class="panel-body">
                                            <?php if (!empty($plan['condition'])) { ?>
                                                <p class="text-muted"><em><?php echo htmlspecialchars($plan['condition']); ?></em>
                                                </p>
                                            <?php } ?>
                                            <?php if (!empty($plan['steps']) && is_array($plan['steps'])) { ?>
                                                <ul class="list-unstyled">
                                                    <?php foreach ($plan['steps'] as $step) { ?>
                                                        <li>
                                                            <i class="fa fa-check text-success"></i>
                                                            <strong><?php echo htmlspecialchars($step['percentage'] ?? '0'); ?>%</strong>
                                                            -
                                                            <?php echo htmlspecialchars($step['description'] ?? '-'); ?>
                                                        </li>
                                                    <?php } ?>
                                                </ul>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>

                    <?php if ($portal === 'bayut') { ?>
                        <!-- Bayut Amenities -->
                        <?php
                        $bayut_amenities_data = !empty($property->bayut_amenities) ? json_decode($property->bayut_amenities, true) : [];
                        if (!empty($bayut_amenities_data) && is_array($bayut_amenities_data)) {
                            ?>
                            <div class="panel_s">
                                <div class="panel-body">
                                    <h4 class="bold">Bayut Amenities</h4>
                                    <hr class="hr-panel-separator" />
                                    <div class="row">
                                        <?php foreach ($bayut_amenities_data as $amenity_id):
                                            // Resolve ID to title using the map from controller
                                            $amenity_title = isset($bayut_amenity_map[strval($amenity_id)]) ? $bayut_amenity_map[strval($amenity_id)] : $amenity_id;
                                            ?>
                                            <div class="col-md-2 col-sm-3 col-xs-6">
                                                <div
                                                    style="background: #f5f5f5; border-radius: 8px; padding: 20px; text-align: center; min-height: 120px; display: flex; flex-direction: column; align-items: center; justify-content: center; margin-bottom: 15px;">
                                                    <p style="margin: 0; font-size: 13px; font-weight: 600; color: #333;">
                                                        <?php echo htmlspecialchars($amenity_title); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <!-- Property Finder Amenities -->
                        <?php
                        $amenities = !empty($property->amenities) ? json_decode($property->amenities, true) : [];
                        if (!empty($amenities) && is_array($amenities)) {
                            ?>
                            <div class="panel_s">
                                <div class="panel-body">
                                    <h4 class="bold"><?php echo _l('property_finder_amenities'); ?></h4>
                                    <hr class="hr-panel-separator" />
                                    <div class="row">
                                        <?php
                                        $amenityIcons = [
                                            'Shared Gym' => 'dumbbell.png',
                                            'Covered Parking' => 'circle-parking.png',
                                            'Networked' => 'wifi.png',
                                            'Shared Pool' => 'waves-ladder.png',
                                            'Dining in Building' => 'utensils.png',
                                            'Conference Room' => 'handshake.png',
                                            'Lobby in Building' => 'hotel.png',
                                            'Vastu Compliant' => 'compass.png',
                                            'Central AC' => 'fan.png',
                                            'Built-in Wardrobes' => 'door-closed.png',
                                            'Kitchen Appliances' => 'microwave.png',
                                            'Security' => 'shield.png',
                                            'Concierge' => 'bell.png',
                                            'Maid Service' => 'paint-bucket.png',
                                            'Balcony' => 'cloud-sun.png',
                                            'Private Gym' => 'dumbell.png',
                                            'Private Jacuzzi' => 'bath.png',
                                            'Shared Spa' => 'bath.png',
                                            'Maids Room' => 'bed.png',
                                            'Study' => 'book-open-text.png',
                                            'Children\'s Play Area' => 'baby.png',
                                            'Pets Allowed' => 'paw-print.png',
                                            'Barbecue Area' => 'hamburger.png',
                                            'Children\'s Pool' => 'baby.png',
                                            'Private Garden' => 'tree-pine.png',
                                            'Private Pool' => 'waves-ladder.png',
                                            'View of Water' => 'droplet.png',
                                            'View of Landmark' => 'scan-eye.png',
                                            'Walk-in Closet' => 'door-open.png'
                                        ];
                                        foreach ($amenities as $amenity):
                                            $amenity_name = isset($amenity['name']) ? $amenity['name'] : '';
                                            $icon_filename = isset($amenityIcons[$amenity_name]) ? $amenityIcons[$amenity_name] : null;
                                            $icon_path = base_url('assets/icons/' . $icon_filename);
                                            $icon_file_exists = $icon_filename && file_exists(FCPATH . 'assets/icons/' . $icon_filename);
                                            ?>
                                            <div class="col-md-2 col-sm-3 col-xs-6">
                                                <div
                                                    style="background: #f5f5f5; border-radius: 8px; padding: 20px; text-align: center; min-height: 120px; display: flex; flex-direction: column; align-items: center; justify-content: center; margin-bottom: 15px;">
                                                    <?php if ($icon_file_exists): ?>
                                                        <img src="<?php echo $icon_path; ?>" alt="<?php echo $amenity_name; ?>"
                                                            style="width: 25px; height: 25px; margin-bottom: 10px;">
                                                    <?php endif; ?>
                                                    <p style="margin: 0; font-size: 13px; font-weight: 600; color: #333;">
                                                        <?php echo $amenity_name; ?>
                                                    </p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>

                    <!-- Nearby Locations -->
                    <?php if (!empty($property->near_by_locations)) { ?>
                        <div class="panel_s">
                            <div class="panel-body">
                                <h4 class="bold"><?php echo _l('near_by_locations'); ?></h4>
                                <hr class="hr-panel-separator" />
                                <div class="text-muted">
                                    <?php echo $property->near_by_locations; ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <!-- Portal Compliance -->
                    <?php if ($portal === 'bayut') { ?>
                        <!-- Bayut: Only show permit_number -->
                        <div class="panel_s">
                            <div class="panel-body">
                                <h4 class="bold"><?php echo _l('portal_compliance'); ?></h4>
                                <hr class="hr-panel-separator" />
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><span class="bold"><?php echo _l('permit_number'); ?>:</span> <span
                                                class="text-muted"><?php echo $property->permit_number ?: '-'; ?></span></p>
                                    </div>
                                </div>
                                <?php if (empty($property->permit_number)) { ?>
                                    <div class="alert alert-warning">
                                        <i class="fa fa-exclamation-triangle"></i>
                                        Permit Number is required for publishing to Bayut portal. Please add it in the property
                                        form.
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } else { ?>
                        <!-- Property Finder: Show full DLD compliance -->
                        <?php if ($city == 'Dubai') { ?>
                            <div class="panel_s">
                                <div class="panel-body">
                                    <h4 class="bold"><?php echo _l('portal_compliance'); ?></h4>
                                    <hr class="hr-panel-separator" />
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p><span class="bold"><?php echo _l('permit_number'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->permit_number ?: '-'; ?></span></p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><span class="bold"><?php echo _l('license_number'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->license_number ?: '-'; ?></span>
                                            </p>
                                        </div>
                                    </div>
                                    <?php if (empty($property->permit_number) || empty($property->license_number)) { ?>
                                        <div class="alert alert-warning">
                                            <i class="fa fa-exclamation-triangle"></i>
                                            <?php echo _l('portal_compliance_note'); ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($city == 'Abu Dhabi') { ?>
                            <div class="panel_s">
                                <div class="panel-body">
                                    <h4 class="bold"><?php echo _l('portal_compliance'); ?></h4>
                                    <hr class="hr-panel-separator" />
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p><span class="bold"><?php echo _l('permit_number'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->permit_number ?: '-'; ?></span></p>
                                        </div>
                                    </div>
                                    <?php if (empty($property->permit_number)) { ?>
                                        <div class="alert alert-warning">
                                            <i class="fa fa-exclamation-triangle"></i>
                                            <?php echo _l('portal_compliance_note'); ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>

                    <!-- Portal Action Error Message -->
                    <div id="portal-action-error" class="alert alert-danger" style="display:none; margin-top: 15px;">
                        <i class="fa fa-times-circle"></i> <span id="portal-action-error-text"></span>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <?php if ($portal === 'bayut' && !empty($property->bayut_listing_id)) { ?>
                    <button type="button" class="btn btn-danger" id="btn-delete-bayut"
                        onclick="delete_bayut_listing(<?php echo $property->id; ?>, '<?php echo $city; ?>')">
                        <i class="fa fa-trash"></i> Delete from Portal
                    </button>
                    <button type="button" class="btn btn-info" id="btn-update-bayut"
                        onclick="update_bayut_listing(<?php echo $property->id; ?>, '<?php echo $city; ?>')">
                        <i class="fa fa-refresh"></i> Update Portal Listing
                    </button>
                <?php } else { ?>
                    <button type="button" class="btn btn-success btn-publish-portal" id="btn-publish-<?php echo $portal; ?>"
                        onclick="push_to_portal(<?php echo $property->id; ?>, '<?php echo $portal; ?>', '<?php echo $city; ?>')">
                        <i class="fa fa-upload"></i> <?php echo _l('publish_to_portal'); ?>
                    </button>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<script>
    function push_to_portal(property_id, portal, city) {
        var btn = $('#btn-publish-' + portal);
        var originalHtml = btn.html();

        // Use dynamic controller name (properties or properties_staff)
        var controllerName = '<?php echo isset($controller_name) ? $controller_name : 'properties'; ?>';

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> <?php echo _l('publishing'); ?>');

        $.ajax({
            url: admin_url + controllerName + '/' + (portal === 'bayut' ? 'publish_to_bayut' : 'publish_to_propertyfinder') + '/' + property_id,
            type: 'POST',
            data: {
                portal: portal,
                city: city
            },
            dataType: 'json',
            success: function (response) {
                btn.prop('disabled', false).html(originalHtml);
                if (response.success) {
                    $('#portal-action-error').hide();
                    alert_float('success', response.message);
                    $('#property_portal_modal').modal('hide');
                } else {
                    $('#portal-action-error-text').text(response.message);
                    $('#portal-action-error').show();
                    alert_float('danger', response.message);
                }
            },
            error: function (xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                var msg = '<?php echo _l('property_publish_failed'); ?>: ' + error;
                $('#portal-action-error-text').text(msg);
                $('#portal-action-error').show();
                alert_float('danger', msg);
            }
        });
    }

    function update_bayut_listing(property_id, city) {
        var btn = $('#btn-update-bayut');
        var originalHtml = btn.html();
        var controllerName = '<?php echo isset($controller_name) ? $controller_name : 'properties'; ?>';

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');

        $.ajax({
            url: admin_url + controllerName + '/update_bayut_listing/' + property_id,
            type: 'POST',
            data: {
                city: city
            },
            dataType: 'json',
            success: function (response) {
                btn.prop('disabled', false).html(originalHtml);
                if (response.success) {
                    $('#portal-action-error').hide();
                    alert_float('success', response.message);
                } else {
                    $('#portal-action-error-text').text(response.message);
                    $('#portal-action-error').show();
                    alert_float('danger', response.message);
                }
            },
            error: function (xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                var msg = 'Failed to update listing: ' + error;
                $('#portal-action-error-text').text(msg);
                $('#portal-action-error').show();
                alert_float('danger', msg);
            }
        });
    }

    function delete_bayut_listing(property_id, city) {
        if (!confirm('Are you sure you want to delete this listing from Bayut? This action cannot be undone.')) {
            return;
        }

        var btn = $('#btn-delete-bayut');
        var originalHtml = btn.html();
        var controllerName = '<?php echo isset($controller_name) ? $controller_name : 'properties'; ?>';

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Deleting...');

        $.ajax({
            url: admin_url + controllerName + '/delete_bayut_listing/' + property_id,
            type: 'POST',
            data: {
                city: city
            },
            dataType: 'json',
            success: function (response) {
                btn.prop('disabled', false).html(originalHtml);
                if (response.success) {
                    $('#portal-action-error').hide();
                    alert_float('success', response.message);
                    $('#property_portal_modal').modal('hide');
                } else {
                    $('#portal-action-error-text').text(response.message);
                    $('#portal-action-error').show();
                    alert_float('danger', response.message);
                }
            },
            error: function (xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                var msg = 'Failed to delete listing: ' + error;
                $('#portal-action-error-text').text(msg);
                $('#portal-action-error').show();
                alert_float('danger', msg);
            }
        });
    }
</script>