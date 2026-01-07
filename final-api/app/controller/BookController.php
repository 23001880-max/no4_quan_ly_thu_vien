<?php
/**
 * BookController.php
 * Xử lý các nghiệp vụ liên quan đến sách
 * Người làm: No3 (Search), No4 (Create)
 */

require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../common/helper.php';
require_once __DIR__ . '/../model/Book.php';

class BookController {
    private $db;
    private $bookModel;

    public function __construct($db) {
        $this->db = $db;
        $this->bookModel = new Book($db);
    }

    /**
     * No3 - Tìm kiếm sách với phân trang và lọc
     */
    public function search($category = null, $keyword = null, $page = 1, $perPage = 8) {
        try {
            $offset = max(0, ($page - 1) * $perPage);
            $query = "SELECT * FROM books WHERE 1=1";
            $params = [];
            
            if (!empty($category)) {
                $query .= " AND category = :category";
                $params[':category'] = $category;
            }
            
            if (!empty($keyword)) {
                $searchPattern = "%" . strtolower(trim($keyword)) . "%";
                $query .= " AND (LOWER(name) LIKE :keyword OR LOWER(description) LIKE :keyword)";
                $params[':keyword'] = $searchPattern;
            }
            
            // Đếm tổng số để phân trang
            $countQuery = "SELECT COUNT(*) as total FROM (" . $query . ") as count_table";
            $countStmt = $this->db->prepare($countQuery);
            $countStmt->execute($params);
            $totalRows = (int)$countStmt->fetch(PDO::FETCH_ASSOC)['total'];
            $totalPages = max(1, ceil($totalRows / $perPage));
            
            // Thêm phân trang
            $query .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($query);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            
            $stmt->execute();
            
            $books = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $book = new Book($this->db);
                $book->fill($row);
                $books[] = $book->toArray();
            }
            
            return [
                'success' => true,
                'data' => [
                    'books' => $books,
                    'pagination' => [
                        'current_page' => (int)$page,
                        'per_page' => (int)$perPage,
                        'total' => (int)$totalRows,
                        'total_pages' => $totalPages
                    ]
                ]
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * No4 - Xử lý thêm sách mới
     */
    public function create() {
        try {
            // Lấy dữ liệu từ $_POST (vì có upload file nên không dùng json_decode)
            $data = [
                'name' => inputClean($_POST['name'] ?? ''),
                'category' => inputClean($_POST['category'] ?? ''),
                'author' => inputClean($_POST['author'] ?? ''),
                'quantity' => intval($_POST['quantity'] ?? 0),
                'description' => inputClean($_POST['description'] ?? ''),
                'avatar' => null
            ];

            // Validation cơ bản
            if (empty($data['name'])) sendResponse(400, "Tên sách không được để trống");
            if (empty($data['author'])) sendResponse(400, "Tác giả không được để trống");

            // Xử lý upload ảnh (nếu có) thông qua hàm phụ bên dưới
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = $this->no4_uploadAvatar($_FILES['avatar']);
                if ($uploadResult['success']) {
                    $data['avatar'] = $uploadResult['filename'];
                } else {
                    sendResponse(400, $uploadResult['message']);
                }
            }

            // Gọi hàm insert của Model (Bạn cần kiểm tra file Model/Book.php đã có hàm này chưa)
            $bookId = $this->bookModel->no4_insertBook($data);

            if ($bookId) {
                sendResponse(201, "Thêm sách thành công", ['id' => $bookId]);
            } else {
                sendResponse(500, "Thêm sách thất bại");
            }
        } catch (Exception $e) {
            sendResponse(500, "Lỗi: " . $e->getMessage());
        }
    }

    /**
     * No4 - Hàm phụ hỗ trợ upload ảnh
     */
    private function no4_uploadAvatar($file) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $maxSize = 2 * 1024 * 1024; // Giới hạn 2MB cho an toàn

        if (!in_array($file['type'], $allowedTypes)) return ['success' => false, 'message' => 'Chỉ chấp nhận ảnh JPG/PNG'];
        if ($file['size'] > $maxSize) return ['success' => false, 'message' => 'Ảnh không được vượt quá 2MB'];

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'book_' . time() . '_' . uniqid() . '.' . $extension;
        
        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0777, true);

        if (move_uploaded_file($file['tmp_name'], UPLOAD_PATH . $filename)) {
            return ['success' => true, 'filename' => $filename];
        }
        return ['success' => false, 'message' => 'Không thể lưu file vào server'];
    }
}