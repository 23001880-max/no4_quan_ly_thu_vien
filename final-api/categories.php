<?php
/**
 * categories.php
 * API endpoint for managing book categories via JSON file
 * Provides CRUD operations for category management
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include helper function for consistent responses
require_once __DIR__ . '/app/common/helper.php';

// JSON file path
$jsonFile = __DIR__ . '/web/json/categories.json';

/**
 * Get all categories from JSON file
 */
function getCategories() {
    global $jsonFile;
    
    if (!file_exists($jsonFile)) {
        return [];
    }
    
    $json = file_get_contents($jsonFile);
    $data = json_decode($json, true);
    
    return $data['categories'] ?? [];
}

/**
 * Save categories to JSON file
 */
function saveCategories($categories) {
    global $jsonFile;
    
    // Ensure directory exists
    $dir = dirname($jsonFile);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    $data = [
        'categories' => $categories,
        'last_updated' => date('c')
    ];
    
    $result = file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    if ($result === false) {
        throw new Exception("Không thể ghi vào file JSON. Kiểm tra quyền thư mục.");
    }
    
    return true;
}

/**
 * Check if category code already exists
 */
function categoryExists($code) {
    $categories = getCategories();
    foreach ($categories as $category) {
        if ($category['code'] === $code) {
            return true;
        }
    }
    return false;
}

/**
 * Get category by code
 */
function getCategoryByCode($code) {
    $categories = getCategories();
    foreach ($categories as $category) {
        if ($category['code'] === $code) {
            return $category;
        }
    }
    return null;
}

try {
    $action = $_GET['action'] ?? 'list';
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    
    switch ($action) {
        case 'list':
            // Get all categories
            $categories = getCategories();
            sendResponse(200, 'Lấy danh sách thể loại thành công', $categories);
            break;
            
        case 'add':
            // Add new category
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần POST)');
            }
            
            $code = trim($input['code'] ?? '');
            $name = trim($input['name'] ?? '');
            
            if (empty($code)) {
                sendResponse(400, 'Mã thể loại không được để trống');
            }
            
            if (empty($name)) {
                sendResponse(400, 'Tên thể loại không được để trống');
            }
            
            if (strlen($code) > 10) {
                sendResponse(400, 'Mã thể loại không quá 10 ký tự');
            }
            
            if (strlen($name) > 100) {
                sendResponse(400, 'Tên thể loại không quá 100 ký tự');
            }
            
            if (categoryExists($code)) {
                sendResponse(400, 'Mã thể loại đã tồn tại');
            }
            
            $categories = getCategories();
            $newCategory = [
                'code' => $code,
                'name' => $name,
                'active' => true
            ];
            
            $categories[] = $newCategory;
            saveCategories($categories);
            
            sendResponse(201, 'Thêm thể loại thành công', $newCategory);
            break;
            
        case 'remove':
            // Remove category
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                sendResponse(405, 'Phương thức không hợp lệ (Cần DELETE)');
            }
            
            $code = trim($_GET['code'] ?? '');
            
            if (empty($code)) {
                sendResponse(400, 'Thiếu mã thể loại cần xóa');
            }
            
            $category = getCategoryByCode($code);
            if (!$category) {
                sendResponse(404, 'Không tìm thấy thể loại');
            }
            
            // Check if category is being used by books
            require_once __DIR__ . '/app/common/db.php';
            require_once __DIR__ . '/app/common/helper.php';
            
            $database = new Database();
            $db = $database->getConnection();
            
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM books WHERE category = :category");
            $stmt->execute([':category' => $code]);
            $bookCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            if ($bookCount > 0) {
                sendResponse(400, "Không thể xóa thể loại '$code'. Đang có $bookCount sách sử dụng.");
            }
            
            // Remove category
            $categories = getCategories();
            $filteredCategories = array_filter($categories, function($cat) use ($code) {
                return $cat['code'] !== $code;
            });
            
            saveCategories(array_values($filteredCategories));
            
            sendResponse(200, 'Xóa thể loại thành công');
            break;
            
        case 'check_usage':
            // Check if category has books
            $code = trim($_GET['code'] ?? '');
            
            if (empty($code)) {
                sendResponse(400, 'Thiếu mã thể loại');
            }
            
            require_once __DIR__ . '/app/common/db.php';
            require_once __DIR__ . '/app/common/helper.php';
            
            $database = new Database();
            $db = $database->getConnection();
            
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM books WHERE category = :category");
            $stmt->execute([':category' => $code]);
            $bookCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            sendResponse(200, 'Kiểm tra sử dụng thể loại', [
                'code' => $code,
                'book_count' => (int)$bookCount,
                'can_delete' => $bookCount == 0
            ]);
            break;
            
        default:
            sendResponse(400, 'Action không hợp lệ. Các action hỗ trợ: list, add, remove, check_usage');
            break;
    }
    
} catch (Exception $e) {
    sendResponse(500, 'Lỗi hệ thống: ' . $e->getMessage());
}

?>
