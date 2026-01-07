<?php
/**
 * Users API Entry Point
 * Routes requests to UserController
 * Used by: No 6 (Search), No 7 (Create), No 8 (Edit), No 13 (History)
 */

// Include controller
require_once __DIR__ . '/app/controller/UserController.php';

// Set CORS headers (allow frontend to call API)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Create controller instance and handle request
try {
    $controller = new UserController();
    $controller->handleRequest();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => 'Server error: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
