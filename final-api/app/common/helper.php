<?php
/**
 * File: helper.php
 * Mục đích: Cung cấp các hàm tiện ích dùng chung cho toàn bộ 14 thành viên.
 */

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Xử lý yêu cầu Preflight (Yêu cầu nháp OPTIONS của trình duyệt)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}


require_once __DIR__ . '/define.php';

/**
 * 1. Hàm trả về JSON chuẩn (Bắt buộc 14 người phải dùng)
 */
function sendResponse($status = 200, $message = "Success", $data = []) {
    header('Content-Type: application/json; charset=utf-8');
    
    http_response_code($status);

    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE);
    
    exit; 
}

/**
 * 2. Hàm làm sạch dữ liệu đầu vào (Chống hack XSS)
 * Dùng cho mọi dữ liệu lấy từ $_POST hoặc $_GET
 */
function inputClean($data) {
    if (is_array($data)) {
        return array_map('inputClean', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * 3. Hàm chuyển đổi ngày tháng sang chuẩn MySQL (YYYY-MM-DD)
 */
function toMySQLDate($dateStr) {
    if (empty($dateStr)) return null;
    $date = strtotime(str_replace('/', '-', $dateStr));
    return date('Y-m-d', $date);
}

/**
 * 4. Hàm hiển thị ngày tháng ra Giao diện (DD/MM/YYYY)
 */
function toUIDate($dateStr) {
    if (empty($dateStr)) return "";
    $date = strtotime($dateStr);
    return date('d/m/Y', $date);
}

/**
 * 5. Hàm lấy URL đầy đủ của ảnh (Sử dụng BASE_URL từ define.php)
 */
function getImageUrl($imageName) {
    if (empty($imageName)) return BASE_URL . "web/image/avatar/default.png";
    return BASE_URL . "web/image/avatar/" . $imageName;
}

/**
 * 6. Hàm kiểm tra quyền Admin (Sơ khai)
 */
function isAdminLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['admin_id']);
}