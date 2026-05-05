<?php
error_reporting(E_ALL ^ E_NOTICE);

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST, DELETE');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With, Access-Control-Allow-Origin');

include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/tables.config.php';
include_once 'assets/libs/class.commen.php';
include_once 'assets/libs/auth.php';



try {
    // Validate JWT
    if (!$response_auth->success) {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit();
    }

    global $database;

    $input = json_decode(file_get_contents("php://input"), true);

    if (!isset($input['id']) || empty($input['id'])) {
        echo json_encode(['success' => false, 'error' => 'Missing registration ID']);
        exit();
    }

    $registerId = (int)$input['id'];

    // Optional: Check if exists before delete
    $checkSql = "SELECT id FROM `" . TBL_REGISTER . "` WHERE id = $registerId";
    $checkQry = $database->query($checkSql);
    if ($database->num_rows($checkQry) === 0) {
        echo json_encode(['success' => false, 'error' => 'Record not found']);
        exit();
    }

    // Delete academy history first
    $deleteAcademySql = "DELETE FROM `tbl_academy` WHERE `registerId` = $registerId";
    $database->query($deleteAcademySql);

    // Delete registration
    $deleteRegisterSql = "DELETE FROM `" . TBL_REGISTER . "` WHERE `id` = $registerId";
    if ($database->query($deleteRegisterSql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Registration and related academy history deleted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to delete registration'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Something went wrong',
        'exception' => $e->getMessage()
    ]);
}