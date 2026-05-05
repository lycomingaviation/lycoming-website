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
    // Validate JWT
    if (!$response_auth->success) {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit();
    }

    global $database;

    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input || !isset($input['id'])) {
        echo json_encode(['success' => false, 'error' => 'Missing registration ID']);
        exit();
    }

    $registerId = (int)$input['id'];

    // === 1. UPDATE REGISTER TABLE ===
    $fields = [
        'name'         => $database->escape_value($input['name']),
        'fatherName'   => $database->escape_value($input['fatherName']),
        'gender'       => $database->escape_value($input['gender']),
        'address'      => $database->escape_value($input['address']),
        'city'         => $database->escape_value($input['city']),
        'state'        => $database->escape_value($input['state']),
        'postalCode'   => $database->escape_value($input['postalCode']),
        'mobile'       => $database->escape_value($input['mobile']),
        'email'        => $database->escape_value($input['email']),
        'dob'          => $database->escape_value($input['dob']),
        'placeOfBirth' => $database->escape_value($input['placeOfBirth']),
        'citizenship'  => $database->escape_value($input['citizenship']),
        'course'       => $database->escape_value($input['course']),
        'batch'        => $database->escape_value($input['batch']),
        'signature'    => $database->escape_value($input['signature']),
        'date'         => $database->escape_value($input['date']),
        'updatedAt'    => date("Y-m-d H:i:s")
    ];

    $updateFields = [];
    foreach ($fields as $key => $val) {
        $updateFields[] = "`$key` = '$val'";
    }

    $updateSql = "UPDATE `" . TBL_REGISTER . "` SET " . implode(", ", $updateFields) . " WHERE `id` = $registerId";
    if (!$database->query($updateSql)) {
        echo json_encode(['success' => false, 'error' => 'Failed to update registration']);
        exit();
    }

    // === 2. UPDATE / INSERT ACADEMY HISTORY ===
    $academyHistory = isset($input['academyHistory']) ? $input['academyHistory'] : [];

    // Track IDs sent from frontend
    $sentIds = [];

    foreach ($academyHistory as $academy) {
        $school     = $database->escape_value($academy['school']);
        $percentage = $database->escape_value($academy['percentage']);
        $pYear      = $database->escape_value($academy['passedOutYear']);
        $now        = date("Y-m-d H:i:s");

        if (!empty($academy['id'])) {
            // Update existing
            $academyId = (int)$academy['id'];
            $sentIds[] = $academyId;
            $sql = "UPDATE `tbl_academy` 
                    SET `school` = '$school', 
                        `percentage` = '$percentage', 
                        `passed-out-year` = '$pYear', 
                        `updatedAt` = '$now' 
                    WHERE `id` = $academyId AND `registerId` = $registerId";
            $database->query($sql);
        } else {
            // Insert new
            $sql = "INSERT INTO `tbl_academy` (`school`, `percentage`, `passed-out-year`, `registerId`, `createdAt`, `updatedAt`) 
                    VALUES ('$school', '$percentage', '$pYear', $registerId, '$now', '$now')";
            $database->query($sql);
            $sentIds[] = $database->insert_id();
        }
    }

    // === 3. DELETE removed academy records (optional) ===
    if (!empty($sentIds)) {
        $idsString = implode(",", array_map('intval', $sentIds));
        $deleteSql = "DELETE FROM `tbl_academy` 
                      WHERE `registerId` = $registerId 
                      AND `id` NOT IN ($idsString)";
        $database->query($deleteSql);
    } else {
        // If none sent, delete all
        $database->query("DELETE FROM `tbl_academy` WHERE `registerId` = $registerId");
    }

    echo json_encode([
        'success' => true,
        'message' => 'Registration & academic history updated successfully'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Something went wrong',
        'exception' => $e->getMessage()
    ]);
}