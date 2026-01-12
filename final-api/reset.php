<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

require_once __DIR__ . '/app/common/helper.php';
require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/controller/AuthController.php';

$database = new Database();
$db = $database->getConnection();
$authController = new AuthController($db);

$action = $_GET['action'] ?? ($_POST['action'] ?? '');

// Danh sách yêu cầu reset (cho admin): cho phép GET
if ($action === 'list_pending') {
    $stmt = $db->prepare("
        SELECT a.login_id, a.reset_password_token, u.name AS user_name
        FROM admins a
        LEFT JOIN users u ON a.login_id = u.identity_code
        WHERE a.reset_password_token IS NOT NULL AND a.reset_password_token <> ''
    ");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    sendResponse(200, 'Danh sách yêu cầu reset', $rows);
}

// Các action còn lại yêu cầu POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, 'Chỉ hỗ trợ phương thức POST');
}

// Nhận payload: ưu tiên JSON, fallback form-data
$rawBody = file_get_contents('php://input');
$jsonPayload = [];
if (!empty($rawBody)) {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $jsonPayload = $decoded;
    }
}
$payload = array_merge($jsonPayload, $_POST);

// Fallback lấy từ query nếu body không có
if (empty($payload['login_id']) && isset($_GET['login_id'])) {
    $payload['login_id'] = $_GET['login_id'];
}
if (empty($payload['token']) && isset($_GET['token'])) {
    $payload['token'] = $_GET['token'];
}
if (empty($payload['new_password']) && isset($_GET['new_password'])) {
    $payload['new_password'] = $_GET['new_password'];
}

switch ($action) {
    case 'request_reset_password':
        $authController->no2_requestResetPassword($payload);
        break;
    case 'reset_password':
        $authController->no2_resetPassword($payload);
        break;
    default:
        sendResponse(400, 'Action không được hỗ trợ.');
}
