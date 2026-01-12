<?php
/**
 * Borrow API Entry Point
 * Routes requests to BorrowController
 * Used by: No11 (Mượn sách)
 */

// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include dependencies
require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/common/helper.php';
require_once __DIR__ . '/app/controller/BorrowController.php';

try {
    // Khởi tạo Database và Controller
    $database = new Database();
    $db = $database->getConnection();
    $borrowController = new BorrowController($db);

    // Lấy action từ URL
    $action = $_GET['action'] ?? '';

    // Router
    switch ($action) {
        case 'get_books':
            // GET - Lấy danh sách sách có thể mượn (quantity > 0)
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }
            $borrowController->no11_getAvailableBooks();
            break;

        case 'get_users':
            // GET - Lấy danh sách người dùng có thể mượn (không quá hạn)
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }
            $borrowController->no11_getEligibleUsers();
            break;

        case 'borrow':
            // POST - Thực hiện mượn sách
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần POST)');
            }
            $borrowController->no11_borrowBook();
            break;

        default:
            sendResponse(400, 'Action không hợp lệ. Các action hỗ trợ: get_books, get_users, borrow');
            break;
    }

} catch (Exception $e) {
    sendResponse(500, 'Lỗi hệ thống: ' . $e->getMessage());
}
