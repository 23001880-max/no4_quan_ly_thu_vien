<?php

// 1. Cấu hình Headers & CORS (Hợp nhất từ cả 2 nhánh)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Xử lý Preflight request cho Axios
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 2. Nhúng các file hệ thống
require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/common/helper.php'; // Đảm bảo có hàm sendResponse
require_once __DIR__ . '/app/controller/BookController.php';

try {
    // 3. Khởi tạo kết nối Database và Controller
    $database = new Database();
    $db = $database->getConnection();
    $bookController = new BookController($db);

    // 4. Lấy hành động từ URL (Ví dụ: books.php?action=search)
    $action = $_GET['action'] ?? '';

    // 5. Điều hướng logic (Router)
    switch ($action) {
        case 'search':
            // --- Logic của No3 (Tìm kiếm) ---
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
            // --- Logic của No4 (Đăng ký mới) ---
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần POST)');
            }

            // Gọi hàm xử lý thêm sách (No4 đã viết trong Controller)
            $bookController->create();
            break;

        case 'detail':
            // --- Logic lấy chi tiết sách cho No5 (Edit) ---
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
            // --- Logic cập nhật sách cho No5 (Edit) ---
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần POST)');
            }

            $bookController->update();
            break;

        case 'delete':
            // --- Logic xóa sách cho No3 (Delete) ---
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
            // --- Logic lấy danh sách sách đang được mượn ---
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần GET)');
            }

            $bookController->getBorrowedBooks();
            break;

        case 'edit':
            // Dự phòng cho No5 (Sửa sách)
            sendResponse(200, 'Tính năng sửa đang phát triển');
            break;

        default:
            sendResponse(400, 'Action không hợp lệ hoặc thiếu action');
            break;
    }

} catch (Exception $e) {
    // Xử lý lỗi hệ thống chung
    sendResponse(500, 'Lỗi hệ thống: ' . $e->getMessage());
}