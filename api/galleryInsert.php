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

    if (empty($data->title)) {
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

    $title      = $database->escape_value($data->title);
    $keyword    = $database->escape_value($data->keyword);
    $eventId = $data->eventId;


   $sql = "INSERT INTO `" . TBL_GALLERY . "` (`title`,`keyword`, `eventId`) 
                    VALUES ('$title', '$keyword', '$eventId')";
    $result = $database->query($sql);
    $galleryInsertId = $database->insert_id();

    if ($result) {
        if (!empty($data->attachment)) {
            foreach ($data->attachment as $attachments) {
                $attachmentName = pers::attachmentDetails($attachments->imageData, $attachments->imageType);
                if ($attachmentName) {
                    $sqlAttachementContent = "INSERT INTO `" . TBL_GALLERY_ATTACHEMENT . "` (`galleryIdfk`, `imageName`) 
                              VALUES ('$galleryInsertId', '$attachmentName')";
                    $resultAttachemeentContent = $database->query($sqlAttachementContent);

                    if (!$resultAttachemeentContent) {
                        $database->rollback();
                        http_response_code(500);
                        echo json_encode(['error' => 'Failed to add Images.', 'success' => false, 'Status' => 500]);
                        exit();
                    }
                }
            }
        }

     if (!empty($data->link)) {
    foreach ($data->link as $link) {
        $linkName = $database->escape_value($link->linkName);
        $eventId  = $database->escape_value($eventId); // Ensure eventId is escaped
        
        $sqlAttachmentContentLink = "
            INSERT INTO `tbl_gallery_link` (`galleryId`, `link`) 
            VALUES ('$galleryInsertId', '$linkName')
        ";
        
        $resultAttachmentContentLink = $database->query($sqlAttachmentContentLink);
    }
}

        echo json_encode(['message' => 'Gallery Created Successfully.', 'success' => true, 'Status' => 200]);
    } else {
        echo json_encode(['error' => 'Failed to Create Gallery.', 'success' => false, 'Status' => 500]);
        exit();
    }
} catch (Exception $e) {
    echo json_encode([
        'error' => 'Something went wrong. Please try again later.',
        'success' => false,
        'Status' => 500,
        'exception' => $e->getMessage()
    ]);
}