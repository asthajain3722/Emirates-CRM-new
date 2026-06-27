<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="init_property(); return false;"
                        class="btn btn-primary mright5 pull-left display-block">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('new_property'); ?>
                    </a>

                    <a href="<?php echo admin_url('properties/import'); ?>"
                        class="btn btn-primary pull-left display-block hidden-xs">
                        <i class="fa-solid fa-upload tw-mr-1"></i>
                        <?php echo _l('import'); ?>
                    </a>
                    <div class="clearfix"></div>
                </div>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row" id="properties-table">
                            <div class="col-md-12">
                                <div class="row" style="margin-bottom: 15px;">
                                    <div class="col-md-12">
                                        <p class="bold" style="color: #333;"><?php echo _l('filter_by'); ?></p>
                                    </div>
                                    <div class="col-md-3 leads-filter-column">
                                        <?php
                                        echo render_select('view_property_type', [
                                            ['value' => 'Off-plan', 'label' => 'Off-plan'],
                                            ['value' => 'Secondary', 'label' => 'Secondary'],
                                        ], ['value', 'label'], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('property_type')], [], 'no-mbot');
                                        ?>
                                    </div>
                                    <div class="col-md-3 leads-filter-column">
                                        <?php
                                        echo render_select('view_property_status', [
                                            ['value' => 'Available', 'label' => 'Available'],
                                            ['value' => 'Sold', 'label' => 'Sold'],
                                            ['value' => 'Reserved', 'label' => 'Reserved'],
                                        ], ['value', 'label'], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('property_status')], [], 'no-mbot');
                                        ?>
                                    </div>
                                    <div class="col-md-3 leads-filter-column">
                                        <?php
                                        echo render_select('view_unit_type', [
                                            ['value' => 'Studio', 'label' => 'Studio'],
                                            ['value' => '1BR', 'label' => '1BR'],
                                            ['value' => '2BR', 'label' => '2BR'],
                                            ['value' => '3BR', 'label' => '3BR'],
                                            ['value' => '4BR', 'label' => '4BR'],
                                            ['value' => '5BR+', 'label' => '5BR+'],
                                        ], ['value', 'label'], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('unit_type')], [], 'no-mbot');
                                        ?>
                                    </div>
                                    <?php if (isset($is_team_manager) && $is_team_manager) { ?>
                                        <div class="col-md-3 leads-filter-column">
                                            <?php
                                            echo render_select('view_assigned_agent', $staff, ['staffid', ['firstname', 'lastname']], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('assigned_agent')], [], 'no-mbot');
                                            ?>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="row" style="margin-bottom: 15px;">
                                    <div class="col-md-3 leads-filter-column">
                                        <?php echo render_date_input('view_date_created_from', '', '', ['placeholder' => _l('date_created_from')], [], 'no-mbot'); ?>
                                    </div>
                                    <div class="col-md-3 leads-filter-column">
                                        <?php echo render_date_input('view_date_created_to', '', '', ['placeholder' => _l('date_created_to')], [], 'no-mbot'); ?>
                                    </div>
                                    <div class="col-md-3 leads-filter-column">
                                        <a class="btn btn-danger btn-block" href="javascript:void(0);"
                                            onclick="clear_properties_filters(); return false;"><?php echo _l('clear_filters'); ?></a>
                                    </div>
                                </div>
                                <hr class="hr-panel-separator">
                                <div class="clearfix"></div>
                                <?php
                                $table_data = [
                                    '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="properties"><label></label></div>',
                                    [
                                        'name' => _l('the_number_sign'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-number']
                                    ],
                                    [
                                        'name' => _l('project_name'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-project-name']
                                    ],
                                    [
                                        'name' => _l('property_type'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-property-type']
                                    ],
                                    [
                                        'name' => _l('developer'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-developer']
                                    ],
                                    [
                                        'name' => _l('unit_type'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-unit-type']
                                    ],
                                    [
                                        'name' => _l('price'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-price']
                                    ],
                                    [
                                        'name' => _l('area'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-area']
                                    ],
                                    [
                                        'name' => _l('location'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-location']
                                    ],
                                    [
                                        'name' => _l('property_status'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-property-status']
                                    ],

                                    [
                                        'name' => _l('assigned_agent'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-assigned-agent']
                                    ],
                                    [
                                        'name' => _l('actions'),
                                        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-actions', 'style' => 'width: fit-content; min-width: 150px;']
                                    ],
                                    [
                                        'name' => _l('date_created'),
                                        'th_attrs' => ['class' => 'date-created toggleable', 'id' => 'th-date-created']
                                    ],
                                ];
                                render_datatable($table_data, 'properties_staff', ['customizable-table number-index-2'], [
                                    'id' => 'table-properties_staff',
                                    'data-last-order-identifier' => 'properties_staff',
                                    'data-default-order' => get_table_last_order('properties_staff')
                                ]);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Load WhatsApp modal for table actions
$this->load->model('leads_model');
$canned_messages = $this->leads_model->get_canned_messages();
$this->load->view('admin/properties/property_whatsapp_message', ['canned_messages' => $canned_messages, 'property' => (object) ['id' => 0]]);
?>

<div id="property-email-modal-wrapper"></div>
<div id="property-portal-modal-wrapper"></div>

<!-- Rejection Details Modal -->
<div class="modal fade " id="portal_rejection_modal" tabindex="-1" role="dialog"
    aria-labelledby="portalRejectionModalLabel">
    <div class="modal-dialog " style="margin-top: 10%;" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #f2dede; border-bottom: 1px solid #ebccd1;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="portalRejectionModalLabel" style="color: #a94442;">
                    <i class="fa fa-exclamation-circle"></i> <?php echo _l('portal_publish_request_rejected'); ?>
                </h4>
            </div>
            <div class="modal-body">
                <!-- Thumbnail -->
                <div class="text-center" id="rejection-thumbnail-wrapper" style="margin-bottom: 20px; display: none;">
                    <img id="rejection-thumbnail" src="" class="img-responsive"
                        style="max-height: 200px; display: inline-block; border-radius: 4px;" alt="Property Thumbnail">
                </div>

                <!-- Property Details -->
                <div class="panel_s" style="margin-bottom: 15px;">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><span class="bold"><?php echo _l('project_name'); ?>:</span> <span
                                        id="rejection-property-name" class="text-muted">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><span class="bold"><?php echo _l('request_id'); ?>:</span> <span
                                        id="rejection-request-id" class="text-muted">-</span></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><span class="bold"><?php echo _l('portal'); ?>:</span> <span id="rejection-portal"
                                        class="text-muted">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><span class="bold"><?php echo _l('denied_by_label'); ?>:</span> <span
                                        id="rejection-denied-by" class="text-muted">-</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rejection Note -->
                <div class="panel panel-danger" style="margin-bottom: 0;">
                    <div class="panel-heading">
                        <strong><i class="fa fa-comment"></i> <?php echo _l('rejection_note'); ?></strong>
                    </div>
                    <div class="panel-body">
                        <p id="rejection-note" class="text-muted" style="white-space: pre-wrap;">-</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="button" class="btn btn-primary" id="btn-resend-request">
                    <i class="fa fa-paper-plane"></i> <?php echo _l('resend_request'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>

<script src="<?php echo base_url('assets/js/properties_staff.js'); ?>"></script>

<script>
    var properties_staff_table_url = '<?php echo isset($table_url) ? $table_url : admin_url("properties_staff/table"); ?>';
    $(function () {
        // Initialize filters
        $('#view_property_type, #view_property_status, #view_unit_type, #view_assigned_agent, #view_date_created_from, #view_date_created_to').on('change', function () {
            $('.table-properties_staff').DataTable().ajax.reload();
        });

        // Global event handler for property email button (like invoice-send-to-client)
        $("body").on("click", ".property-send-to-client", function (e) {
            e.preventDefault();
            console.log('Property send to client button clicked');
            $("#property_send_to_client_modal").modal("show");
        });

        // Check URL for denied_request_id and auto-open rejection modal
        var urlParams = new URLSearchParams(window.location.search);
        var deniedRequestId = urlParams.get('denied_request_id');
        if (deniedRequestId) {
            load_denied_request_modal(deniedRequestId);
            // Clean URL without reloading page
            var cleanUrl = window.location.pathname;
            window.history.replaceState({}, document.title, cleanUrl);
        }
    });

    function clear_properties_filters() {
        $('#view_property_type').val('').selectpicker('refresh');
        $('#view_property_status').val('').selectpicker('refresh');
        $('#view_unit_type').val('').selectpicker('refresh');
        $('#view_assigned_agent').val('').selectpicker('refresh');
        $('#view_date_created_from').val('');
        $('#view_date_created_to').val('');
        $('.table-properties_staff').DataTable().ajax.reload();
    }

    // Function to send property via email (from table)
    function send_property_email(property_id) {
        console.log('Loading email modal for property:', property_id);
        $.get(admin_url + 'properties_staff/get_property_email_modal/' + property_id, function (response) {
            console.log('Modal HTML loaded, length:', response.length);
            $('#property-email-modal-wrapper').html(response);

            // Initialize Bootstrap components and TinyMCE
            init_selectpicker();
            init_datepicker();

            // Initialize TinyMCE for the message field if needed
            var editorId = 'tinymce-property-' + property_id;
            if (typeof (tinymce) != 'undefined') {
                tinymce.remove('.' + editorId);
                init_editor('.' + editorId, { menubar: false });
            }

            // Show modal
            console.log('Attempting to show modal...');
            if ($('#property_send_to_client_modal').length) {
                console.log('Modal found in DOM, showing it');
                $('#property_send_to_client_modal').modal('show');
            } else {
                console.error('Modal not found in DOM!');
            }
        }).fail(function (xhr, status, error) {
            console.error('Failed to load modal:', status, error);
            console.error('Response:', xhr.responseText);
            alert('Failed to load email form. Please try again.');
        });
    }

    // Function to send property via WhatsApp (from table)
    function send_property_whatsapp(property_id) {
        $('#property-whatsapp-message #property_whatsapp_id').val(property_id);
        $('#property-whatsapp-message').modal('show');
    }

    // Function to open portal modal (Bayut or Property Finder)
    function open_portal_modal(property_id, portal, city) {
        console.log('Opening portal modal:', portal, 'for property:', property_id, 'city:', city);
        $.get(admin_url + 'properties_staff/get_portal_modal/' + property_id + '?portal=' + portal + '&city=' + encodeURIComponent(city), function (response) {
            console.log('Portal modal HTML loaded');
            $('#property-portal-modal-wrapper').html(response);

            // Initialize Bootstrap components
            init_selectpicker();
            init_datepicker();

            // Show modal
            if ($('#property_portal_modal').length) {
                $('#property_portal_modal').modal('show');
            } else {
                console.error('Portal modal not found in DOM!');
            }
        }).fail(function (xhr, status, error) {
            console.error('Failed to load portal modal:', status, error);
            console.error('Response:', xhr.responseText);
            alert('Failed to load portal information. Please try again.');
        });
    }

    // Function to request portal access (when staff doesn't have permission)
    function request_portal_access(property_id, portal) {
        if (!confirm('<?php echo _l('request_portal_access_confirm'); ?>')) {
            return;
        }

        $.ajax({
            url: admin_url + 'properties_staff/request_portal_access/' + property_id,
            type: 'POST',
            data: {
                portal: portal
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert_float('success', response.message);
                    // Reload the table to show updated button state
                    $('.table-properties_staff').DataTable().ajax.reload();
                } else {
                    alert_float('danger', response.message);
                }
            },
            error: function (xhr, status, error) {
                alert_float('danger', '<?php echo _l('request_failed'); ?>: ' + error);
            }
        });
    }

    // Load denied request modal
    function load_denied_request_modal(requestId) {
        $.ajax({
            url: admin_url + 'properties_staff/get_denied_request/' + requestId,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                if (!data.success) {
                    alert_float('danger', data.message || 'Request not found');
                    return;
                }

                // Populate modal
                if (data.thumbnail) {
                    $('#rejection-thumbnail').attr('src', data.thumbnail);
                    $('#rejection-thumbnail-wrapper').show();
                } else {
                    $('#rejection-thumbnail-wrapper').hide();
                }

                $('#rejection-property-name').text(data.property_name);
                $('#rejection-request-id').text('#' + data.request_id);
                $('#rejection-portal').text(data.portal_label);
                $('#rejection-denied-by').text(data.denied_by);
                $('#rejection-note').text(data.denial_note);

                // Store property_id and portal on the resend button for use
                $('#btn-resend-request').data('property-id', data.property_id);
                $('#btn-resend-request').data('portal', data.portal);
                $('#btn-resend-request').data('request-id', data.request_id);

                // Show modal
                $('#portal_rejection_modal').modal('show');
            },
            error: function () {
                alert_float('danger', 'Failed to load rejection details.');
            }
        });
    }

    // Resend request handler
    $(document).on('click', '#btn-resend-request', function () {
        var propertyId = $(this).data('property-id');
        var portal = $(this).data('portal');
        var btn = $(this);

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> <?php echo _l('sending'); ?>...');

        // Send a new portal access request (same as confirming the "request access" alert)
        $.ajax({
            url: admin_url + 'properties_staff/request_portal_access/' + propertyId,
            type: 'POST',
            data: {
                portal: portal
            },
            dataType: 'json',
            success: function (response) {
                // Close rejection modal
                $('#portal_rejection_modal').modal('hide');
                btn.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> <?php echo _l('resend_request'); ?>');

                if (response.success) {
                    alert_float('success', response.message);
                    // Reload the table to show updated button state
                    if ($('.table-properties_staff').length) {
                        $('.table-properties_staff').DataTable().ajax.reload();
                    }
                } else {
                    alert_float('danger', response.message);
                }
            },
            error: function (xhr, status, error) {
                btn.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> <?php echo _l('resend_request'); ?>');
                $('#portal_rejection_modal').modal('hide');
                alert_float('danger', '<?php echo _l('request_failed'); ?>: ' + error);
            }
        });
    });
</script>