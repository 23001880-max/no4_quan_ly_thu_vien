<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/common/helper.php';
require_once __DIR__ . '/app/controller/BookController.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    $bookController = new BookController($db);

    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'search':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }

            $category = $_GET['category'] ?? null;
            $keyword = $_GET['keyword'] ?? null;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            if ($page < 1) $page = 1;

            $result = $bookController->search($category, $keyword, $page);
            
            if ($result['success']) {
                sendResponse(200, 'Lấy danh sách thành công', $result['data']);
            } else {
                sendResponse(500, $result['message']);
            }
            break;

        case 'create':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần POST)');
            }

            $bookController->create();
            break;

        case 'detail':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }

            $id = $_GET['id'] ?? null;
            if (!$id || !is_numeric($id)) {
                sendResponse(400, 'ID sách không hợp lệ');
            }

            $result = $bookController->getDetail((int)$id);
            
            if ($result['success']) {
                sendResponse(200, 'Lấy thông tin sách thành công', $result['data']);
            } else {
                sendResponse(500, $result['message']);
            }
            break;

        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần POST)');
            }

            $bookController->update();
            break;

        case 'delete':
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần DELETE)');
            }

            $id = $_GET['id'] ?? null;
            if (!$id || !is_numeric($id)) {
                sendResponse(400, 'ID sách không hợp lệ');
            }

            $bookController->delete((int)$id);
            break;

        case 'borrowed':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }

            $bookController->getBorrowedBooks();
            break;

        case 'edit':
            sendResponse(200, 'Tính năng sửa đang phát triển');
            break;

        default:
            sendResponse(400, 'Action không hợp lệ hoặc thiếu action');
            break;
    }

} catch (Exception $e) {
    sendResponse(500, 'Lỗi hệ thống: ' . $e->getMessage());
}