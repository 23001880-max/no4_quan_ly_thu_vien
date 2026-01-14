<?php
/**
 * statistics.php
 * Entry point cho API Thống kê
 * Thành viên: No14
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/common/helper.php';
require_once __DIR__ . '/app/controller/StatisticController.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    $statisticController = new StatisticController($db);

    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'book-borrow-count':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }

            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            if ($limit < 1) $limit = 10;

            $result = $statisticController->getBookBorrowCount($limit);
            
            if ($result['success']) {
                sendResponse(200, 'Lấy thống kê thành công', $result['data']);
            } else {
                sendResponse(500, $result['message']);
            }
            break;

        default:
            sendResponse(400, 'Hành động không hợp lệ. Vui lòng thêm ?action=book-borrow-count');
            break;
    }
} catch (Exception $e) {
    sendResponse(500, 'Lỗi hệ thống: ' . $e->getMessage());
}
