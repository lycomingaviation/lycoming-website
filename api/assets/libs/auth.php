<?php

require_once 'vendor/autoload.php'; // Include Composer autoload
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With');
header('Access-Control-Max-Age: 172800'); // Cache preflight response

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204); // No Content
    exit();
}

$headers = apache_request_headers();
$authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : null;

$jwt = null;

// Check if the Authorization header is set and properly formatted
if ($authHeader && preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    $jwt = $matches[1];
}

$response_auth = new stdClass();

if ($jwt) {
    try {
        // Decode and verify the JWT token
        $decoded = JWT::decode($jwt, new Key(JWT_SECRET_KEY, 'HS256'));

        // JWT is valid, proceed with the request
        $response_auth->message = 'Auth key is valid';
        $response_auth->userData = $decoded->data; // Access the data stored in the JWT
        $response_auth->success = true;
        $response_auth->status = 200;
    } catch (\Firebase\JWT\ExpiredException $e) {
        // JWT has expired
        http_response_code(401); // Unauthorized
        echo json_encode([
            'error' => 'Unauthorized: Token has expired.',
            'success' => false,
            'status' => 401
        ]);
        exit();
    } catch (\Firebase\JWT\SignatureInvalidException $e) {
        // JWT signature is invalid
        http_response_code(401); // Unauthorized
        echo json_encode([
            'error' => 'Unauthorized: Invalid token signature.',
            'success' => false,
            'status' => 401
        ]);
        exit();
    } catch (Exception $e) {
        // JWT is invalid for another reason
        http_response_code(401); // Unauthorized
        echo json_encode([
            'error' => 'Unauthorized: Invalid token.',
            'success' => false,
            'status' => 401,
            'exception' => $e->getMessage()
        ]);
        exit();
    }
} else {
    // No JWT provided
    http_response_code(400); // Bad Request
    echo json_encode([
        'error' => 'Authorization token not provided.',
        'success' => false,
        'status' => 400
    ]);
    exit();
}
