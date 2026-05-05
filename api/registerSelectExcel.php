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
        $where = "AND `name` LIKE '$searchTermEscaped' 
                  OR `fatherName` LIKE '$searchTermEscaped'
                  OR `mobile` LIKE '$searchTermEscaped' 
                  OR `email` LIKE '$searchTermEscaped'
                  OR `city` LIKE '$searchTermEscaped'";
    }

    if ($fromDate !== '' && $toDate !== '') {
        $where .= " AND date(`createdAt`) BETWEEN '$fromDate' AND '$toDate'";
    }


    // Fetch paginated data
    $sql = "SELECT * FROM `" . TBL_REGISTER . "` WHERE 1=1 $where ORDER BY `id` DESC";
    $qry = $database->query($sql);
    $master = array();

    if ($qry) {
        $i = 1;

        while ($row = $database->fetch_array($qry)) {

            // Fetch academy history for this registration ID
            $academySql = "SELECT `id`, `school`, `percentage`, `passed-out-year`, `registerId`, `createdAt`, `updatedAt`
                           FROM `tbl_academy`
                           WHERE `registerId` = " . (int)$row['id'];
            $academyQry = $database->query($academySql);
            $academyHistory = [];
            if ($academyQry) {
                while ($academyRow = $database->fetch_array($academyQry)) {
                    $academyHistory[] = [
                        'school' => $academyRow['school'],
                        'percentage' => $academyRow['percentage'],
                        'passedOutYear' => $academyRow['passed-out-year'], // changed key to camelCase
                                        
                    ];
                }
            }

            $master[] = [
                'sno' => $i,
                'name' => $row['name'],
                'fatherName' => $row['fatherName'],
                'gender' => $row['gender'],
                'address' => $row['address'],
                'city' => $row['city'],
                'state' => $row['state'],
                'postalCode' => $row['postalCode'],
                'mobile' => $row['mobile'],
                'email' => $row['email'],
                'dob' => $row['dob'] ?? null,
                'placeOfBirth' => $row['placeOfBirth'],
                'citizenship' => $row['citizenship'],
                'course' => $row['course'],
                'batch' => $row['batch'],
                'signature' => $row['signature'],
                'date' => $row['date'] ?? null,
                'createdDate' => date('d-m-y', strtotime($row['createdAt'])),
                'academyHistory' => $academyHistory // appended academy history
            ];
            $i++;
        }

        echo json_encode([
            "data" => $master,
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