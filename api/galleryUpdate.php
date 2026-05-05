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
            'error'   => 'Unauthorized access.',
            'success' => false,
            'Status'  => 401
        ]);
        exit();
    }

    $userId = $response_auth->userData->id;
    $data   = json_decode(file_get_contents("php://input"));

    if (empty($data->title) || empty($data->id)) {
        http_response_code(400);
        echo json_encode([
            'error'   => 'Required Field is Empty.',
            'success' => false,
            'Status'  => 400
        ]);
        exit();
    }

    global $database, $db;
    date_default_timezone_set('Asia/Kolkata');

    $galleryId = $data->id;
    $title     = $data->title;
    $eventId   = $data->eventId;

    // Update gallery title
    $sql    = "UPDATE `" . TBL_GALLERY . "` 
               SET `title` = '$title', `eventId` = '$eventId'  
               WHERE `id` = '$galleryId'";
    $result = $database->query($sql);

    if ($result) {
        // Insert new attachments
        if (!empty($data->attachment)) {
            foreach ($data->attachment as $attachments) {
                $updateStatus = $attachments->updateStatus;

                if ($updateStatus) {
                    $attachmentName = pers::attachmentDetails($attachments->imageData, $attachments->imageType);

                    if ($attachmentName) {
                        $sqlAttachmentContent = "INSERT INTO `" . TBL_GALLERY_ATTACHEMENT . "` (`galleryIdfk`, `imageName`) 
                                                 VALUES ('$galleryId', '$attachmentName')";
                        $resultAttachmentContent = $database->query($sqlAttachmentContent);

                        if (!$resultAttachmentContent) {
                            $database->rollback();
                            http_response_code(500);
                            echo json_encode([
                                'error'   => 'Failed to update Images.',
                                'success' => false,
                                'Status'  => 500
                            ]);
                            exit();
                        }
                    }
                }
            }
        }

        // Delete attachments
        if (!empty($data->deleteId)) {
            foreach ($data->deleteId as $deleteIds) {
                $del_id       = $database->escape_value($deleteIds);
                $sql_item_del = "DELETE FROM `" . TBL_GALLERY_ATTACHEMENT . "` WHERE id = '$del_id'";

                if (!$database->query($sql_item_del)) {
                    throw new Exception('Failed to Delete Image.');
                }
            }
        }

        $deleteLink = "DELETE FROM `tbl_gallery_link` WHERE galleryId = '$galleryId'";
        $database->query($deleteLink);

        // Insert/Update links
        if (!empty($data->link)) {
             
            foreach ($data->link as $link) {
                $linkName = $database->escape_value($link->linkName);

                $sqlLink = "INSERT INTO `tbl_gallery_link` (`galleryId`, `link`) 
                            VALUES ('$galleryId', '$linkName')";
                $database->query($sqlLink);
            }
        }

        echo json_encode([
            'message' => 'Gallery Updated Successfully.',
            'success' => true,
            'Status'  => 200
        ]);
    } else {
        echo json_encode([
            'error'   => 'Failed to Update Gallery.',
            'success' => false,
            'Status'  => 500
        ]);
        exit();
    }
} catch (Exception $e) {
    echo json_encode([
        'error'     => 'Something went wrong. Please try again later.',
        'success'   => false,
        'Status'    => 500,
        'exception' => $e->getMessage()
    ]);
}