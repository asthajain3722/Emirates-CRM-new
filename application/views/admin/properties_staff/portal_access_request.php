<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel_s">
                    <div class="panel-body">
                        <!-- Header -->
                        <h4 class="tw-text-lg tw-font-semibold tw-text-neutral-800 tw-mt-0 tw-mb-4 text-center">
                            <?php echo _l('portal_access_request'); ?>
                        </h4>

                        <div class="alert alert-info text-center">
                            <strong><?php echo get_staff_full_name($request->staffid); ?></strong>
                            <?php echo _l('requests_permission_to_publish'); ?>
                            <strong><?php echo $property->project_name; ?></strong>
                            <?php echo _l('to'); ?>
                            <strong><?php echo $portal_label; ?></strong>
                        </div>

                        <hr class="hr-panel-separator" />

                        <!-- Property Information Display (similar to portal_modal.php) -->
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

                            <!-- Architecture Images -->
                            <?php
                            $architecture_images = [];
                            if (!empty($property->architecture_images)) {
                                $decoded = json_decode($property->architecture_images, true);
                                if (is_array($decoded)) {
                                    $architecture_images = $decoded;
                                }
                            }
                            ?>
                            <?php if (!empty($architecture_images)) { ?>
                                <div class="row" style="margin-bottom: 15px;">
                                    <?php foreach ($architecture_images as $arch_img) { ?>
                                        <div class="col-md-3 col-sm-3 col-xs-6" style="padding: 4px;">
                                            <img src="<?php echo $arch_img; ?>" class="img-responsive"
                                                style="height: 180px; width: 100%; object-fit: contain; border-radius: 4px;"
                                                alt="Architecture Image">
                                        </div>
                                    <?php } ?>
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
                                                    class="text-muted"><?php echo $property->project_name ?: '-'; ?></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('category'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->category ? ucfirst($property->category) : '-'; ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('property_type'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->property_type ?: '-'; ?></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('listing_type'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->listing_type ?: '-'; ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('unit_type'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->unit_type ?: '-'; ?></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('developer'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->developer ?: '-'; ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('property_finder_location'); ?>:</span>
                                                <span
                                                    class="text-muted"><?php echo !empty($pf_location_name) ? $pf_location_name : ($property->location ?: '-'); ?></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><span class="bold">Bayut Location:</span> <span
                                                    class="text-muted"><?php echo !empty($bayut_location_name) ? $bayut_location_name : ($property->bayut_location ?: '-'); ?></span>
                                            </p>
                                        </div>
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
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('purpose'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->purpose ?: '-'; ?></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('price'); ?>:</span> <span
                                                    class="text-muted"><?php echo !empty($property->price) ? app_format_money($property->price, '') : '-'; ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('area'); ?>:</span> <span
                                                    class="text-muted"><?php echo !empty($property->area) ? number_format($property->area, 2) . ' Sqft' : '-'; ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if (!empty($property->bayut_property_type)) { ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><span class="bold">Bayut Category:</span> <span class="text-muted">
                                                <?php echo htmlspecialchars($property->bayut_property_type); ?>
                                            </span></p>
                                    </div>
                                </div>
                            <?php } ?>

                            <?php if (!empty($property->bayut_amenities)) {
                                $b_amenities = json_decode($property->bayut_amenities, true);
                                if (!empty($b_amenities) && is_array($b_amenities)) { ?>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p><span class="bold">Bayut Amenities:</span> <span class="text-muted">
                                                    <?php echo htmlspecialchars(implode(', ', $b_amenities)); ?>
                                                </span></p>
                                        </div>
                                    </div>
                                <?php }
                            } ?>

                            <!-- Unit Details -->
                            <div class="panel_s">
                                <div class="panel-body">
                                    <h4 class="bold"><?php echo _l('unit_details'); ?></h4>
                                    <hr class="hr-panel-separator" />

                                    <div class="row">
                                        <div class="col-md-4">
                                            <p><span class="bold"><?php echo _l('bedrooms'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->bedrooms ?: '-'; ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><span class="bold"><?php echo _l('bathrooms'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->bathrooms ?: '-'; ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><span class="bold"><?php echo _l('parking'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->parking ?: '-'; ?></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('furnishing'); ?>:</span> <span
                                                    class="text-muted"><?php echo $property->furnishing ? ucfirst($property->furnishing) : '-'; ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('handover_date'); ?>:</span> <span
                                                    class="text-muted"><?php echo !empty($property->handover_date) ? _d($property->handover_date) : '-'; ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Request Info -->
                            <div class="panel_s">
                                <div class="panel-body">
                                    <h4 class="bold"><?php echo _l('request_information'); ?></h4>
                                    <hr class="hr-panel-separator" />

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('requested_by'); ?>:</span> <span
                                                    class="text-muted"><?php echo get_staff_full_name($request->staffid); ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('portal'); ?>:</span> <span
                                                    class="text-muted"><?php echo $portal_label; ?></span></p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><span class="bold"><?php echo _l('requested_on'); ?>:</span> <span
                                                    class="text-muted"><?php echo _dt($request->dateadded); ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="panel-footer">
                        <!-- Approve Button - Right Aligned -->
                        <div class="text-right" style="margin-bottom: 20px;">
                            <button type="button" class="btn btn-success btn-approve-request" id="btn-approve-request"
                                onclick="approve_portal_request(<?php echo $request->id; ?>)">
                                <i class="fa fa-check"></i> <?php echo _l('approve_request'); ?>
                            </button>
                        </div>

                        <hr class="hr-panel-separator" />

                        <!-- Denial Notes Section -->
                        <div style="margin-top: 15px;">
                            <label for="denial_note" class="control-label">
                                <?php echo _l('denial_note'); ?> <span class="text-danger">*</span>
                            </label>
                            <textarea id="denial_note" name="denial_note" class="form-control" rows="4"
                                placeholder="<?php echo _l('denial_note_placeholder'); ?>"></textarea>
                            <p class="text-danger denial-note-error" style="display: none; margin-top: 5px;">
                                <?php echo _l('denial_note_required'); ?>
                            </p>
                        </div>

                        <!-- Deny Button -->
                        <div class="text-right" style="margin-top: 15px;">
                            <button type="button" class="btn btn-danger  btn-deny-request" id="btn-deny-request"
                                onclick="deny_portal_request(<?php echo $request->id; ?>)">
                                <i class="fa fa-times"></i> <?php echo _l('deny_request'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>

<script>
    function approve_portal_request(request_id) {
        var btn = $('#btn-approve-request');
        var originalHtml = btn.html();

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> <?php echo _l('approving'); ?>');

        $.ajax({
            url: admin_url + 'properties_staff/approve_portal_request/' + request_id,
            type: 'POST',
            dataType: 'json',
            success: function (response) {
                btn.prop('disabled', false).html(originalHtml);
                if (response.success) {
                    alert_float('success', response.message);
                    setTimeout(function () {
                        window.location.href = admin_url + 'properties_staff';
                    }, 1500);
                } else {
                    alert_float('danger', response.message);
                }
            },
            error: function (xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                alert_float('danger', '<?php echo _l('approve_request_failed'); ?>: ' + error);
            }
        });
    }

    function deny_portal_request(request_id) {
        var denial_note = $.trim($('#denial_note').val());

        // Validate denial note is provided
        if (!denial_note) {
            $('.denial-note-error').show();
            $('#denial_note').focus();
            return;
        }
        $('.denial-note-error').hide();

        var btn = $('#btn-deny-request');
        var originalHtml = btn.html();

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> <?php echo _l('denying'); ?>');

        $.ajax({
            url: admin_url + 'properties_staff/deny_portal_request/' + request_id,
            type: 'POST',
            data: {
                denial_note: denial_note
            },
            dataType: 'json',
            success: function (response) {
                btn.prop('disabled', false).html(originalHtml);
                if (response.success) {
                    alert_float('success', response.message);
                    setTimeout(function () {
                        window.location.href = admin_url + 'properties_staff';
                    }, 1500);
                } else {
                    alert_float('danger', response.message);
                }
            },
            error: function (xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                alert_float('danger', '<?php echo _l('deny_request_failed'); ?>: ' + error);
            }
        });
    }

    // Clear error when user types in the note
    $('#denial_note').on('input', function () {
        if ($.trim($(this).val())) {
            $('.denial-note-error').hide();
        }
    });
</script>
</body>

</html>