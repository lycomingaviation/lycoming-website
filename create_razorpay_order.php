<?php
/**
 * create_razorpay_order.php
 * -------------------------------------------------------
 * Step 2 of the registration flow.
 * Called via AJAX after save_registration.php succeeds.
 * Accepts registration_id in POST, creates a Razorpay order (Rs 299),
 * updates the DB record with razorpay_order_id, and returns order details.
 * -------------------------------------------------------
 */
header('Content-Type: application/json');
error_reporting(E_ALL ^ E_NOTICE);

if (!defined('BASE_URL')) {
    include_once __DIR__ . '/api/assets/libs/db.config.php';
}
include_once __DIR__ . '/api/assets/libs/class.database.php';
include_once __DIR__ . '/api/assets/libs/tables.config.php';

global $database;

$key_id     = defined('RAZORPAY_KEY_ID')     ? RAZORPAY_KEY_ID     : '';
$key_secret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
$amount     = defined('RAZORPAY_EVENT_FEE')  ? RAZORPAY_EVENT_FEE  : 29900; // Rs 299 in paise

if (empty($key_id) || empty($key_secret)) {
    echo json_encode(['success' => false, 'error' => 'Razorpay keys not configured.']);
    exit;
}

$registration_id = (int)($_POST['registration_id'] ?? 0);
if ($registration_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid registration ID.']);
    exit;
}

$receipt = 'evt_' . $registration_id . '_' . date('YmdHis');

$payload = [
    'amount'   => $amount,
    'currency' => 'INR',
    'receipt'  => $receipt,
];

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Basic ' . base64_encode($key_id . ':' . $key_secret),
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

if ($httpCode >= 200 && $httpCode < 300 && isset($data['id'])) {
    $order_id = $data['id'];

    // Store razorpay_order_id in the pending registration record
    $tbl          = TBL_SEMINAR_REGISTRATION;
    $safe_order   = $database->escape_value($order_id);
    $database->query("UPDATE `{$tbl}` SET `razorpay_order_id` = '{$safe_order}' WHERE `id` = {$registration_id}");

    echo json_encode([
        'success'  => true,
        'order_id' => $order_id,
        'amount'   => $amount,
        'key_id'   => $key_id,
    ]);
} else {
    $err = isset($data['error']['description']) ? $data['error']['description'] : 'Failed to create order';
    echo json_encode(['success' => false, 'error' => $err]);
}
