<?php
/**
 * books.php
 * API Endpoint cho các chức năng liên quan đến sách
 * Method: GET/POST
 */

// Bật CORS cho phép Frontend Vue.js gọi API
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Xử lý preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
	http_response_code(200);
	exit();
}

require_once __DIR__ . '/app/controller/BookController.php';

try {
	$controller = new BookController();
	$action = $_GET['action'] ?? '';

	switch ($action) {
		case 'create':
			// No4 - Thêm sách mới
			if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
				sendResponse(405, "Method Not Allowed");
			}
			$controller->create();
			break;

		default:
			sendResponse(400, "Action không hợp lệ");
			break;
	}

} catch (Exception $e) {
	sendResponse(500, "Lỗi hệ thống: " . $e->getMessage());
}

