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
    
    // Sửa constructor để nhận $db từ Router truyền vào (Giống BookController)
    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new User($this->db);
    }
    
    // ========================================
    // NO 7: CREATE USER
    // ========================================
    
    public function create() {
        try {
            // 1. Lấy và làm sạch dữ liệu (Dùng identity_code thay cho user_code)
            $type = $_POST['type'] ?? null;
            $name = inputClean($_POST['name'] ?? '');
            $identity_code = inputClean($_POST['identity_code'] ?? ''); 
            $description = inputClean($_POST['description'] ?? '');
            
            // 2. Validation (Tuân thủ đúng Spec của thầy)
            if (empty($name) || strlen($name) > 100) {
                sendResponse(400, 'Hãy nhập họ và tên (Không quá 100 ký tự)');
            }
            
            if (empty($type) || !in_array($type, ['1', '2'])) {
                sendResponse(400, 'Hãy chọn phân loại (Sinh viên/Giáo viên)');
            }
            
            // Validate identity_code (Mã định danh)
            if (empty($identity_code) || strlen($identity_code) > 10) {
                sendResponse(400, 'Mã định danh (ID) không quá 10 ký tự');
            }
            
            if (!preg_match('/^[a-zA-Z0-9]+$/', $identity_code)) {
                sendResponse(400, 'ID chỉ được chứa chữ cái và số');
            }
            
            // 3. Kiểm tra trùng lặp (Gọi hàm đã sửa tên trong Model)
            if ($this->userModel->no7_checkIdentityCodeExists($identity_code)) {
                sendResponse(409, 'Mã người dùng (ID) này đã tồn tại');
            }
            
            // 4. Xử lý upload ảnh
            $avatarName = null;
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $avatarName = $this->handleAvatarUpload($_FILES['avatar']);
                if (!$avatarName) {
                    sendResponse(400, 'Lỗi khi lưu file ảnh');
                }
            } else {
                sendResponse(400, 'Hãy chọn avatar');
            }
            
            // 5. Chuẩn bị mảng data để insert
            $data = [
                'type' => (int)$type,
                'name' => $name,
                'identity_code' => $identity_code,
                'avatar' => $avatarName,
                'description' => $description
            ];
            
            // 6. Thực thi thông qua Model
            $userId = $this->userModel->no7_insertUser($data);
            
            if ($userId) {
                sendResponse(200, 'Thêm người dùng thành công', ['id' => $userId]);
            } else {
                sendResponse(500, 'Lỗi khi lưu vào Database');
            }
            
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi server: ' . $e->getMessage());
        }
    }
    
    /**
     * Hàm phụ xử lý upload (Dùng chung cho No 7 và No 8)
     */
    private function handleAvatarUpload($file) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if ($file['size'] > 2 * 1024 * 1024) return false; // Max 2MB

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'user_' . time() . '_' . uniqid() . '.' . $extension;
        
        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0777, true);
        
        if (move_uploaded_file($file['tmp_name'], UPLOAD_PATH . $filename)) {
            return $filename;
        }
        return false;
    }

    // Các hàm search (No 6), edit (No 8) sẽ được thêm vào dưới đây...

    public function no6_userSearch() {
        try {
            // Lấy dữ liệu từ Request
            $type = isset($_GET['type']) ? $_GET['type'] : null;
            $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : null;

            if ($keyword) $keyword = inputClean($keyword);

            // Gọi Model để tìm kiếm
            $stmt = $this->userModel->no6_searchUsers($type, $keyword);
            $num = $stmt->rowCount();

            // Xử lý kết quả trả về
            if ($num > 0) {
                $users_arr = [];
                
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    
                    // Format lại từng item theo nhu cầu hiển thị
                    $user_item = [
                        'id' => $id,
                        'type' => $type, // 1: SV, 2: GV
                        'name' => $name,
                        'identity_code' => $identity_code,
                        'description' => html_entity_decode($description),
                        'avatar' => $avatar
                    ];
                    
                    array_push($users_arr, $user_item);
                }
                
                // Trả về 200 OK với danh sách
                sendResponse(200, 'Tìm thấy ' . $num . ' kết quả', $users_arr);
            } else {
                // Không tìm thấy cũng trả về 200 nhưng mảng rỗng
                sendResponse(200, 'Không tìm thấy kết quả nào', []);
            }

        } catch (Exception $e) {
            sendResponse(500, 'Lỗi Server: ' . $e->getMessage());
        }
    }
}