<?php
/**
 * Users API Entry Point
 * Routes requests to UserController
 * Used by: No 6 (Search), No 7 (Create), No 8 (Edit), No 13 (History)
 */

// Include dependencies
require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/common/helper.php';
require_once __DIR__ . '/app/controller/UserController.php';

// Set CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    $database = new Database();
    $db = $database->getConnection();

    $controller = new UserController($db);

    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'search':
            // No 6: Search Users
            // http://localhost:8000/users.php?action=search
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Method Not Allowed (Expected GET)');
            }
            $controller->search();
            break;

        case 'create':
            // No 7: Create User
            // http://localhost:8000/users.php?action=create
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Method Not Allowed (Expected POST)');
            }
            $controller->create();
            break;

        case 'get':
            // No 8: Get User
            // http://localhost:8000/users.php?action=get&id=1
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Method Not Allowed (Expected GET)');
            }
            $controller->getDetail($_GET['id']);
            break;

        case 'delete':
            // No 6: Delete User
            // http://localhost:8000/users.php?action=delete&id=1
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Method Not Allowed (Expected POST)');
            }
            $controller->delete($_GET['id']);
            break;
        
        case 'edit':
            // No 8: Edit User  
            // http://localhost:8000/users.php?action=edit&id=1
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Method Not Allowed (Expected POST)');
            }
            $controller->update();
            break;

        default:
            sendResponse(400, 'Invalid or missing action param');
            break;
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => 'Server error: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
