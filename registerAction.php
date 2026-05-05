<?php
// ============================
// Error Handling & JSON Setup
// ============================
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');

header('Content-Type: application/json');

// ============================
// Includes
// ============================
include_once 'api/assets/libs/class.database.php';
include_once 'api/assets/libs/class.session.php';
include_once 'api/assets/libs/functions.php';
include_once 'api/assets/libs/tables.config.php';
include_once 'api/assets/libs/class.commen.php';

session_start();
$session = new Session();
global $database, $db;

try {
    // ============================
    // Collect Form Data
    // ============================
    $formData = [
        'name'          => $_POST['full-name'] ?? '',
        'fatherName'    => $_POST['father-name'] ?? '',
        'gender'        => $_POST['gender'] ?? '',
        'address'       => $_POST['address'] ?? '',
        'city'          => $_POST['city'] ?? '',
        'state'         => $_POST['state'] ?? '',
        'postalCode'    => $_POST['postal-code'] ?? '',
        'mobile'        => $_POST['mobile'] ?? '',
        'email'         => $_POST['email'] ?? '',
        'dob'           => $_POST['dob'] ?? '',
        'placeOfBirth'  => $_POST['place-of-birth'] ?? '',
        'citizenship'   => $_POST['citizenship'] ?? '',
        'course'        => $_POST['course'] ?? '',
        'batch'         => $_POST['start-preference'] ?? '',
        'date'          => $_POST['date'] ?? '',
        'academic_history' => isset($_POST['academic_history']) ? json_decode($_POST['academic_history'], true) : []
    ];

    // ============================
    // Validate Required Fields
    // ============================
    $requiredFields = ['name', 'fatherName', 'gender', 'address', 'city', 'state', 'postalCode', 'mobile', 'email', 'dob', 'citizenship', 'course', 'batch', 'date'];
    foreach ($requiredFields as $field) {
        if (empty($formData[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // ============================
    // Insert into tbl_register
    // ============================

    $sqlRegister = "INSERT INTO tbl_register 
        (name, fatherName, gender, address, city, state, postalCode, mobile, email, dob, placeOfBirth, citizenship, course, batch,  date, createdAt, updatedAt)
        VALUES (
            '" . $formData['name'] . "',
            '" . $formData['fatherName'] . "',
            '" . $formData['gender'] . "',
            '" . $formData['address'] . "',
            '" . $formData['city'] . "',
            '" . $formData['state'] . "',
            '" . $formData['postalCode'] . "',
            '" . $formData['mobile'] . "',
            '" . $formData['email'] . "',
            '" . $formData['dob'] . "',
            '" . $formData['placeOfBirth'] . "',
            '" . $formData['citizenship'] . "',
            '" . $formData['course'] . "',
            '" . $formData['batch'] . "',
            '" . $formData['date'] . "',
            NOW(),
            NOW()
        )";

    $database->query($sqlRegister);
    // Get the last inserted ID
    $registerId = $database->insert_id();

    if (!empty($formData['academic_history']) && !empty($formData['academic_history']['school-college'])) {
        $schools     = $formData['academic_history']['school-college'];
        $percentages = $formData['academic_history']['percentage'];
        $years       = $formData['academic_history']['passed-out-year'];

        for ($i = 0; $i < count($schools); $i++) {

            $sqlAcademy = "INSERT INTO tbl_academy 
            (school, percentage, `passed-out-year`, registerId, createdAt, updatedAt)
            VALUES (
                '" . $schools[$i] . "',
                '" . $percentages[$i] . "',
                '" . $years[$i] . "',
                '" . $registerId . "',
                NOW(),
                NOW()
            )";
            $database->query($sqlAcademy);
        }
    }


    echo json_encode(['success' => true, 'message' => 'Registration successful!']);
} catch (Exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
