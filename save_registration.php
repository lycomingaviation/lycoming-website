<?php
/**
 * save_registration.php
 * -------------------------------------------------------
 * Step 1 of 2 in the registration flow.
 * Called via AJAX when the user clicks "Submit" (BEFORE Razorpay opens).
 * Validates and saves all form data to the DB with payment_status = 'pending'.
 * Returns JSON { success: true, registration_id: X }
 * -------------------------------------------------------
 */
header('Content-Type: application/json');
error_reporting(E_ALL ^ E_NOTICE);

include_once 'api/assets/libs/class.database.php';
include_once 'api/assets/libs/functions.php';
include_once 'api/assets/libs/tables.config.php';
include_once 'api/assets/libs/db.config.php';

global $database, $db;

function esc_reg($db, $v) {
    return $db->escape_value(trim($v ?? ''));
}

// ── Required fields ──────────────────────────────────────
$name_capital    = trim($_POST['name_capital']    ?? '');
$email           = trim($_POST['email']           ?? '');
$qualification   = trim($_POST['qualification']   ?? '');
$contact_number  = trim($_POST['contact_number']  ?? '');
$location        = trim($_POST['location']        ?? '');
$in_12th         = trim($_POST['in_12th']         ?? '');
$looking_for     = trim($_POST['looking_for']     ?? '');
$previous_experience = trim($_POST['previous_experience'] ?? '');
$guest_relationship  = trim($_POST['guest_relationship']  ?? '');
$attended_2024_event = trim($_POST['attended_2024_event'] ?? '');

$how_know_arr = isset($_POST['how_know_event']) && is_array($_POST['how_know_event'])
    ? $_POST['how_know_event']
    : [];

// ── Validation ────────────────────────────────────────────
if (
    empty($name_capital) || empty($email) || empty($qualification) ||
    empty($contact_number) || empty($location) || empty($in_12th) ||
    empty($looking_for) || empty($previous_experience) ||
    empty($guest_relationship) || empty($attended_2024_event) ||
    empty($how_know_arr)
) {
    echo json_encode(['success' => false, 'error' => 'Please fill in all required fields.']);
    exit;
}

// ── Optional / numeric fields ─────────────────────────────
$cpl_knowledge_rating         = (int)($_POST['cpl_knowledge_rating']         ?? 0);
$cabin_crew_knowledge_rating  = (int)($_POST['cabin_crew_knowledge_rating']  ?? 0);
$ground_staff_knowledge_rating = (int)($_POST['ground_staff_knowledge_rating'] ?? 0);
$why_participate = trim($_POST['why_participate'] ?? '');

// ── Duplicate check (email OR contact_number already registered) ──
$tbl        = TBL_SEMINAR_REGISTRATION;
$safeEmail  = $database->escape_value($email);
$safePhone  = $database->escape_value($contact_number);

$dupCheck = $database->query(
    "SELECT id, email, contact_number FROM `{$tbl}`
     WHERE (`email` = '{$safeEmail}' OR `contact_number` = '{$safePhone}')
     AND `payment_status` = 'paid'
     LIMIT 1"
);
if ($dupCheck && $database->num_rows($dupCheck) > 0) {
    $dup = $database->fetch_assoc($dupCheck);
    $which = ($dup['email'] === $email && $dup['contact_number'] === $contact_number)
        ? 'email and mobile number'
        : ($dup['email'] === $email ? 'email address' : 'mobile number');
    echo json_encode([
        'success'    => false,
        'error_code' => 'duplicate',
        'error'      => "This {$which} is already registered for the Aviation Event 2026.",
        'which'      => $which,
    ]);
    exit;
}

// ── Escape for DB ─────────────────────────────────────────
$name_capital        = esc_reg($database, $name_capital);
$email               = esc_reg($database, $email);
$qualification       = esc_reg($database, $qualification);
$contact_number      = esc_reg($database, $contact_number);
$location            = esc_reg($database, $location);
$in_12th             = esc_reg($database, $in_12th);
$looking_for         = esc_reg($database, $looking_for);
$previous_experience = esc_reg($database, $previous_experience);
$guest_relationship  = esc_reg($database, $guest_relationship);
$attended_2024_event = esc_reg($database, $attended_2024_event);
$why_participate     = esc_reg($database, $why_participate);
$how_know_event      = $database->escape_value(implode(', ', array_map('trim', $how_know_arr)));

// ── Insert with payment_status = 'pending' ────────────────
$tbl = TBL_SEMINAR_REGISTRATION;
$sql = "INSERT INTO `{$tbl}` (
    `name_capital`, `email`, `qualification`, `contact_number`, `location`,
    `in_12th`, `looking_for`, `cpl_knowledge_rating`, `cabin_crew_knowledge_rating`,
    `ground_staff_knowledge_rating`, `why_participate`, `previous_experience`,
    `guest_relationship`, `how_know_event`, `attended_2024_event`,
    `payment_status`, `created_at`
) VALUES (
    '{$name_capital}', '{$email}', '{$qualification}', '{$contact_number}', '{$location}',
    '{$in_12th}', '{$looking_for}', {$cpl_knowledge_rating}, {$cabin_crew_knowledge_rating},
    {$ground_staff_knowledge_rating}, '{$why_participate}', '{$previous_experience}',
    '{$guest_relationship}', '{$how_know_event}', '{$attended_2024_event}',
    'pending', NOW()
)";

$result = $database->query($sql);

if ($result) {
    $registration_id = $database->insert_id();
    
    // ── Generate and store ticket_number immediately ──────
    $ticket_number = 'LY' . str_pad($registration_id, 3, '0', STR_PAD_LEFT);
    $safe_ticket   = $database->escape_value($ticket_number);
    $database->query("UPDATE `{$tbl}` SET `ticket_number` = '{$safe_ticket}' WHERE `id` = {$registration_id}");

    echo json_encode(['success' => true, 'registration_id' => (int)$registration_id]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error. Please try again.']);
}
exit;
