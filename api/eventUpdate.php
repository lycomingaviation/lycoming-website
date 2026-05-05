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
include_once 'assets/libs/auth.php'; // Include auth for JWT validation


try {
    // Validate JWT before proceeding
    if (!isset($response_auth) || !$response_auth->success) {
        http_response_code(401); // Unauthorized
        echo json_encode([
            'error' => 'Unauthorized access.',
            'success' => false,
            'Status' => 401
        ]);
        exit();
    }

    $userId = $response_auth->userData->id;
    $data = json_decode(file_get_contents("php://input"));

    if (empty($data->id)) {
        http_response_code(400); // Bad Request
        echo json_encode([
            'error' => 'Required Field is Empty.',
            'success' => false,
            'Status' => 400
        ]);
        exit();
    }

    global $database, $db;

    $id = $database->escape_value($data->id);
     $eventName = $data->eventName;
    $uploadType = $data->uploadType;

    // Check if the Event already exists (excluding current ID)
    $sel_check = "SELECT COUNT(id) AS count FROM `tbl_event` WHERE eventName = '$eventName' AND id != '$id'";
    $sel_result = $database->query($sel_check);
    $row = $database->fetch_array($sel_result);
    $count = $row['count'];

    if ($count == 0) {


        // Update Event query
        $sql = "UPDATE `tbl_event` 
                SET `eventName` = '$eventName', 
                    `uploadType` = '$uploadType'
                WHERE id = '$id'";

        $result = $database->query($sql);

        if ($result) {
            echo json_encode([
                'message' => 'Event updated successfully.',
                'success' => true,
                'Status' => 200
            ]);
        } else {
            echo json_encode([
                'error' => 'Failed to update Event.',
                'success' => false,
                'Status' => 500
            ]);
        }

    } else {
        echo json_encode([
            'error' => 'Event already exists.',
            'success' => false,
            'Status' => 400
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'error' => 'Something went wrong. Please try again later.',
        'success' => false,
        'Status' => 500,
        'exception' => $e->getMessage() // Optional for debugging
    ]);
}