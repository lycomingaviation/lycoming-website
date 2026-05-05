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

    $id = isset($data->id) ? $data->id : null;
    $searchTerm = isset($data->searchTerm) ? $database->escape_value($data->searchTerm) : '';

    $searchCondition = '';
    if (!empty($searchTerm)) {
        $searchCondition = " AND (
            name LIKE '%$searchTerm%' OR
            role LIKE '%$searchTerm%' OR
            description LIKE '%$searchTerm%')";
    }

    // Fetch all master from the table
    $sql = "SELECT * FROM `" . TBL_TESTIMONIAL . "` WHERE 1 = 1 $searchCondition ORDER BY id DESC";
    $qry = $database->query($sql);
    $master = array();

    if ($qry) {
        $i = 1;
        while ($row = $database->fetch_array($qry)) {
            $master[] = [
                'sno' => $i,
                'title' => $row['name'],
                'role' => $row['role'],
                'description' => $row['description'],
            ];
            $i++;
        }

        echo json_encode([
            "data" => $master,
            "success" => true,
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