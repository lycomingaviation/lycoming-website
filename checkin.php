<?php
/**
 * Event Check-in Page
 * URL: /checkin.php?ticket=LY015&key=TOKEN
 * When a staff member scans the QR code, this page:
 *   1. Validates the token
 *   2. Marks entry_status = 'arrived' and records entry_time
 *   3. Shows a large confirmation screen
 */
error_reporting(0);
ob_start();
require_once __DIR__ . '/api/assets/libs/db.config.php';
require_once __DIR__ . '/api/assets/libs/class.database.php';
require_once __DIR__ . '/api/assets/libs/tables.config.php';

global $database;

$ticket_number = isset($_GET['ticket']) ? trim($_GET['ticket']) : '';
$key           = isset($_GET['key'])    ? trim($_GET['key'])    : '';

function json_err($msg, $code = 400) {
    ob_end_clean();
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $msg]);
    exit;
}

if (empty($ticket_number) || empty($key)) {
    ob_end_clean();
    http_response_code(404);
    echo render_result('error', 'Invalid QR Code', 'This QR code is invalid or cannot be read.', '', '');
    exit;
}

$tbl = TBL_SEMINAR_REGISTRATION;
$tn  = $database->escape_value($ticket_number);
$row = $database->query("SELECT id, name_capital, email, entry_status, entry_time, ticket_number FROM `{$tbl}` WHERE ticket_number = '$tn' LIMIT 1");
$reg = $row && $row->num_rows > 0 ? $row->fetch_assoc() : null;

if (!$reg) {
    ob_end_clean();
    echo render_result('error', 'Ticket Not Found', 'No registration found for ticket ' . htmlspecialchars($ticket_number) . '.', '', '');
    exit;
}

// Validate key: sha256(id + email + secret)
$expected_key = hash('sha256', $reg['id'] . $reg['email'] . (defined('JWT_SECRET_KEY') ? JWT_SECRET_KEY : 'lycoming'));
if (!hash_equals($expected_key, $key)) {
    ob_end_clean();
    echo render_result('error', 'Invalid Ticket', 'This ticket QR code is invalid.', '', '');
    exit;
}

$already_arrived = ($reg['entry_status'] === 'arrived');
$name            = htmlspecialchars($reg['name_capital']);
$ticket_num      = htmlspecialchars($reg['ticket_number']);

if ($already_arrived) {
    $entry_time = $reg['entry_time'] ? date('d M Y, h:i A', strtotime($reg['entry_time'])) : '';
    ob_end_clean();
    echo render_result('duplicate', 'Already Checked In', $name . ' was already checked in.', $ticket_num, $entry_time);
    exit;
}

// Mark as arrived
$now = date('Y-m-d H:i:s');
$database->query("UPDATE `{$tbl}` SET entry_status = 'arrived', entry_time = '$now' WHERE id = " . (int)$reg['id']);
$entry_time_fmt = date('d M Y, h:i A', strtotime($now));

ob_end_clean();
echo render_result('success', 'Entry Confirmed ✓', $name . ' has been successfully checked in!', $ticket_num, $entry_time_fmt);
exit;

// ─── Render page ─────────────────────────────────────────────────────────────
function render_result($type, $title, $message, $ticket_num, $time) {
    $colors = [
        'success'   => ['bg' => '#dcfce7', 'icon_bg' => '#16a34a', 'border' => '#86efac', 'text' => '#15803d', 'icon' => '✓'],
        'duplicate' => ['bg' => '#fef9c3', 'icon_bg' => '#ca8a04', 'border' => '#fde047', 'text' => '#92400e', 'icon' => '⚠'],
        'error'     => ['bg' => '#fee2e2', 'icon_bg' => '#dc2626', 'border' => '#fca5a5', 'text' => '#991b1b', 'icon' => '✕'],
    ];
    $c = $colors[$type] ?? $colors['error'];

    return '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Check-in – Lycoming Aviation Seminar 2026</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:"Inter",sans-serif;background:linear-gradient(135deg,#f5f3ff,#ede9fe,#ddd6fe);min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;}
.card{background:#fff;border:2px solid ' . $c['border'] . ';border-radius:20px;padding:48px 40px;max-width:440px;width:100%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.1);}
.icon{width:88px;height:88px;border-radius:50%;background:' . $c['icon_bg'] . ';color:#fff;font-size:42px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;}
.title{font-size:26px;font-weight:800;color:#1f2937;margin-bottom:10px;}
.message{font-size:16px;color:#6b7280;line-height:1.6;margin-bottom:24px;}
.badge{display:inline-block;background:' . $c['bg'] . ';color:' . $c['text'] . ';font-weight:700;font-size:22px;letter-spacing:2px;padding:12px 32px;border-radius:10px;margin-bottom:12px;border:1.5px solid ' . $c['border'] . ';}
.time-lbl{font-size:13px;color:#9ca3af;margin-bottom:6px;}
.time-val{font-size:14px;font-weight:600;color:#374151;}
.divider{width:60px;height:3px;background:' . $c['icon_bg'] . ';border-radius:2px;margin:20px auto;}
.footer{margin-top:32px;font-size:13px;color:#9ca3af;}
.footer strong{color:#6a3de8;}
</style>
</head>
<body>
<div class="card">
  <div class="icon">' . $c['icon'] . '</div>
  <h1 class="title">' . htmlspecialchars($title) . '</h1>
  <div class="divider"></div>
  <p class="message">' . htmlspecialchars($message) . '</p>
  ' . ($ticket_num ? '<div class="badge">' . htmlspecialchars($ticket_num) . '</div>' : '') . '
  ' . ($time ? '<div class="time-lbl">Entry Time</div><div class="time-val">' . htmlspecialchars($time) . '</div>' : '') . '
  <div class="footer">Lycoming Aviation Academy · <strong>Seminar 2026</strong></div>
</div>
</body>
</html>';
}
