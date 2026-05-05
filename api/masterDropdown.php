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


    // Fetch all master from the table
    $sql = "SELECT `id`,`masterName` FROM `" . TBL_MASTER_CATEGORY . "` WHERE status = 'Active'";
    $qry = $database->query($sql);
    $master = array();


    if ($qry) {
        while ($row = $database->fetch_array($qry)) {
            $master[] = [
                'value' => $row['id'],
                'label' => $row['masterName']
            ];
        }

        echo json_encode(
            [
                "data" => $master
            ]
        );
    } else {
        echo json_encode([
            'error' => 'Failed to retrieve master.',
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