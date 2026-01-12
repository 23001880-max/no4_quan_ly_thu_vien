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

$rawBody = file_get_contents('php://input');
$jsonPayload = [];
if (!empty($rawBody) && stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $jsonPayload = $decoded;
    }
}
$payload = array_merge($jsonPayload, $_POST);

$action = $_GET['action'] ?? ($payload['action'] ?? 'login');

switch ($action) {
    case 'login':
        $authController->no1_login($payload);
        break;
    case 'request_reset_password':
        $authController->no2_requestResetPassword($payload);
        break;
    case 'reset_password':
        $authController->no2_resetPassword($payload);
        break;
    default:
        sendResponse(400, 'Action khong duoc ho tro.');
}