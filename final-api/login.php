<?php
require_once __DIR__ . '/app/controller/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Content-Type: application/json');
	http_response_code(405);
	echo json_encode(["status" => 405, "message" => "Chỉ hỗ trợ phương thức POST"]);
	exit;
}

AuthController::login();

