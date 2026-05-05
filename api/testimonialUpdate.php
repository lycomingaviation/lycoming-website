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

    $id = $data->id;
    $name = $data->title;
    $role = $data->role;
    $description = $data->description;
    $starCount = $data->starCount;
    $gender = $data->gender;
    $deleteId = $data->deleteId;



    // Check if testimonial exists
    $sel_check = "SELECT count(id) as count FROM `" . TBL_TESTIMONIAL . "` WHERE id = '$id'";
    $sel_result = $database->query($sel_check);
    $row = $database->fetch_array($sel_result);
    $count = $row['count'];

    if(!empty($deleteId)) {
        // Delete testimonial
        foreach($deleteId as $id) {
            $delete_sql = "SELECT imageName FROM `" . TBL_TESTIMONIAL . "` WHERE id = '$id'";
            $delete_result = $database->query($delete_sql);
            $delete_row = $database->fetch_array($delete_result);

            if (!empty($delete_row['imageName'])) {
                // Delete the image file from the server
                $imagePath = 'uploads/' . $delete_row['imageName'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
        }
         $delete_sql = "UPDATE  `" . TBL_TESTIMONIAL . "` SET imageName = ''  WHERE id = '$id'";
        $delete_result = $database->query($delete_sql);

        if (!$delete_result) {
           
            throw new Exception("Failed to delete testimonial.");
                    exit();

        }
    }

    if ($count == 1) {
        $addAttachment = ""; // Default

        if (isset($data->attachment[0])) {
            $attachment = $data->attachment[0];

            // Handle both delete and update logic
            if ($attachment->deleteStatus && $attachment->updateStatus) {
                if (!empty($attachment->imageData)) {
                    $attachmentName = pers::attachmentDetails($attachment->imageData, $attachment->imageType);
                    if (!$attachmentName) {
                        throw new Exception('Failed to add attachment.');
                    }
                    $addAttachment = ", `imageName` = '$attachmentName'";
                } else {
                    $addAttachment = ", `imageName` = NULL";
                }
            } elseif ($attachment->deleteStatus) {
                $addAttachment = ", `imageName` = NULL";
            } elseif ($attachment->updateStatus) {
                if (!empty($attachment->imageData)) {
                    $attachmentName = pers::attachmentDetails($attachment->imageData, $attachment->imageType);
                    if (!$attachmentName) {
                        throw new Exception('Failed to add attachment.');
                    }
                    $addAttachment = ", `imageName` = '$attachmentName'";
                }
            }
        }

        // Update query
        $sql = "UPDATE `" . TBL_TESTIMONIAL . "` 
                SET `name` = '$name', 
                    `role` = '$role', 
                    `description` = '$description', 
                    `starCount` = '$starCount',
                    `gender` = '$gender'
                    $addAttachment
                WHERE id = '$id'";

        $result = $database->query($sql);

        if ($result) {
            echo json_encode([
                'message' => 'Testimonial Updated Successfully.',
                'success' => true,
                'Status' => 200
            ]);
        } else {
            throw new Exception("Failed to update testimonial.");
        }
    } else {
        echo json_encode([
            'error' => 'Testimonial does not exist.',
            'success' => false,
            'Status' => 400
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'error' => 'Something went wrong. Please try again later.',
        'success' => false,
        'Status' => 500,
        'exception' => $e->getMessage()
    ]);
}