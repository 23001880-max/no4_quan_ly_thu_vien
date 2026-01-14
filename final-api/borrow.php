<?php
/**
 * Borrow API Entry Point
 * Routes requests to BorrowController
 * Used by: No11 (Mượn sách)
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/common/helper.php';
require_once __DIR__ . '/app/controller/BorrowController.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    $borrowController = new BorrowController($db);

    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'get_books':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }
            $borrowController->no11_getAvailableBooks();
            break;

        case 'get_users':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }
            $borrowController->no11_getEligibleUsers();
            break;

        case 'borrow':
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
