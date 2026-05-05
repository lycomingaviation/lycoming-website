<?php
/**
 * seminarPaymentStatusUpdate.php
 * Admin API: Manually update payment_status for a seminar registration.
 * Body: { "id": 5, "payment_status": "paid" }   (paid | pending | failed)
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

error_reporting(E_ALL ^ E_NOTICE);

try {
    if (!$response_auth->success) { exit(); }

    global $database;

    $input  = json_decode(file_get_contents("php://input"), true);
    $id     = isset($input['id'])             ? (int)$input['id']                : 0;
    $status = isset($input['payment_status']) ? trim($input['payment_status'])   : '';

    $allowed = ['paid', 'pending', 'failed'];
    if ($id <= 0 || !in_array($status, $allowed, true)) {
        echo json_encode(['success' => false, 'error' => 'Invalid parameters.']);
        exit;
    }

    $tbl    = TBL_SEMINAR_REGISTRATION;
    $safeS  = $database->escape_value($status);
    $result = $database->query("UPDATE `$tbl` SET `payment_status` = '$safeS' WHERE `id` = $id");

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Payment status updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Update failed.']);
    }

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage(), 'success' => false]);
}
