<?php

error_reporting(E_ALL ^ E_NOTICE);
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With, Access-Control-Allow-Origin');

include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/tables.config.php';
include_once 'assets/libs/class.commen.php';
include_once 'assets/libs/auth.php';

try {
    if (!isset($response_auth) || !$response_auth->success) {
        http_response_code(401);
        echo json_encode([
            'error' => 'Unauthorized access.',
            'success' => false,
            'Status' => 401
        ]);
        exit();
    }

    $userId = $response_auth->userData->id;
    $data = json_decode(file_get_contents("php://input"));

    if (empty($data->eventName)) {
        http_response_code(400);
        echo json_encode([
            'error' => 'Required Field is Empty.',
            'success' => false,
            'Status' => 400
        ]);
        exit();
    }

    global $database, $db;
    date_default_timezone_set('Asia/Kolkata');

    $eventName = $data->eventName;
    $uploadType = $data->uploadType;

    $checkSql = "SELECT COUNT(id) as count FROM `tbl_event` WHERE eventName = '$eventName'";
    $resultSql = $database->query($checkSql);
    $row = $database->fetch_array($resultSql);

    $count = $row['count'];

    if ($count > 0) {
        http_response_code(409); // Conflict
        echo json_encode([
            'error' => 'eventName name already exists.',
            'success' => false,
            'Status' => 409
        ]);
        exit();
    }

  
    $sql = "INSERT INTO `tbl_event` (`eventName`, `uploadType`) 
                    VALUES ('$eventName','$uploadType')";
    $result = $database->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to add event.', 'success' => false, 'Status' => 500]);
        exit();
    }
    echo json_encode(['message' => 'Event Added Successfully.', 'success' => true, 'Status' => 200]);
} catch (Exception $e) {
    echo json_encode([
        'error' => 'Something went wrong. Please try again later.',
        'success' => false,
        'Status' => 500,
        'exception' => $e->getMessage()
    ]);
}