<?php

error_reporting(E_ALL ^ E_NOTICE);

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET, POST');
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

    global $database;

    $data = json_decode(file_get_contents("php://input"));

    $page = isset($data->page) ? (int)$data->page : 1;
    $limit = isset($data->limit) ? (int)$data->limit : 10;
    $searchTerm = isset($data->searchTerm) ? $database->escape_value($data->searchTerm) : '';

    // Calculate offset
    $offset = ($page - 1) * $limit;

    // Search condition
    $searchCondition = '';
    if (!empty($searchTerm)) {
        $searchCondition = " AND (
            eventName LIKE '%$searchTerm%' OR
            uploadType LIKE '%$searchTerm%'
        )";
    }

    // === Get total records count ===
    $countSql = "SELECT COUNT(*) as totalCount FROM `tbl_event` WHERE 1=1 $searchCondition";
    $countQry = $database->query($countSql);
    $total_records = 0;
    if ($countQry) {
        $countRow = $database->fetch_array($countQry);
        $total_records = (int)$countRow['totalCount'];
    }

    // === Get paginated data ===
    $sql = "SELECT * FROM `tbl_event` WHERE 1=1 $searchCondition ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $qry = $database->query($sql);

    $master = [];
    if ($qry) {
        while ($row = $database->fetch_array($qry)) {
            $master[] = [
                'id' => $row['id'],
                'eventName' => $row['eventName'],
                'uploadType' => $row['uploadType'],
            ];
        }

        echo json_encode([
            "data" => $master,
            "success" => true,
            'totalCount' => $total_records
        ]);
    } else {
        echo json_encode([
            'error' => 'Failed to retrieve List.',
            'success' => false,
            'Status' => 500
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