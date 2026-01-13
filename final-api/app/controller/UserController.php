<?php
/**
 * UserController.php
 * Module: Người dùng
 * Thành viên: No 6 (Search), No 7 (Create), No 8 (Edit), No 13 (History)
 */

require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../common/define.php';
require_once __DIR__ . '/../common/helper.php';
require_once __DIR__ . '/../model/User.php';

class UserController {
    private $db;
    private $userModel;
    
    // Giữ nguyên Constructor nhận $db từ Router (Chuẩn của Trưởng nhóm)
    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new User($this->db);
    }
    
    /**
     * Check if identity_code exists (for validation)
     */
    public function checkIdentityCode() {
        try {
            $identity_code = $_GET['identity_code'] ?? '';
            
            if (empty($identity_code)) {
                sendResponse(400, 'Thiếu mã ID');
            }
            
            $exists = $this->userModel->no7_checkIdentityCodeExists($identity_code);
            
            sendResponse(200, 'OK', ['exists' => $exists]);
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi: ' . $e->getMessage());
        }
    }
    
    // ========================================
    // NO 7: CREATE USER
    // ========================================
    public function create() {
        try {
            $data = $this->extractPostData();
            $this->validateUserData($data);
            
            // Kiểm tra trùng mã ID
            if ($this->userModel->no7_checkIdentityCodeExists($data['identity_code'])) {
                sendResponse(409, 'Mã người dùng (ID) này đã tồn tại');
            }
            
            // Xử lý upload ảnh (Bắt buộc cho No7)
            if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
                sendResponse(400, 'Hãy chọn avatar');
            }
            
            $data['avatar'] = $this->handleAvatarUpload($_FILES['avatar']);
            if (!$data['avatar']) sendResponse(400, 'Lỗi khi lưu file ảnh');
            
            $userId = $this->userModel->no7_insertUser($data);
            if ($userId) sendResponse(200, 'Thêm người dùng thành công', ['id' => $userId]);
            else sendResponse(500, 'Lỗi khi lưu vào Database');
            
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi server: ' . $e->getMessage());
        }
    }

    // ========================================
    // NO 8: EDIT USER
    // ========================================
    
    /**
     * Lấy thông tin chi tiết để hiện lên Form sửa
     */
    public function getDetail($id) {
        try {
            if (empty($id)) sendResponse(400, 'Thiếu ID người dùng');
            
            $row = $this->userModel->getUserById($id);
            if (!$row) sendResponse(404, 'Không tìm thấy người dùng');
            
            $userObj = new User($this->db);
            $userObj->fill($row);
            sendResponse(200, 'OK', $userObj->toArray());
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi: ' . $e->getMessage());
        }
    }

    /**
     * Thực hiện cập nhật thông tin
     */
    public function update() {
        try {
            $id = $_POST['id'] ?? null;
            if (empty($id)) sendResponse(400, 'Thiếu ID người dùng');

            $data = $this->extractPostData();
            $this->validateUserData($data);

            $oldUser = $this->userModel->getUserById($id);
            if (!$oldUser) sendResponse(404, 'Người dùng không tồn tại');

            // Kiểm tra trùng ID nếu có thay đổi ID
            if ($data['identity_code'] !== $oldUser['identity_code']) {
                if ($this->userModel->no7_checkIdentityCodeExists($data['identity_code'])) {
                    sendResponse(409, 'Mã người dùng (ID) này đã được người khác sử dụng');
                }
            }

            // Xử lý ảnh: Giữ cũ nếu không chọn mới
            $data['avatar'] = $oldUser['avatar'];
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $newAvatar = $this->handleAvatarUpload($_FILES['avatar']);
                if ($newAvatar) $data['avatar'] = $newAvatar;
            }

            if ($this->userModel->no8_updateUser($id, $data)) {
                sendResponse(200, 'Cập nhật thành công', $data);
            } else {
                sendResponse(500, 'Lỗi khi cập nhật DB');
            }
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi: ' . $e->getMessage());
        }
    }

    // ========================================
    // CÁC HÀM PHỤ DÙNG CHUNG (Tối ưu hóa)
    // ========================================

    private function extractPostData() {
        return [
            'type' => (int)($_POST['type'] ?? 1),
            'name' => inputClean($_POST['name'] ?? ''),
            'identity_code' => inputClean($_POST['identity_code'] ?? ''), // Đã đổi từ user_code
            'description' => inputClean($_POST['description'] ?? '')
        ];
    }

    private function validateUserData($data) {
        if (empty($data['name']) || strlen($data['name']) > 100) {
            throw new Exception('Hãy nhập họ và tên (Không quá 100 ký tự)');
        }
        if (empty($data['identity_code']) || strlen($data['identity_code']) > 10 || !preg_match('/^[a-zA-Z0-9]+$/', $data['identity_code'])) {
            throw new Exception('ID không hợp lệ (Chỉ chứa chữ và số, tối đa 10 ký tự)');
        }
        if (empty($data['description']) || strlen($data['description']) > 1000) {
            throw new Exception('Hãy nhập mô tả (Tối đa 1000 ký tự)');
        }
    }

    private function handleAvatarUpload($file) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if ($file['size'] > 2 * 1024 * 1024) return false;

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'user_' . time() . '_' . uniqid() . '.' . $extension;
        
        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0777, true);
        
        if (move_uploaded_file($file['tmp_name'], UPLOAD_PATH . $filename)) {
            return $filename;
        }
        return false;
    }

    // Các hàm search (No 6), edit (No 8) sẽ được thêm vào dưới đây...

    public function delete($id) {
        try {
            if (empty($id)) sendResponse(400, 'Thiếu ID người dùng');
            
            // Kiểm tra xem user có tồn tại không
            $user = $this->userModel->getUserById($id);
            if (!$user) {
                sendResponse(404, 'Người dùng không tồn tại');
            }

            if ($this->userModel->no6_deleteUser($id)) {
                sendResponse(200, 'Xóa người dùng thành công');
            } else {
                sendResponse(500, 'Lỗi khi xóa người dùng');
            }
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi Server: ' . $e->getMessage());
        }
    }

    public function search() {
        try {
            // Lấy dữ liệu
            $type = isset($_GET['type']) ? $_GET['type'] : null;
            $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : null;

            if ($keyword) $keyword = inputClean($keyword);

            $stmt = $this->userModel->no6_searchUsers($type, $keyword);
            $num = $stmt->rowCount();

            if ($num > 0) {
                $users_arr = [];
                
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    
                    $user_item = [
                        'id' => $id,
                        'type' => $type, // 1: SV, 2: GV
                        'name' => $name,
                        'identity_code' => $identity_code,
                        'description' => $description ? html_entity_decode($description) : '',
                        'avatar' => $avatar
                    ];
                    
                    array_push($users_arr, $user_item);
                }
                sendResponse(200, 'Tìm thấy ' . $num . ' kết quả', $users_arr);
            } else {
                sendResponse(200, 'Không tìm thấy kết quả nào', []);
            }

        } catch (Exception $e) {
            sendResponse(500, 'Lỗi Server: ' . $e->getMessage());
        }
    }
}