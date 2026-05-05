<?php
/**
 * seminarSendTicketEmail.php
 * Admin API: Manually resend the ticket email to a registered participant.
 * Body: { "id": 5 }
 */
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With, Access-Control-Allow-Origin');

include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/tables.config.php';
include_once 'assets/libs/class.commen.php';
include_once 'assets/libs/auth.php';
include_once 'assets/libs/db.config.php';

// PHPMailer - up one level from api/
require_once dirname(__DIR__) . '/PHPMailer/src/Exception.php';
require_once dirname(__DIR__) . '/PHPMailer/src/PHPMailer.php';
require_once dirname(__DIR__) . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

error_reporting(E_ALL ^ E_NOTICE);

try {
    if (!$response_auth->success) { exit(); }

    global $database;

    $input = json_decode(file_get_contents("php://input"), true);
    $id    = isset($input['id']) ? (int)$input['id'] : 0;

    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid ID.']);
        exit;
    }

    $tbl = TBL_SEMINAR_REGISTRATION;
    $res = $database->query("SELECT * FROM `{$tbl}` WHERE `id` = {$id} LIMIT 1");
    
    if (!$res || $database->num_rows($res) === 0) {
        echo json_encode(['success' => false, 'error' => 'Registration not found.']);
        exit;
    }

    $row = $database->fetch_assoc($res);
    
    // Check if paid? User might want to send anyway if they manually marked paid.
    // However, if it's pending/failed, the ticket might not have a ticket_number.
    if ($row['payment_status'] !== 'paid') {
        echo json_encode(['success' => false, 'error' => 'Can only send ticket for "Paid" registrations. Please update payment status first.']);
        exit;
    }

    $to_email      = $row['email'];
    $to_name       = $row['name_capital'];
    $to_contact    = $row['contact_number'];
    $ticket_number = $row['ticket_number'];

    if (empty($to_email)) {
        echo json_encode(['success' => false, 'error' => 'Participant has no email address.']);
        exit;
    }

    // ── Build ticket link ─────────────────────────────────────
    $base_url        = rtrim(defined('BASE_URL') ? BASE_URL : 'http://localhost/pro/lycoming/lycoming-website/', '/');
    $ticket_key      = hash('sha256', $id . $to_email . (defined('JWT_SECRET_KEY') ? JWT_SECRET_KEY : 'lycoming'));
    $view_ticket_url = $base_url . '/view-ticket.php?id=' . $id . '&key=' . $ticket_key;

    // ── Send email ──────────────────────────────────────────
    $smtp_host = defined('SMTP_HOST') ? SMTP_HOST : '';
    $smtp_user = defined('SMTP_USER') ? SMTP_USER : '';
    $smtp_pass = defined('SMTP_PASS') ? SMTP_PASS : '';

    if (empty($smtp_host) || empty($smtp_user) || empty($smtp_pass)) {
        echo json_encode(['success' => false, 'error' => 'SMTP configuration is missing.']);
        exit;
    }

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
    $mail->Subject = 'Aviation Event 2026 - Your Ticket is Here! ✈️';
    $mail->isHTML(true);

    $mail->Body = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Aviation Event 2026 Ticket</title>
</head>
<body style="margin:0;padding:0;font-family:\'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;background-color:#f3f4f6;">
<table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color:#f3f4f6;padding:40px 20px;">
  <tr><td align="center">
    <table width="100%" max-width="600" border="0" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 6px rgba(0,0,0,0.05);">
      <!-- Header -->
      <tr>
        <td style="background:linear-gradient(135deg,#6a3de8 0%,#8b5cf6 50%,#a78bfa 100%);border-radius:12px 12px 0 0;padding:36px 40px;text-align:center;">
          <div style="color:#fff;font-size:13px;letter-spacing:3px;text-transform:uppercase;opacity:0.85;margin-bottom:8px;">LYCOMING AVIATION ACADEMY</div>
          <div style="color:#fff;font-size:28px;font-weight:bold;letter-spacing:1px;">Your Event Ticket</div>
          <div style="color:rgba(255,255,255,0.8);font-size:14px;margin-top:8px;">Aviation Event 2026</div>
        </td>
      </tr>

      <!-- Body -->
      <tr>
        <td style="background:#ffffff;padding:36px 40px;">
          <p style="color:#374151;font-size:16px;margin:0 0 20px;">Hi <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
          <p style="color:#6b7280;font-size:15px;line-height:1.6;margin:0 0 28px;">
            Here is your ticket for the <strong style="color:#6a3de8;">Aviation Event 2026</strong>. 
            We look forward to seeing you at the event!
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

    $mail->AltBody = 'Hi ' . $to_name . ', here is your ticket for the Aviation Event 2026. Ticket No: ' . $ticket_number . '. View your ticket here: ' . $view_ticket_url;

    $mail->send();

    echo json_encode(['success' => true, 'message' => 'Ticket email sent successfully!']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Email failed: ' . $mail->ErrorInfo]);
} catch (\Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
