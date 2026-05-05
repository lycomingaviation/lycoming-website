<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'assets/libs/vendor/autoload.php';
// D:\xampp\htdocs\seeKreative\assets\libs\vendor\autoload.php
use Firebase\JWT\JWT;

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET,PUT,POST,DELETE,PATCH,OPTIONS');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization,X-Requested-With,Access-Control-Allow-Origin');

include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/tables.config.php';
include_once 'assets/libs/class.commen.php';

error_reporting(E_ALL ^ E_NOTICE);

// header('Access-Control-Allow-Origin: *');
// header('Content-Type: application/json');
// header('Access-Control-Allow-Methods: POST');
// header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization,X-Requested-With,Access-Control-Allow-Origin');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Preflight request
    exit(0);
}

try {
    $data = json_decode(file_get_contents("php://input"));

    if (!isset($data->email) || !isset($data->password)) {
        http_response_code(400); // Bad Request
        echo json_encode([
            'error' => 'Please provide both phone number and password.',
            'success' => false,
            'Status' => 400
        ]);
        exit();
    }

    global $database, $db;
    $response = new stdClass();

    $email = $data->email;
    $password = $data->password;

    $sql = "SELECT * FROM `" . TBL_ADMIN . "` WHERE email = '" . $email . "'";
    $qry = $database->query($sql);
    $row = $database->fetch_array($qry);
    $row_count = $database->num_rows($qry);

    if ($row_count == 1) {
        function decryptAES($ciphertext, $key)
        {
            $ciphertext = base64_decode($ciphertext);
            $iv = substr($ciphertext, 0, openssl_cipher_iv_length('aes-256-cbc'));
            $ciphertext = substr($ciphertext, openssl_cipher_iv_length('aes-256-cbc'));
            return openssl_decrypt($ciphertext, 'aes-256-cbc', $key, 0, $iv);
        }

        $key = "ThisIsASecretKey123"; // secret key
        // Retrieve the hashed password from the database
        $encryptedString = $row['password'];

        $decryptedString = decryptAES($encryptedString, $key);

        // Verify the provided password against the hashed password
        if (($password == $decryptedString)) {

            $issuedAt = time();
            $expirationTime = $issuedAt + 172800; // 86400 seconds = 1 day
            $payload = [
                'iat' => $issuedAt,
                'exp' => $expirationTime,
                'iss' => 'admin.sukra.zerame.com',
                'data' => [
                    'id' => $row['id'],
                    'name' => $row['firstName'],
                    'email' => $row['email']
                ]
            ];

            $user = [
                'id' => $row['id'],
                'firstName' => $row['firstName'],
                'lastName' => $row['lastName'],
                'role' => $row['role'],
                'email' => $row['email']
            ];

            $jwtSecretKey = JWT_SECRET_KEY;
            $jwt = JWT::encode($payload, $jwtSecretKey, 'HS256'); // Generate the JWT

            $response->auth_key = $jwt;
            $response->user = $user;

            echo json_encode([
                'response' => $response,
                'message' => 'Login Successfully.',
                'success' => true,
                'Status' => 200
            ]);
        } else {
            http_response_code(401); // Unauthorized
            echo json_encode([
                'error' => 'Incorrect username or password.',
                'success' => false,
                'Status' => 401
            ]);
        }
    } else {
        // http_response_code(400); // Bad Request
        echo json_encode([
            'error' => 'Phone Number does not exist.',
            'success' => false,
            'Status' => 400
        ]);
    }
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'error' => 'Something went wrong. Please try again later.',
        'success' => false,
        'Status' => 500,
        'exception' => $e->getMessage() // Optional: Include the exception message for debugging
    ]);
}