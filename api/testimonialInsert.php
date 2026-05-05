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

    if (empty($data->title) || empty($data->description) ) {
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

    $name = $data->title;
    $role = $data->role;
    $description = $data->description;
    $starCount = $data->starCount;
    $gender = $data->gender;
    $attachmentName = $data->attachment;

    $attachmentName = null;
  if (isset($data->attachment[0])) {
    $attachments = $data->attachment[0];
    if (!empty($attachments->imageData)) {
        $attachmentName = pers::attachmentDetails($attachments->imageData, $attachments->imageType);

        if (!$attachmentName) {
            throw new Exception('Failed to add image attachment.');
        }
    }
}

    $sql = "INSERT INTO `" . TBL_TESTIMONIAL . "` (`name`, `role`,`description`, `imageName`) 
                    VALUES ('$name', '$role', '$description', '$attachmentName')";
    $result = $database->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to add Testimonial.', 'success' => false, 'Status' => 500]);
        exit();
    }
    echo json_encode(['message' => 'Testimonial Added Successfully.', 'success' => true, 'Status' => 200]);
} catch (Exception $e) {
    echo json_encode([
        'error' => 'Something went wrong. Please try again later.',
        'success' => false,
        'Status' => 500,
        'exception' => $e->getMessage()
    ]);
}