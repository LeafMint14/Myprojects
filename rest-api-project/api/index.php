<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$request_uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Debug: Log the request (remove in production)
error_log("Request: $method $request_uri");

// Extract the path without query string
$path = parse_url($request_uri, PHP_URL_PATH);

// Handle all user operations under /api/users
if (strpos($path, '/api/users') !== false) {
    include 'controllers/UserController.php';
    exit;
}

// If accessing the API directory directly
if ($path === '/rest-api-project/api/' || $path === '/rest-api-project/api') {
    include 'controllers/UserController.php';
    exit;
}

// Default 404
http_response_code(404);
echo json_encode(['message' => 'Endpoint not found.', 'requested_path' => $path]);
?>