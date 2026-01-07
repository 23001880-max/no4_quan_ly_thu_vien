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
     * No2 - Gửi yêu cầu reset password
     * Body: login_id (required, min 4, must exist)
     * Lưu reset_password_token = microtime hiện tại.
     */
    public function no2_requestResetPassword(array $payload)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(405, 'Phương thức không được hỗ trợ. Dùng POST.');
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

            // Không trả token ra ngoài (admin sẽ xem danh sách pending reset).
            sendResponse(200, 'Gửi yêu cầu reset password thành công.', [
                'login_id' => $loginId
            ]);
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi máy chủ: ' . $e->getMessage());
        }
    }

    /**
     * No2 - Reset Password
     * Body: login_id (required, min 4), token (required), new_password (required, min 6)
     */
    public function no2_resetPassword(array $payload)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(405, 'Phương thức không được hỗ trợ. Dùng POST.');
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
            sendResponse(400, 'Token đặt lại mật khẩu bắt buộc.');
        }

        if ($newPassword === '') {
            sendResponse(400, 'Hãy nhập mật khẩu mới');
        }

        if (strlen($newPassword) < 6) {
            sendResponse(400, 'Hãy nhập mật khẩu có tối thiểu 6 ký tự');
        }

        try {
            $stmt = $this->conn->prepare('SELECT * FROM admins WHERE login_id = :login_id AND actived_flag = 1 AND reset_password_token IS NOT NULL AND reset_password_token <> \'\' LIMIT 1');
            $stmt->execute([':login_id' => $loginId]);
            $adminData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$adminData) {
                sendResponse(404, 'login id không tồn tại hoặc không có yêu cầu reset.');
            }

            if ($token !== $adminData['reset_password_token']) {
                sendResponse(400, 'Token đặt lại mật khẩu không hợp lệ.');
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
