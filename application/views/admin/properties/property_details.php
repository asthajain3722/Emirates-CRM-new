<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<style type="text/css">
    .property-container {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        margin: 10px 0px 0px 0px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .property-header {
        position: relative;
        color: white;
    }

    .property-header img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }

    .property-header .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 20px;
    }

    .property-header h1 {
        margin: 0;
        font-size: 24px;
    }

    .property-header p {
        margin: 5px 0;
    }

    .last-update {
        font-size: 12px;
    }

    .visualization-section {
        padding: 0px 20px 10px 20px;
    }

    .visualization-section h2 {
        margin-bottom: 10px;
    }

    .tags {
        display: flex;
        gap: 10px;
        margin-bottom: 5px;
    }

    .visualization-section .tags span {
        background: white;
        color: black;
        padding: 5px 15px;
        border-radius: 15px;
        font-size: 14px;
        border: 1px solid #080808;
        cursor: pointer;
    }

    .tags-active {
        background: black !important;
        color: white !important;
    }

    .overview-section {
        padding: 25px 20px 10px 20px;
    }

    .overview-section h2,
    .map-section h2,
    .facilities-section h2,
    .payment-plan-section h2,
    .video-section h2,
    .general-plan-section h2 {
        margin-bottom: 0px;
        margin-top: 0px;
        font-size: 25px;
    }

    .property-overview-info-eng {
        padding: 5px;
        text-align: justify;
    }

    .property-overview-info-ru {
        padding: 5px;
        text-align: justify;
    }

    .lang-tags span {
        background: white;
        color: black;
        padding: 10px 10px;
        border-radius: 10px;
        font-size: 14px;
        border: 1px solid #080808;
        cursor: pointer;
        margin: 0px 5px;
    }

    .lang-tags-active {
        background: black !important;
        color: white !important;
    }

    .image-grid {
        display: flex;
        gap: 10px;
    }

    .image-grid img {
        width: 48%;
        border-radius: 10px;
    }

    .developer-img {
        position: absolute;
        top: 10px;
    }

    .developer-img img {
        width: 40px;
        height: auto;
        border-radius: 10px;
    }

    .developer-img span {
        font-size: 18px;
    }

    .property-head-title {
        font-size: 18px;
        font-weight: bold;
    }

    .visual-img {
        width: 350px;
        height: 200px;
        padding: 5px;
        background-size: cover;
        object-fit: cover;
        background-position: center;
        cursor: pointer;
        transition: opacity 0.3s ease;
    }

    .visual-img:hover {
        opacity: 0.8;
    }

    /* Lightbox anchor styling - prevent layout breaks */
    a[data-lightbox] {
        /* display: inline-block; */
        text-decoration: none;
        border: none;
        outline: none;
        width: 100%;
    }

    a[data-lightbox] img {
        /* display: block; */
    }

    .map-section {
        padding: 0px 20px 10px 20px;
    }

    .payment-plan-section,
    .facilities-section,
    .video-section,
    .general-plan-section {
        padding: 0px 20px 10px 20px;
    }

    .facility-img {
        width: 100% !important;
        height: 200px !important;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        object-fit: cover;
        cursor: pointer;
        transition: opacity 0.3s ease;
    }

    .facility-img:hover {
        opacity: 0.8;
    }

    .facility-card .card-body {
        padding: 0px 10px 0px 10px;
        height: 90px;
    }

    .facility-card {
        border: 1px solid #939393;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .payment-plan-info-block,
    .facilities-info-block {
        padding: 10px 0px 5px 0px;
    }

    .price-card-title {
        font-size: 16px;
        font-weight: bold;
    }

    .facility-card-title {
        font-size: 14px;
        font-weight: bold;
    }

    .property-map-point {
        width: 100%;
        height: 470px;
        border: 1px solid #b7b7b7;
        border-radius: 10px;
    }

    .map-popup-text {
        font-size: 14px;
        font-weight: bold;
    }

    /* map box popup css*/
    .mapboxgl-popup {
        width: 200px !important;
    }

    .mapboxgl-popup-close-button {
        display: none;
    }

    .map-pop-img {
        height: 95px;
        width: 100%;
    }

    .map-blue-color,
    .map-prop-marker {
        color: #219ad6;
    }

    .map-text {
        font-size: 14px;
        font-weight: bold;
    }

    .general-plan-img {
        width: 100%;
        height: 300px;
        object-fit: contain;
        border-radius: 10px;
    }

    .btn-prop {
        flex: 1 1 auto;
        margin: 10px;
        padding: 10px;
        text-align: center;
        text-transform: uppercase;
        transition: 0.5s;
        background-size: 200% auto;
        color: white;
        font-weight: 1000;
        box-shadow: 0 0 20px #eee;
        border-radius: 10px;
        border: none;
    }

    /* make AI Presentation button full width like questcrm */
    .btn-prop {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 12px 16px;
        font-size: 14px;
    }

    .btn-prop:hover {
        background-position: right center;
        color: white;
    }

    .btn-prop-2 {
        background-image: linear-gradient(to right, #ab68ff 0%, #6968ff 30%, #ab68ff 49%);
    }

    .nearby-location-section {
        padding: 0px 20px 10px 20px;
    }

    .nearby-location-section h2 {
        margin-bottom: 10px;
        margin-top: 0px;
        font-size: 25px;
    }

    .nearby-location-content {
        padding: 10px;
        text-align: justify;
        line-height: 1.6;
    }

    /* Payment plan card styles */
    .payment-plan-card {
        border-radius: 10px;
        padding: 16px;
    }

    .payment-plan-card h5 {
        margin: 0 0 12px 0;
        font-size: 18px;
    }

    .payment-step {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    .payment-step .percent {
        font-weight: 550;
        width: 110px;
    }

    .payment-step .desc {
        flex: 1;
        text-align: right;
        color: #666;
    }

    .payment-plan-footer {
        padding-top: 10px;
    }

    .payment-plan-footer .row>div {
        padding: 6px 0;
    }

    .payment-plan-footer .label {
        color: #666;
    }

    .payment-plan-footer .value {
        font-weight: 700;
        text-align: right;
    }
</style>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row">
                            <!-- LEFT COLUMN - Main Content -->
                            <div class="col-md-8">
                                <div class="property-container">
                                    <!-- Property Header with Image -->
                                    <div class="property-header">
                                        <?php if (!empty($project['thumbnail'])): ?>
                                            <img src="<?php echo $project['thumbnail']; ?>" alt="Property Image">
                                        <?php endif; ?>
                                        <div class="overlay">
                                            <?php if (!empty($project['developer'])): ?>
                                                <div class="developer-img">
                                                    <span><?php echo $project['developer']; ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <h1><?php echo $project['name']; ?></h1>
                                            <p><?php echo $project['location']; ?> - by
                                                <?php echo $project['developer']; ?>
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Visualization Section -->
                                    <?php
                                    $architecture_images = [];
                                    if (!empty($project['architecture_images'])) {
                                        $decoded = json_decode($project['architecture_images'], true);
                                        if (is_array($decoded)) {
                                            $architecture_images = $decoded;
                                        }
                                    }
                                    ?>
                                    <?php if (!empty($architecture_images)): ?>
                                        <div class="visualization-section">
                                            <h2>Visualisations</h2>
                                            <div class="tags">
                                                <span class="tags-active" data-type="architecture">Gallery</span>
                                            </div>
                                            <div class="" id="architecture-visual">
                                                <?php foreach ($architecture_images as $img): ?>
                                                    <a href="<?php echo $img; ?>" data-lightbox="visualization-gallery"
                                                        data-title="<?php echo $project['name']; ?> - Visualization">
                                                        <img class="visual-img" src="<?php echo $img; ?>" alt="Architecture">
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <hr />
                                    <?php endif; ?>

                                    <!-- Overview Section -->
                                    <div class="overview-section">
                                        <h2>Overview</h2>
                                        <?php if (!empty($project['description'])): ?>
                                            <div class="property-overview-info-eng mtop5">
                                                <?php echo $project['description']; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Map Section -->
                                    <?php if (!empty($latitude) && !empty($longitude)): ?>
                                        <div class="map-section row">
                                            <div
                                                class="col-md-<?php echo !empty($project['near_by_locations']) ? '8' : '12'; ?>">
                                                <h2>Location</h2>
                                                <div class="property-map-point mtop10">
                                                    <?php
                                                    $apiKey = 'AIzaSyDI7fHV-ZQ0zqsNNBohTDRruAhGTZH3tks';
                                                    $zoom = 14;
                                                    $width = 640;
                                                    $height = 400;
                                                    $mapUrl = "https://maps.googleapis.com/maps/api/staticmap?center={$latitude},{$longitude}&zoom={$zoom}&scale=2&size={$width}x{$height}&maptype=roadmap&markers=color:red%7C{$latitude},{$longitude}&key={$apiKey}&format=png";
                                                    ?>
                                                    <img src="<?php echo $mapUrl; ?>" alt="Property Location"
                                                        style="width: 100%; border-radius: 10px;">
                                                </div>
                                            </div>

                                            <?php if (!empty($project['near_by_locations'])): ?>
                                                <div class="col-md-4">
                                                    <h2>Near By</h2>
                                                    <hr />
                                                    <div class="nearby-location-content">
                                                        <?php echo $project['near_by_locations']; ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Facilities Section -->
                                    <?php
                                    $amenities = [];
                                    if (!empty($project['amenities'])) {
                                        $decoded = json_decode($project['amenities'], true);
                                        if (is_array($decoded)) {
                                            $amenities = $decoded;
                                        }
                                    }
                                    ?>
                                    <?php if (!empty($amenities)): ?>
                                        <div class="facilities-section mtop10">
                                            <h2>Facilities</h2>
                                            <div class="facilities-info-block row">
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
                                                        <div class="facility-card-simple"
                                                            style="background: #f5f5f5; border-radius: 8px; padding: 20px; text-align: center; min-height: 120px; display: flex; flex-direction: column; align-items: center; justify-content: center; margin-bottom: 15px;">
                                                            <?php if ($icon_file_exists): ?>
                                                                <img src="<?php echo $icon_path; ?>"
                                                                    alt="<?php echo $amenity_name; ?>"
                                                                    style="width: 25px; height: 25px; margin-bottom: 10px;">
                                                            <?php endif; ?>
                                                            <p
                                                                style="margin: 0; font-size: 13px; font-weight: 600; color: #333;">
                                                                <?php echo $amenity_name; ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>

                            <!-- RIGHT COLUMN - Sidebar -->
                            <div class="col-md-4">
                                <!-- AI Presentation Button -->
                                <div class="property-container">
                                    <div class="general-plan-section row">
                                        <div class="col-md-12">
                                            <a class="btn-prop btn-prop-2"
                                                href="<?php echo admin_url('properties/pdf/' . $project['id'] . '?output_type=I'); ?>"
                                                target="_blank">
                                                <i class="fa-solid fa-wand-magic-sparkles"></i> AI Presentation
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Property Details Card -->
                                <div class="property-container">
                                    <div class="visualization-section mtop15">
                                        <div class="col-md-6">
                                            <p style="font-size: 10px;font-family: Inter;">
                                                <?php echo $project['location']; ?> - by
                                                <?php echo $project['developer']; ?><br />
                                                <span class="property-head-title"><?php echo $project['name']; ?></span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <?php if (!empty($project['price'])): ?>
                                                <p style="font-size: 10px; font-family: Inter;" class="pull-right">Price per
                                                    unit from<br />
                                                    <span class="property-head-title">AED
                                                        <?php echo number_format((float) $project['price']); ?></span>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-12" style="border-top: 1px solid #a2a2a2;">
                                            <span class="mtop10">&nbsp;</span>

                                            <?php if (!empty($project['handover_date'])): ?>
                                                <p class="property-details-block mtop10">
                                                    <span>Completion date</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo date('M Y', strtotime($project['handover_date'])); ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['property_status'])): ?>
                                                <p class="property-details-block">
                                                    <span>Property Status</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['property_status']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['purpose'])): ?>
                                                <p class="property-details-block">
                                                    <span>Sale Status</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['purpose']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['post_handover'])): ?>
                                                <p class="property-details-block">
                                                    <span>Post Handover</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['post_handover'] ? 'Yes' : 'No'; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (isset($project['is_partner_project'])): ?>
                                                <p class="property-details-block">
                                                    <span>Is Partner Project</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['is_partner_project'] ? 'Yes' : 'No'; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['trakheesi_permit_number'])): ?>
                                                <p class="property-details-block">
                                                    <span>Trakheesi Permit</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['trakheesi_permit_number']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['dateadded'])): ?>
                                                <p class="property-details-block">
                                                    <span>Added</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo date('M d, Y', strtotime($project['dateadded'])); ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['unit_type'])): ?>
                                                <p class="property-details-block">
                                                    <span>Units types</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['unit_type']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['listing_type'])): ?>
                                                <p class="property-details-block">
                                                    <span>Listing Type</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['listing_type']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($project['bayut_listing_id'])): ?>
                                                <p class="property-details-block">
                                                    <span>Bayut Listing ID</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['bayut_listing_id']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($project['propertyfinder_listing_id'])): ?>
                                                <p class="property-details-block">
                                                    <span>Property Finder Listing ID</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['propertyfinder_listing_id']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($project['permit_type'])): ?>
                                                <p class="property-details-block">
                                                    <span>Permit Type</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['permit_type']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($project['permit_number'])): ?>
                                                <p class="property-details-block">
                                                    <span>Permit Number</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['permit_number']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($project['license_number'])): ?>
                                                <p class="property-details-block">
                                                    <span>License Number</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['license_number']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['bayut_property_type'])): ?>
                                                <p class="property-details-block">
                                                    <span>Bayut Category</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo htmlspecialchars($project['bayut_property_type']); ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['bayut_amenities'])):
                                                $b_amenities = json_decode($project['bayut_amenities'], true);
                                                if (!empty($b_amenities) && is_array($b_amenities)): ?>
                                                    <p class="property-details-block">
                                                        <span>Bayut Amenities</span>
                                                        <span class="pull-right tw-font-semibold">
                                                            <?php echo htmlspecialchars(implode(', ', $b_amenities)); ?>
                                                        </span>
                                                    </p>
                                                <?php endif;
                                            endif; ?>

                                            <?php if (!empty($project['area_sqft'])): ?>
                                                <p class="property-details-block">
                                                    <span>Unit Starts from</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo number_format((float) $project['area_sqft'], 2); ?> sqft
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['master_plan_image'])): ?>
                                                <p class="property-details-block">
                                                    <span>Master plan</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <a href="<?php echo $project['master_plan_image']; ?>"
                                                            target="_blank">Click Here</a>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($project['property_reference'])): ?>
                                                <p class="property-details-block">
                                                    <span>Reference</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['property_reference']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($project['bayut_location_name'])): ?>
                                                <p class="property-details-block">
                                                    <span>Bayut Location</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['bayut_location_name']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($project['location'])): ?>
                                                <p class="property-details-block">
                                                    <span>Property Finder Location</span>
                                                    <span class="pull-right tw-font-semibold">
                                                        <?php echo $project['location']; ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>

                                            <?php
                                            $lobby_images = [];
                                            if (!empty($project['lobby_images'])) {
                                                $decoded = json_decode($project['lobby_images'], true);
                                                if (is_array($decoded) && !empty($decoded)) {
                                                    $lobby_images = $decoded;
                                                }
                                            }
                                            ?>
                                            <?php if (!empty($lobby_images)): ?>
                                                <p class="property-details-block">
                                                    <span>Lobby</span>
                                                    <span class="pull-right tw-font-semibold mbot10">
                                                        <a href="<?php echo $lobby_images[0]; ?>"
                                                            data-lightbox="lobby-image"
                                                            data-title="<?php echo $project['name']; ?> - Lobby">
                                                            <img src="<?php echo $lobby_images[0]; ?>"
                                                                style="width: 300px;height: 150px;">
                                                        </a>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Plan Section -->
                                <?php
                                $payment_plans = [];
                                if (!empty($project['payment_plans'])) {
                                    $decoded = json_decode($project['payment_plans'], true);
                                    if (is_array($decoded)) {
                                        $payment_plans = $decoded;
                                    }
                                }
                                ?>
                                <?php if (!empty($payment_plans)): ?>
                                    <div class="property-container">
                                        <div class="payment-plan-section">
                                            <h4 class="mtop20 tw-font-semibold">Payment plans</h4>
                                            <hr class="tw-mb-1" />
                                            <div class="row">
                                                <?php foreach ($payment_plans as $plan): ?>
                                                    <div class="col-md-12 tw-mb-3">
                                                        <div class="card payment-plan-card">
                                                            <h5 class="tw-font-semibold">
                                                                <?php echo isset($plan['plan_name']) && $plan['plan_name'] !== '' ? $plan['plan_name'] : 'Plan'; ?>
                                                            </h5>
                                                            <?php if (!empty($plan['steps']) && is_array($plan['steps'])): ?>
                                                                <?php foreach ($plan['steps'] as $step): ?>
                                                                    <div class="payment-step">
                                                                        <div class="percent">
                                                                            <?php echo isset($step['percentage']) ? number_format((float) $step['percentage'], 2) . '%' : ''; ?>
                                                                        </div>
                                                                        <div class="desc">
                                                                            <?php echo isset($step['description']) ? $step['description'] : ''; ?>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>

                                                            <div class="payment-plan-footer ">
                                                                <div class="row ">
                                                                    <div class="col-xs-6 col-sm-6">
                                                                        <div class="label">EOI</div>
                                                                    </div>
                                                                    <div class="col-xs-6 col-sm-6">
                                                                        <div class="value">
                                                                            <?php echo isset($plan['EOI']) ? $plan['EOI'] : 'N/A'; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-xs-6 col-sm-6">
                                                                        <div class="label">Conditions for the unit resale</div>
                                                                    </div>
                                                                    <div class="col-xs-6 col-sm-6">
                                                                        <div class="value">
                                                                            <?php echo isset($plan['condition']) ? $plan['condition'] : 'Not specified'; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Video Section -->
                                <?php if (!empty($project['youtube_video_link'])): ?>
                                    <div class="property-container">
                                        <div class="video-section row">
                                            <div class="col-md-12">
                                                <h4 class="mtop15">Project video</h4>
                                                <hr />
                                                <?php
                                                $video_url = $project['youtube_video_link'];
                                                $video_id = '';
                                                // Extract video ID
                                                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $video_url, $match)) {
                                                    $video_id = $match[1];
                                                }
                                                ?>
                                                <?php if ($video_id): ?>
                                                    <?php $embed_src = 'https://www.youtube.com/embed/' . $video_id . '?autoplay=1&mute=1&rel=0'; ?>
                                                    <iframe style="width:100%;border-radius: 10px;" height="350"
                                                        src="<?php echo $embed_src; ?>" frameborder="0"
                                                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                        allow="autoplay; encrypted-media" allowfullscreen></iframe>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- General Plan Section (if not already in details) -->
                                <!-- <?php if (!empty($project['master_plan_image'])): ?>
                                <div class="property-container">
                                    <div class="general-plan-section row">
                                        <div class="col-md-12">
                                            <h4 class="mtop15">General plan</h4>
                                            <hr />
                                            <a href="<?php echo $project['master_plan_image']; ?>" data-lightbox="master-plan" data-title="<?php echo $project['name']; ?> - Master Plan">
                                                <img src="<?php echo $project['master_plan_image']; ?>" alt="General-Plan" class="general-plan-img" />
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?> -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Load email modal
$this->load->view('admin/properties/property_send_to_client', ['property' => $project]);

// Load WhatsApp modal
$this->load->model('leads_model');
$canned_messages = $this->leads_model->get_canned_messages();
$this->load->view('admin/properties/property_whatsapp_message', ['canned_messages' => $canned_messages, 'property' => $project]);
?>

<?php init_tail(); ?>

<script>
    // Function to send property via email
    function send_property_email(property_id) {
        $('#property_send_to_client_modal').modal('show');
    }

    // Function to send property via WhatsApp
    function send_property_whatsapp(property_id) {
        // Get property phone number (assigned agent's phone)
        $.get(admin_url + 'properties/get_property_phone/' + property_id, function (response) {
            var data = JSON.parse(response);
            if (data.phone) {
                $('#property-whatsapp-message #property_mob_number').val(data.phone);
                $('#property-whatsapp-message #property_whatsapp_id').val(property_id);
                $('#property-whatsapp-message').modal('show');
            } else {
                // Prompt user to enter phone number
                var phone = prompt('Enter phone number (with country code, e.g., 971501234567):');
                if (phone) {
                    $('#property-whatsapp-message #property_mob_number').val(phone);
                    $('#property-whatsapp-message #property_whatsapp_id').val(property_id);
                    $('#property-whatsapp-message').modal('show');
                }
            }
        });
    }

    // Use Lightbox2's built-in scroll disabling to avoid layout issues.
    (function () {
        if (typeof window.lightbox !== 'undefined' && typeof lightbox.option === 'function') {
            try {
                // enable Lightbox2's disableScrolling which toggles body.lb-disable-scrolling
                lightbox.option({ disableScrolling: true });
            } catch (e) {
                // noop
            }
        }

        // Fallback: ensure body isn't locked on unload
        window.addEventListener('beforeunload', function () {
            try {
                document.body.style.overflow = '';
                document.documentElement.style.overflow = '';
                document.body.classList.remove('lb-disable-scrolling');
            } catch (e) { }
        });
    })();
</script>

</body>

</html>