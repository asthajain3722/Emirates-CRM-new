<?php defined('BASEPATH') or exit('No direct script access allowed');

$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(true, 0);

// === Company Logo ===
$logo_path = FCPATH . 'uploads/company/d3b3de6d8b565d34160863184eff44f6.png';

// === PAGE 1: COVER PAGE ===
// Full-page background image using property thumbnail
$image_url = '';
if (!empty($project['thumbnail'])) {
    $image_url = $project['thumbnail'];
}

if (!empty($image_url)) {
    $pdf->Image($image_url, 0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), '', '', '', true, 300);
}

// Property Reference Top Left
if (!empty($project['property_reference'])) {
    $pdf->SetXY(10, 10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 10, 'Property Reference:  ' . $project['property_reference'], 0, 1, 'L');
}

$left_width = $pdf->getPageWidth() / 4;
$page_height = $pdf->getPageHeight();
$left_margin = 12;
$content_width = $left_width - ($left_margin + 8);

$completion_height = 8;
$name_height = 10;
$area_height = 6;
$line_spacing = 3;

// === Handover Date Box ===
$start_y = ($page_height - 50) / 2;
$box_width = 50;
$box_height = $completion_height + 4;
$box_x = $left_margin;
$box_y = $start_y;

$pdf->SetFillColor(0, 0, 0, 0);
$pdf->SetDrawColor(255, 255, 255);
$pdf->SetLineWidth(0.5);
$radius = 3;
$pdf->RoundedRect($box_x, $box_y, $box_width, $box_height, $radius, '1111', 'D');

$pdf->SetXY($box_x + 2, $box_y + 1);
$pdf->SetFont('helvetica', '', 11);
$pdf->SetTextColor(255, 255, 255);
// Use handover_date from our property
$handover_text = 'Completion - ';
if (!empty($project['handover_date'])) {
    $handover_text .= date('M Y', strtotime($project['handover_date']));
} else {
    $handover_text .= 'TBA';
}
$pdf->Cell(0, $completion_height, $handover_text, 0, 1, 'L', false);

// === Project Name ===
$name_y = $box_y + $box_height + $line_spacing;
$pdf->SetXY($left_margin, $name_y);
$pdf->SetFont('helvetica', 'B', 30);
$pdf->SetTextColor(255, 255, 255);
// Use project_name from our property
$pdf->MultiCell($content_width, $name_height, $project['project_name'], 0, 'L', false, 1);

// === Location ===
$area_y = $pdf->GetY() + $line_spacing;
$pdf->SetXY($left_margin, $area_y);
$pdf->SetFont('helvetica', '', 16);
$pdf->SetTextColor(255, 255, 255);
// Use location from our property
$pdf->MultiCell($content_width, $area_height, $project['location'], 0, 'L', false, 1);





// === CARD SETTINGS ===
$card_height = 65;
$radius = 6;
$alpha = 0.7;
$padding = 10;
$icon_size = 5;
$icon_gap = 2;

// Calculate dynamic width
$pdf->SetFont('helvetica', 'B', 16);
$name_w = $pdf->GetStringWidth($project['agent_name']);

$pdf->SetFont('helvetica', '', 16);
$phone_text = $project['agent_phone']; // Removing 'Phone: ' prefix
$phone_w = $pdf->GetStringWidth($phone_text) + $icon_size + $icon_gap;

$email_text = $project['agent_email'];
$email_w = $pdf->GetStringWidth($email_text) + $icon_size + $icon_gap;

$max_content_w = max($name_w, $phone_w, $email_w);
$card_width = $max_content_w + ($padding * 2);

// Minimum width constraint
if ($card_width < 90) {
    $card_width = 90;
}

// === LEFT CARD: Agent Details ===
$card_x_left = 13;
$card_y = $pdf->getPageHeight() - $card_height - 10;

$pdf->SetAlpha($alpha);
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($card_x_left, $card_y, $card_width, $card_height, $radius, '1111', 'F');
$pdf->SetAlpha(1);

// Logo with dark blue background
if (file_exists($logo_path)) {
    // Dark blue background for white logo
    $logo_bg_width = 50;
    $logo_bg_height = 20;
    $logo_bg_x = $card_x_left + $padding;
    $logo_bg_y = $card_y + 7;

    $pdf->SetFillColor(20, 40, 80);
    $pdf->RoundedRect($logo_bg_x, $logo_bg_y, $logo_bg_width, $logo_bg_height, 3, '1111', 'F');

    $logo_width = 45;
    $logo_height = 16;
    $logo_x = $logo_bg_x + ($logo_bg_width - $logo_width) / 2;
    $logo_y = $logo_bg_y + ($logo_bg_height - $logo_height) / 2;
    $pdf->Image($logo_path, $logo_x, $logo_y, $logo_width, $logo_height, '', '', '', false, 300);
}

// Contact Details
$pdf->SetTextColor(0, 0, 0);

// Agent Name
$pdf->SetFont('helvetica', 'B', 16);
$pdf->SetXY($card_x_left + $padding, $card_y + 32);
$pdf->Cell(0, 6, $project['agent_name'], 0, 1);

$pdf->SetFont('helvetica', '', 16);

// Phone with Icon
$phoneIconPath = FCPATH . 'assets/icons/phone.svg';
$currentY = $card_y + 42;
if (file_exists($phoneIconPath)) {
    // Use ImageSVG for proper transparency
    // $pdf->Image($phoneIconPath, $card_x_left + $padding, $currentY + 1, $icon_size, $icon_size, '', '', '', false, 300);
    $pdf->ImageSVG($phoneIconPath, $card_x_left + $padding, $currentY + 1, $icon_size, $icon_size);
    $pdf->SetXY($card_x_left + $padding + $icon_size + $icon_gap, $currentY);
} else {
    $pdf->SetXY($card_x_left + $padding, $currentY);
}
$pdf->Cell(0, 6, $project['agent_phone'], 0, 1);

// Email with Icon
$mailIconPath = FCPATH . 'assets/icons/mail.svg';
$currentY = $card_y + 49;
if (file_exists($mailIconPath)) {
    // Mail icon often wider/shorter effectively, adjust visually
    // Use ImageSVG for proper transparency
    // $pdf->Image($mailIconPath, $card_x_left + $padding, $currentY + 2, $icon_size, $icon_size * 0.8, '', '', '', false, 300);
    $pdf->ImageSVG($mailIconPath, $card_x_left + $padding, $currentY + 2, $icon_size, $icon_size);
    $pdf->SetXY($card_x_left + $padding + $icon_size + $icon_gap, $currentY);
} else {
    $pdf->SetXY($card_x_left + $padding, $currentY);
}
$pdf->Cell(0, 6, $project['agent_email'], 0, 1);

// === RIGHT CARD: Buttons Only ===
$card_width_right = 130;
$card_height_right = 32;
$card_x_right = $pdf->getPageWidth() - $card_width_right - 15;
$card_y_right = $card_y + $card_height - $card_height_right;

$pdf->SetAlpha($alpha);
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($card_x_right, $card_y_right, $card_width_right, $card_height_right, $radius, '1111', 'F');
$pdf->SetAlpha(1);

$btn_y = $card_y_right + 10;
$btn_h = 14;
$btn_r = 4;

// WhatsApp
$whatsapp_link = 'https://wa.me/' . str_replace([" ", "+", "-"], "", $project['agent_phone']);
$pdf->SetFillColor(37, 211, 102);
$pdf->RoundedRect($card_x_right + 10, $btn_y, 36, $btn_h, $btn_r, '1111', 'F');
$pdf->SetXY($card_x_right + 10, $btn_y + 3);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->writeHTMLCell(36, 6, $card_x_right + 10, $btn_y + 4, '<a href="' . $whatsapp_link . '" style="color: #FFFFFF; text-decoration: none;">WhatsApp</a>', 0, 0, false, true, 'C');

// Email
$email = $project['agent_email'];
$pdf->SetFillColor(0, 0, 0);
$pdf->RoundedRect($card_x_right + 50, $btn_y, 32, $btn_h, $btn_r, '1111', 'F');
$pdf->SetXY($card_x_right + 50, $btn_y + 3);
$pdf->SetTextColor(255, 255, 255);
$pdf->writeHTMLCell(32, 6, $card_x_right + 50, $btn_y + 4, '<a href="mailto:' . $email . '" style="color: #FFFFFF; text-decoration: none;">Email</a>', 0, 0, false, true, 'C');

// Call
$phone_number = $project['agent_phone'];
$pdf->SetFillColor(33, 154, 214);
$pdf->RoundedRect($card_x_right + 86, $btn_y, 32, $btn_h, $btn_r, '1111', 'F');
$pdf->SetXY($card_x_right + 86, $btn_y + 3);
$pdf->SetTextColor(255, 255, 255);
$pdf->writeHTMLCell(32, 6, $card_x_right + 86, $btn_y + 4, '<a href="tel:' . $phone_number . '" style="color: #FFFFFF; text-decoration: none;">Call</a>', 0, 0, false, true, 'C');

// === HELPER FOR OBJECT-FIT: COVER ===
if (!function_exists('drawCoverImage')) {
    function drawCoverImage($pdf, $img_path, $x, $y, $w, $h, $radius = 0)
    {
        if (empty($img_path))
            return;

        // Try to get image dimensions
        $imgInfo = @getimagesize($img_path);

        if ($imgInfo === false) {
            // Can't get dimensions, just draw with fitbox contain as fallback
            $pdf->Image($img_path, $x, $y, $w, $h, '', '', '', false, 300, '', false, false, 0, 'CM');
            return;
        }

        $origW = $imgInfo[0]; // pixels
        $origH = $imgInfo[1]; // pixels

        // Calculate aspect ratios
        $origRatio = $origW / $origH;
        $targetRatio = $w / $h;

        // Calculate scaled dimensions to COVER the target area
        if ($origRatio > $targetRatio) {
            // Image is wider - scale by height, width will overflow
            $scaledH = $h;
            $scaledW = $h * $origRatio;
        } else {
            // Image is taller - scale by width, height will overflow
            $scaledW = $w;
            $scaledH = $w / $origRatio;
        }

        // Calculate position to center the image within the clip area
        $imgX = $x - ($scaledW - $w) / 2;
        $imgY = $y - ($scaledH - $h) / 2;

        // Save current auto page break setting and disable it
        $autoPageBreak = $pdf->getAutoPageBreak();
        $bMargin = $pdf->getBreakMargin();
        $pdf->SetAutoPageBreak(false, 0);

        // Start transformation for clipping
        $pdf->StartTransform();

        // Set clipping rectangle (this crops the image)
        $pdf->Rect($x, $y, $w, $h, 'CNZ');

        // Draw the scaled image (parts outside clip area will be hidden)
        $pdf->Image($img_path, $imgX, $imgY, $scaledW, $scaledH, '', '', '', false, 300, '', false, false, 0);

        // End transformation/clipping
        $pdf->StopTransform();

        // Restore auto page break setting
        $pdf->SetAutoPageBreak($autoPageBreak, $bMargin);
    }
}

// === PAGE 2: IMAGES PAGE (3-image grid) ===
$pdf->AddPage();

$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 22);
$pdf->SetXY(10, 10);
$pdf->Cell(0, 10, 'Gallery', 0, 1, 'L');

// Prepare images from our property
$architecture_images = [];
$interior_images = [];
$lobby_images = [];

if (!empty($project['architecture_images'])) {
    $decoded = json_decode($project['architecture_images'], true);
    if (is_array($decoded))
        $architecture_images = $decoded;
}
if (!empty($project['interior_images'])) {
    $decoded = json_decode($project['interior_images'], true);
    if (is_array($decoded))
        $interior_images = $decoded;
}
if (!empty($project['lobby_images'])) {
    $decoded = json_decode($project['lobby_images'], true);
    if (is_array($decoded))
        $lobby_images = $decoded;
}

// Layout calculations
$margin = 10;
$gap = 8;
$pageW = $pdf->getPageWidth();
$pageH = $pdf->getPageHeight();
$usableW = $pageW - 2 * $margin;
$halfW = ($usableW - $gap) / 2;
$leftX = $margin;
$rightX = $margin + $halfW + $gap;
$topY = $pdf->GetY() + 10;
$rightHalfH = $pageH - $topY - $margin;

$imgRadius = 6;
$inset = 4;

// Left full image - architecture
$pdf->SetFillColor(255, 255, 255);
$pdf->SetDrawColor(255, 255, 255);
$pdf->SetLineWidth(0.3);

// Background / Placeholder
$pdf->RoundedRect($leftX, $topY, $halfW, $pageH - $topY - $margin, $imgRadius, '1111', 'F');

if (isset($architecture_images[0])) {
    drawCoverImage($pdf, $architecture_images[0], $leftX + $inset, $topY + $inset, $halfW - ($inset * 2), ($pageH - $topY - $margin) - ($inset * 2), $imgRadius - 1);
} else {
    $pdf->SetFillColor(240, 240, 240);
    $pdf->RoundedRect($leftX + $inset, $topY + $inset, $halfW - ($inset * 2), ($pageH - $topY - $margin) - ($inset * 2), $imgRadius - 1, '1111', 'F');
}

// Right column split
$rightTopH = ($rightHalfH - $gap) / 2;
$rightBottomH = $rightTopH;

// Top right - interior
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($rightX, $topY, $halfW, $rightTopH, $imgRadius, '1111', 'F');

if (isset($architecture_images[1])) {
    drawCoverImage($pdf, $architecture_images[1], $rightX + $inset, $topY + $inset, $halfW - ($inset * 2), $rightTopH - ($inset * 2), $imgRadius - 1);
} else {
    $pdf->SetFillColor(240, 240, 240);
    $pdf->RoundedRect($rightX + $inset, $topY + $inset, $halfW - ($inset * 2), $rightTopH - ($inset * 2), $imgRadius - 1, '1111', 'F');
}

// Bottom right - lobby
$bottomY = $topY + $rightTopH + $gap;
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($rightX, $bottomY, $halfW, $rightBottomH, $imgRadius, '1111', 'F');

if (isset($architecture_images[2])) {
    drawCoverImage($pdf, $architecture_images[2], $rightX + $inset, $bottomY + $inset, $halfW - ($inset * 2), $rightBottomH - ($inset * 2), $imgRadius - 1);
} else {
    $pdf->SetFillColor(240, 240, 240);
    $pdf->RoundedRect($rightX + $inset, $bottomY + $inset, $halfW - ($inset * 2), $rightBottomH - ($inset * 2), $imgRadius - 1, '1111', 'F');
}

// === PAGE 2: IMAGES PAGE (3-image grid, 4, 5, 6) ===
$pdf->AddPage();

$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 22);
$pdf->SetXY(10, 10);
$pdf->Cell(0, 10, 'Gallery', 0, 1, 'L');

// Prepare images from our property
$architecture_images = [];
$interior_images = [];
$lobby_images = [];

if (!empty($project['architecture_images'])) {
    $decoded = json_decode($project['architecture_images'], true);
    if (is_array($decoded))
        $architecture_images = $decoded;
}
if (!empty($project['interior_images'])) {
    $decoded = json_decode($project['interior_images'], true);
    if (is_array($decoded))
        $interior_images = $decoded;
}
if (!empty($project['lobby_images'])) {
    $decoded = json_decode($project['lobby_images'], true);
    if (is_array($decoded))
        $lobby_images = $decoded;
}

// Layout calculations
$margin = 10;
$gap = 8;
$pageW = $pdf->getPageWidth();
$pageH = $pdf->getPageHeight();
$usableW = $pageW - 2 * $margin;
$halfW = ($usableW - $gap) / 2;
$leftX = $margin;
$rightX = $margin + $halfW + $gap;
$topY = $pdf->GetY() + 10;
$rightHalfH = $pageH - $topY - $margin;

$imgRadius = 6;
$inset = 4;

// Left full image - architecture
$pdf->SetFillColor(255, 255, 255);
$pdf->SetDrawColor(255, 255, 255);
$pdf->SetLineWidth(0.3);

// Background / Placeholder
$pdf->RoundedRect($leftX, $topY, $halfW, $pageH - $topY - $margin, $imgRadius, '1111', 'F');

if (isset($architecture_images[3])) {
    drawCoverImage($pdf, $architecture_images[3], $leftX + $inset, $topY + $inset, $halfW - ($inset * 2), ($pageH - $topY - $margin) - ($inset * 2), $imgRadius - 1);
} else {
    $pdf->SetFillColor(240, 240, 240);
    $pdf->RoundedRect($leftX + $inset, $topY + $inset, $halfW - ($inset * 2), ($pageH - $topY - $margin) - ($inset * 2), $imgRadius - 1, '1111', 'F');
}

// Right column split
$rightTopH = ($rightHalfH - $gap) / 2;
$rightBottomH = $rightTopH;

// Top right - interior
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($rightX, $topY, $halfW, $rightTopH, $imgRadius, '1111', 'F');

if (isset($architecture_images[4])) {
    drawCoverImage($pdf, $architecture_images[4], $rightX + $inset, $topY + $inset, $halfW - ($inset * 2), $rightTopH - ($inset * 2), $imgRadius - 1);
} else {
    $pdf->SetFillColor(240, 240, 240);
    $pdf->RoundedRect($rightX + $inset, $topY + $inset, $halfW - ($inset * 2), $rightTopH - ($inset * 2), $imgRadius - 1, '1111', 'F');
}

// Bottom right - lobby
$bottomY = $topY + $rightTopH + $gap;
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($rightX, $bottomY, $halfW, $rightBottomH, $imgRadius, '1111', 'F');

if (isset($architecture_images[5])) {
    drawCoverImage($pdf, $architecture_images[5], $rightX + $inset, $bottomY + $inset, $halfW - ($inset * 2), $rightBottomH - ($inset * 2), $imgRadius - 1);
} else {
    $pdf->SetFillColor(240, 240, 240);
    $pdf->RoundedRect($rightX + $inset, $bottomY + $inset, $halfW - ($inset * 2), $rightBottomH - ($inset * 2), $imgRadius - 1, '1111', 'F');
}

// === PAGE 3: INFO CARDS + DESCRIPTION ===
$pdf->AddPage();

$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 22);
$pdf->SetXY(10, 10);
// Title with developer if available
$title = $project['project_name'];
if (!empty($project['developer'])) {
    $title .= ' by ' . $project['developer'];
}
$pdf->Cell(0, 10, $title, 0, 1, 'L');

// Info cards section
$y = 30;
$x = 15;
$cardGap = 10;
$cardsPerRow = 3; // Changed to 3 columns
$pageW = $pdf->getPageWidth();
$usableW = $pageW - (2 * $x);
$cardW = ($usableW - ($cardGap * ($cardsPerRow - 1))) / $cardsPerRow;
$cardH = 25;

// Helper function to draw info card
if (!function_exists('drawInfoCard')) {
    function drawInfoCard($pdf, $x, $y, $w, $h, $label, $value)
    {
        $pdf->SetFillColor(245, 245, 245);
        $pdf->RoundedRect($x, $y, $w, $h, 3, '1111', 'F');

        $pdf->SetFont('helvetica', '', 12); // Slightly smaller font for 3 cols
        $pdf->SetTextColor(100, 100, 100);
        $pdf->SetXY($x + 5, $y + 5);
        $pdf->Cell(0, 5, $label, 0, 1);

        $pdf->SetFont('helvetica', 'B', 15); // Slightly smaller font
        $pdf->SetTextColor(0, 0, 0);
        $trakheesi = (strpos(strtolower($label), 'trakheesi') !== false);

        $pdf->SetXY($x + 5, $y + 12);
        // Reduce font size if text is too long (useful for Trakheesi or types)
        if ($pdf->GetStringWidth($value) > ($w - 10)) {
            $pdf->SetFont('helvetica', 'B', 10);
        }
        $pdf->Cell($w - 10, 8, $value, 0, 1);
    }
}

// Define the cards data in order
$cardsData = [
    ['Price', !empty($project['price']) ? app_format_money($project['price'], '') : 'N/A'],
    ['Furnishing', $project['furnishing'] ?: 'N/A'],
    ['Bayut Location', $project['bayut_location_name'] ?: 'N/A'],
    ['Property Finder Location', $project['pf_location'] ?: 'N/A'],
    ['Area', $project['area'] . ' sqft' ?: 'N/A'],
    ['Category', !empty($project['category']) ? ucfirst($project['category']) : 'N/A'],
    ['Property Type', $project['property_type'] ?: 'N/A'],
    ['Listing Type', !empty($project['listing_type']) ? $project['listing_type'] : 'N/A'],
    ['Status', $project['property_status']],
    ['Bedrooms', $project['bedrooms'] ?: 'N/A'],
    ['Bathrooms', $project['bathrooms'] ?: 'N/A'],
    ['Unit Type', $project['unit_type'] ?: 'N/A'],
    // ['Owner Name', !empty($project['owner_name']) ? $project['owner_name'] : 'N/A'],
    // ['Owner Email', !empty($project['email']) ? $project['email'] : 'N/A'],
    // ['Owner Phone', !empty($project['phone']) ? $project['phone'] : 'N/A'],
    ['Trakheesi Permit', !empty($project['trakheesi_permit_number']) ? $project['trakheesi_permit_number'] : 'N/A']
];

if (isset($project['purpose']) && $project['purpose'] === 'For Rent') {
    $cardsData[] = ['Rent Duration', !empty($project['rent_duration']) ? ucfirst($project['rent_duration']) : 'N/A'];
}

// Filter out cards with N/A values
$cardsData = array_filter($cardsData, function ($card) {
    return $card[1] !== 'N/A';
});

// Re-index array after filtering
$cardsData = array_values($cardsData);

// Render cards in grid
$counter = 0;
foreach ($cardsData as $card) {
    // Calculate position
    $col = $counter % $cardsPerRow;
    $row = floor($counter / $cardsPerRow);

    $currentX = $x + ($col * ($cardW + $cardGap));
    $currentY = $y + ($row * ($cardH + $cardGap));

    drawInfoCard($pdf, $currentX, $currentY, $cardW, $cardH, $card[0], $card[1]);
    $counter++;
}

// Description section
// Calculate Y based on rows used
$rowsUsed = ceil($counter / $cardsPerRow);
$descY = $y + ($rowsUsed * ($cardH + $cardGap)) + 10;

$pdf->SetTextColor(51, 51, 51);
$pdf->SetFont('helvetica', '', 14);
$pdf->SetXY(10, $descY);

if (!empty($project['description'])) {
    $text = strip_tags($project['description']);
    $text = html_entity_decode($text);
    $text = str_replace(["<br>", "<br/>", "<br />"], "\n", $text);

    $page_width = $pdf->getPageWidth();
    // Ensure we have some bottom margin trigger and top margin for new pages
    $pdf->SetMargins(10, 20, 10);
    $pdf->SetAutoPageBreak(true, 15);
    $pdf->MultiCell($page_width - 20, 8, trim($text), 0, 'L', false);
}

// Nearby Locations Section
if (!empty($project['near_by_locations'])) {
    $pdf->Ln(6); // Gap
    // Check if we need a new page for the header
    if ($pdf->GetY() > ($pdf->getPageHeight() - 40)) {
        $pdf->AddPage();
        // AddPage will likely use the margins we just set (20mm top)
    }

    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, 'Nearby Locations', 0, 1);

    $pdf->SetFont('helvetica', '', 14);
    $nearby = strip_tags($project['near_by_locations']);
    $nearby = html_entity_decode($nearby);
    $nearby = str_replace(["<br>", "<br/>", "<br />"], "\n", $nearby);

    $page_width = $pdf->getPageWidth();
    $pdf->MultiCell($page_width - 20, 8, trim($nearby), 0, 'L', false);
}

// Reset margins
$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(true, 0);

// === PAGE 4: LOCATION MAP ===
if (!empty($project['latitude']) && !empty($project['longitude'])) {
    $pdf->AddPage();

    $pdf->SetFillColor(255, 255, 255);
    $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 22);
    $pdf->SetXY(10, 10);
    $pdf->Cell(0, 10, 'Location', 0, 1, 'L');

    // Generate Google Maps static image
    $apiKey = 'AIzaSyDI7fHV-ZQ0zqsNNBohTDRruAhGTZH3tks';
    $latitude = $project['latitude'];
    $longitude = $project['longitude'];
    $zoom = 14;
    $width = 640;
    $height = 400;

    $mapUrl = "https://maps.googleapis.com/maps/api/staticmap?center={$latitude},{$longitude}&zoom={$zoom}&scale=2&size={$width}x{$height}&maptype=roadmap&markers=color:red%7C{$latitude},{$longitude}&key={$apiKey}&format=png";

    // Use TCPDF Image with 'fitbox' parameter ('M' = Middle/Center) to constrain both Width and Height
    // This prevents page breaking (overflow) while maintaining aspect ratio.
    // Params: file, x, y, w, h, type, link, align, resize, dpi, palign, ismask, imgmask, border, fitbox

    $start_x = 10;
    $start_y = 30;
    $max_width = $pdf->getPageWidth() - 20;
    $max_height = $pdf->getPageHeight() - $start_y - 15;

    // Use 'C' align to center horizontally inside the box defined by x,y,w,h
    $pdf->Image($mapUrl, $start_x, $start_y, $max_width, $max_height, '', '', 'C', false, 300, 'C', false, false, 0, 'M');
}

// === PAGE 5: MASTER PLAN ===
// === PAGE 5: MASTER PLAN ===
if (!empty($project['master_plan_image'])) {

    // Handle Image
    $image_source = $project['master_plan_image'];

    if (!empty($image_source)) {
        $pdf->AddPage();
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 22);
        $top_margin = 10;
        $pdf->SetXY(10, $top_margin);
        $pdf->Cell(0, 10, 'Master Plan', 0, 1, 'L');

        $start_x = 10;
        $start_y = $top_margin + 20;
        $max_width = $pdf->getPageWidth() - 2 * $start_x;
        $max_height = $pdf->getPageHeight() - $start_y - 15;

        // Use direct Image call with fitbox 'M' to ensure it fits page
        // Use 'C' align to center horizontally
        $pdf->Image($image_source, $start_x, $start_y, $max_width, $max_height, '', '', 'C', false, 300, 'C', false, false, 0, 'M');
    }
}

// === PAGE 6: FACILITIES (4 columns x 2 rows per page) ===
$amenities = [];
if (!empty($project['amenities'])) {
    $decoded = json_decode($project['amenities'], true);
    if (is_array($decoded)) {
        // Take only first 8 amenities
        $amenities = array_slice($decoded, 0, 8);
    }
}

if (!empty($amenities)) {
    $pdf->AddPage();

    $pdf->SetFillColor(255, 255, 255);
    $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 22);
    $pdf->SetXY(10, 10);
    $pdf->Cell(0, 10, 'Facilities', 0, 1, 'L');

    $margin = 15;
    $gap = 10;
    $cols = 6; // Increased from 4 to 6 for smaller square cards
    $rows_per_page = 4; // Increased from 2 to fit more
    $pageW = $pdf->getPageWidth();
    $usableW = $pageW - (2 * $margin);
    $facilityCardW = ($usableW - ($gap * ($cols - 1))) / $cols;
    $facilityCardH = $facilityCardW; // Make it square

    $startY = 25;
    $counter = 0;

    foreach ($amenities as $amenity) {
        // Calculate grid position
        $row = floor($counter / $cols);
        $col = $counter % $cols;

        $x = $margin + ($col * ($facilityCardW + $gap));
        $y = $startY + ($row * ($facilityCardH + $gap));

        // Draw simple grey card background
        $pdf->SetFillColor(245, 245, 245);
        $pdf->RoundedRect($x, $y, $facilityCardW, $facilityCardH, 4, '1111', 'F');

        // Define amenity icon mapping
        $amenityIcons = [
            'Shared Gym' => 'dumbbell.svg',
            'Covered Parking' => 'circle-parking.svg',
            'Networked' => 'wifi.svg',
            'Shared Pool' => 'waves-ladder.svg',
            'Dining in Building' => 'utensils.svg',
            'Conference Room' => 'handshake.svg',
            'Lobby in Building' => 'hotel.svg',
            'Vastu Compliant' => 'compass.svg',
            'Central AC' => 'fan.svg',
            'Built-in Wardrobes' => 'door-closed.svg',
            'Kitchen Appliances' => 'microwave.svg',
            'Security' => 'shield.svg',
            'Concierge' => 'bell.svg',
            'Maid Service' => 'paint-bucket.svg',
            'Balcony' => 'cloud-sun.svg',
            'Private Gym' => 'dumbbell.svg',
            'Private Jacuzzi' => 'bath.svg',
            'Shared Spa' => 'bath.svg',
            'Maids Room' => 'bed.svg',
            'Study' => 'book-open-text.svg',
            'Children’s Play Area' => 'baby.svg',
            'Pets Allowed' => 'paw-print.svg',
            'Barbecue Area' => 'hamburger.svg',
            'Children’s Pool' => 'baby.svg',
            'Private Garden' => 'tree-pine.svg',
            'Private Pool' => 'waves-ladder.svg',
            'View of Water' => 'droplet.svg',
            'View of Landmark' => 'scan-eye.svg',
            'Walk-in Closet' => 'door-open.svg'
        ];

        $amenity_name = isset($amenity['name']) ? $amenity['name'] : '';

        // Check if we have an icon for this amenity
        $icon_filename = isset($amenityIcons[$amenity_name]) ? $amenityIcons[$amenity_name] : null;
        $icon_path = FCPATH . 'assets/icons/' . $icon_filename;

        $has_icon = false;
        if ($icon_filename && file_exists($icon_path)) {
            $has_icon = true;
        }

        // Center content vertically in the square card
        $contentStartY = $y + ($facilityCardH * 0.35); // Start at 35% from top

        if ($has_icon) {
            // Draw Icon centered
            $iconSize = 12;
            $iconX = $x + ($facilityCardW / 2) - ($iconSize / 2);
            $iconY = $contentStartY;
            $pdf->Image($icon_path, $iconX, $iconY, $iconSize, $iconSize, '', '', '', false, 300, '', false, false, 0, 'M');
            $contentStartY += $iconSize + 3;
        }

        // Amenity Name - Centered
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetTextColor(51, 51, 51);
        $pdf->SetXY($x + 2, $contentStartY);
        $pdf->MultiCell($facilityCardW - 4, 4, $amenity_name, 0, 'C', false, 1, '', '', true, 0, false, true, 4, 'T');

        $counter++;
    }
}

// === PAGE 7: PAYMENT PLAN ===
$payment_plans = [];
if (!empty($project['payment_plans'])) {
    $decoded = json_decode($project['payment_plans'], true);
    if (is_array($decoded)) {
        // Limit to 4 plans (2x2)
        $payment_plans = array_slice($decoded, 0, 4);
    }
}

if (!empty($payment_plans)) {
    $pdf->AddPage();

    $pdf->SetFillColor(255, 255, 255);
    $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 22);
    $pdf->SetXY(10, 10);
    $pdf->Cell(0, 10, 'Payment Plans', 0, 1, 'L');

    $margin = 15;
    $gap = 10; // Gap between cards
    $cols = 2;
    $rows = 2; // Max rows
    $pageW = $pdf->getPageWidth();
    $usableW = $pageW - (2 * $margin);
    $cardW = ($usableW - ($gap * ($cols - 1))) / $cols;
    $cardH = 80; // Reduced Height (was 100) to minimize empty space

    // Increased gap between heading and cards
    $startY = 32; // Was 25
    $counter = 0;

    foreach ($payment_plans as $plan) {
        $row = floor($counter / $cols); // 0 or 1
        $col = $counter % $cols;       // 0 or 1

        $x = $margin + ($col * ($cardW + $gap));
        $y = $startY + ($row * ($cardH + $gap));

        // Draw Card
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetDrawColor(230, 230, 230);
        $pdf->SetLineWidth(0.2);
        $pdf->RoundedRect($x, $y, $cardW, $cardH, 4, '1111');

        // Inner Content
        $innerX = $x + 5;
        $innerY = $y + 5;
        $contentW = $cardW - 10;

        // HEADER: Icon + Title
        $iconSize = 8;
        // Center vertically with text
        $headerY = $innerY + 2;

        $pdf->SetFillColor(255, 193, 7); // Amber/Yellow
        $pdf->Circle($innerX + ($iconSize / 2), $headerY + ($iconSize / 2), $iconSize / 2, 0, 360, 'F');

        // Plan Name
        $pdf->SetFont('helvetica', 'B', 13); // increased
        $pdf->SetTextColor(0, 0, 0);
        // Align name vertically with icon
        $pdf->SetXY($innerX + $iconSize + 3, $headerY - 0.5);
        $planName = !empty($plan['plan_name']) ? $plan['plan_name'] : 'Payment Plan';
        $pdf->Cell($contentW - $iconSize - 3, $iconSize, $planName, 0, 1, 'L');

        $cursorY = $headerY + $iconSize + 8; // More spacing after header

        // STEPS
        $steps = isset($plan['steps']) && is_array($plan['steps']) ? $plan['steps'] : [];

        $pdf->SetFont('helvetica', '', 12); // Increased font size (was 11)

        foreach ($steps as $step) {
            $pct = isset($step['percentage']) ? number_format($step['percentage'], 2) . '%' : '';
            $desc = isset($step['description']) ? $step['description'] : '';

            // Left: Percentage + " payment"
            $pdf->SetXY($innerX, $cursorY);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->SetFont('helvetica', 'B', 12);
            $pctWidth = $pdf->GetStringWidth($pct) + 2;
            $pdf->Cell($pctWidth, 6, $pct, 0, 0, 'L');

            $pdf->SetFont('helvetica', '', 12);
            $pdf->SetTextColor(100, 100, 100);
            $pdf->SetXY($innerX + $pctWidth, $cursorY);
            $paymentLabelWidth = $pdf->GetStringWidth('payment') + 2;
            $pdf->Cell($paymentLabelWidth, 6, 'payment', 0, 0, 'L');

            // Right: Description (Right Aligned)
            $pdf->SetXY($innerX, $cursorY);
            $pdf->SetTextColor(100, 100, 100);
            $pdf->Cell($contentW, 6, $desc, 0, 1, 'R');

            $cursorY += 8; // Increased line height
        }

        // Spacer relative to bottom potentially? Or strict cursor.
        // Spacer moved down
        $cursorY += 3;
        $pdf->SetDrawColor(230, 230, 230);
        $pdf->Line($innerX, $cursorY, $innerX + $contentW, $cursorY);
        $cursorY += 5;

        // EOI
        $pdf->SetXY($innerX, $cursorY);
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(30, 6, 'EOI', 0, 0, 'L');

        $eoi_val = isset($plan['EOI']) ? $plan['EOI'] : '';
        $pdf->SetXY($innerX + 30, $cursorY);
        $pdf->Cell($contentW - 30, 6, $eoi_val, 0, 1, 'R');

        $cursorY += 8;

        // Conditions
        $pdf->SetXY($innerX, $cursorY);
        $pdf->SetFont('helvetica', '', 11);
        $pdf->SetTextColor(100, 100, 100);
        $pdf->Cell(50, 6, 'Conditions for the unit resale', 0, 0, 'L');

        $cond_val = isset($plan['condition']) ? $plan['condition'] : 'Not specified';
        $pdf->SetXY($innerX + 50, $cursorY);
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell($contentW - 50, 6, $cond_val, 0, 1, 'R');

        $counter++;
    }
}

// === PAGE 8: FINAL CONTACT PAGE ===
$pdf->AddPage();

$pdf->SetFillColor(245, 245, 245);
$pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

$margin = 12;
$gap = 8;
$leftColWidth = ($pdf->getPageWidth() / 2) - $margin - ($gap / 2);
$rightColWidth = ($pdf->getPageWidth() / 2) - $margin - ($gap / 2);

// Left message card
$cardX = $margin;
$cardY = 20;
$cardW = $leftColWidth;
$cardH = 82;
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($cardX, $cardY, $cardW, $cardH, 6, '1111', 'F');
$pdf->SetDrawColor(230, 230, 230);
$pdf->SetLineWidth(0.3);
$pdf->RoundedRect($cardX, $cardY, $cardW, $cardH, 6, '1111');

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 26);
$pad = 16;
$pdf->SetXY($cardX + $pad, $cardY + 14);
$pdf->MultiCell($cardW - ($pad * 2), 9, "Do you have any questions?\nContact me.", 0, 'L', false);

// Agent card
$agentCardY = $cardY + $cardH + 14;
$agentCardH = 84;
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($cardX, $agentCardY, $cardW, $agentCardH, 6, '1111', 'F');
$pdf->SetDrawColor(230, 230, 230);
$pdf->SetLineWidth(0.3);
$pdf->RoundedRect($cardX, $agentCardY, $cardW, $agentCardH, 6, '1111');

// Logo with dark background
$logoSize = 40;
$logoX = $cardX + 14;
$logoY = $agentCardY + 15;

$pdf->SetFillColor(20, 40, 80);
$pdf->RoundedRect($logoX, $logoY, $logoSize + 8, $logoSize + 8 - 15, 4, '1111', 'F');

if (file_exists($logo_path)) {
    $pdf->Image($logo_path, $logoX + 4, $logoY + 4, $logoSize, $logoSize - 17, '', '', '', false, 300);
}

// Agent details
$detailX = $logoX + $logoSize + 16;
$detailY = $agentCardY + 14;
$pdf->SetXY($detailX, $detailY);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 18);
$pdf->Cell(0, 6, $project['agent_name'], 0, 1);

$iconSize = 5;
$iconGap = 3;
$labelW = 28;

$pdf->SetFont('helvetica', '', 16);
$pdf->SetTextColor(80, 80, 80);

// Phone Row
$phoneY = $detailY + 10;
$phoneIconPath = FCPATH . 'assets/icons/phone.svg';
if (file_exists($phoneIconPath)) {
    // Draw Icon - Use ImageSVG for proper transparency
    // $pdf->Image($phoneIconPath, $detailX, $phoneY+1, $iconSize, $iconSize, '', '', '', false, 300);
    $pdf->ImageSVG($phoneIconPath, $detailX, $phoneY + 1, $iconSize, $iconSize);
    $textX = $detailX + $iconSize + $iconGap;
} else {
    $textX = $detailX;
}

// Label: Phone
$pdf->SetXY($textX, $phoneY);
$pdf->Cell($labelW, 5, 'Phone', 0, 0);

// Value
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, $project['agent_phone'], 0, 1);


// Email Row
$emailY = $detailY + 20;
$mailIconPath = FCPATH . 'assets/icons/mail.svg';
if (file_exists($mailIconPath)) {
    // Draw Icon - Use ImageSVG for proper transparency
    // $pdf->Image($mailIconPath, $detailX, $emailY + 2, $iconSize, $iconSize * 0.8, '', '', '', false, 300);
    $pdf->ImageSVG($mailIconPath, $detailX, $emailY + 1, $iconSize, $iconSize);
    $textX = $detailX + $iconSize + $iconGap;
} else {
    $textX = $detailX;
}

// Label: Email
$pdf->SetTextColor(80, 80, 80);
$pdf->SetXY($textX, $emailY);
$pdf->Cell($labelW, 5, 'Email', 0, 0);

// Value
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, $project['agent_email'], 0, 1);


// Buttons
$btnY = $agentCardY + $agentCardH - 30;
$btnH = 14;
$btnR = 5;
$innerPadding = 14;
$btnGap = 10;
$availableBtnsW = $cardW - ($innerPadding * 2);
$numBtns = 3;
$btnW = floor(($availableBtnsW - ($btnGap * ($numBtns - 1))) / $numBtns);

$waX = $cardX + $innerPadding;
$pdf->SetFillColor(37, 211, 102);
$pdf->RoundedRect($waX, $btnY, $btnW, $btnH, $btnR, '1111', 'F');
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 12);
// Use Cell for better centering
$pdf->SetXY($waX, $btnY);
$pdf->Cell($btnW, $btnH, 'WhatsApp', 0, 0, 'C', false, $whatsapp_link);

$emailBtnX = $waX + $btnW + $btnGap;
$pdf->SetFillColor(0, 0, 0);
$pdf->RoundedRect($emailBtnX, $btnY, $btnW, $btnH, $btnR, '1111', 'F');
$pdf->SetXY($emailBtnX, $btnY);
$pdf->Cell($btnW, $btnH, 'Email', 0, 0, 'C', false, 'mailto:' . $email);

$callBtnX = $emailBtnX + $btnW + $btnGap;
$pdf->SetFillColor(0, 0, 0);
$pdf->RoundedRect($callBtnX, $btnY, $btnW, $btnH, $btnR, '1111', 'F');
$pdf->SetXY($callBtnX, $btnY);
$pdf->Cell($btnW, $btnH, 'Call', 0, 0, 'C', false, 'tel:' . $phone_number);

// Right column: cover image
$rightX = $pdf->getPageWidth() / 2 + ($gap / 2);
$rightY = 20;
$rightW = $rightColWidth;
$rightH = $pdf->getPageHeight() - 40;

if (!empty($image_url)) {
    $pdf->Image($image_url, $rightX, $rightY, $rightW, $rightH, '', '', '', false, 300);
} else {
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Rect($rightX, $rightY, $rightW, $rightH, 'F');
}

?>