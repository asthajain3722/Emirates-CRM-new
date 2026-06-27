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
                    <?php if (is_admin()) { ?>
                        <a href="<?php echo admin_url('properties/import'); ?>"
                            class="btn btn-primary pull-left display-block hidden-xs">
                            <i class="fa-solid fa-upload tw-mr-1"></i>
                            <?php echo _l('import'); ?>
                        </a>
                    <?php } ?>
                    <div class="clearfix"></div>
                </div>

                <!-- Delete PropertyFinder Listing Form -->
                <?php if (is_admin()) { ?>
                    <!-- <div class="alert alert-warning" style="margin-bottom: 15px;">
                        <h4 style="margin-top: 0;"><i class="fa fa-list"></i> Existing PropertyFinder Listings</h4>
                        <div class="form-inline" style="margin-bottom: 10px;">
                            <div class="form-group" style="margin-right: 10px;">
                                <label for="view_listings_city" style="margin-right: 5px;">City:</label>
                                <select class="form-control" id="view_listings_city" style="width: 150px;">
                                    <option value="">Select City</option>
                                    <option value="dubai">Dubai</option>
                                    <option value="abu dhabi">Abu Dhabi</option>
                                </select>
                            </div>
                            <button type="button" class="btn btn-info" id="load-listings-btn">
                                <i class="fa fa-refresh"></i> Load Listings
                            </button>
                        </div>
                        <div id="listings-display"
                            style="max-height: 200px; overflow-y: auto; padding: 10px; background: #fff; border: 1px solid #ddd; border-radius: 4px;">
                            <em style="color: #999;">Select a city and click "Load Listings" to view existing PropertyFinder
                                listings</em>
                        </div>
                    </div> -->

                    <!-- <div class="alert alert-info" style="margin-bottom: 20px;">
                        <h4 style="margin-top: 0;"><i class="fa fa-trash"></i> Delete PropertyFinder Listing</h4>
                        <form id="delete-listing-form" class="form-inline">
                            <div class="form-group" style="margin-right: 10px;">
                                <label for="delete_listing_id" style="margin-right: 5px;">Listing ID:</label>
                                <input type="text" class="form-control" id="delete_listing_id" name="listing_id"
                                    placeholder="Enter Listing ID" required style="width: 250px;">
                            </div>
                            <div class="form-group" style="margin-right: 10px;">
                                <label for="delete_city" style="margin-right: 5px;">City:</label>
                                <select class="form-control" id="delete_city" name="city" required style="width: 150px;">
                                    <option value="">Select City</option>
                                    <option value="dubai">Dubai</option>
                                    <option value="abu dhabi">Abu Dhabi</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-danger">
                                <i class="fa fa-trash"></i> Delete Listing
                            </button>
                        </form>
                    </div> -->
                <?php } ?>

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
                                    <!-- <div class="col-md-3 leads-filter-column">
                                        <?php
                                        //echo render_select('view_assigned_agent', $staff, ['staffid', ['firstname', 'lastname']], '', '', ['data-width' => '100%', 'data-none-selected-text' => _l('assigned_agent')], [], 'no-mbot');
                                        ?>
                                    </div> -->

                                    <div class="col-md-3 leads-filter-column">
                                        <?php
                                        // Filter out staff with ID 1
                                        $filtered_staff = array_filter($staff, function ($member) {
                                            return $member['staffid'] != 1;
                                        });

                                        echo render_select(
                                            'view_assigned_agent',
                                            $filtered_staff,
                                            ['staffid', ['firstname', 'lastname']],
                                            '',
                                            '',
                                            ['data-width' => '100%', 'data-none-selected-text' => _l('assigned_agent')],
                                            [],
                                            'no-mbot'
                                        );
                                        ?>
                                    </div>
                                </div>
                                <div class="row" style="margin-bottom: 15px;">
                                    <div class="col-md-3 leads-filter-column">
                                        <?php echo render_date_input('view_date_created_from', '', '', ['placeholder' => _l('date_created_from')], [], 'no-mbot'); ?>
                                    </div>
                                    <div class="col-md-3 leads-filter-column">
                                        <?php echo render_date_input('view_date_created_to', '', '', ['placeholder' => _l('date_created_to')], [], 'no-mbot'); ?>
                                    </div>
                                    <?php if (get_option('reelly_api_key_1_enabled') == '1'): ?>
                                        <div class="col-md-3 leads-filter-column ">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                                <input type="text" id="reelly-search-input" class="form-control"
                                                    placeholder="Search &amp; add Reelly property..." autocomplete="off"
                                                    style="height:34px;">
                                            </div>
                                            <ul id="reelly-search-dropdown"
                                                style="width:95%;display:none;position:absolute;top:100%;left:15px;right:0;z-index:9999;max-height:360px;overflow-y:auto;background:#fff;border:1px solid #ccc;border-radius:4px;box-shadow:0 4px 12px rgba(0,0,0,.15);padding:2;margin:2px 0 0;list-style:none;">
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                    <div class="col-md-3 leads-filter-column ">
                                        <a class="btn btn-danger" href="javascript:void(0);"
                                            onclick="clear_properties_filters(); return false;"><?php echo _l('clear_filters'); ?></a>
                                        <?php if (get_option('reelly_api_key_1_enabled') == '1'): ?>
                                            <a class="btn btn-success mleft5" href="javascript:void(0);"
                                                onclick="sync_reelly_properties();">
                                                <i class="fa fa-refresh tw-mr-1"></i>Sync Reelly Properties
                                            </a>
                                        <?php endif; ?>

                                    </div>
                                </div>
                                <hr class="hr-panel-separator">
                                <div class="clearfix"></div>

                                <div class="col-md-12">
                                    <a href="#" data-toggle="modal" data-table=".table-properties"
                                        data-target="#properties_bulk_actions"
                                        class="hide bulk-actions-btn table-btn"><?php echo _l('bulk_actions'); ?></a>
                                    <div class="modal fade bulk_actions" id="properties_bulk_actions" tabindex="-1"
                                        role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span
                                                            aria-hidden="true">&times;</span></button>
                                                    <h4 class="modal-title"><?php echo _l('bulk_actions'); ?></h4>
                                                </div>
                                                <div class="modal-body">
                                                    <?php if (has_permission('properties', '', 'delete')) { ?>
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="mass_delete" id="mass_delete">
                                                            <label
                                                                for="mass_delete"><?php echo _l('mass_delete'); ?></label>
                                                        </div>
                                                        <hr class="mass_delete_separator" />
                                                    <?php } ?>
                                                    <div id="bulk_change">
                                                        <?php
                                                        echo render_select('property_status_bulk', [
                                                            ['value' => 'Available', 'label' => 'Available'],
                                                            ['value' => 'Sold', 'label' => 'Sold'],
                                                            ['value' => 'Reserved', 'label' => 'Reserved'],
                                                        ], ['value', 'label'], 'property_status');
                                                        echo render_select('assigned_agent_bulk', $staff, ['staffid', ['firstname', 'lastname']], 'assigned_agent');
                                                        ?>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default"
                                                        data-dismiss="modal"><?php echo _l('close'); ?></button>
                                                    <a href="#" class="btn btn-primary"
                                                        onclick="properties_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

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
                                render_datatable($table_data, 'properties', ['customizable-table number-index-2'], [
                                    'id' => 'table-properties',
                                    'data-last-order-identifier' => 'properties',
                                    'data-default-order' => get_table_last_order('properties')
                                ]);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- <?php if (isset($bayut_test_data)): ?>
                    <div class="panel_s">
                        <div class="panel-body">
                            <h4>Bayut API Test Data</h4>
                            <textarea class="form-control" rows="10"
                                style="font-family: monospace;"><?php echo $bayut_test_data; ?></textarea>
                        </div>
                    </div>
                <?php endif; ?> -->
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

<?php init_tail(); ?>

<script src="<?php echo base_url('assets/js/properties.js'); ?>"></script>

<script>
    var properties_table_url = '<?php echo isset($table_url) ? $table_url : admin_url("properties/table"); ?>';
    $(function () {
        // Initialize filters
        $('#view_property_type, #view_property_status, #view_unit_type, #view_assigned_agent, #view_date_created_from, #view_date_created_to').on('change', function () {
            $('.table-properties').DataTable().ajax.reload();
        });

        // Global event handler for property email button (like invoice-send-to-client)
        $("body").on("click", ".property-send-to-client", function (e) {
            e.preventDefault();
            console.log('Property send to client button clicked');
            $("#property_send_to_client_modal").modal("show");
        });
    });

    function clear_properties_filters() {
        $('#view_property_type').val('').selectpicker('refresh');
        $('#view_property_status').val('').selectpicker('refresh');
        $('#view_unit_type').val('').selectpicker('refresh');
        $('#view_assigned_agent').val('').selectpicker('refresh');
        $('#view_date_created_from').val('');
        $('#view_date_created_to').val('');
        $('.table-properties').DataTable().ajax.reload();
    }

    function sync_reelly_properties() {
        alert_float('info', 'Syncing Reelly properties... Please wait.');

        $.ajax({
            url: '<?php echo site_url("ReellySync/sync_ajax"); ?>',
            type: 'POST',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert_float('success', response.message);
                } else {
                    alert_float('warning', response.message);
                }

                // Refresh the properties table if it exists
                if ($('.table-properties').length) {
                    $('.table-properties').DataTable().ajax.reload(null, false);
                }
            },
            error: function (xhr, status, error) {
                alert_float('danger', 'Error syncing Reelly properties: ' + error);
            }
        });
    }

    // Function to send property via email (from table)
    function send_property_email(property_id) {
        console.log('Loading email modal for property:', property_id);
        $.get(admin_url + 'properties/get_property_email_modal/' + property_id, function (response) {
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
        $.get(admin_url + 'properties/get_portal_modal/' + property_id + '?portal=' + portal + '&city=' + encodeURIComponent(city), function (response) {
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

    // Handle delete listing form submission
    // $('#delete-listing-form').on('submit', function (e) {
    //     e.preventDefault();

    //     var listingId = $('#delete_listing_id').val().trim();
    //     var city = $('#delete_city').val();

    //     if (!listingId || !city) {
    //         alert('Please enter a Listing ID and select a City');
    //         return;
    //     }

    //     if (!confirm('Are you sure you want to delete listing "' + listingId + '" from PropertyFinder?\n\nThis action cannot be undone.')) {
    //         return;
    //     }

    //     $.ajax({
    //         url: admin_url + 'properties/delete_propertyfinder_listing',
    //         type: 'POST',
    //         data: {
    //             listing_id: listingId,
    //             city: city
    //         },
    //         dataType: 'json',
    //         beforeSend: function () {
    //             $('#delete-listing-form button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Deleting...');
    //         },
    //         success: function (response) {
    //             if (response.success) {
    //                 alert('Success: ' + response.message);
    //                 $('#delete_listing_id').val('');
    //                 $('#delete_city').val('');
    //             } else {
    //                 alert('Error: ' + response.message);
    //             }
    //         },
    //         error: function (xhr, status, error) {
    //             alert('Failed to delete listing. Please try again.\n\nError: ' + error);
    //         },
    //         complete: function () {
    //             $('#delete-listing-form button[type="submit"]').prop('disabled', false).html('<i class="fa fa-trash"></i> Delete Listing');
    //         }
    //     });
    // });

    // Handle load listings button
    // $('#load-listings-btn').on('click', function () {
    //     var city = $('#view_listings_city').val();

    //     if (!city) {
    //         alert('Please select a city first');
    //         return;
    //     }

    //     var $btn = $(this);
    //     var $display = $('#listings-display');

    //     $.ajax({
    //         url: admin_url + 'properties/get_propertyfinder_listings?city=' + encodeURIComponent(city),
    //         type: 'GET',
    //         dataType: 'json',
    //         beforeSend: function () {
    //             $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Loading...');
    //             $display.html('<em style="color: #999;">Loading listings...</em>');
    //         },
    //         success: function (response) {
    //             if (response.success && response.data && response.data.results) {
    //                 var listings = response.data.results;

    //                 if (listings.length === 0) {
    //                     $display.html('<em style="color: #999;">No listings found for ' + city + '</em>');
    //                 } else {
    //                     // Reverse array to show latest first
    //                     listings = listings.reverse();

    //                     var html = '<div style="font-family: monospace; font-size: 12px;">';
    //                     html += '<strong>Total: ' + listings.length + ' listing(s)</strong><br><br>';

    //                     listings.forEach(function (listing, index) {
    //                         var state = 'Unknown';
    //                         if (listing.state && listing.state.type) {
    //                             state = listing.state.type;
    //                         }

    //                         var stateColor = state.includes('live') ? 'green' : (state.includes('draft') ? 'orange' : 'gray');

    //                         var createdDate = '--';
    //                         if (listing.createdAt) {
    //                             var date = new Date(listing.createdAt);
    //                             createdDate = date.getFullYear() + '-' +
    //                                 String(date.getMonth() + 1).padStart(2, '0') + '-' +
    //                                 String(date.getDate()).padStart(2, '0') + ' ' +
    //                                 String(date.getHours()).padStart(2, '0') + ':' +
    //                                 String(date.getMinutes()).padStart(2, '0');
    //                         }

    //                         html += (index + 1) + '. <strong>ID:</strong> ' + listing.id +
    //                             ' <span style="color: ' + stateColor + ';">(' + state + ')</span>' +
    //                             ' <span style="color: #666;">[' + createdDate + ']</span><br>';

    //                         var images = (listing.media && listing.media.images) ? listing.media.images : [];
    //                         if (images.length > 0) {
    //                             html += '&nbsp;&nbsp;<strong>Images:</strong><br>';

    //                             images.forEach(function (img, imgIndex) {

    //                                 html += '&nbsp;&nbsp;&nbsp;&nbsp;<strong>' + (imgIndex + 1) + ':</strong><br>';

    //                                 // Loop through every available category in the image object
    //                                 Object.keys(img).forEach(function (category) {

    //                                     if (img[category] && img[category].url) {

    //                                         html += '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + category + ': ' +
    //                                             '<a href="' + img[category].url + '" target="_blank" style="color: #337ab7; word-break: break-all;">' +
    //                                             img[category].url +
    //                                             '</a><br>';
    //                                     }

    //                                 });

    //                             });
    //                         }
    //                     });

    //                     html += '</div>';
    //                     $display.html(html);
    //                 }
    //             } else {
    //                 $display.html('<em style="color: red;">Error: ' + (response.message || 'Failed to load listings') + '</em>');
    //             }
    //         },
    //         error: function (xhr, status, error) {
    //             $display.html('<em style="color: red;">Failed to load listings. Please try again.</em>');
    //         },
    //         complete: function () {
    //             $btn.prop('disabled', false).html('<i class="fa fa-refresh"></i> Load Listings');
    //         }
    //     });
    // });



</script>

<script>
    var reellySearchTimer = null;
    var reellySearchUrl = '<?php echo site_url("ReellySync/search_ajax"); ?>';
    var reellySingleUrl = '<?php echo site_url("ReellySync/add_single_ajax"); ?>';

    // Close dropdown when clicking outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#reelly-search-input, #reelly-search-dropdown').length) {
            $('#reelly-search-dropdown').hide();
        }
    });

    $(document).on('input', '#reelly-search-input', function () {
        clearTimeout(reellySearchTimer);
        var q = $.trim($(this).val());
        if (q.length < 2) {
            $('#reelly-search-dropdown').hide().empty();
            return;
        }
        reellySearchTimer = setTimeout(function () { doReellySearch(q); }, 400);
    });

    function doReellySearch(q) {
        var $dd = $('#reelly-search-dropdown');
        $dd.html('<li style="padding:10px 14px;color:#888;"><i class="fa fa-spinner fa-spin"></i> Searching...</li>').show();

        $.ajax({
            url: reellySearchUrl,
            type: 'GET',
            data: { q: q },
            dataType: 'json',
            success: function (response) {
                if (!response.success) {
                    $dd.html('<li style="padding:10px 14px;color:#a94442;"><i class="fa fa-warning"></i> ' + response.message + '</li>').show();
                    return;
                }
                if (!response.items || response.items.length === 0) {
                    $dd.html('<li style="padding:10px 14px;color:#888;">No results found.</li>').show();
                    return;
                }
                renderReellyDropdown(response.items);
            },
            error: function () {
                $dd.html('<li style="padding:10px 14px;color:#a94442;">Failed to connect to Reelly API.</li>').show();
            }
        });
    }

    function renderReellyDropdown(items) {
        var $dd = $('#reelly-search-dropdown');
        $dd.empty();
        items.forEach(function (item) {
            var subText = [];
            if (item.developer) subText.push(item.developer);
            if (item.area) subText.push(item.area);

            var actionHtml = item.already_added
                ? '<span style="color:#3c763d;font-size:12px;"><i class="fa fa-check-circle"></i> Added</span>'
                : '<button type="button" class="btn btn-primary btn-xs reelly-add-btn" data-id="' + item.id + '" style="white-space:nowrap;"><i class="fa fa-plus"></i> Add</button>';

            var $li = $('<li>').css({
                padding: '8px 14px',
                borderBottom: '1px solid #f0f0f0',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'space-between',
                gap: '8px'
            });

            var $info = $('<div>').css('flex', '1').html(
                '<div style="font-weight:600;font-size:13px;">' + $('<div>').text(item.name).html() + '</div>' +
                (subText.length ? '<div style="font-size:11px;color:#888;margin-top:2px;">' + $('<div>').text(subText.join(' · ')).html() + '</div>' : '')
            );

            $li.append($info).append($(actionHtml));
            $dd.append($li);
        });
        $dd.show();
    }

    $(document).on('click', '.reelly-add-btn', function (e) {
        e.stopPropagation();
        var $btn = $(this);
        var reellyId = $btn.data('id');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

        $.ajax({
            url: reellySingleUrl,
            type: 'POST',
            data: { reelly_id: reellyId },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert_float('success', response.message);
                    $btn.replaceWith('<span style="color:#3c763d;font-size:12px;"><i class="fa fa-check-circle"></i> Added</span>');
                    if ($('.table-properties').length) {
                        $('.table-properties').DataTable().ajax.reload(null, false);
                    }
                } else {
                    alert_float('danger', response.message);
                    $btn.prop('disabled', false).html('<i class="fa fa-plus"></i> Add');
                }
            },
            error: function () {
                alert_float('danger', 'Request failed. Please try again.');
                $btn.prop('disabled', false).html('<i class="fa fa-plus"></i> Add');
            }
        });
    });
</script>