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
    $response = new stdClass();
    $data = json_decode(file_get_contents("php://input"));

    $page       = isset($data->page) ? (int)$data->page : 1;
    $limit      = isset($data->limit) ? (int)$data->limit : 10;
    $searchTerm = isset($data->searchTerm) ? $database->escape_value($data->searchTerm) : '';

    // Calculate the offset
    $offset = ($page - 1) * $limit;

    $searchCondition = '';
    if (!empty($searchTerm)) {
        $searchCondition = " AND (
            g.title LIKE '%$searchTerm%' OR
            e.uploadType LIKE '%$searchTerm%' OR
            e.eventName LIKE '%$searchTerm%'
        )";
    }

    // Fetch main data
    $sql = "
        SELECT g.id AS galleryId, g.title, g.eventid, e.eventName, e.uploadType
        FROM `tbl_gallery` g
        INNER JOIN tbl_event e ON e.id = g.eventid
        WHERE 1 = 1
        $searchCondition
        ORDER BY g.id DESC
        LIMIT $limit OFFSET $offset
    ";
    $qry = $database->query($sql);

    $master = array();
    if ($qry) {
        while ($row = $database->fetch_array($qry)) {
            $galleryId = $row['galleryId'];

            // Get attachments
            $attachments = pers::get_attachement_gallery($galleryId);

            // Get links
            $linkarr = array(); // reset for each gallery
            $sql1 = "SELECT id, galleryId, link FROM `tbl_gallery_link` WHERE galleryId = '$galleryId' ORDER BY id DESC";
            $qry1 = $database->query($sql1);
            while ($row1 = $database->fetch_array($qry1)) {
                $linkarr[] = [
                    'id'        => $row1['id'],
                    'galleryId' => $row1['galleryId'],
                    'linkName'      => $row1['link']
                ];
            }

            $master[] = [
                'id'          => $galleryId,
                'title'       => $row['title'],
                'eventId'     => $row['eventid'],
                'eventName'   => $row['eventName'],
                'uploadType'  => $row['uploadType'],
                'attachments' => $attachments,
                'link'        => $linkarr,
            ];
        }

        // Get total count
        $sqltotal = "
            SELECT COUNT(g.id) AS totalCount
            FROM `tbl_gallery` g
            INNER JOIN tbl_event e ON e.id = g.eventid
            WHERE 1 = 1
            $searchCondition
        ";
        $totalSqlResult = $database->query($sqltotal);
        $totalrow = $database->fetch_array($totalSqlResult);
        $total_records = $totalrow['totalCount'];

        echo json_encode([
            "data"       => $master,
            "success"    => true,
            "totalCount" => $total_records,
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