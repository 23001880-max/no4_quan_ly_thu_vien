<?php
/**
 * BookController.php
 * Module: Sách
 * Thành viên: No3 (Search), No4 (Create), No5 (Edit/Update)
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
     * No3 - Tìm kiếm sách (Giữ nguyên logic của No3)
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
                // Mở rộng tìm kiếm theo yêu cầu: name, description, author và tên thể loại
                $query .= " AND (
                    LOWER(name) LIKE :keyword 
                    OR LOWER(description) LIKE :keyword 
                    OR LOWER(author) LIKE :keyword
                    OR (category = 'KHTN' AND LOWER('Khoa học') LIKE :keyword)
                    OR (category = 'VH' AND LOWER('Tiểu thuyết') LIKE :keyword)
                    OR (category = 'MANGA' AND LOWER('Manga') LIKE :keyword)
                    OR (category = 'SGK' AND LOWER('Sách giáo khóa') LIKE :keyword)
                )";
                $params[':keyword'] = $searchPattern;
            }
            
            $countStmt = $this->db->prepare("SELECT COUNT(*) as total FROM (" . $query . ") as count_table");
            $countStmt->execute($params);
            $totalRows = (int)$countStmt->fetch(PDO::FETCH_ASSOC)['total'];
            $totalPages = max(1, ceil($totalRows / $perPage));
            
            $query .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($query);
            foreach ($params as $key => $value) { $stmt->bindValue($key, $value); }
            $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $books = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $bookObj = new Book($this->db);
                $bookObj->fill($row);
                $books[] = $bookObj->toArray();
            }
            return ['success' => true, 'data' => ['books' => $books, 'pagination' => ['current_page' => $page, 'total_pages' => $totalPages]]];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * No4 - Thêm sách mới
     */
    public function create() {
        try {
            $data = $this->extractPostData();
            $this->validateBookData($data);

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $upload = $this->handleUpload($_FILES['avatar']);
                $data['avatar'] = $upload;
            }

            $bookId = $this->bookModel->no4_insertBook($data);
            if ($bookId) sendResponse(201, "Thêm sách thành công", ['id' => $bookId]);
            else sendResponse(500, "Thêm sách thất bại");
        } catch (Exception $e) {
            sendResponse(500, $e->getMessage());
        }
    }

    /**
     * No5 - Lấy thông tin chi tiết để sửa
     */
    public function getDetail($id) {
        $row = $this->bookModel->getBookById($id);
        if (!$row) sendResponse(404, "Không tìm thấy sách");
        
        $bookObj = new Book($this->db);
        $bookObj->fill($row);
        sendResponse(200, "OK", $bookObj->toArray());
    }

    /**
     * No5 - Cập nhật sách
     */
    public function update() {
        try {
            $id = $_POST['id'] ?? null;
            if (!$id) sendResponse(400, "Thiếu ID sách");

            // Kiểm tra sách có đang được mượn
            if ($this->bookModel->isBookBorrowed($id)) {
                sendResponse(400, "Không thể sửa sách đang được mượn");
            }

            $data = $this->extractPostData();
            $this->validateBookData($data);

            // Giữ ảnh cũ nếu không upload ảnh mới
            $oldBook = $this->bookModel->getBookById($id);
            $data['avatar'] = $oldBook['avatar'];

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $data['avatar'] = $this->handleUpload($_FILES['avatar']);
            }

            if ($this->bookModel->no5_updateBook($id, $data)) {
                sendResponse(200, "Cập nhật thành công");
            } else {
                sendResponse(500, "Cập nhật thất bại");
            }
        } catch (Exception $e) {
            sendResponse(500, $e->getMessage());
        }
    }

    // --- HÀM PHỤ DÙNG CHUNG CHO NO4 VÀ NO5 (DRY - Don't Repeat Yourself) ---

    private function extractPostData() {
        return [
            'name' => inputClean($_POST['name'] ?? ''),
            'category' => inputClean($_POST['category'] ?? ''),
            'author' => inputClean($_POST['author'] ?? ''),
            'quantity' => intval($_POST['quantity'] ?? 0),
            'description' => inputClean($_POST['description'] ?? ''),
        ];
    }

    private function validateBookData($data) {
        if (empty($data['name'])) throw new Exception("Tên sách không được để trống");
        if (empty($data['author'])) throw new Exception("Tác giả không được để trống");
        if ($data['quantity'] < 0) throw new Exception("Số lượng không hợp lệ");
    }

    private function handleUpload($file) {
        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file['type'], $allowed)) throw new Exception("Chỉ chấp nhận ảnh JPG/PNG");
        
        $filename = 'book_' . time() . '_' . uniqid() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0777, true);
        
        if (move_uploaded_file($file['tmp_name'], UPLOAD_PATH . $filename)) return $filename;
        throw new Exception("Lỗi upload file");
    }

    /**
     * No3 - Xóa sách
     */
    public function delete($id) {
        try {
            // Kiểm tra sách có tồn tại
            $book = $this->bookModel->getBookById($id);
            if (!$book) sendResponse(404, "Không tìm thấy sách");

            // Kiểm tra sách có đang được mượn
            if ($this->bookModel->isBookBorrowed($id)) {
                sendResponse(400, "Không thể xóa sách đang được mượn");
            }

            $success = $this->bookModel->deleteBook($id);
            if ($success) sendResponse(200, "Xóa sách thành công");
            else sendResponse(500, "Xóa sách thất bại");
        } catch (Exception $e) {
            sendResponse(500, $e->getMessage());
        }
    }

    /**
     * No3 - Lấy danh sách sách đang được mượn
     */
    public function getBorrowedBooks() {
        try {
            $borrowedBookIds = $this->bookModel->getBorrowedBookIds();
            sendResponse(200, "OK", ['borrowedBookIds' => $borrowedBookIds]);
        } catch (Exception $e) {
            sendResponse(500, $e->getMessage());
        }
    }
}