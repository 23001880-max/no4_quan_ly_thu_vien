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
        case 'check-id':
            // Check if identity_code exists
            // http://localhost:8000/users.php?action=check-id&identity_code=SV001
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Method Not Allowed (Expected GET)');
            }
            $controller->checkIdentityCode();
            break;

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
            // No 8: Get User Detail
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Method Not Allowed (Expected GET)');
            }
            $id = $_GET['id'] ?? null;
            $controller->getDetail($id);
            break;

        case 'delete':
            // No 6: Delete User
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Method Not Allowed (Expected POST)');
            }
            $id = $_GET['id'] ?? null;
            $controller->delete($id);
            break;

        case 'edit':
            // No 8: Edit User (Update)
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Method Not Allowed (Expected POST)');
            }
            $controller->update();
            break;
        

        // ==========================
        // NO13: HISTORY
        // ==========================
        case 'history':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Method Not Allowed');
            }

            require_once __DIR__ . '/app/model/Transaction.php';
            $tx = new Transaction($db);

            // filter EXACT (=), allow empty => no filter
            $filters = [
                'book_id' => $_GET['book_id'] ?? '',
                'user_id' => $_GET['user_id'] ?? '',
            ];

            $items = $tx->no13_getHistory($filters);

            // borrow_count per user (count records in returned result set)
            $borrowCountByUser = [];
            foreach ($items as $it) {
                $uid = $it['user_id'];
                $borrowCountByUser[$uid] = ($borrowCountByUser[$uid] ?? 0) + 1;
            }
            foreach ($items as &$it) {
                $it['borrow_count'] = $borrowCountByUser[$it['user_id']] ?? 0;
            }

            sendResponse(200, 'OK', [
                'items' => $items,
                'total' => count($items),
            ]);
            break;

        case 'history_meta':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Method Not Allowed');
            }

            require_once __DIR__ . '/app/model/Transaction.php';
            $tx = new Transaction($db);

            sendResponse(200, 'OK', [
                'books' => $tx->no13_getBooks(),
                'users' => $tx->no13_getUsers(),
            ]);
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