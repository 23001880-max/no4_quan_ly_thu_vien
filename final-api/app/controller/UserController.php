<?php
/**
 * User Controller
 * Handles user-related operations
 * Used by: No 6 (Search), No 7 (Create), No 8 (Edit), No 13 (History)
 */

require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../common/define.php';
require_once __DIR__ . '/../model/User.php';

class UserController {
    private $userModel;
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new User($this->db);
    }
    
    /**
     * Handle incoming requests and route to appropriate method
     */
    public function handleRequest() {
        $action = $_GET['action'] ?? '';
        
        switch($action) {
            case 'search':
                $this->search();  // No 6
                break;
            case 'create':
                $this->create();  // No 7
                break;
            case 'get':
                $this->getUser();  // No 8 - Get user by ID
                break;
            case 'edit':
                $this->edit();    // No 8
                break;
            case 'history':
                $this->getBorrowHistory();  // No 13
                break;
            default:
                $this->sendResponse(400, 'Invalid action');
        }
    }
    
    // ========================================
    // NO 7: CREATE USER
    // ========================================
    
    /**
     * No 7: Create new user
     * Validates input, handles file upload, and inserts user into database
     */
    public function create() {
        try {
            // 1. Get and validate input data
            $type = $_POST['type'] ?? null;
            $name = $_POST['name'] ?? null;
            $user_code = $_POST['user_code'] ?? null;
            $description = $_POST['description'] ?? null;
            
            // Validate required fields
            if (empty($name)) {
                $this->sendResponse(400, 'Hãy nhập họ và tên. Không nhập quá 100 ký tự');
                return;
            }
            
            if (empty($type) || !in_array($type, ['1', '2'])) {
                $this->sendResponse(400, 'Hãy chọn phân loại');
                return;
            }
            
            if (empty($user_code)) {
                $this->sendResponse(400, 'Hãy nhập ID. Chỉ nhập không quá 10 ký tự chữ hoặc số tiếng Anh.');
                return;
            }
            
            if (empty($description)) {
                $this->sendResponse(400, 'Hãy nhập mô tả chi tiết. Không nhập quá 1000 ký tự');
                return;
            }
            
            // Validate field lengths
            if (strlen($name) > 100) {
                $this->sendResponse(400, 'Không nhập quá 100 ký tự cho họ và tên');
                return;
            }
            
            if (strlen($user_code) > 10) {
                $this->sendResponse(400, 'ID không được quá 10 ký tự');
                return;
            }
            
            // Validate user_code format (only English letters and numbers)
            if (!preg_match('/^[a-zA-Z0-9]+$/', $user_code)) {
                $this->sendResponse(400, 'ID chỉ được chứa chữ cái và số tiếng Anh');
                return;
            }
            
            if (strlen($description) > 1000) {
                $this->sendResponse(400, 'Mô tả không được quá 1000 ký tự');
                return;
            }
            
            // 2. Check if user_code already exists
            if ($this->userModel->no7_checkUserCodeExists($user_code)) {
                $this->sendResponse(409, 'Mã người dùng đã tồn tại');
                return;
            }
            
            // 3. Handle avatar file upload
            $avatarPath = null;
            if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
                $this->sendResponse(400, 'Hãy chọn avatar');
                return;
            }
            
            $avatarPath = $this->handleAvatarUpload();
            if ($avatarPath === false) {
                return; // Error response already sent in handleAvatarUpload()
            }
            
            // 4. Prepare data for insertion
            $data = [
                'type' => (int)$type,
                'name' => trim($name),
                'user_code' => trim($user_code),
                'avatar' => $avatarPath,
                'description' => trim($description)
            ];
            
            // 5. Insert user into database
            $userId = $this->userModel->no7_insertUser($data);
            
            if ($userId) {
                $this->sendResponse(200, 'Thêm người dùng thành công', [
                    'id' => $userId,
                    'type' => $data['type'],
                    'name' => $data['name'],
                    'user_code' => $data['user_code'],
                    'avatar' => $data['avatar']
                ]);
            } else {
                $this->sendResponse(500, 'Lỗi khi thêm người dùng vào database');
            }
            
        } catch (Exception $e) {
            $this->sendResponse(500, 'Lỗi server: ' . $e->getMessage());
        }
    }
    
    /**
     * Handle avatar file upload
     * @return string|false - File path on success, false on failure
     */
    private function handleAvatarUpload() {
        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $this->sendResponse(400, 'Lỗi khi upload file');
            return false;
        }
        
        $file = $_FILES['avatar'];
        
        // Validate file size (max 2MB)
        $maxSize = 2 * 1024 * 1024; // 2MB in bytes
        if ($file['size'] > $maxSize) {
            $this->sendResponse(413, 'File quá lớn. Kích thước tối đa là 2MB');
            return false;
        }
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            $this->sendResponse(415, 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF)');
            return false;
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'user_' . time() . '_' . uniqid() . '.' . $extension;
        
        // Upload directory
        $uploadDir = UPLOAD_PATH;
        
        // Create directory if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $targetPath = $uploadDir . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Return relative path for database storage
            return $filename;
        } else {
            $this->sendResponse(500, 'Lỗi khi lưu file');
            return false;
        }
    }
    
    // ========================================
    // NO 6: SEARCH USER (To be implemented)
    // ========================================
    public function search() {
        $this->sendResponse(501, 'Search function not implemented yet (No 6)');
    }
    
    // ========================================
    // NO 8: GET USER (For edit form)
    // ========================================
    public function getUser() {
        try {
            $id = $_GET['id'] ?? null;
            
            if (empty($id)) {
                $this->sendResponse(400, 'Missing user ID');
                return;
            }
            
            $user = $this->userModel->no8_getUserById($id);
            
            if ($user) {
                $this->sendResponse(200, 'User retrieved successfully', $user);
            } else {
                $this->sendResponse(404, 'User not found');
            }
        } catch (Exception $e) {
            $this->sendResponse(500, 'Server error: ' . $e->getMessage());
        }
    }
    
    // ========================================
    // NO 8: EDIT USER
    // ========================================
    public function edit() {
        try {
            // 1. Get and validate input data
            $id = $_POST['id'] ?? null;
            $type = $_POST['type'] ?? null;
            $name = $_POST['name'] ?? null;
            $user_code = $_POST['user_code'] ?? null;
            $description = $_POST['description'] ?? null;
            $existing_avatar = $_POST['existing_avatar'] ?? null;
            
            // Validate ID
            if (empty($id)) {
                $this->sendResponse(400, 'Missing user ID');
                return;
            }
            
            // Check if user exists
            $existingUser = $this->userModel->no8_getUserById($id);
            if (!$existingUser) {
                $this->sendResponse(404, 'User not found');
                return;
            }
            
            // Validate required fields
            if (empty($name)) {
                $this->sendResponse(400, 'Hãy nhập họ và tên. Không nhập quá 100 ký tự');
                return;
            }
            
            if (empty($type) || !in_array($type, ['1', '2'])) {
                $this->sendResponse(400, 'Hãy chọn phân loại');
                return;
            }
            
            if (empty($user_code)) {
                $this->sendResponse(400, 'Hãy nhập ID. Chỉ nhập không quá 10 ký tự chữ hoặc số tiếng Anh.');
                return;
            }
            
            if (empty($description)) {
                $this->sendResponse(400, 'Hãy nhập mô tả chi tiết. Không nhập quá 1000 ký tự');
                return;
            }
            
            // Validate field lengths
            if (strlen($name) > 100) {
                $this->sendResponse(400, 'Không nhập quá 100 ký tự cho họ và tên');
                return;
            }
            
            if (strlen($user_code) > 10) {
                $this->sendResponse(400, 'ID không được quá 10 ký tự');
                return;
            }
            
            // Validate user_code format
            if (!preg_match('/^[a-zA-Z0-9]+$/', $user_code)) {
                $this->sendResponse(400, 'ID chỉ được chứa chữ cái và số tiếng Anh');
                return;
            }
            
            if (strlen($description) > 1000) {
                $this->sendResponse(400, 'Mô tả không được quá 1000 ký tự');
                return;
            }
            
            // 2. Check if user_code already exists (excluding current user)
            if ($this->userModel->no8_checkUserCodeExistsExcept($user_code, $id)) {
                $this->sendResponse(409, 'Mã người dùng đã tồn tại');
                return;
            }
            
            // 3. Handle avatar file upload (optional)
            $avatarPath = $existing_avatar; // Keep existing by default
            
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadedAvatar = $this->handleAvatarUpload();
                if ($uploadedAvatar === false) {
                    return; // Error response already sent
                }
                $avatarPath = $uploadedAvatar;
            }
            
            // 4. Prepare data for update
            $data = [
                'type' => (int)$type,
                'name' => trim($name),
                'user_code' => trim($user_code),
                'avatar' => $avatarPath,
                'description' => trim($description)
            ];
            
            // 5. Update user in database
            $success = $this->userModel->no8_updateUser($id, $data);
            
            if ($success) {
                $this->sendResponse(200, 'Cập nhật người dùng thành công', [
                    'id' => $id,
                    'type' => $data['type'],
                    'name' => $data['name'],
                    'user_code' => $data['user_code'],
                    'avatar' => $data['avatar']
                ]);
            } else {
                $this->sendResponse(500, 'Lỗi khi cập nhật người dùng');
            }
            
        } catch (Exception $e) {
            $this->sendResponse(500, 'Lỗi server: ' . $e->getMessage());
        }
    }
    
    // ========================================
    // NO 13: USER BORROW HISTORY (To be implemented)
    // ========================================
    public function getBorrowHistory() {
        $this->sendResponse(501, 'Borrow history function not implemented yet (No 13)');
    }
    
    // ========================================
    // HELPER METHODS
    // ========================================
    
    /**
     * Send JSON response
     * @param int $status - HTTP status code
     * @param string $message - Response message
     * @param array $data - Optional data to include
     */
    private function sendResponse($status, $message, $data = null) {
        http_response_code($status);
        
        $response = [
            'status' => $status,
            'message' => $message
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }
}
?>
