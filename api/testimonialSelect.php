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


    $id = $data->id;

    $page = isset($data->page) ? (int)$data->page : 1;
    $limit = isset($data->limit) ? (int)$data->limit : 10;
    $searchTerm = isset($data->searchTerm) ? $database->escape_value($data->searchTerm) : '';
    
      // Calculate the offset
    $offset = ($page - 1) * $limit;

    $searchCondition = '';
    if (!empty($searchTerm)) {
        $searchCondition = " AND (
               name LIKE '%$searchTerm%' OR
               role LIKE '%$searchTerm%' OR
               description LIKE '%$searchTerm%')";
    }
    
    // Fetch all master from the table
    $sql = "SELECT * FROM `" . TBL_TESTIMONIAL . "` WHERE 1 = 1  $searchCondition order by id desc LIMIT $limit OFFSET $offset";
    $qry = $database->query($sql);
    $master = array();


    if ($qry) {
        while ($row = $database->fetch_array($qry)) {
            $master[] = [
                'id' => $row['id'],
                'title' => $row['name'],
                'role' => $row['role'],
                //  'gender' => $row['gender'],
                'description' => $row['description'],
                'image' =>  !empty($row['imageName'])?IMAGE_BASE_PATH .$row['imageName']:"",
                // 'starCount' => $row['starCount']
            ];
        }
        
         $totalSql = "SELECT count(id) AS totalCount FROM `" . TBL_TESTIMONIAL . "` WHERE 1 = 1 $searchCondition ";

        // Get the total number of records for pagination

        $totalSqlResult = $database->query($totalSql);
        $totalrow = $database->fetch_array($totalSqlResult);

        $total_records = $totalrow['totalCount'];


        echo json_encode(
            [
                "data" => $master,
                "success" => true,
                'totalCount' => $total_records,
            ]
        );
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
        'exception' => $e->getMessage() // Optional: Include the exception message for debugging
    ]);
}