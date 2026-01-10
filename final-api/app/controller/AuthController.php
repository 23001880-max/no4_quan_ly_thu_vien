<?php

require_once __DIR__ . '/../common/helper.php';
require_once __DIR__ . '/../model/Admin.php';

class AuthController
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Login method
     * Body: login_id (required, min 4), password (required, min 6)
     */
    public function login(array $payload)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(405, 'Phương thức không được hỗ trợ. Sử dụng POST.');
        }

        $loginId = inputClean($payload['login_id'] ?? '');
        $password = $payload['password'] ?? '';

        if ($loginId === '') {
            sendResponse(400, 'Hãy nhập login id');
        }

        if (strlen($loginId) < 4) {
            sendResponse(400, 'Hãy nhập login id tối thiểu 4 ký tự');
        }

        if ($password === '') {
            sendResponse(400, 'Hãy nhập mật khẩu');
        }

        if (strlen($password) < 6) {
            sendResponse(400, 'Hãy nhập mật khẩu tối thiểu 6 ký tự');
        }

        try {
            $stmt = $this->conn->prepare('SELECT * FROM admins WHERE login_id = :login_id AND actived_flag = 1 LIMIT 1');
            $stmt->execute([':login_id' => $loginId]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$admin) {
                sendResponse(401, 'Thông tin đăng nhập không chính xác.');
                return;
            }

            if (!password_verify($password, $admin['password'])) {
                sendResponse(401, 'Thông tin đăng nhập không chính xác.');
                return;
            }

            sendResponse(200, 'Đăng nhập thành công.', [
                'admin' => [
                    'id' => $admin['id'],
                    'login_id' => $admin['login_id'],
                    'full_name' => $admin['full_name'] ?? null
                ]
            ]);

        } catch (Exception $e) {
            sendResponse(500, 'Lỗi máy chủ: ' . $e->getMessage());
        }
    }

    public function no2_requestResetPassword(array $payload)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(405, 'Phương thức không được hỗ trợ. Sử dụng POST.');
        }

        $loginId = inputClean($payload['login_id'] ?? '');

        if ($loginId === '') {
            sendResponse(400, 'Hãy nhập login id');
        }

        if (strlen($loginId) < 4) {
            sendResponse(400, 'Hãy nhập login id tối thiểu 4 ký tự');
        }

        try {
            $stmt = $this->conn->prepare('SELECT id FROM admins WHERE login_id = :login_id AND actived_flag = 1 LIMIT 1');
            $stmt->execute([':login_id' => $loginId]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$admin) {
                sendResponse(404, 'login id không tồn tại trong hệ thống');
            }

            $token = (string) microtime(true);
            $updateStmt = $this->conn->prepare('UPDATE admins SET reset_password_token = :token WHERE id = :id');
            $updateStmt->execute([
                ':token' => $token,
                ':id' => $admin['id']
            ]);

            sendResponse(200, 'Gửi yêu cầu reset mật khẩu thành công.', [
                'login_id' => $loginId
            ]);
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi máy chủ: ' . $e->getMessage());
        }
    }

    public function no2_resetPassword(array $payload)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(405, 'Phương thức không được hỗ trợ. Sử dụng POST.');
        }

        $loginId = inputClean($payload['login_id'] ?? '');
        $token = trim($payload['token'] ?? '');
        $newPassword = $payload['new_password'] ?? '';

        if ($loginId === '') {
            sendResponse(400, 'Hãy nhập login id');
        }

        if (strlen($loginId) < 4) {
            sendResponse(400, 'Hãy nhập login id tối thiểu 4 ký tự');
        }

        if ($token === '') {
            sendResponse(400, 'Token bắt buộc.');
        }

        if ($newPassword === '') {
            sendResponse(400, 'Hãy nhập mật khẩu mới');
        }

        if (strlen($newPassword) < 6) {
            sendResponse(400, 'Hãy nhập mật khẩu tối thiểu 6 ký tự');
        }

        try {
            $stmt = $this->conn->prepare('SELECT * FROM admins WHERE login_id = :login_id AND actived_flag = 1 AND reset_password_token IS NOT NULL AND reset_password_token <> \'\' LIMIT 1');
            $stmt->execute([':login_id' => $loginId]);
            $adminData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$adminData) {
                sendResponse(404, 'login id không tồn tại hoặc không có yêu cầu reset.');
            }

            if ($token !== $adminData['reset_password_token']) {
                sendResponse(400, 'Token không hợp lệ.');
            }

            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $updateStmt = $this->conn->prepare('UPDATE admins SET password = :password, reset_password_token = NULL WHERE id = :id');
            $updateStmt->execute([
                ':password' => $hashedPassword,
                ':id' => $adminData['id']
            ]);

            sendResponse(200, 'Đặt lại mật khẩu thành công.', [
                'login_id' => $loginId
            ]);
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi máy chủ: ' . $e->getMessage());
        }
    }
}