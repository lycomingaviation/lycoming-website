<?php
/**
 * View Ticket Page — renders a beautiful purple aviation boarding pass from DB.
 * URL: view-ticket.php?id=REGISTRATION_ID&key=TOKEN
 * Add ?download=pdf to trigger PDF download (Dompdf or print fallback)
 */
error_reporting(0);
ob_start();
require_once __DIR__ . '/api/assets/libs/db.config.php';
require_once __DIR__ . '/api/assets/libs/class.database.php';
require_once __DIR__ . '/api/assets/libs/tables.config.php';

global $database;
$id  = isset($_GET['id'])  ? (int)$_GET['id']          : 0;
$key = isset($_GET['key']) ? trim($_GET['key'])          : '';
$download_pdf = isset($_GET['download']) && $_GET['download'] === 'pdf';

if ($id <= 0 || empty($key)) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><body style="font-family:sans-serif;text-align:center;padding:60px;background:#f5f3ff;"><h2 style="color:#6a3de8;">Ticket Not Found</h2><p>This link is invalid or has expired.</p></body></html>';
    exit;
}

$tbl = TBL_SEMINAR_REGISTRATION;
$row = $database->query("SELECT id, name_capital, email, contact_number, razorpay_payment_id, ticket_number, created_at FROM `{$tbl}` WHERE id = " . (int)$id);
$reg = $row && $row->num_rows > 0 ? $row->fetch_assoc() : null;

if (!$reg) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><body style="font-family:sans-serif;text-align:center;padding:60px;background:#f5f3ff;"><h2 style="color:#6a3de8;">Ticket Not Found</h2><p>No registration found for this ID.</p></body></html>';
    exit;
}

$expected_key = hash('sha256', $id . $reg['email'] . (defined('JWT_SECRET_KEY') ? JWT_SECRET_KEY : 'lycoming'));
if (!hash_equals($expected_key, $key)) {
    http_response_code(403);
    echo '<!DOCTYPE html><html><body style="font-family:sans-serif;text-align:center;padding:60px;background:#f5f3ff;"><h2 style="color:#e11d48;">Invalid Ticket Link</h2><p>This ticket link is invalid. Please check your email for the correct link.</p></body></html>';
    exit;
}

// --- Ticket Data ---
$t_name       = htmlspecialchars($reg['name_capital']);
$t_email      = htmlspecialchars($reg['email']);
$t_contact    = htmlspecialchars($reg['contact_number'] ?? '');
$t_pay_id     = htmlspecialchars($reg['razorpay_payment_id'] ?? '');
$t_reg_id     = (int)$reg['id'];
$t_ticket_num = !empty($reg['ticket_number']) ? $reg['ticket_number'] : ('LY' . str_pad($t_reg_id, 3, '0', STR_PAD_LEFT));
$t_date       = defined('EVENT_DATE') ? EVENT_DATE : '12 APRIL, 2026';
$t_time       = defined('EVENT_TIME') ? EVENT_TIME : '09AM - 05 PM';
$t_venue      = defined('EVENT_VENUE') ? EVENT_VENUE : 'Chennai';
$t_org        = defined('EVENT_ORG')   ? EVENT_ORG   : 'LYCOMING AVIATION ACADEMY';

// Gate (deterministic from reg_id)
$t_gate     = str_pad((($t_reg_id - 1) % 20) + 1, 2, '0', STR_PAD_LEFT);
$t_flight   = 'LYC' . str_pad($t_reg_id, 4, '0', STR_PAD_LEFT);

// QR encodes the CHECK-IN URL (staff scan = mark entry)
$base_url_qr  = rtrim(defined('BASE_URL') ? BASE_URL : 'http://localhost/pro/lycoming/lycoming-website/', '/');
$checkin_url  = $base_url_qr . '/checkin.php?ticket=' . urlencode($t_ticket_num) . '&key=' . $key;
$qr_data      = rawurlencode($checkin_url);
$qr_img_url   = 'https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=' . $qr_data . '&bgcolor=ffffff&color=5b21b6&qzone=1';

// --- PDF Download (Dompdf) ---
if ($download_pdf) {
    $autoload = __DIR__ . '/api/assets/libs/vendor/autoload.php';
    if (file_exists($autoload)) {
        require_once $autoload;
        if (class_exists('\Dompdf\Dompdf')) {
            ob_end_clean();
            // Build print-optimised version of the ticket
            $pdf_html = build_ticket_html($t_name, $t_email, $t_contact, $t_pay_id, $t_reg_id, $t_date, $t_time, $t_venue, $t_org, $t_row, $t_seat, $t_gate, $t_flight, true);
            try {
                $options = new \Dompdf\Options();
                $options->set('isRemoteEnabled', false);
                $options->set('isHtml5ParserEnabled', true);
                $options->set('defaultFont', 'Helvetica');
                $dompdf = new \Dompdf\Dompdf($options);
                $dompdf->loadHtml($pdf_html, 'UTF-8');
                $dompdf->setPaper([0, 0, 842, 340], 'landscape');
                $dompdf->render();
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="Aviation_Seminar_2026_Boarding_Pass.pdf"');
                header('Cache-Control: private, max-age=3600');
                echo $dompdf->output();
            } catch (Exception $e) {
                error_log('Dompdf error: ' . $e->getMessage());
            }
            exit;
        }
    }
    // Fallback: trigger browser print dialog via JS
}

// ─────────────────────────────────────────────────────────────────────────────
function build_ticket_html($name, $email, $contact, $pay_id, $reg_id, $date, $time, $venue, $org, $row, $seat, $gate, $flight, $pdf_mode = false) {
    $admit_letters = array_map(fn($c) => '<span>' . $c . '</span>', str_split('ADMIT ONE'));
    $admit_html = implode('', $admit_letters);

    // World-map SVG watermark (simplified continents)
    $world_svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 280" style="position:absolute;top:0;left:0;width:100%;height:100%;opacity:0.12;">'
        . '<path d="M60,80 C70,60 90,55 110,60 C130,65 140,80 135,100 C130,120 110,130 90,125 C70,120 55,110 60,80Z" fill="#fff"/>'
        . '<path d="M115,95 C125,75 145,70 170,72 C195,74 210,90 205,110 C200,130 180,140 155,138 C130,136 108,115 115,95Z" fill="#fff"/>'
        . '<path d="M200,60 C215,40 245,38 265,50 C285,62 290,85 275,100 C260,115 235,118 215,105 C195,92 188,78 200,60Z" fill="#fff"/>'
        . '<path d="M270,70 C285,50 315,48 335,62 C355,76 358,100 342,115 C326,130 298,132 280,118 C262,104 257,88 270,70Z" fill="#fff"/>'
        . '<path d="M340,90 C355,72 380,70 398,84 C416,98 418,122 402,136 C386,150 360,150 344,136 C328,122 327,106 340,90Z" fill="#fff"/>'
        . '<path d="M120,155 C132,138 152,135 168,146 C184,157 186,178 172,190 C158,202 136,202 122,190 C108,178 110,170 120,155Z" fill="#fff"/>'
        . '<path d="M210,145 C225,128 248,126 265,138 C282,150 283,174 267,186 C251,198 228,197 213,184 C198,171 197,160 210,145Z" fill="#fff"/>'
        . '<path d="M310,130 C325,115 348,114 364,126 C380,138 380,160 365,172 C350,184 328,183 314,170 C300,157 297,143 310,130Z" fill="#fff"/>'
        . '<path d="M390,115 C402,100 422,100 435,112 C448,124 447,144 434,154 C421,164 402,162 391,150 C380,138 380,128 390,115Z" fill="#fff"/>'
        . '</svg>';

    // Ribbon / banner SVG (decorative flag like on ticket design)
    $ribbon_svg = '<div style="position:absolute;right:' . ($pdf_mode ? '160px' : '190px') . ';top:0;bottom:0;width:80px;display:flex;align-items:stretch;">'
        . '<div style="width:80px;background:linear-gradient(180deg,rgba(255,255,255,0.4) 0%,rgba(180,140,255,0.25) 100%);position:relative;clip-path:polygon(0 0,100% 0,100% 85%,50% 100%,0 85%);">'
        . '<div style="position:absolute;top:30%;left:50%;transform:translateX(-50%);width:30px;height:30px;opacity:0.7;">'
        . '<svg viewBox="0 0 40 40" fill="white"><path d="M20 5 L22 15 L32 10 L25 18 L35 20 L25 22 L32 30 L22 25 L20 35 L18 25 L8 30 L15 22 L5 20 L15 18 L8 10 L18 15Z"/></svg>'
        . '</div></div></div>';

    $seat_display = htmlspecialchars($seat);
    $row_display  = htmlspecialchars($row);
    $gate_display = htmlspecialchars($gate);

    return '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Boarding Pass – Aviation Seminar 2026</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:\'Helvetica Neue\',Helvetica,Arial,sans-serif;background:#f5f3ff;}
.ticket-outer{
  display:flex;align-items:stretch;
  width:820px;height:290px;border-radius:14px;overflow:hidden;
  box-shadow:0 20px 60px rgba(106,61,232,0.35);
}
/* Left rotate strip */
.strip-left{
  width:54px;background:#7c55e8;
  display:flex;flex-direction:column;align-items:center;justify-content:space-between;
  padding:18px 0;
}
.strip-left .rotated{
  writing-mode:vertical-rl;text-orientation:mixed;transform:rotate(180deg);
  color:#fff;font-size:11px;font-weight:800;letter-spacing:4px;text-transform:uppercase;
}
.strip-left .field{color:rgba(255,255,255,0.7);font-size:9px;letter-spacing:2px;text-align:center;margin-top:10px;}
.strip-left .field-val{color:#fff;font-size:10px;font-weight:700;letter-spacing:1px;}
/* Main body */
.main-body{
  flex:1;background:linear-gradient(135deg,#7B52E8 0%,#9B7BF0 55%,#8A6CE0 100%);
  position:relative;overflow:hidden;padding:22px 26px 18px 26px;
}
/* Right stub */
.stub-right{
  width:200px;background:#6a3de8;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  padding:20px 16px;position:relative;
  border-left:3px dashed rgba(255,255,255,0.35);
}
/* Punch holes */
.punch{
  position:absolute;width:26px;height:26px;background:#f5f3ff;border-radius:50%;left:-13px;
}
.punch-top{top:20px;}
.punch-bot{bottom:20px;}
/* Logo / org name */
.org-name{color:rgba(255,255,255,0.9);font-size:11px;letter-spacing:3px;font-weight:600;text-transform:uppercase;margin-bottom:12px;display:flex;align-items:center;gap:8px;}
.org-icon{width:22px;height:22px;background:rgba(255,255,255,0.25);border-radius:4px;display:inline-flex;align-items:center;justify-content:center;}
.org-icon svg{width:14px;height:14px;}
/* Title */
.ticket-title{color:#fff;font-size:32px;font-weight:900;letter-spacing:3px;text-transform:uppercase;line-height:1;margin-bottom:24px;}
/* Date / time bar */
.info-bar{display:flex;align-items:center;gap:24px;margin-top:auto;}
.info-bar .sep{width:1px;height:24px;background:rgba(255,255,255,0.35);}
.info-lbl{color:rgba(255,255,255,0.7);font-size:10px;letter-spacing:2px;text-transform:uppercase;margin-bottom:2px;}
.info-val{color:#fff;font-size:13px;font-weight:700;letter-spacing:0.5px;}
.venue-bar{margin-top:10px;border-top:1px solid rgba(255,255,255,0.25);padding-top:10px;}
.venue-bar .info-val{font-size:12px;}
/* QR area */
.qr-label{color:rgba(255,255,255,0.8);font-size:10px;letter-spacing:2px;margin-bottom:10px;font-weight:600;}
.qr-box{width:100px;height:100px;background:#fff;border-radius:6px;display:flex;align-items:center;justify-content:center;margin-bottom:14px;}
.qr-box img{width:90px;height:90px;}
.stub-fields{display:flex;gap:20px;margin-top:4px;}
.stub-field{text-align:center;}
.stub-field .lbl{color:rgba(255,255,255,0.7);font-size:10px;letter-spacing:2px;text-transform:uppercase;margin-bottom:4px;}
.stub-field .val{color:#fff;font-size:16px;font-weight:900;letter-spacing:1px;}
/* Corner decorations (stub) */
.corner{position:absolute;width:18px;height:18px;border:2px solid rgba(255,255,255,0.4);}
.corner-tl{top:10px;left:10px;border-right:none;border-bottom:none;}
.corner-tr{top:10px;right:10px;border-left:none;border-bottom:none;}
.corner-bl{bottom:10px;left:10px;border-right:none;border-top:none;}
.corner-br{bottom:10px;right:10px;border-left:none;border-top:none;}
</style>
</head>
<body>
<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:100vh;padding:0;">

<div class="ticket-outer">

  <!-- Left vertical strip -->
  <div class="strip-left">
    <div>
      <div class="rotated">ADMIT ONE</div>
    </div>
    <div style="text-align:center;">
      <div class="field">GATE</div>
      <div class="field-val">' . $gate_display . '</div>
      <div class="field" style="margin-top:10px;">ROW</div>
      <div class="field-val">' . $row_display . '</div>
      <div class="field" style="margin-top:10px;">SEAT</div>
      <div class="field-val">' . $seat_display . '</div>
    </div>
    <div class="rotated" style="font-size:8px;letter-spacing:2px;opacity:0.6;">LYCOMINGAVIATION.COM</div>
  </div>

  <!-- Main body -->
  <div class="main-body">

    <!-- World map watermark -->
    ' . $world_svg . '

    <!-- Ribbon -->
    ' . $ribbon_svg . '

    <!-- Org name -->
    <div class="org-name">
      <div class="org-icon">
        <svg viewBox="0 0 20 20" fill="white"><path d="M10 2L3 8v10h5v-6h4v6h5V8z"/></svg>
      </div>
      ' . htmlspecialchars($org) . '
    </div>

    <!-- Ticket title -->
    <div class="ticket-title">EVENT BOARDING PASS</div>

    <!-- Attendee name (subtle) -->
    <div style="color:rgba(255,255,255,0.85);font-size:13px;letter-spacing:1px;margin-bottom:20px;">
      <span style="opacity:0.7;font-size:11px;">PASSENGER: </span>' . htmlspecialchars($name) . '
    </div>

    <!-- Date / time / venue -->
    <div class="info-bar">
      <div>
        <div class="info-lbl">DATE</div>
        <div class="info-val">' . htmlspecialchars($date) . '</div>
      </div>
      <div class="sep"></div>
      <div>
        <div class="info-lbl">TIME</div>
        <div class="info-val">' . htmlspecialchars($time) . '</div>
      </div>
    </div>
    <div class="venue-bar">
      <div class="info-lbl">VENUE</div>
      <div class="info-val">AT ' . htmlspecialchars($venue) . '</div>
    </div>

  </div>

  <!-- Right stub -->
  <div class="stub-right">
    <div class="punch punch-top"></div>
    <div class="punch punch-bot"></div>
    <div class="corner corner-tl"></div>
    <div class="corner corner-tr"></div>
    <div class="corner corner-bl"></div>
    <div class="corner corner-br"></div>

    <div class="qr-label">SCAN HERE</div>
    <div class="qr-box">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data=' . rawurlencode('LYC-' . $reg_id . '-' . $pay_id) . '&bgcolor=ffffff&color=6a3de8&qzone=1" alt="QR Code" width="90" height="90">
    </div>

    <div class="stub-fields">
      <div class="stub-field">
        <div class="lbl">ROW</div>
        <div class="val">' . $row_display . '</div>
      </div>
      <div class="stub-field">
        <div class="lbl">SEAT</div>
        <div class="val">' . $seat_display . '</div>
      </div>
    </div>
  </div>

</div>

</div>
</body>
</html>';
}

// ─────────────────────────────────────────────────────────────────────────────
// Build the full page (with download bar + ticket)
$ticket_html = build_ticket_html($t_name, $t_email, $t_contact, $t_pay_id, $t_reg_id, $t_date, $t_time, $t_venue, $t_org, $t_row, $t_seat, $t_gate, $t_flight);

// Extract just the <body> content for embedding
preg_match('/<body[^>]*>(.*?)<\/body>/si', $ticket_html, $body_matches);
$ticket_body_content = $body_matches[1] ?? $ticket_html;

$download_url = 'view-ticket.php?id=' . $id . '&key=' . urlencode($key) . '&download=pdf';

ob_end_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Your Boarding Pass – Aviation Seminar 2026</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<style>
/* ── Print: preserve all colors/gradients exactly ── */
@media print {
  @page {
    size: A4 landscape;
    margin: 0;
  }
}

/* ── Reset & base ── */
*{margin:0;padding:0;box-sizing:border-box;-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important;color-adjust:exact!important;}
body{
  font-family:'Inter',sans-serif;
  background:linear-gradient(135deg,#f5f3ff 0%,#ede9fe 50%,#ddd6fe 100%);
  -webkit-print-color-adjust:exact;
  print-color-adjust:exact;
  color-adjust:exact;
  min-height:100vh;
  color:#1f2937;
}

/* ── Top action bar ── */
.action-bar{
  background:rgba(255,255,255,0.85);
  backdrop-filter:blur(20px);
  -webkit-backdrop-filter:blur(20px);
  border-bottom:1px solid rgba(167,139,250,0.3);
  padding:14px 32px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:100;
}
.bar-left{display:flex;align-items:center;gap:14px;}
.bar-logo{width:36px;height:36px;background:linear-gradient(135deg,#6a3de8,#a78bfa);border-radius:8px;display:flex;align-items:center;justify-content:center;}
.bar-logo svg{width:20px;height:20px;fill:#fff;}
.bar-title{font-weight:700;font-size:15px;color:#3730a3;}
.bar-sub{font-size:12px;color:#6b7280;margin-top:1px;}
.bar-actions{display:flex;align-items:center;gap:12px;}

/* Buttons */
.btn{
  display:inline-flex;align-items:center;gap:8px;
  font-family:'Inter',sans-serif;font-weight:600;font-size:14px;
  padding:10px 22px;border-radius:8px;cursor:pointer;border:none;
  text-decoration:none;transition:all .2s ease;
}
.btn-primary{
  background:linear-gradient(135deg,#6a3de8,#8b5cf6);
  color:#fff;box-shadow:0 4px 14px rgba(106,61,232,0.4);
}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(106,61,232,0.5);}
.btn-outline{
  background:rgba(255,255,255,0.9);color:#6a3de8;
  border:1.5px solid #8b5cf6;
}
.btn-outline:hover{background:#f5f3ff;}

/* ── Page content ── */
.page-content{
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  padding:48px 24px 64px;min-height:calc(100vh - 66px);
}

/* Success badge */
.success-badge{
  display:inline-flex;align-items:center;gap:8px;
  background:linear-gradient(135deg,#d1fae5,#a7f3d0);
  color:#065f46;font-weight:600;font-size:13px;
  padding:8px 18px;border-radius:999px;
  border:1px solid #6ee7b7;margin-bottom:20px;
}
.success-badge svg{width:16px;height:16px;fill:#10b981;}

.page-title{font-size:28px;font-weight:900;color:#3730a3;text-align:center;margin-bottom:6px;}
.page-sub{font-size:14px;color:#6b7280;text-align:center;margin-bottom:36px;}

/* ── Ticket wrapper ── */
.ticket-wrapper{
  width:820px;max-width:100%;
}
.ticket-outer{
  display:flex;align-items:stretch;
  width:820px;height:290px;border-radius:14px;overflow:hidden;
  box-shadow:0 24px 80px rgba(106,61,232,0.35), 0 8px 24px rgba(0,0,0,0.12);
  position:relative;
}

/* Left vertical strip */
.strip-left{
  width:54px;background:#7c55e8;
  display:flex;flex-direction:column;align-items:center;justify-content:space-between;
  padding:18px 0;flex-shrink:0;
}
.rotated{
  writing-mode:vertical-rl;text-orientation:mixed;transform:rotate(180deg);
  color:#fff;font-size:11px;font-weight:800;letter-spacing:4px;text-transform:uppercase;
}
.strip-field{color:rgba(255,255,255,0.7);font-size:9px;letter-spacing:2px;text-align:center;margin-top:10px;text-transform:uppercase;}
.strip-field-val{color:#fff;font-size:10px;font-weight:700;letter-spacing:1px;}

/* Main body */
.main-body{
  flex:1;
  background:linear-gradient(135deg,#7B52E8 0%,#9B7BF0 55%,#8A6CE0 100%);
  position:relative;overflow:hidden;padding:22px 26px 18px 26px;
  display:flex;flex-direction:column;
}

/* World-map watermark */
.world-map{position:absolute;top:0;left:0;width:100%;height:100%;opacity:0.12;pointer-events:none;}

/* Ribbon */
.ribbon{
  position:absolute;right:192px;top:0;bottom:0;width:80px;z-index:1;
  background:linear-gradient(180deg,rgba(255,255,255,0.35) 0%,rgba(180,140,255,0.2) 100%);
  clip-path:polygon(0 0,100% 0,100% 85%,50% 100%,0 85%);
  display:flex;align-items:center;justify-content:center;
}
.ribbon-bird{width:38px;height:38px;margin-top:-20px;opacity:0.8;}
.ribbon-bird svg{width:100%;height:100%;fill:#fff;}

/* Org name */
.org-name{
  color:rgba(255,255,255,0.9);font-size:11px;letter-spacing:3px;font-weight:600;
  text-transform:uppercase;margin-bottom:10px;
  display:flex;align-items:center;gap:8px;position:relative;z-index:2;
}
.org-icon{width:22px;height:22px;background:rgba(255,255,255,0.25);border-radius:4px;display:inline-flex;align-items:center;justify-content:center;}

/* Ticket title */
.ticket-title{
  color:#fff;font-size:30px;font-weight:900;letter-spacing:4px;
  text-transform:uppercase;line-height:1;margin-bottom:14px;position:relative;z-index:2;
}

.passenger-name{
  color:rgba(255,255,255,0.9);font-size:13px;letter-spacing:1px;
  margin-bottom:auto;position:relative;z-index:2;
}
.passenger-name span{opacity:0.6;font-size:10px;letter-spacing:2px;text-transform:uppercase;margin-right:6px;}

/* Info bar */
.info-bar{display:flex;align-items:flex-end;gap:24px;position:relative;z-index:2;}
.info-sep{width:1px;height:28px;background:rgba(255,255,255,0.3);}
.info-item .lbl{color:rgba(255,255,255,0.65);font-size:10px;letter-spacing:2px;text-transform:uppercase;margin-bottom:3px;}
.info-item .val{color:#fff;font-size:13px;font-weight:700;letter-spacing:0.5px;}

.venue-bar{
  border-top:1px solid rgba(255,255,255,0.25);margin-top:10px;padding-top:10px;
  position:relative;z-index:2;
}
.venue-bar .lbl{color:rgba(255,255,255,0.65);font-size:10px;letter-spacing:2px;text-transform:uppercase;margin-bottom:3px;}
.venue-bar .val{color:#fff;font-size:12px;font-weight:600;}

/* Right stub */
.stub-right{
  width:200px;background:#6a3de8;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  padding:20px 16px;position:relative;flex-shrink:0;
  border-left:3px dashed rgba(255,255,255,0.35);
}
.punch{position:absolute;width:26px;height:26px;background:#ede9fe;border-radius:50%;left:-13px;}
.punch-top{top:20px;} .punch-bot{bottom:20px;}
.corner{position:absolute;width:16px;height:16px;border:2px solid rgba(255,255,255,0.35);}
.corner-tl{top:8px;left:8px;border-right:none;border-bottom:none;}
.corner-tr{top:8px;right:8px;border-left:none;border-bottom:none;}
.corner-bl{bottom:8px;left:8px;border-right:none;border-top:none;}
.corner-br{bottom:8px;right:8px;border-left:none;border-top:none;}
.qr-label{color:rgba(255,255,255,0.8);font-size:10px;letter-spacing:2px;margin-bottom:10px;font-weight:700;text-transform:uppercase;}
.qr-box{
  width:100px;height:100px;background:#fff;border-radius:6px;
  display:flex;align-items:center;justify-content:center;
  margin-bottom:14px;overflow:hidden;
}
.qr-box img{width:90px;height:90px;}
.stub-fields{display:flex;gap:20px;}
.stub-field{text-align:center;}
.stub-field .lbl{color:rgba(255,255,255,0.65);font-size:10px;letter-spacing:2px;text-transform:uppercase;margin-bottom:4px;}
.stub-field .val{color:#fff;font-size:18px;font-weight:900;letter-spacing:1px;}

/* ── Info cards below ticket ── */
.info-cards{
  display:flex;gap:16px;margin-top:28px;width:820px;max-width:100%;
  flex-wrap:wrap;justify-content:center;
}
.info-card{
  background:rgba(255,255,255,0.8);backdrop-filter:blur(12px);
  border:1px solid rgba(167,139,250,0.3);border-radius:10px;
  padding:14px 20px;flex:1;min-width:180px;
}
.card-lbl{font-size:11px;color:#8b5cf6;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:5px;}
.card-val{font-size:14px;font-weight:600;color:#111827;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}

/* ── Print styles ── */
@media print {
  .action-bar,.no-print{display:none!important;}
  .success-badge,.page-title,.page-sub,.info-cards{display:none!important;}

  body{
    background:#f5f3ff!important;
    -webkit-print-color-adjust:exact!important;
    print-color-adjust:exact!important;
    color-adjust:exact!important;
    margin:0!important;padding:0!important;
  }

  .page-content{
    display:flex!important;
    align-items:center!important;
    justify-content:center!important;
    min-height:100vh!important;
    padding:0!important;
  }

  .ticket-wrapper{
    width:780px!important;
    max-width:100%!important;
  }

  .ticket-outer{
    box-shadow:0 8px 32px rgba(106,61,232,0.3)!important;
    width:780px!important;
    height:276px!important;
    -webkit-print-color-adjust:exact!important;
    print-color-adjust:exact!important;
    color-adjust:exact!important;
  }

  .strip-left{
    background:#7c55e8!important;
    -webkit-print-color-adjust:exact!important;
    print-color-adjust:exact!important;
  }

  .main-body{
    background:linear-gradient(135deg,#7B52E8 0%,#9B7BF0 55%,#8A6CE0 100%)!important;
    -webkit-print-color-adjust:exact!important;
    print-color-adjust:exact!important;
  }

  .stub-right{
    background:#6a3de8!important;
    -webkit-print-color-adjust:exact!important;
    print-color-adjust:exact!important;
  }

  .ribbon{
    -webkit-print-color-adjust:exact!important;
    print-color-adjust:exact!important;
  }

  .punch{
    background:#ede9fe!important;
    -webkit-print-color-adjust:exact!important;
    print-color-adjust:exact!important;
  }
}

/* Ticket number badge */
.ticket-num{
  color:#fff;font-size:18px;font-weight:900;letter-spacing:4px;
  text-align:center;margin-bottom:12px;
  text-shadow:0 1px 4px rgba(0,0,0,0.2);
}
/* QR download mini-buttons */
.qr-download-btns{display:flex;gap:8px;justify-content:center;}
.qr-dl-btn{
  display:inline-flex;align-items:center;gap:5px;
  font-family:'Inter',sans-serif;font-size:11px;font-weight:700;
  color:#fff;background:rgba(255,255,255,0.18);
  border:1.5px solid rgba(255,255,255,0.35);
  border-radius:6px;padding:6px 10px;cursor:pointer;
  transition:background .15s;
}
.qr-dl-btn:hover{background:rgba(255,255,255,0.28);}

@media(max-width:640px){
  .action-bar{
    flex-direction:column; gap:16px; padding:16px 20px; align-items:stretch;
  }
  .bar-left{
    width:100%; justify-content:center; text-align:center;
  }
  .bar-logo{margin-right:10px;}
  .bar-actions{
    width:100%; display:grid; grid-template-columns:1fr 1fr; gap:12px;
  }
  .btn{justify-content:center; padding:12px; font-size:13px;}
  
  .page-content{padding-top:24px;}
}

@media(max-width:860px){
  .ticket-wrapper{width:100%; padding:0 20px;}
  .ticket-outer{
    width:100%!important;
    max-width:360px; /* Prevent it from being too wide on tablets, keep it card-like */
    margin:0 auto;
    height:auto!important;
    min-height:auto!important;
    flex-direction:column!important;
    border-radius:16px;
  }
  


  /* Top strip (was left) */
  .strip-left{
    width:100%;
    height:auto;
    flex-direction:row;
    padding:16px 20px;
    justify-content:space-between;
    align-items:center;
    border-right:none;
    border-bottom:2px dashed rgba(255,255,255,0.3);
  }
  /* Hide website URL on mobile (too long) */
  .strip-left > div:nth-child(3) { display:none; }
  
  .rotated{
    writing-mode:horizontal-tb;
    transform:none;
    font-size:14px;
    letter-spacing:2px;
  }
  .strip-left > div:nth-child(2) {
    display:flex; gap:16px;
  }
  .strip-field{margin-top:0!important;}
  .strip-field-val{font-size:12px;}

  /* Main body */
  .main-body{
    padding:24px 20px;
    min-height:auto;
  }
  /* Reduce title size to fit better */
  .ticket-title{
    font-size:24px; 
    line-height:1.2;
    margin-bottom:12px; 
    letter-spacing:2px;
    max-width:240px; /* Prevent it hitting the ribbon */
  }
  .passenger-name{
    font-size:15px; 
    margin-bottom:20px;
    font-weight:700;
    text-shadow:0 1px 3px rgba(0,0,0,0.1);
  }
  .info-bar{justify-content:space-between; gap:12px;}
  .venues{margin-top:16px;}
  
  /* Stub (Bottom) - Forced Vertical Stack */
  .stub-right{
    width:100%;
    height:auto;
    flex-direction:column!important; /* Stack vertically: QR -> ID -> Buttons */
    padding:24px 20px;
    border-left:none;
    border-top:2px dashed rgba(255,255,255,0.3);
    justify-content:center;
    align-items:center;
    gap:16px;
  }
  .qr-box{
    width:140px; height:140px; /* Larger QR on mobile */
    margin-bottom:0;
    background:#fff;
    padding:8px;
    border-radius:12px;
  }
  .qr-box img{
    width:100%; height:100%;
  }
  .qr-label{display:block; margin-bottom:4px; font-size:10px; letter-spacing:1px; opacity:0.8;}
  .ticket-num{
    font-size:24px; margin-bottom:0; text-align:center;
  }
  .qr-download-btns{
    flex-direction:row; gap:12px; /* Side-by-side buttons below ID */
  }
  .stub-fields{display:none;}
  
  .punch{display:none;}
  .info-cards{width:100%; padding:0 20px;}
  .info-card{width:100%; margin-bottom:12px;}
}
</style>
</head>
<body>

<!-- Action bar (hidden on print) -->
<div class="action-bar">
  <div class="bar-left">
    <div class="bar-logo">
      <svg viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
    </div>
    <div>
      <div class="bar-title">Lycoming Aviation Academy</div>
      <div class="bar-sub">Aviation Seminar 2026 — Boarding Pass</div>
    </div>
  </div>
  <div class="bar-actions">
    <button class="btn btn-outline" onclick="downloadTicketImage()">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
      Save Image
    </button>
    <button class="btn btn-primary" onclick="printTicket()">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      PDF / Print
    </button>
  </div>
</div>

<!-- Page content -->
<div class="page-content">

  <div class="success-badge">
    <svg viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
    Registration Confirmed
  </div>

  <h1 class="page-title">Your Boarding Pass</h1>
  <p class="page-sub">Present this ticket at the entrance on event day.</p>

  <!-- ─── Ticket ─── -->
  <div class="ticket-wrapper">
    <div class="ticket-outer">

      <!-- Left strip -->
      <div class="strip-left">
        <div class="rotated">ADMIT ONE</div>
        <div style="text-align:center;">
          <div class="strip-field">GATE</div>
          <div class="strip-field-val"><?php echo htmlspecialchars($t_gate); ?></div>
          <div class="strip-field" style="margin-top:10px;">ROW</div>
          <div class="strip-field-val"><?php echo htmlspecialchars($t_row); ?></div>
          <div class="strip-field" style="margin-top:10px;">SEAT</div>
          <div class="strip-field-val"><?php echo htmlspecialchars($t_seat); ?></div>
        </div>
        <div class="rotated" style="font-size:8px;letter-spacing:2px;opacity:0.55;">LYCOMINGAVIATION.COM</div>
      </div>

      <!-- Main body -->
      <div class="main-body">

        <!-- World map watermark SVG -->
        <svg class="world-map" viewBox="0 0 500 280" xmlns="http://www.w3.org/2000/svg">
          <path d="M60,80 C70,60 90,55 110,60 C130,65 140,80 135,100 C130,120 110,130 90,125 C70,120 55,110 60,80Z" fill="white"/>
          <path d="M115,95 C125,75 145,70 170,72 C195,74 210,90 205,110 C200,130 180,140 155,138 C130,136 108,115 115,95Z" fill="white"/>
          <path d="M200,60 C215,40 245,38 265,50 C285,62 290,85 275,100 C260,115 235,118 215,105 C195,92 188,78 200,60Z" fill="white"/>
          <path d="M270,70 C285,50 315,48 335,62 C355,76 358,100 342,115 C326,130 298,132 280,118 C262,104 257,88 270,70Z" fill="white"/>
          <path d="M340,90 C355,72 380,70 398,84 C416,98 418,122 402,136 C386,150 360,150 344,136 C328,122 327,106 340,90Z" fill="white"/>
          <path d="M120,155 C132,138 152,135 168,146 C184,157 186,178 172,190 C158,202 136,202 122,190 C108,178 110,170 120,155Z" fill="white"/>
          <path d="M210,145 C225,128 248,126 265,138 C282,150 283,174 267,186 C251,198 228,197 213,184 C198,171 197,160 210,145Z" fill="white"/>
          <path d="M310,130 C325,115 348,114 364,126 C380,138 380,160 365,172 C350,184 328,183 314,170 C300,157 297,143 310,130Z" fill="white"/>
          <path d="M390,115 C402,100 422,100 435,112 C448,124 447,144 434,154 C421,164 402,162 391,150 C380,138 380,128 390,115Z" fill="white"/>
          <!-- Mountains (decorative triangles) -->
          <polygon points="240,220 270,170 300,220" fill="white" opacity="0.5"/>
          <polygon points="270,220 305,155 340,220" fill="white" opacity="0.4"/>
        </svg>

        <!-- Ribbon / pennant -->
        <div class="ribbon">
          <div class="ribbon-bird">
            <svg viewBox="0 0 40 20" fill="white">
              <path d="M20 10 Q10 2 0 6 Q10 10 20 10Z"/>
              <path d="M20 10 Q30 2 40 6 Q30 10 20 10Z"/>
              <path d="M20 10 Q15 14 14 18 Q17 14 20 12 Q23 14 26 18 Q25 14 20 10Z"/>
            </svg>
          </div>
        </div>

        <!-- Org name -->
        <div class="org-name">
          <div class="org-icon">
            <svg viewBox="0 0 20 20" fill="white" width="14" height="14"><path d="M10 2L3 8v10h5v-6h4v6h5V8z"/></svg>
          </div>
<?php echo htmlspecialchars($t_org); ?>
        </div>

        <!-- Title -->
        <div class="ticket-title">EVENT BOARDING PASS</div>

        <!-- Passenger -->
        <div class="passenger-name">
          <span>PASSENGER:</span><?php echo htmlspecialchars($t_name); ?>
        </div>

        <!-- Date / Time -->
        <div class="info-bar">
          <div class="info-item">
            <div class="lbl">DATE</div>
            <div class="val"><?php echo htmlspecialchars($t_date); ?></div>
          </div>
          <div class="info-sep"></div>
          <div class="info-item">
            <div class="lbl">TIME</div>
            <div class="val"><?php echo htmlspecialchars($t_time); ?></div>
          </div>
        </div>

        <!-- Venue -->
        <div class="venue-bar">
          <div class="lbl">VENUE</div>
          <div class="val">AT <?php echo htmlspecialchars($t_venue); ?></div>
        </div>

      </div>

      <!-- Right stub -->
      <div class="stub-right">
        <div class="punch punch-top"></div>
        <div class="punch punch-bot"></div>
        <div class="corner corner-tl"></div>
        <div class="corner corner-tr"></div>
        <div class="corner corner-bl"></div>
        <div class="corner corner-br"></div>

        <div class="qr-label">SCAN HERE</div>
        <div class="qr-box">
          <img id="qr-img"
               src="<?php echo htmlspecialchars($qr_img_url); ?>"
               alt="QR Code" width="100" height="100" loading="lazy"
               crossorigin="anonymous">
        </div>

        <!-- Ticket number badge -->
        <div class="ticket-num"><?php echo htmlspecialchars($t_ticket_num); ?></div>

        <!-- QR download buttons (hidden on print) -->
        <div class="qr-download-btns no-print">
          <button class="qr-dl-btn" onclick="downloadQRImage()" title="Download QR as Image">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            PNG
          </button>
          <button class="qr-dl-btn" onclick="printTicket()" title="Download as PDF">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            PDF
          </button>
        </div>
      </div>

    </div><!-- /ticket-outer -->
  </div><!-- /ticket-wrapper -->

  <!-- Info cards -->
  <div class="info-cards">
    <div class="info-card">
      <div class="card-lbl">Passenger</div>
      <div class="card-val"><?php echo htmlspecialchars($t_name); ?></div>
    </div>
    <div class="info-card">
      <div class="card-lbl">Reg. ID</div>
      <div class="card-val">#<?php echo $t_reg_id; ?></div>
    </div>
    <div class="info-card">
      <div class="card-lbl">Flight</div>
      <div class="card-val"><?php echo htmlspecialchars($t_flight); ?></div>
    </div>
    <div class="info-card">
      <div class="card-lbl">Payment ID</div>
      <div class="card-val" title="<?php echo htmlspecialchars($t_pay_id); ?>"><?php echo htmlspecialchars(strlen($t_pay_id) > 18 ? substr($t_pay_id, 0, 18) . '…' : $t_pay_id); ?></div>
    </div>
    <div class="info-card">
      <div class="card-lbl">Contact</div>
      <div class="card-val"><?php echo htmlspecialchars($t_contact); ?></div>
    </div>
  </div>

</div><!-- /page-content -->

<script>
function printTicket() {
  window.print();
}

function downloadQRImage() {
  var img = document.getElementById('qr-img');
  var canvas = document.createElement('canvas');
  canvas.width  = 200;
  canvas.height = 200;
  var ctx = canvas.getContext('2d');
  ctx.fillStyle = '#ffffff';
  ctx.fillRect(0, 0, 200, 200);

  // Draw QR via a fresh Image with crossOrigin
  var tmpImg = new Image();
  tmpImg.crossOrigin = 'anonymous';
  // Use a CORS-friendly QR endpoint
  tmpImg.src = '<?php echo htmlspecialchars("https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . $qr_data . "&bgcolor=ffffff&color=5b21b6&qzone=1"); ?>';
  tmpImg.onload = function() {
    ctx.drawImage(tmpImg, 10, 10, 180, 180);
    var link = document.createElement('a');
    link.download = '<?php echo htmlspecialchars($t_ticket_num); ?>_QR.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
  };
  tmpImg.onerror = function() {
    // Fallback: open QR image in new tab for manual save
    window.open(img.src, '_blank');
  };
}

function downloadTicketImage() {
  const ticket = document.querySelector('.ticket-outer');
  if (!ticket) return;

  // Use html2canvas to capture the ticket element
  html2canvas(ticket, {
    scale: 2, // Check for high resolution
    backgroundColor: null, // Transparent background if possible, or use computed
    useCORS: true, // For remote images (QR, etc)
    logging: false
  }).then(canvas => {
    const link = document.createElement('a');
    link.download = 'BoardingPass_<?php echo $t_reg_id; ?>.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
  });
}
</script>
</body>
</html>
