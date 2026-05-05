<?php
/**
 * Generates a boarding pass style ticket for event registration.
 * Saves file to uploads/tickets/ folder. Tries PDF via Dompdf; falls back to HTML.
 *
 * @param array $data Keys: name, email, contact_number, registration_id, payment_id
 * @return array ['full_path' => string, 'relative_path' => string, 'filename' => string] or false
 */ 
function generate_boarding_pass_pdf($data) {
    $name = isset($data['name']) ? htmlspecialchars($data['name']) : 'Guest';
    $email = isset($data['email']) ? htmlspecialchars($data['email']) : '';
    $contact = isset($data['contact_number']) ? htmlspecialchars($data['contact_number']) : '';
    $reg_id = isset($data['registration_id']) ? $data['registration_id'] : date('Ymd') . rand(1000, 9999);
    $payment_id = isset($data['payment_id']) ? htmlspecialchars($data['payment_id']) : $reg_id;
    $event_name = defined('EVENT_ORG') ? EVENT_ORG : 'LYCOMING AVIATION ACADEMY';
    $event_date = defined('EVENT_DATE') ? EVENT_DATE : '15/03/2026';
    $event_time = defined('EVENT_TIME') ? EVENT_TIME : '9:00 AM';
    $from_loc = defined('EVENT_VENUE_FROM') ? EVENT_VENUE_FROM : 'INA';
    $to_loc = defined('EVENT_VENUE_TO') ? EVENT_VENUE_TO : 'USA';
    $gate = defined('EVENT_GATE') ? EVENT_GATE : '7';
    $seat = substr(strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $name)), 0, 2) . rand(1, 99);

    $base_dir = dirname(__DIR__);
    $bg_img_path = $base_dir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'ticket-flight-bg.jpg';
    $bg_css = 'linear-gradient(180deg, #e8f4fc 0%, #f0f8ff 50%, #fff 100%)';
    if (is_file($bg_img_path) && is_readable($bg_img_path)) {
        $bg_b64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bg_img_path));
        $bg_css = 'url(' . $bg_b64 . '), linear-gradient(180deg, rgba(232,244,252,0.9) 0%, rgba(240,248,255,0.85) 50%, rgba(255,255,255,0.9) 100%)';
    }

    $flight_num = str_pad($reg_id, 5, '0', STR_PAD_LEFT);
    $plane_b64 = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 80"><path d="M10 45 L50 42 L90 40 L130 42 L170 45 L185 42 L195 45 L188 42 L180 40 L10 45" fill="#FF6B35" stroke="#333" stroke-width="0.8"/><path d="M90 40 L100 28 L110 40 L100 32 Z" fill="#fff" stroke="#333" stroke-width="0.5"/><circle cx="50" cy="42" r="5" fill="#FF6B35"/><circle cx="130" cy="42" r="5" fill="#FF6B35"/><ellipse cx="50" cy="55" rx="40" ry="6" fill="#e8e8e8" opacity="0.4"/><ellipse cx="100" cy="25" rx="30" ry="15" fill="#fff" opacity="0.5"/><ellipse cx="160" cy="35" rx="25" ry="12" fill="#fff" opacity="0.4"/></svg>');

    $html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: Helvetica, Arial, sans-serif; background: #f5f5f5; }
.page { page-break-after: always; }
.page:last-child { page-break-after: auto; }
.ticket-wrap { background: ' . $bg_css . '; background-size: cover; background-position: center; padding: 16pt; }
.ticket { width: 100%; max-width: 560pt; border-collapse: collapse; table-layout: fixed; border: 1px solid #ddd; box-shadow: 0 4pt 12pt rgba(0,0,0,0.08); }
.ticket td { vertical-align: top; }
.left-bar { width: 26pt; background: #FF6B35; color: #fff; font-size: 6pt; font-weight: bold; text-align: center; padding: 12pt 2pt; letter-spacing: 1pt; }
.left-bar span { display: block; }
.main { padding: 14pt 20pt; background: #fff url(' . json_encode($plane_b64) . ') no-repeat right center; background-size: 180pt 72pt; position: relative; border-right: 2px dashed #ccc; }
.airline { font-size: 10pt; color: #333; font-weight: bold; margin-bottom: 10pt; letter-spacing: 0.5pt; }
.name-row { font-size: 12pt; margin-bottom: 6pt; }
.name-row .label { font-size: 9pt; color: #666; }
.name-row .val { font-weight: bold; color: #222; }
.date-time { font-size: 10pt; margin-bottom: 10pt; }
.date-time span { margin-right: 16pt; }
.date-time .label { color: #666; font-size: 9pt; }
.flight-box { background: #FF6B35; color: #fff; padding: 8pt 12pt; margin: 10pt 0; font-size: 10pt; display: inline-block; }
.flight-box span { margin-right: 14pt; }
.flight-box .lbl { font-size: 8pt; opacity: 0.9; }
.route-row { font-size: 10pt; margin: 10pt 0; }
.route-row span { display: inline-block; padding: 4pt 10pt; margin-right: 6pt; }
.route-row .from { background: #FF6B35; color: #fff; }
.route-row .plane { width: 24pt; height: 24pt; background: #FF6B35; color: #fff; border-radius: 50%; text-align: center; line-height: 24pt; font-size: 12pt; vertical-align: middle; }
.route-row .to { background: #eee; color: #333; }
.barcode { height: 32pt; background: #222; margin-top: 12pt; width: 140pt; }
.stub { width: 120pt; background: #FF6B35; color: #fff; padding: 12pt; font-size: 9pt; }
.stub-bar { width: 22pt; background: #e55a2b; color: #fff; font-size: 6pt; font-weight: bold; text-align: center; padding: 12pt 2pt; }
.stub-header { font-size: 8pt; font-weight: bold; margin-bottom: 10pt; letter-spacing: 1pt; }
.stub .row { margin-bottom: 5pt; font-size: 9pt; }
.stub .label { font-size: 8pt; opacity: 0.95; }
.stub .flight-box { background: #e55a2b; padding: 6pt 10pt; margin: 8pt 0; }
.stub .barcode { background: #222; margin-top: 10pt; width: 80pt; height: 24pt; }
.back-page { padding: 24pt; background: #fff url(' . json_encode($plane_b64) . ') no-repeat right bottom; background-size: 120pt 48pt; border: 1px solid #ddd; max-width: 560pt; }
.back-page h2 { color: #FF6B35; font-size: 14pt; margin-bottom: 14pt; }
.back-page .section { margin-bottom: 14pt; font-size: 10pt; line-height: 1.5; color: #444; }
.back-page .section strong { display: block; margin-bottom: 4pt; color: #333; font-size: 9pt; }
</style>
</head>
<body>
<div class="page">
<div class="ticket-wrap">
<table class="ticket" cellpadding="0" cellspacing="0">
<tr>
  <td class="left-bar" width="26"><span>B</span><span>O</span><span>A</span><span>R</span><span>D</span><span>I</span><span>N</span><span>G</span><span> </span><span>P</span><span>A</span><span>S</span><span>S</span></td>
  <td class="main" width="392">
    <div class="airline">' . $event_name . '</div>
    <div class="name-row"><span class="label">NAME:</span> <span class="val">' . $name . '</span></div>
    <div class="date-time"><span><span class="label">DATE:</span> ' . $event_date . '</span><span><span class="label">TIME:</span> ' . $event_time . '</span></div>
    <div class="flight-box"><span><span class="lbl">FLIGHT</span>' . $flight_num . '</span><span><span class="lbl">GATE</span>' . $gate . '</span><span><span class="lbl">SEAT</span>' . $seat . '</span></div>
    <div class="route-row"><span class="from">FROM: ' . $from_loc . '</span><span class="plane">&rarr;</span><span class="to">TO: ' . $to_loc . '</span></div>
    <div class="barcode"></div>
  </td>
  <td class="stub" width="120">
    <div class="stub-header">BOARDING PASS</div>
    <div class="row"><span class="label">DATE:</span> ' . $event_date . '</div>
    <div class="row"><span class="label">TIME:</span> ' . $event_time . '</div>
    <div class="flight-box"><span class="lbl">FLIGHT</span>' . $flight_num . '</div>
    <div class="row"><span class="label">GATE:</span> ' . $gate . ' <span class="label">SEAT:</span> ' . $seat . '</div>
    <div class="row"><span class="label">FROM:</span> ' . $from_loc . '</div>
    <div class="row"><span class="label">TO:</span> ' . $to_loc . '</div>
    <div class="barcode"></div>
  </td>
  <td class="stub-bar" width="22"><span>B</span><span>O</span><span>A</span><span>R</span><span>D</span><span>I</span><span>N</span><span>G</span><span> </span><span>P</span><span>A</span><span>S</span><span>S</span></td>
</tr>
</table>
</div>
</div>
<div class="page">
<div class="ticket-wrap">
<div class="back-page">
<h2>' . $event_name . '</h2>
<div class="section"><strong>Aviation Seminar 2026 - Event Details</strong></div>
<div class="section"><strong>Venue</strong> ' . $event_name . '<br>Please arrive at least 30 minutes before the event.</div>
<div class="section"><strong>Date &amp; Time</strong> ' . $event_date . ' at ' . $event_time . '</div>
<div class="section"><strong>What to bring</strong> Please carry this boarding pass (printout or on your phone) along with a valid ID.</div>
<div class="section"><strong>Contact</strong> For any queries, contact Lycoming Aviation Academy.</div>
<div class="section" style="margin-top: 18pt; padding-top: 10pt; border-top: 1px solid #eee; font-size: 9pt; color: #888;">Registration ID: ' . $reg_id . ' | Payment verified</div>
</div>
</div>
</div>
</body>
</html>';

    $output_dir = $base_dir . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'tickets' . DIRECTORY_SEPARATOR;
    if (!is_dir($output_dir)) {
        mkdir($output_dir, 0755, true);
    }
    $base_filename = 'ticket_' . preg_replace('/[^a-zA-Z0-9]/', '_', $reg_id) . '_' . uniqid();

    // Try Dompdf (PDF) first
    $autoload = __DIR__ . '/../api/assets/libs/vendor/autoload.php';
    if (file_exists($autoload)) {
        require_once $autoload;
        if (class_exists('\Dompdf\Dompdf')) {
            try {
                $options = new \Dompdf\Options();
                $options->set('isRemoteEnabled', false);
                $options->set('isHtml5ParserEnabled', true);
                $options->set('defaultFont', 'Helvetica');
                $dompdf = new \Dompdf\Dompdf($options);
                $dompdf->loadHtml($html, 'UTF-8');
                $dompdf->setPaper(array(0, 0, 595, 420), 'portrait');
                $dompdf->render();
                $filename = $base_filename . '.pdf';
                $filepath = $output_dir . $filename;
                $relative = 'uploads/tickets/' . $filename;
                if (file_put_contents($filepath, $dompdf->output())) {
                    return ['full_path' => $filepath, 'relative_path' => $relative, 'filename' => 'Aviation_Seminar_2026_Boarding_Pass.pdf'];
                }
            } catch (Exception $e) {}
        }
    }

    // Fallback: save as HTML (open in browser and print)
    $filename = $base_filename . '.html';
    $filepath = $output_dir . $filename;
    $relative = 'uploads/tickets/' . $filename;
    if (file_put_contents($filepath, $html)) {
        return ['full_path' => $filepath, 'relative_path' => $relative, 'filename' => 'Aviation_Seminar_2026_Boarding_Pass.html'];
    }
    return false;
}
