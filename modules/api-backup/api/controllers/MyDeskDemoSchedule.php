<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require __DIR__ . '/REST_Controller.php';

class MyDeskDemoSchedule extends REST_Controller
{
  function __construct()
  {
    parent::__construct();
  }

  public function data_post()
  {
    $fullName = trim($this->post('fullName') ?? '');
    $email = trim($this->post('email') ?? '');
    $phone = trim($this->post('phone') ?? '');
    $company = trim($this->post('company') ?? '');
    $date = trim($this->post('date') ?? '');
    $time = trim($this->post('time') ?? '');

    // Resolve country via ip-api.com using the visitor's IP
    $country = '';
    $visitorIp = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0])
      ?: ($_SERVER['REMOTE_ADDR'] ?? '');
    if ($visitorIp) {
      $ch = curl_init('http://ip-api.com/json/' . $visitorIp . '?fields=status,country');
      curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 3,
      ]);
      $geoResp = curl_exec($ch);
      curl_close($ch);
      if ($geoResp) {
        $geoData = json_decode($geoResp, true);
        if (!empty($geoData['status']) && $geoData['status'] === 'success') {
          $country = $geoData['country'] ?? '';
        }
      }
    }

    if (empty($fullName) || empty($date) || empty($time)) {
      $this->response([
        'status' => FALSE,
        'message' => 'Missing required fields: fullName, date, and time are required.',
      ], REST_Controller::HTTP_BAD_REQUEST);
      return;
    }

    $this->load->library('email');

    $adminEmail = 'vipul@californiamediauae.com';
    $fromEmail = get_option('smtp_email');
    $fromName = get_option('companyname');
    $companyLogo = get_option('company_logo_dark');
    $logoUrl = base_url('uploads/company/' . $companyLogo);
    $formattedDate = date('F j, Y', strtotime($date));
    $formattedTime = date('g:i A', strtotime($time));

    $emailBase = '
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
        </head>
        <body style="margin:0;padding:0;background:#f4f6f9;font-family:\'Helvetica Neue\',Helvetica,Arial,sans-serif;">
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:40px 0;">
            <tr>
              <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;border-radius:10px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.09);">

                  <!-- Header -->
                  <tr>
                    <td style="background:#0f1b2d;padding:24px 32px;">
                      <img src="' . $logoUrl . '" alt="' . htmlspecialchars($fromName) . '" style="height:40px;display:block;">
                    </td>
                  </tr>

                  <!-- Accent bar -->
                  <tr>
                    <td style="background:#1a73e8;height:4px;font-size:0;line-height:0;">&nbsp;</td>
                  </tr>

                  <!-- Body -->
                  <tr>
                    <td style="background:#ffffff;padding:36px 32px;">
                      {{BODY_CONTENT}}
                    </td>
                  </tr>

                  <!-- Footer -->
                  <tr>
                    <td style="background:#f4f6f9;padding:20px 32px;text-align:center;border-top:1px solid #e4e8ef;">
                      <p style="margin:0;font-size:12px;color:#9aa0ab;">
                        &copy; ' . date('Y') . ' <a href="https://mydesk.ae" style="color:#1a73e8;text-decoration:none;">MyDesk</a> &mdash; All rights reserved.
                      </p>
                    </td>
                  </tr>

                </table>
              </td>
            </tr>
          </table>
        </body>
        </html>';

    $rowStyle = 'border-bottom:1px solid #f0f2f5;';
    $labelStyle = 'padding:12px 0;font-size:13px;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;width:130px;vertical-align:top;';
    $valueStyle = 'padding:12px 0;font-size:14px;color:#1f2937;vertical-align:top;';

    $infoRow = function ($label, $value, $isHtml = false) use ($rowStyle, $labelStyle, $valueStyle) {
      $displayValue = $value ?: 'N/A';
      return '<tr style="' . $rowStyle . '">
                      <td style="' . $labelStyle . '">' . $label . '</td>
                      <td style="' . $valueStyle . '">' . ($isHtml ? $displayValue : htmlspecialchars($displayValue)) . '</td>
                    </tr>';
    };

    // --- Email to admin ---
    $adminContent = '<h2 style="margin:0 0 6px;font-size:22px;color:#0f1b2d;font-weight:700;">New Demo Request</h2>';
    $adminContent .= '<p style="margin:0 0 28px;font-size:14px;color:#6b7280;">A customer has booked a product demo on <a href="https://mydesk.ae" style="color:#1a73e8;text-decoration:none;">mydesk.ae</a>.</p>';
    $adminContent .= '<table width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #f0f2f5;">';
    $adminContent .= $infoRow('Full Name', $fullName);
    $adminContent .= $infoRow('Email', $email);
    $phoneHtml = $phone ? '<a href="tel:' . htmlspecialchars($phone) . '" style="color:#1a73e8;text-decoration:none;">' . htmlspecialchars($phone) . '</a>' : '';
    $adminContent .= $infoRow('Phone', $phoneHtml, true);
    $adminContent .= $infoRow('Company', $company);
    $adminContent .= $infoRow('Date', $formattedDate);
    $adminContent .= $infoRow('Time', $formattedTime);
    if (!empty($country)) {
      $adminContent .= $infoRow('Country', $country);
    }
    $adminContent .= '</table>';

    $adminBody = str_replace('{{BODY_CONTENT}}', $adminContent, $emailBase);

    $this->email->clear();
    $this->email->from($fromEmail, $fromName);
    $this->email->to($adminEmail);
    $this->email->subject('New Demo Request – MyDesk | ' . $fullName . ' (' . $phone . ')');
    $this->email->message($adminBody);
    $adminSent = $this->email->send();

    // --- Email to customer (if email provided) ---
    $customerSent = true;
    if (!empty($email)) {
      $customerContent = '<h2 style="margin:0 0 6px;font-size:22px;color:#0f1b2d;font-weight:700;">Your Demo is Confirmed!</h2>';
      $customerContent .= '<p style="margin:0 0 28px;font-size:14px;color:#6b7280;">Hi ' . htmlspecialchars($fullName) . ', thank you for scheduling a demo with <strong>MyDesk</strong>. Here are your booking details:</p>';
      $customerContent .= '<table width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #f0f2f5;">';
      $customerContent .= $infoRow('Date', $formattedDate);
      $customerContent .= $infoRow('Time', $formattedTime);
      $customerContent .= '</table>';
      $customerContent .= '<p style="margin:28px 0 0;font-size:14px;color:#6b7280;line-height:1.6;">Our team will reach out to you shortly to confirm the session details. We look forward to showing you what MyDesk can do!</p>';
      $customerContent .= '<a href="https://mydesk.ae" style="display:inline-block;margin-top:24px;padding:12px 28px;background:#1a73e8;color:#ffffff;text-decoration:none;border-radius:6px;font-size:14px;font-weight:600;">Visit MyDesk</a>';

      $customerBody = str_replace('{{BODY_CONTENT}}', $customerContent, $emailBase);

      $this->email->clear();
      $this->email->from($fromEmail, $fromName);
      $this->email->to($email);
      $this->email->subject('Your MyDesk Demo is Confirmed');
      $this->email->message($customerBody);
      $customerSent = $this->email->send();
    }

    if ($adminSent && $customerSent) {
      $this->response([
        'status' => TRUE,
        'message' => 'Demo scheduled and emails sent successfully.',
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => FALSE,
        'message' => 'Demo received but one or more emails failed to send.',
      ], REST_Controller::HTTP_INTERNAL_ERROR);
    }
  }
}
