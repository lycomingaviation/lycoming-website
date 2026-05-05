<?php

error_reporting(E_ALL ^ E_NOTICE);

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization,X-Requested-With,Access-Control-Allow-Origin');

include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/tables.config.php';
include_once 'assets/libs/class.commen.php';
include_once 'assets/libs/auth.php';


try {
    // Validate JWT before proceeding
    if (!$response_auth->success) {
        exit();
    }

    global $database, $db;
    $data = json_decode(file_get_contents("php://input"));

    if (empty($data->id)) {
        http_response_code(400);
        echo json_encode([
            'error'   => 'Required Field is Empty.',
            'success' => false,
            'Status'  => 400
        ]);
        exit();
    }

    // Escape input
    $id = $database->escape_value($data->id);

    // Fetch gallery
    // $sql = "SELECT * FROM `" . TBL_GALLERY . "` WHERE id = '$id'";
    
        $sql = "
    SELECT g.id AS galleryId, 
           g.title, 
           g.eventid AS eventId, 
           e.eventName, 
           e.uploadType
    FROM `tbl_gallery` g
    INNER JOIN tbl_event e ON e.id = g.eventid
    WHERE g.id = '$id'
";

    $qry = $database->query($sql);
    $master = [];

    $limit = false;

    if ($qry) {
        while ($row = $database->fetch_array($qry)) {
            // Get attachments
                                    $galleryId = $row['galleryId'];

            $attachments = pers::get_attachement_gallery($galleryId);


            // Reset links array for each gallery
            $linkarr = [];

            // Fetch links for this gallery
            $sql1 = "SELECT id, galleryId, link 
                     FROM `tbl_gallery_link` 
                     WHERE galleryId = '$galleryId' 
                     ORDER BY id DESC";
            $qry1 = $database->query($sql1);

            

            while ($row1 = $database->fetch_array($qry1)) {
                $linkarr[] = [
                    'id'        => $row1['id'],
                    'galleryId' => $row1['galleryId'],
                    'linkName'      => $row1['link']
                ];
            }

            // Add to master array
            $master[] = [
                'id'           => $row['galleryId'],
                'title'        => $row['title'],
                'eventId'      => $row['eventId'],
                'attachements' => $attachments,
                'link'         => $linkarr,
            ];
        }

        echo json_encode([
            "data"    => $master,
            "success" => true
        ]);
    } else {
        echo json_encode([
            'error'   => 'Failed to retrieve master.',
            'success' => false,
            'Status'  => 500
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'error'     => 'Something went wrong. Please try again later.',
        'success'   => false,
        'Status'    => 500,
        'exception' => $e->getMessage()
    ]);
}