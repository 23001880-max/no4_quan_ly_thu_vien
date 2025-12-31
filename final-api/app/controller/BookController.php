<?php
// final-api/app/controller/BookController.php
// Controller cho Book (No3, No4, No5)

require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../model/book.php';
require_once __DIR__ . '/../common/helper.php';

class BookController {
    
    /**
     * No5 - Lấy thông tin sách theo ID để edit
     * GET /api/books/edit/{id}
     */
    public function no5_getBookForEdit() {
        try {
            $bookId = $_GET['id'] ?? null;
            
            if (!$bookId) {
                sendResponse(400, 'Thiếu ID sách', null);
                return;
            }
            
            $book = no5_getBookById($bookId);
            
            if (!$book) {
                sendResponse(404, 'Không tìm thấy sách', null);
                return;
            }
            
            sendResponse(200, 'Lấy thông tin sách thành công', $book);
            
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi server: ' . $e->getMessage(), null);
        }
    }
    
    /**
     * No5 - Cập nhật thông tin sách
     * POST /api/books/update
     */
    public function no5_updateBook() {
        try {
            // Validate input
            $bookId = $_POST['id'] ?? null;
            $name = $_POST['name'] ?? null;
            $category = $_POST['category'] ?? null;
            $author = $_POST['author'] ?? null;
            $quantity = $_POST['quantity'] ?? null;
            $description = $_POST['description'] ?? null;
            
            // Validation
            $errors = [];
            
            if (!$bookId) {
                $errors[] = 'Thiếu ID sách';
            }
            
            if (empty(trim($name))) {
                $errors[] = 'Hãy nhập tên sách.';
            } else if (strlen($name) > 100) {
                $errors[] = 'Tên sách không nhập quá 100 ký tự';
            }
            
            if (empty($category)) {
                $errors[] = 'Hãy chọn thể loại';
            } else {
                $validCategories = ['Khoa học', 'Tiểu thuyết', 'Manga', 'Sách giáo khoa'];
                if (!in_array($category, $validCategories)) {
                    $errors[] = 'Thể loại không hợp lệ';
                }
            }
            
            if (empty(trim($author))) {
                $errors[] = 'Hãy nhập tên tác giả';
            } else if (strlen($author) > 250) {
                $errors[] = 'Tên tác giả không nhập quá 250 ký tự';
            }
            
            if (empty($quantity)) {
                $errors[] = 'Hãy nhập số lượng';
            } else if (!preg_match('/^\d{1,2}$/', $quantity)) {
                $errors[] = 'Hãy nhập số lượng ít hơn hoặc bằng 2 chữ số';
            }
            
            if (empty(trim($description))) {
                $errors[] = 'Hãy nhập mô tả chi tiết';
            } else if (strlen($description) > 1000) {
                $errors[] = 'Mô tả không nhập quá 1000 ký tự';
            }
            
            if (!empty($errors)) {
                sendResponse(400, implode(', ', $errors), null);
                return;
            }
            
            // Handle file upload if new avatar is provided
            $avatarFileName = null;
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $avatarFileName = $this->no5_handleFileUpload($_FILES['avatar']);
                if (!$avatarFileName) {
                    sendResponse(400, 'Không thể upload avatar', null);
                    return;
                }
            }
            
            // Prepare data for update
            $updateData = [
                'id' => $bookId,
                'name' => $name,
                'category' => $category,
                'author' => $author,
                'quantity' => (int)$quantity,
                'description' => $description
            ];
            
            if ($avatarFileName) {
                $updateData['avatar'] = $avatarFileName;
            }
            
            // Update book in database
            $result = no5_updateBook($updateData);
            
            if ($result) {
                sendResponse(200, 'Cập nhật sách thành công', $updateData);
            } else {
                sendResponse(500, 'Không thể cập nhật sách', null);
            }
            
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi server: ' . $e->getMessage(), null);
        }
    }
    
    /**
     * No5 - Xử lý upload file avatar
     * @param array $file - File từ $_FILES
     * @return string|false - Tên file đã lưu hoặc false nếu lỗi
     */
    private function no5_handleFileUpload($file) {
        try {
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!in_array($file['type'], $allowedTypes)) {
                return false;
            }
            
            // Validate file size (max 5MB)
            if ($file['size'] > 5 * 1024 * 1024) {
                return false;
            }
            
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = 'book_' . time() . '_' . uniqid() . '.' . $extension;
            
            // Upload directory
            $uploadDir = __DIR__ . '/../../web/avatar/';
            
            // Create directory if not exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $uploadPath = $uploadDir . $fileName;
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                return $fileName;
            }
            
            return false;
            
        } catch (Exception $e) {
            error_log('Error uploading file: ' . $e->getMessage());
            return false;
        }
    }
}
?>