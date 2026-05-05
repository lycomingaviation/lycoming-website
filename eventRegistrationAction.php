<?php
ob_start();

/*
 * eventRegistrationAction.php
 * -------------------------------------------------------
 * Step 3 of the registration flow (POST from frontend JS after payment).
 * - Verifies Razorpay signature
 * - Updates the existing DB record (inserted in save_registration.php) with
 *   payment IDs and sets payment_status = 'paid'
 * - Assigns ticket number and sends confirmation email
 * -------------------------------------------------------
 */

error_reporting(E_ALL ^ E_NOTICE);
include_once 'api/assets/libs/class.database.php';
include_once 'api/assets/libs/functions.php';
include_once 'api/assets/libs/tables.config.php';
include_once 'api/assets/libs/class.commen.php';
include_once 'api/assets/libs/db.config.php';

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

global $database, $db;

$page     = isset($_POST['page']) ? trim($_POST['page']) : 'event-registration';
$redirect = $page;

function esc($db, $v) {
    return $db->escape_value(trim($v ?? ''));
}

// ── registration_id is required (saved in Step 1) ────────
$registration_id   = (int)($_POST['registration_id']   ?? 0);
$razorpay_payment_id = trim($_POST['razorpay_payment_id'] ?? '');
$razorpay_order_id   = trim($_POST['razorpay_order_id']   ?? '');
$razorpay_signature  = trim($_POST['razorpay_signature']  ?? '');

if ($registration_id <= 0 || empty($razorpay_payment_id) || empty($razorpay_order_id) || empty($razorpay_signature)) {
    header('Location: ' . $redirect . '?error=1');
    exit;
}

// ── Verify Razorpay signature ─────────────────────────────
$key_secret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
if (empty($key_secret)) {
    header('Location: ' . $redirect . '?error=1');
    exit;
}

$payload           = $razorpay_order_id . '|' . $razorpay_payment_id;
$generated_signature = hash_hmac('sha256', $payload, $key_secret);

if ($generated_signature !== $razorpay_signature) {
    // Mark registration as failed
    $tbl = TBL_SEMINAR_REGISTRATION;
    $database->query("UPDATE `{$tbl}` SET `payment_status` = 'failed' WHERE `id` = {$registration_id}");
    header('Location: ' . $redirect . '?error=1');
    exit;
}

// ── Fetch registration record ─────────────────────────────
$tbl = TBL_SEMINAR_REGISTRATION;
$row_result = $database->query("SELECT * FROM `{$tbl}` WHERE `id` = {$registration_id} AND `payment_status` = 'pending' LIMIT 1");
$row        = $database->fetch_assoc($row_result);

if (!$row) {
    // Already processed or not found
    header('Location: ' . $redirect . '?error=1');
    exit;
}

// ── Update record with payment details ────────────────────
$safe_payment_id  = esc($database, $razorpay_payment_id);
$safe_order_id    = esc($database, $razorpay_order_id);
$safe_signature   = esc($database, $razorpay_signature);

$ticket_number = 'LY' . str_pad($registration_id, 3, '0', STR_PAD_LEFT);
$safe_ticket   = esc($database, $ticket_number);

$update_sql = "UPDATE `{$tbl}` SET
    `razorpay_payment_id` = '{$safe_payment_id}',
    `razorpay_order_id`   = '{$safe_order_id}',
    `razorpay_signature`  = '{$safe_signature}',
    `payment_status`      = 'paid',
    `ticket_number`       = '{$safe_ticket}'
WHERE `id` = {$registration_id}";

$update_result = $database->query($update_sql);

if (!$update_result) {
    header('Location: ' . $redirect . '?error=1');
    exit;
}

// ── Build ticket link ─────────────────────────────────────
$to_email   = $row['email'];
$to_name    = $row['name_capital'];
$to_contact = $row['contact_number'];

$base_url        = rtrim(defined('BASE_URL') ? BASE_URL : 'http://localhost/pro/lycoming/lycoming-website/', '/');
$ticket_key      = hash('sha256', $registration_id . $to_email . (defined('JWT_SECRET_KEY') ? JWT_SECRET_KEY : 'lycoming'));
$view_ticket_url = $base_url . '/view-ticket.php?id=' . $registration_id . '&key=' . $ticket_key;

// ── Send confirmation email ───────────────────────────────
if (!empty($to_email)) {
    $smtp_host = defined('SMTP_HOST') ? SMTP_HOST : '';
    $smtp_user = defined('SMTP_USER') ? SMTP_USER : '';
    $smtp_pass = defined('SMTP_PASS') ? SMTP_PASS : '';

    if (!empty($smtp_host) && !empty($smtp_user) && !empty($smtp_pass)) {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->SMTPDebug  = SMTP::DEBUG_OFF;
            $mail->Host       = $smtp_host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtp_user;
            $mail->Password   = $smtp_pass;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = defined('SMTP_PORT') ? SMTP_PORT : 587;
            $mail->CharSet    = 'UTF-8';
            $mail->setFrom(
                defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : $smtp_user,
                defined('SMTP_FROM_NAME')  ? SMTP_FROM_NAME  : 'Lycoming Aviation Academy'
            );
            $mail->addAddress($to_email, $to_name);
            $mail->Subject = 'Aviation Event 2026 - Registration Confirmed 🎉';
            $mail->isHTML(true);

            $mail->Body = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registration Confirmed</title>
</head>
<body style="margin:0;padding:0;background:#f0f2f5;font-family:Arial,Helvetica,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f2f5;padding:30px 0;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;">

      <!-- Header -->
      <tr>
        <td style="background:linear-gradient(135deg,#6a3de8 0%,#8b5cf6 50%,#a78bfa 100%);border-radius:12px 12px 0 0;padding:36px 40px;text-align:center;">
          <div style="color:#fff;font-size:13px;letter-spacing:3px;text-transform:uppercase;opacity:0.85;margin-bottom:8px;">LYCOMING AVIATION ACADEMY</div>
          <div style="color:#fff;font-size:28px;font-weight:bold;letter-spacing:1px;">Registration Confirmed!</div>
          <div style="color:rgba(255,255,255,0.8);font-size:14px;margin-top:8px;">Aviation Event 2026</div>
        </td>
      </tr>

      <!-- Body -->
      <tr>
        <td style="background:#ffffff;padding:36px 40px;">
          <p style="color:#374151;font-size:16px;margin:0 0 20px;">Dear <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
          <p style="color:#6b7280;font-size:15px;line-height:1.6;margin:0 0 28px;">
            Thank you for registering for the <strong style="color:#6a3de8;">Aviation Event 2026</strong>!
            Your payment of <strong>Rs 299</strong> has been received and your seat is confirmed.
          </p>

          <!-- Ticket Button -->
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td align="center" style="padding:10px 0 32px;">
                <a href="' . htmlspecialchars($view_ticket_url) . '"
                   style="display:inline-block;background:linear-gradient(135deg,#6a3de8,#8b5cf6);color:#ffffff;text-decoration:none;font-size:16px;font-weight:bold;padding:16px 40px;border-radius:8px;letter-spacing:0.5px;">
                  ✈&nbsp; View &amp; Download Your Ticket
                </a>
              </td>
            </tr>
          </table>

          <p style="color:#9ca3af;font-size:13px;text-align:center;margin:0 0 28px;">
            Or copy this link: <a href="' . htmlspecialchars($view_ticket_url) . '" style="color:#6a3de8;">' . htmlspecialchars($view_ticket_url) . '</a>
          </p>

          <!-- Divider -->
          <hr style="border:none;border-top:1px solid #e5e7eb;margin:0 0 28px;">

          <!-- Details -->
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td style="padding:0 0 12px;">
                <span style="display:inline-block;width:20px;color:#6a3de8;">👤</span>
                <span style="color:#6b7280;font-size:14px;">Name: </span>
                <strong style="color:#374151;font-size:14px;">' . htmlspecialchars($to_name) . '</strong>
              </td>
            </tr>
            <tr>
              <td style="padding:0 0 12px;">
                <span style="display:inline-block;width:20px;color:#6a3de8;">📧</span>
                <span style="color:#6b7280;font-size:14px;">Email: </span>
                <strong style="color:#374151;font-size:14px;">' . htmlspecialchars($to_email) . '</strong>
              </td>
            </tr>
            <tr>
              <td style="padding:0 0 12px;">
                <span style="display:inline-block;width:20px;color:#6a3de8;">📞</span>
                <span style="color:#6b7280;font-size:14px;">Contact: </span>
                <strong style="color:#374151;font-size:14px;">' . htmlspecialchars($to_contact) . '</strong>
              </td>
            </tr>
            <tr>
              <td style="padding:0 0 12px;">
                <span style="display:inline-block;width:20px;color:#6a3de8;">🆔</span>
                <span style="color:#6b7280;font-size:14px;">Ticket No: </span>
                <strong style="color:#374151;font-size:14px;">' . htmlspecialchars($ticket_number) . '</strong>
              </td>
            </tr>
          </table>

          <div style="background:#f5f3ff;border-left:4px solid #6a3de8;border-radius:4px;padding:14px 18px;margin:24px 0 0;">
            <p style="color:#5b21b6;font-size:14px;margin:0;line-height:1.6;">
              📌 <strong>Important:</strong> Please carry your boarding pass (on phone or printout) with a valid ID on event day.
            </p>
          </div>
        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td style="background:#f9fafb;border-radius:0 0 12px 12px;padding:24px 40px;text-align:center;border-top:1px solid #e5e7eb;">
          <p style="color:#9ca3af;font-size:12px;margin:0 0 6px;">© 2026 Lycoming Aviation Academy. All rights reserved.</p>
          <p style="color:#9ca3af;font-size:12px;margin:0;">For support, contact us at info@lycomingaviation.com</p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>';

            $mail->AltBody = 'Dear ' . $to_name . ', your registration for Aviation Event 2026 is confirmed! Ticket No: ' . $ticket_number . '. View your ticket here: ' . $view_ticket_url;

            $mail->send();
        } catch (Exception $e) {
            error_log('Event registration email error: ' . $e->getMessage());
            // Registration is saved & paid — just redirect with email_error flag
            header('Location: ' . $view_ticket_url . '&email_error=1');
            exit;
        }
    }
}

header('Location: ' . $view_ticket_url);
exit;