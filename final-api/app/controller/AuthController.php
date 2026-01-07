<?php
// AuthController.php
require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../common/helper.php';
require_once __DIR__ . '/../model/Admin.php';

class AuthController {

	public static function login() {
		// Lấy dữ liệu từ POST (hoặc JSON)
		$input = json_decode(file_get_contents('php://input'), true);
		$login_id = inputClean($input['login_id'] ?? '');
		$password = $input['password'] ?? '';
		if (!$login_id || !$password) {
			sendResponse(400, 'Thiếu thông tin đăng nhập');
		}

		// Kết nối DB
		$database = new Database();
		$db = $database->getConnection();
		$admin = new Admin($db);

		// Truy vấn admin theo login_id
		$stmt = $db->prepare('SELECT * FROM admins WHERE login_id = :login_id LIMIT 1');
		$stmt->execute(['login_id' => $login_id]);
		$row = $stmt->fetch();
		if (!$row) {
			sendResponse(401, 'Sai tên đăng nhập hoặc mật khẩu');
		}
		$admin->fill($row);

		// Kiểm tra mật khẩu
		if (!password_verify($password, $admin->getPassword())) {
			sendResponse(401, 'Sai tên đăng nhập hoặc mật khẩu');
		}
		if ($admin->getActivedFlag() != 1) {
			sendResponse(403, 'Tài khoản đã bị khóa');
		}

		// Đăng nhập thành công, trả về thông tin (có thể sinh token ở đây)
		$data = $admin->toArray();
		// Ví dụ sinh token đơn giản (nên thay JWT thực tế)
		$data['token'] = base64_encode($admin->getId() . '|' . time());
		sendResponse(200, 'Đăng nhập thành công', $data);
	}
}
