<?php defined('BASEPATH') or exit('No direct script access allowed');

$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(true, 0);


// === Company Logo ===
$logo_path = FCPATH . 'uploads/company/logo.png';
$logo_new_path = FCPATH . 'uploads/company/quest-logo.png';

// === Full-page background image ===
$image_url = '';
if (!empty($project['cover_image_url'])) {
    $cover_image = json_decode($project['cover_image_url'], true);
    $remote_url = $cover_image['url'];

    $image_data = @file_get_contents($remote_url);
    if ($image_data !== false) {
        $local_path = FCPATH . 'uploads/properties/tmp_cover_image.jpg';
        file_put_contents($local_path, $image_data);
        $image_url = $local_path;
    }
}

if (!empty($image_url) && file_exists($image_url)) {
    $pdf->Image($image_url, 0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), '', '', '', true, 300);
}

$left_width = $pdf->getPageWidth() / 4;
$page_height = $pdf->getPageHeight();
$left_margin = 12;
$content_width = $left_width - ($left_margin + 8);

$completion_height = 8;
$name_height = 10;
$area_height = 6;
$line_spacing = 3;

// === Completion Box ===
$start_y = ($page_height - 50) / 2; 
$box_width = 50; // reduced significantly
$box_height = $completion_height + 4;
$box_x = $left_margin;
$box_y = $start_y;

$pdf->SetFillColor(0, 0, 0, 0); // transparent fill
$pdf->SetDrawColor(255, 255, 255); // white border
$pdf->SetLineWidth(0.5);
$radius = 3;
$pdf->RoundedRect($box_x, $box_y, $box_width, $box_height, $radius, '1111', 'D');

$pdf->SetXY($box_x + 2, $box_y + 1);
$pdf->SetFont('helvetica', '', 11);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, $completion_height, 'Completion - ' . date('M Y', strtotime($project['completion_datetime'])), 0, 1, 'L', false);

// === Project Name ===
$name_y = $box_y + $box_height + $line_spacing;
$pdf->SetXY($left_margin, $name_y);
$pdf->SetFont('helvetica', 'B', 30);
$pdf->SetTextColor(255, 255, 255);
$pdf->MultiCell($content_width, $name_height, $project['name'], 0, 'L', false, 1);

// === Area ===
$area_y = $pdf->GetY() + $line_spacing;
$pdf->SetXY($left_margin, $area_y);
$pdf->SetFont('helvetica', '', 16);
$pdf->SetTextColor(255, 255, 255);
$pdf->MultiCell($content_width, $area_height, $project['area'], 0, 'L', false, 1);


// === CARD SETTINGS ===
$card_width = 100;
$card_height = 60;
$radius = 6;
$alpha = 0.7; // transparency

// === LEFT CARD: Agent Details (moved from right) ===
$card_x_left = 15; // left margin
$card_y = $pdf->getPageHeight() - $card_height - 15;

// Draw transparent white background
$pdf->SetAlpha($alpha);
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($card_x_left, $card_y, $card_width, $card_height, $radius, '1111', 'F');
$pdf->SetAlpha(1);

// Centered logo instead of company text
if(file_exists($logo_new_path)){
    $logo_width = 65; // adjust size
    $logo_height = 20; // adjust size
    $logo_x = $card_x_left + 10;
    $logo_y = $card_y + 10;
    $pdf->Image($logo_new_path, $logo_x, $logo_y, $logo_width, $logo_height, '', '', '', false, 300);
}

// Verified Badge (centered)
$icon_path = FCPATH . 'uploads/company/verified.png';
$badge_height = 10;
$icon_size = 7;
$icon_spacing = 2;
$badge_text = 'Verified Agent';

$pdf->SetFont('helvetica', '', 10);
$text_width = $pdf->GetStringWidth($badge_text);
$badge_width = $icon_size + $icon_spacing + $text_width + 8;
$badge_x = $card_x_left + ($card_width - $badge_width) / 2;
$badge_y = $card_y + 35;

// $pdf->SetFillColor(214, 234, 248);
// $pdf->RoundedRect($badge_x, $badge_y, $badge_width, $badge_height, 3, '1111', 'F');

// if (file_exists($icon_path)) {
//     $pdf->Image($icon_path, $badge_x + 3, $badge_y + 1, $icon_size, $icon_size, '', '', '', false, 300);
// }

// $pdf->SetTextColor(0, 132, 255);
// $pdf->SetXY($badge_x + 3 + $icon_size + $icon_spacing, $badge_y);
// $pdf->Cell(0, $badge_height, $badge_text, 0, 0, 'L', false, '', 1);

// Contact Details
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 16);
$pdf->SetXY($card_x_left + 10, $card_y + 35);
$pdf->Cell(0, 6, $project['agent_name'], 0, 1);

$pdf->SetFont('helvetica', '', 16);
$pdf->SetXY($card_x_left + 10, $card_y + 42);
$pdf->Cell(0, 6, 'Phone: '.$project['agent_phone'], 0, 1);
$pdf->SetXY($card_x_left + 10, $card_y + 48);
$pdf->Cell(0, 6, 'Email: '.$project['agent_email'], 0, 1);

// === RIGHT CARD: Buttons Only (moved from left) ===
$card_width_right = 130;
$card_height_right = 32; // height of buttons card
$card_x_right = $pdf->getPageWidth() - $card_width_right - 15;

// Align bottom with left card
$card_y_right = $card_y + $card_height - $card_height_right;

// Draw transparent background
$pdf->SetAlpha($alpha);
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($card_x_right, $card_y_right, $card_width_right, $card_height_right, $radius, '1111', 'F');
$pdf->SetAlpha(1);

// Buttons inside right card
$btn_y = $card_y_right + 10; // padding from top inside the card
$btn_h = 14;
$btn_r = 4;

// WhatsApp
$whatsapp_link = 'https://wa.me/'.str_replace(" ","",$project['agent_phone']);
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



// -----------------------
// NEW: INTERIOR PAGE (make this SECOND page)
// 50% left full image, 50% right split top & bottom
// -----------------------
$pdf->AddPage();

// White background
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

// Title
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('helvetica', 'B', 22);
$pdf->SetXY(10, 10);
$pdf->Cell(0, 10, 'Interior', 0, 1, 'L');

// Prepare interior images
$interior_images = $project['interior'] ?? [];

// compute columns
$margin = 10;
$gap = 8;
$pageW = $pdf->getPageWidth();
$pageH = $pdf->getPageHeight();
$usableW = $pageW - 2 * $margin;
$halfW = ($usableW - $gap) / 2;
$leftX = $margin;
$rightX = $margin + $halfW + $gap;
$topY = $pdf->GetY() + 10;
$rightHalfH = $pageH - $topY - $margin; // height available for right column

// Left full image (use first image or placeholder)
$leftImgPath = null;
if (isset($interior_images[0]['url'])) {
    $leftRemote = $interior_images[0]['url'];
    $leftData = @file_get_contents($leftRemote);
    if ($leftData !== false) {
        $leftImgPath = FCPATH . 'uploads/properties/tmp_interior_left.jpg';
        file_put_contents($leftImgPath, $leftData);
    }
}

// Right top image (use second image if available)
$rightTopPath = null;
if (isset($interior_images[1]['url'])) {
    $rtRemote = $interior_images[1]['url'];
    $rtData = @file_get_contents($rtRemote);
    if ($rtData !== false) {
        $rightTopPath = FCPATH . 'uploads/properties/tmp_interior_right_top.jpg';
        file_put_contents($rightTopPath, $rtData);
    }
}

// Right bottom image (use third image if available)
$rightBottomPath = null;
if (isset($interior_images[2]['url'])) {
    $rbRemote = $interior_images[2]['url'];
    $rbData = @file_get_contents($rbRemote);
    if ($rbData !== false) {
        $rightBottomPath = FCPATH . 'uploads/properties/tmp_interior_right_bottom.jpg';
        file_put_contents($rightBottomPath, $rbData);
    }
}

// If not enough images, try to reuse images so layout doesn't break
if (!$leftImgPath && isset($rightTopPath)) $leftImgPath = $rightTopPath;
if (!$leftImgPath && isset($rightBottomPath)) $leftImgPath = $rightBottomPath;
if (!$rightTopPath && isset($leftImgPath)) $rightTopPath = $leftImgPath;
if (!$rightBottomPath && isset($leftImgPath)) $rightBottomPath = $leftImgPath;

// Draw left card with rounded rectangle and inset image (visual rounded corners)
$imgRadius = 6;
$inset = 4;
$pdf->SetFillColor(255,255,255);
$pdf->RoundedRect($leftX, $topY, $halfW, $pageH - $topY - $margin, $imgRadius, '1111', 'F');
$pdf->SetDrawColor(255,255,255);
$pdf->SetLineWidth(0.3);
$pdf->RoundedRect($leftX, $topY, $halfW, $pageH - $topY - $margin, $imgRadius, '1111');

// draw image inset so rounded border visible
if ($leftImgPath && file_exists($leftImgPath)) {
    $pdf->Image($leftImgPath, $leftX + $inset, $topY + $inset, $halfW - ($inset*2), ($pageH - $topY - $margin) - ($inset*2), '', '', '', false, 300);
} else {
    // placeholder
    $pdf->SetFillColor(240,240,240);
    $pdf->Rect($leftX + $inset, $topY + $inset, $halfW - ($inset*2), ($pageH - $topY - $margin) - ($inset*2), 'F');
}

// Right column: split into top and bottom (each half of rightHalfH minus half gap)
$rightTopH = ($rightHalfH - $gap) / 2;
$rightBottomH = $rightTopH;

// Top card
$pdf->SetFillColor(255,255,255);
$pdf->RoundedRect($rightX, $topY, $halfW, $rightTopH, $imgRadius, '1111', 'F');
$pdf->SetDrawColor(255,255,255);
$pdf->SetLineWidth(0.3);
$pdf->RoundedRect($rightX, $topY, $halfW, $rightTopH, $imgRadius, '1111');

if ($rightTopPath && file_exists($rightTopPath)) {
    $pdf->Image($rightTopPath, $rightX + $inset, $topY + $inset, $halfW - ($inset*2), $rightTopH - ($inset*2), '', '', '', false, 300);
} else {
    // placeholder
    $pdf->SetFillColor(240,240,240);
    $pdf->Rect($rightX + $inset, $topY + $inset, $halfW - ($inset*2), $rightTopH - ($inset*2), 'F');
}

// Bottom card
$bottomY = $topY + $rightTopH + $gap;
$pdf->SetFillColor(255,255,255);
$pdf->RoundedRect($rightX, $bottomY, $halfW, $rightBottomH, $imgRadius, '1111', 'F');
$pdf->SetDrawColor(255,255,255);
$pdf->SetLineWidth(0.3);
$pdf->RoundedRect($rightX, $bottomY, $halfW, $rightBottomH, $imgRadius, '1111');

if ($rightBottomPath && file_exists($rightBottomPath)) {
    $pdf->Image($rightBottomPath, $rightX + $inset, $bottomY + $inset, $halfW - ($inset*2), $rightBottomH - ($inset*2), '', '', '', false, 300);
} else {
    // placeholder
    $pdf->SetFillColor(240,240,240);
    $pdf->Rect($rightX + $inset, $bottomY + $inset, $halfW - ($inset*2), $rightBottomH - ($inset*2), 'F');
}

// -----------------------
// Move DESCRIPTION to be THIRD page (previously your second page block)
// -----------------------
if($project['full_description'] == 1){
    // Add description page (moved after interior)
    $pdf->AddPage();

    // Set initial background color to white
    $pdf->SetFillColor(255, 255, 255);  // white
    $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

    // Set title color and font (black)
    $pdf->SetTextColor(0, 0, 0);  // black
    $pdf->SetFont('helvetica', 'B', 22);
    $pdf->SetXY(10, 10);
    if($project['developer_name'] == 1){
        $pdf->Cell(0, 10, $project['name'].' by '.$project['developer'], 0, 1, 'L');
    }
    else
    {
        $pdf->Cell(0, 10, $project['name'], 0, 1, 'L');
    }

    // Prepare description
    $pdf->SetTextColor(51, 51, 51);  // dark gray for softer body text
    $pdf->SetFont('helvetica', '', 16);
    $pdf->SetXY(10, 25);

    // Clean and format the text
    $text = strip_tags($project['overview']);
    $text = html_entity_decode($text);
    $text = str_replace(["<br>", "<br/>", "<br />"], "\n", $text);
    $text = str_replace(["##### "], "• ", $text);

    // Split into paragraphs or lines for safe rendering
    $lines = explode("\n", $text);

    // Track page
    $current_page = $pdf->getPage();
    $start_x = 10;
    $start_y = $pdf->GetY();
    $page_width = $pdf->getPageWidth();
    $page_height = $pdf->getPageHeight();
    $margin_bottom = 10;
    $line_height = 8;

    foreach ($lines as $line) {
        // Save current page before writing
        $before_page = $pdf->getPage();
        
        // Write the line
        $pdf->SetXY($start_x, $start_y);
        $pdf->MultiCell($page_width - 20, $line_height, trim($line), 0, 'L', false);
        
        // Get Y and current page after writing
        $after_y = $pdf->GetY();
        $after_page = $pdf->getPage();

        // If page changed (TCPDF auto-break triggered)
        if ($after_page != $before_page) {
            // Reapply white background on new page
            $pdf->SetFillColor(255, 255, 255); // White background
            $pdf->Rect(0, 0, $page_width, $page_height, 'F');

            // Re-set text color and font
            $pdf->SetTextColor(51, 51, 51);
            $pdf->SetFont('helvetica', '', 16);

            // Reset start_y since new page started
            $start_y = 10;

            // Re-write the line on new page
            $pdf->SetXY($start_x, $start_y);
            $pdf->MultiCell($page_width - 20, $line_height, trim($line), 0, 'L', false);
            $start_y = $pdf->GetY();
        } else {
            // Continue as normal
            $start_y = $after_y;
        }
    }
}

// -----------------------
// (Removed Architecture page entirely)
// -----------------------

// -----------------------
// Master Plan (kept as before) - was Fifth page
// -----------------------
if($project['location_map'] == 1){
    // Add Master Plan page
    $pdf->AddPage();

    // Set white background
    $pdf->SetFillColor(255, 255, 255);
    $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

    // Title settings
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 22);
    $top_margin = 10;
    $pdf->SetXY(10, $top_margin);
    $pdf->Cell(0, 10, 'Master Plan', 0, 1, 'L');

    // Image loading
    $master_plan = $project['master_plan'][0]['url'] ?? null;

    if ($master_plan) {
        $img_data = @file_get_contents($master_plan);
        if ($img_data !== false) {
            $local_path = FCPATH . 'uploads/properties/tmp_master_plan.jpg';
            file_put_contents($local_path, $img_data);

            // Image positioning
            $start_x = 10;
            $start_y = $top_margin + 20;
            $max_width = $pdf->getPageWidth() - 2 * $start_x;
            $max_height = $pdf->getPageHeight() - $start_y - 10; // bottom margin

            // Get actual image size
            list($orig_width, $orig_height) = getimagesize($local_path);
            $aspect_ratio = $orig_width / $orig_height;

            // Calculate scaled dimensions to fit within max bounds
            $final_width = $max_width;
            $final_height = $final_width / $aspect_ratio;

            if ($final_height > $max_height) {
                $final_height = $max_height;
                $final_width = $final_height * $aspect_ratio;
            }

            // Center horizontally if needed
            $centered_x = ($pdf->getPageWidth() - $final_width) / 2;

            // Draw image
            $pdf->Image(
                $local_path,
                $centered_x,
                $start_y,
                $final_width,
                $final_height,
                '',
                '',
                '',
                false,
                300,
                '',
                false,
                false,
                0,
                'M'
            );

            // unlink($local_path); // optional cleanup
        }
    }
}

// -----------------------
// Payment Plan page (kept as before)
// -----------------------
$pdf->AddPage();

// Set white background
$pdf->SetFillColor(255, 255, 255);  // white
$pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

$x = 15;
$y = 20;
$card_width = $pdf->getPageWidth() - 15 * $x;
$card_height = 20;
$padding = 5;

// PAYMENT PLAN TITLE
$pdf->SetTextColor(0, 0, 0); // black title text
$pdf->SetFont('helvetica', 'B', 22);
$pdf->SetXY($x, $y);
$pdf->Cell(0, 10, 'Payment Plan', 0, 1, 'L');
$y += 14;

$pdf->SetFont('helvetica', '', 14);
$pdf->SetTextColor(0, 0, 0); // black text in card

$payment_plans = $project['payment_plans'][0]['Payments'] ?? [];

foreach ($payment_plans as $payment_group) {
    $payment = $payment_group[0];

    // Draw card background (white)
    $pdf->SetFillColor(255, 255, 255);
    $pdf->RoundedRect($x, $y, $card_width, $card_height, 3, '1111', 'F');
    $pdf->SetDrawColor(200,200,200);
    $pdf->SetLineWidth(0.2);
    $pdf->RoundedRect($x, $y, $card_width, $card_height, 3, '1111');

    // Left: Payment time
    $pdf->SetXY($x + $padding, $y + 5);
    $pdf->Cell($card_width / 2 - $padding, 10, $payment['Payment_time'], 0, 0, 'L');

    // Right: Percentage
    $pdf->SetXY($x + $card_width / 2, $y + 5);
    $pdf->Cell($card_width / 2 - $padding, 10, $payment['Percent_of_payment'] . '%', 0, 0, 'R');

    $y += $card_height + 8;

    // Add new page if needed
    if ($y + $card_height + 30 > $pdf->getPageHeight()) {
        $pdf->AddPage();
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');
        $y = 20;
    }
}

// DLD FEES TITLE
$pdf->SetTextColor(0, 0, 0); // black title text
$pdf->SetFont('helvetica', 'B', 22);
$pdf->SetXY($x, $y);
$pdf->Cell(0, 10, 'DLD Fees', 0, 1, 'L');
$y += 12;

// DLD FEES CARD
$pdf->SetFont('helvetica', '', 14);
$pdf->SetTextColor(0, 0, 0); // black text in card
$pdf->SetFillColor(255, 255, 255);
$pdf->RoundedRect($x, $y, $card_width, $card_height, 3, '1111', 'F');
$pdf->SetDrawColor(200,200,200);
$pdf->SetLineWidth(0.2);
$pdf->RoundedRect($x, $y, $card_width, $card_height, 3, '1111');

// Left: Label
$pdf->SetXY($x + $padding, $y + 5);
$pdf->Cell($card_width / 2 - $padding, 10, 'DLD Fees', 0, 0, 'L');

// Right: Percent
$pdf->SetXY($x + $card_width / 2, $y + 5);
$pdf->Cell($card_width / 2 - $padding, 10, '4%', 0, 0, 'R');

// -----------------------
// Typical units and prices (kept as before, page(s))
// -----------------------
if($project['typical_units'] == 1){
    // Add new page and set white background
    $pdf->AddPage();
    $pdf->SetFillColor(255, 255, 255); // White background
    $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

    // Title
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 22);
    $pdf->Cell(0, 25, 'Typical units and prices', 0, 1, 'L');

    // Add bottom note
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'I', 9);

    // Adjusted layout
    $pageWidth = $pdf->getPageWidth();
    $padding = 65;
    $usableWidth = $pageWidth - ($padding * 2);
    $cardGap = 10;
    $cardWidth = ($usableWidth - (2 * $cardGap)) / 3;  // 3 cards
    $cardHeight = 150;
    $startX = $padding;
    $startY = $pdf->GetY() + 25;
    $x = $startX;
    $y = $startY;
    $counter = 0;
    $page_counter=0;

    $unit_entries = array();

    // Step 1: Extract all IDs
    $ids = array_column($project['unit_blocks'], 'id');

    // Step 2: Get unique IDs
    $unique_ids = array_unique($ids);

    // Step 3: Count them
    $total_unique_records = count($unique_ids);

    foreach ($project['unit_blocks'] as $unit) {
        if (!in_array($unit['id'], $unit_entries)) {
            array_push($unit_entries, $unit['id']);

            // Load image
            $images = json_decode($unit['typical_unit_image_url'], true);
            $imgUrl = isset($images[0]['url']) ? $images[0]['url'] : null;

            $localImagePath = null;
            if ($imgUrl) {
                $imgData = @file_get_contents($imgUrl);
                if ($imgData) {
                    $ext = pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                    $localImagePath = tempnam(sys_get_temp_dir(), 'unit_') . '.' . $ext;
                    file_put_contents($localImagePath, $imgData);
                }
            }

            // Card background (white)
            $pdf->SetFillColor(255, 255, 255);
            $pdf->RoundedRect($x, $y, $cardWidth, $cardHeight, 3, '1111', 'F');
            $pdf->SetDrawColor(200,200,200);
            $pdf->SetLineWidth(0.2);
            $pdf->RoundedRect($x, $y, $cardWidth, $cardHeight, 3, '1111');

            // Image on top (taller image)
            if ($localImagePath && file_exists($localImagePath)) {
                $pdf->Image($localImagePath, $x + 2, $y + 2, $cardWidth - 4, 100, '', '', '', false, 300, '', false, false, 0);
            }

            $infoY = $y + 105;
            $pdf->SetXY($x + 4, $infoY);
            $pdf->SetTextColor(0, 0, 0);

            // Bedrooms title
            $normalizedType = $unit['normalized_type'] ?? 'N/A';
            $unitBeds = $unit['unit_bedrooms'] ?? 'N/A';
            $pdf->SetFont('helvetica', 'B', 12);
            $pdf->MultiCell($cardWidth - 8, 10, "$unitBeds - $normalizedType", 0, 'L');

            // Area (SQFT)
            $areaFrom = isset($unit['units_area_from']) ? number_format($unit['units_area_from'], 2) : '';
            $areaTo = isset($unit['units_area_to']) ? number_format($unit['units_area_to'], 2) : '';
            $pdf->SetFont('helvetica', '', 10);
            $pdf->SetX($x + 4);
            $pdf->MultiCell($cardWidth - 8, 4, "Area(sqft): $areaFrom - $areaTo", 0, 'L');

            // Area (m²)
            $sqmFrom = is_numeric($unit['units_area_from_m2']) ? number_format($unit['units_area_from_m2'], 2) : '';
            $sqmTo = is_numeric($unit['units_area_to_m2']) ? number_format($unit['units_area_to_m2'], 2) : '';
            $pdf->SetX($x + 4);
            $pdf->MultiCell($cardWidth - 8, 8, "Area(m²): $sqmFrom - $sqmTo", 0, 'L');

            // Prices
            if($project['units_prices'] == 1){
                $aedFrom = isset($unit['units_price_from_aed']) ? number_format($unit['units_price_from_aed']) : '';
                $aedTo = isset($unit['units_price_to_aed']) ? number_format($unit['units_price_to_aed']) : '';

                if($aedTo == 0)
                {
                    $aed_price = $aedFrom;
                }
                else
                {
                    $aed_price = $aedFrom.' - '.$aedTo;
                }

                $pdf->SetFont('helvetica', 'B', 14);
                $pdf->SetX($x + 4);
                $pdf->MultiCell($cardWidth - 8, 10, "AED $aed_price", 0, 'L');


                if($project['pre_currency'] != 'AED'){
                    $priceFrom = isset($unit['units_price_from']) ? number_format($unit['units_price_from']) : '';
                    $priceTo = isset($unit['units_price_to']) ? number_format($unit['units_price_to']) : '';
                    $cur = $project['pre_currency'];
                    if($priceTo == 0)
                    {
                        $price_oth = $priceFrom;
                    }
                    else
                    {
                        $price_oth = $priceFrom.' - '.$priceTo;
                    }

                    if($priceFrom != "" && $priceFrom != 0){
                        $pdf->SetFont('helvetica', 'B', 14);
                        $pdf->SetX($x + 4);
                        $pdf->MultiCell($cardWidth - 8, 10, "$cur $price_oth", 0, 'L');
                    }
                }
            }


            // Move to next column
            $x += $cardWidth + $cardGap;
            $counter++;
            $page_counter++;

            // Wrap to next row after 3 cards
            if ($counter % 3 == 0) {
                // Add bottom note
                $pdf->SetTextColor(0, 0, 0);
                $pdf->SetFont('helvetica', 'I', 9);
                $note = "Note: This is a starting pricing, price may vary as per the availability";
                $pdf->SetXY($padding, $pdf->getPageHeight() - 15);
                $pdf->Cell($usableWidth, 10, $note, 0, 0, 'C');

                $x = $startX;
                $y += $cardHeight + 10;

                // Page break
                if ($y + $cardHeight > ($pdf->getPageHeight() - 15)) {
                    if($page_counter != $total_unique_records){
                        $pdf->AddPage();
                        $pdf->SetFillColor(255, 255, 255);
                        $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

                        $pdf->SetTextColor(0, 0, 0);
                        $pdf->SetFont('helvetica', 'B', 22);
                        $pdf->Cell(0, 25, 'Typical units and prices', 0, 1, 'L');

                        $y = $pdf->GetY() + 25;
                    }
                }
            }
        }
    }

    // Add bottom note for the last page (in case it didn’t trigger another AddPage)
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'I', 9);
    $note = "Note: This is a starting pricing, price may vary as per the availability";
    $pdf->SetXY($padding, $pdf->getPageHeight() - 15);
    $pdf->Cell($usableWidth, 10, $note, 0, 0, 'C');
}

// Optional: Clean up images
// unlink($localImagePath); // remove temp files if needed
// unlink($leftImgPath); unlink($rightTopPath); unlink($rightBottomPath);

// -------------------------------
// FINAL CONTACT / FOOTER PAGE (kept as you had it)
// -------------------------------
$pdf->AddPage();

// Page background (light)
$pdf->SetFillColor(245, 245, 245);
$pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');

// Layout: left column with cards, right column image
$margin = 12;
$gap = 8;
$leftColWidth = ($pdf->getPageWidth() / 2) - $margin - ($gap / 2);
$rightColWidth = ($pdf->getPageWidth() / 2) - $margin - ($gap / 2);

// Left big message card (rounded white rectangle)
$cardX = $margin;
$cardY = 20;
$cardW = $leftColWidth;
$cardH = 82; // increased height to fit larger text
$pdf->SetFillColor(255,255,255);
$pdf->RoundedRect($cardX, $cardY, $cardW, $cardH, 6, '1111', 'F');
// subtle stroke
$pdf->SetDrawColor(230,230,230);
$pdf->SetLineWidth(0.3);
$pdf->RoundedRect($cardX, $cardY, $cardW, $cardH, 6, '1111');

// Message text (larger)
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('helvetica', 'B', 26);
$pad = 16;
$pdf->SetXY($cardX + $pad, $cardY + 14);
$pdf->MultiCell($cardW - ($pad*2), 9, "Do you have any questions?\nContact me.", 0, 'L', false);

// Agent card below the message (rounded white rectangle)
$agentCardY = $cardY + $cardH + 14;
$agentCardH = 84; // increased to accommodate larger fonts and larger buttons
$pdf->SetFillColor(255,255,255);
$pdf->RoundedRect($cardX, $agentCardY, $cardW, $agentCardH, 6, '1111', 'F');
$pdf->SetDrawColor(230,230,230);
$pdf->SetLineWidth(0.3);
$pdf->RoundedRect($cardX, $agentCardY, $cardW, $agentCardH, 6, '1111');

// Agent logo on left inside card
$logoSize = 40; // larger logo
$logoX = $cardX + 14;
$logoY = $agentCardY + 12;
if (isset($logo_path) && file_exists($logo_path)) {
    $pdf->Image($logo_path, $logoX, $logoY, $logoSize, $logoSize, '', '', '', false, 300);
} else {
    $pdf->SetFillColor(230,230,230);
    $pdf->Ellipse($logoX + ($logoSize/2), $logoY + ($logoSize/2), $logoSize/2, $logoSize/2, 0, 360, 'F');
}

// Agent details to the right of logo (larger fonts)
$detailX = $logoX + $logoSize + 12;
$detailY = $agentCardY + 14;
$pdf->SetXY($detailX, $detailY);
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('helvetica', 'B', 18);
$pdf->Cell(0, 6, isset($project['agent_name']) ? $project['agent_name'] : '', 0, 1);

$pdf->SetFont('helvetica', '', 18);
$pdf->SetTextColor(80,80,80);
$pdf->SetXY($detailX, $detailY + 9);
$pdf->Cell(40, 5, 'Phone', 0, 0);
$pdf->SetTextColor(0,0,0);
$pdf->SetXY($detailX + 50, $detailY + 9);
$pdf->Cell(0, 5, isset($project['agent_phone']) ? $project['agent_phone'] : '', 0, 1);

$pdf->SetTextColor(80,80,80);
$pdf->SetXY($detailX, $detailY + 18);
$pdf->Cell(40, 5, 'Email', 0, 0);
$pdf->SetTextColor(0,0,0);
$pdf->SetXY($detailX + 50, $detailY + 18);
$pdf->Cell(0, 5, isset($project['agent_email']) ? $project['agent_email'] : '', 0, 1);

// Buttons row inside agent card - dynamically sized so they never overflow
$btnY = $agentCardY + $agentCardH - 30;
$btnH = 14;
$btnR = 5;
$innerPadding = 14; // left/right padding inside the agent card
$btnGap = 10;

// compute available width for buttons inside agent card
$availableBtnsW = $cardW - ($innerPadding * 2);

// number of buttons
$numBtns = 3;
$btnW = floor(($availableBtnsW - ($btnGap * ($numBtns - 1))) / $numBtns);

// ensure a minimum width
if ($btnW < 48) {
    $btnW = 48;
    $btnGap = max(6, floor(($availableBtnsW - ($btnW * $numBtns)) / ($numBtns - 1)));
}

// WhatsApp button (no icon)
$waX = $cardX + $innerPadding;
$pdf->SetFillColor(0,0,0);
$pdf->RoundedRect($waX, $btnY, $btnW, $btnH, $btnR, '1111', 'F');
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->writeHTMLCell($btnW, 7, $waX, $btnY + 3, '<a href="' . (isset($whatsapp_link) ? $whatsapp_link : '#') . '" style="color: #FFFFFF; text-decoration: none;">WhatsApp</a>', 0, 0, false, true, 'C');

// Email button
$emailBtnX = $waX + $btnW + $btnGap;
$pdf->SetFillColor(0,0,0);
$pdf->RoundedRect($emailBtnX, $btnY, $btnW, $btnH, $btnR, '1111', 'F');
$pdf->SetTextColor(255,255,255);
$pdf->writeHTMLCell($btnW, 7, $emailBtnX, $btnY + 3, '<a href="mailto:' . (isset($email) ? $email : '') . '" style="color: #FFFFFF; text-decoration: none;">Email</a>', 0, 0, false, true, 'C');

// Call button
$callBtnX = $emailBtnX + $btnW + $btnGap;
$pdf->SetFillColor(0,0,0);
$pdf->RoundedRect($callBtnX, $btnY, $btnW, $btnH, $btnR, '1111', 'F');
$pdf->SetTextColor(255,255,255);
$pdf->writeHTMLCell($btnW, 7, $callBtnX, $btnY + 3, '<a href="tel:' . (isset($phone_number) ? $phone_number : '') . '" style="color: #FFFFFF; text-decoration: none;">Call</a>', 0, 0, false, true, 'C');

// Right column: cover image area (no stroke so image appears to fill the card)
$rightX = $pdf->getPageWidth() / 2 + ($gap / 2);
$rightY = 20;
$rightW = $rightColWidth;
$rightH = $pdf->getPageHeight() - 40; // bottom space for timestamp

// Draw image to completely fill the right area. We intentionally DO NOT draw a rounded stroke behind it,
// so the image visually fills the box fully.
if (!empty($image_url) && file_exists($image_url)) {
    // draw image exactly to the target rectangle (no padding)
    $pdf->Image($image_url, $rightX, $rightY, $rightW, $rightH, '', '', '', false, 300);
} else {
    // placeholder fill if no image
    $pdf->SetFillColor(230,230,230);
    $pdf->Rect($rightX, $rightY, $rightW, $rightH, 'F');
}
// -------------------------------
// END FINAL FOOTER PAGE
// -------------------------------

?>
