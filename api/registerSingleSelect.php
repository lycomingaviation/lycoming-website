<?php

error_reporting(E_ALL ^ E_NOTICE);

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With, Access-Control-Allow-Origin');

include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/tables.config.php';
include_once 'assets/libs/class.commen.php';
include_once 'assets/libs/auth.php';


try {
    // Validate JWT
    if (!$response_auth->success) {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit();
    }

    global $database;

    $input = json_decode(file_get_contents("php://input"), true);

    if (!isset($input['id']) || empty($input['id'])) {
        echo json_encode(['success' => false, 'error' => 'Missing registration ID']);
        exit();
    }

    $registerId = (int)$input['id'];

    // === 1. Fetch main registration record ===
    $sql = "SELECT * FROM `" . TBL_REGISTER . "` WHERE `id` = $registerId LIMIT 1";
    $qry = $database->query($sql);

    if (!$qry || $database->num_rows($qry) === 0) {
        echo json_encode(['success' => false, 'error' => 'Record not found']);
        exit();
    }

    $row = $database->fetch_array($qry);

    // === 2. Fetch related academy history ===
    $academySql = "SELECT `id`, `school`, `percentage`, `passed-out-year`, `registerId`, `createdAt`, `updatedAt`
                   FROM `tbl_academy`
                   WHERE `registerId` = $registerId
                   ORDER BY `id` ASC";
    $academyQry = $database->query($academySql);

    $academyHistory = [];
    if ($academyQry) {
        while ($aRow = $database->fetch_array($academyQry)) {
            $academyHistory[] = [
                'id' => $aRow['id'],
                'school' => $aRow['school'],
                'percentage' => $aRow['percentage'],
                'passedOutYear' => $aRow['passed-out-year'], // camelCase in response
                'registerId' => $aRow['registerId'],
                'createdAt' => $aRow['createdAt'],
                'updatedAt' => $aRow['updatedAt']
            ];
        }
    }

    // === 3. Prepare final response ===
    $result = [
        'id' => $row['id'],
        'name' => $row['name'],
        'fatherName' => $row['fatherName'],
        'gender' => $row['gender'],
        'address' => $row['address'],
        'city' => $row['city'],
        'state' => $row['state'],
        'postalCode' => $row['postalCode'],
        'mobile' => $row['mobile'],
        'email' => $row['email'],
        'dob' => $row['dob'],
        'placeOfBirth' => $row['placeOfBirth'],
        'citizenship' => $row['citizenship'],
        'course' => $row['course'],
        'batch' => $row['batch'],
        'signature' => $row['signature'],
        'date' => $row['date'],
        'createdAt' => $row['createdAt'],
        'updatedAt' => $row['updatedAt'],
        'academyHistory' => $academyHistory
    ];

    echo json_encode([
        'success' => true,
        'data' => $result
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Something went wrong',
        'exception' => $e->getMessage()
    ]);
}