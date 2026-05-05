<?php
/**
 * API: Admin manual check-in / check-out override.
 * Body: { "id": 15, "entry_status": "arrived" }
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
    $id     = isset($input['id'])           ? (int)$input['id']                    : 0;
    $status = isset($input['entry_status']) ? trim($input['entry_status'])          : '';

    if ($id <= 0 || !in_array($status, ['arrived', 'not_arrived'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid parameters.']);
        exit;
    }

    $tbl  = TBL_SEMINAR_REGISTRATION;
    $time = $status === 'arrived' ? ", entry_time = '" . date('Y-m-d H:i:s') . "'" : ", entry_time = NULL";
    $qry  = $database->query("UPDATE `$tbl` SET entry_status = '$status' $time WHERE id = $id");

    if ($qry) {
        echo json_encode(['success' => true, 'message' => 'Status updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Update failed.']);
    }

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage(), 'success' => false]);
}
