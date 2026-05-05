<?php

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With, Access-Control-Allow-Origin');

include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/tables.config.php';
include_once 'assets/libs/class.commen.php';
include_once 'assets/libs/auth.php';

error_reporting(E_ALL ^ E_NOTICE);


try {
    // Validate JWT before proceeding
    if (!$response_auth->success) {
        exit();
    }

    global $database, $db;

    // Read JSON input
    $input = json_decode(file_get_contents("php://input"), true);

    $page = isset($input['page']) ? (int)$input['page'] : 1;
    $limit = isset($input['limit']) ? (int)$input['limit'] : 10;
    $searchTerm = isset($input['searchTerm']) ? trim($input['searchTerm']) : '';
 $fromDate = isset($input['fromDate']) ? trim($input['fromDate']) : '';
    $toDate = isset($input['toDate']) ? trim($input['toDate']) : '';
    $offset = ($page - 1) * $limit;

    // Base query
   
    if ($searchTerm !== '') {
        $searchTermEscaped = $database->escape_value("%" . $searchTerm . "%");
        $where = "AND  `name` LIKE '$searchTermEscaped' OR `email` LIKE '$searchTermEscaped' OR `phoneNumber` LIKE '$searchTermEscaped' OR `message` LIKE '$searchTermEscaped'";
    }

    if ($fromDate !== '' && $toDate !== '') {
        $where .= " AND date(`createdDate`) BETWEEN '$fromDate' AND '$toDate'";
    }

    // Get total count for pagination
    $countSql = "SELECT COUNT(*) as totalCount FROM `" . TBL_CONTACT . "` where 1=1 $where";
    $countQry = $database->query($countSql);
    $totalCount = ($countQry) ? (int)$database->fetch_array($countQry)['totalCount'] : 0;

    // Fetch paginated data
    $sql = "SELECT * FROM `" . TBL_CONTACT . "`where 1=1  $where ORDER BY `id` DESC LIMIT $offset, $limit";
    $qry = $database->query($sql);
    $master = array();

    if ($qry) {
        while ($row = $database->fetch_array($qry)) {
            $master[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'email' => $row['email'],
                'phoneNumber' => $row['phoneNumber'],
                'message' => $row['message'],
                'createdDate' => date('d-m-y', strtotime($row['createdDate']))

            ];
        }

        echo json_encode([
            "data" => $master,
            "totalCount" => $totalCount,
            "success" => true
        ]);
    } else {
        echo json_encode([
            'error' => 'Failed to retrieve contacts.',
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