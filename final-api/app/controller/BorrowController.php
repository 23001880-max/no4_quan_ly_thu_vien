<?php
/**
 * BorrowController.php
 * Module: Mượn sách
 * Thành viên: No11
 * 
 */

require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../common/helper.php';
require_once __DIR__ . '/../model/Book.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/Transaction.php';

class BorrowController {
    private $db;
    private $transactionModel;

    public function __construct($db) {
        $this->db = $db;
        $this->transactionModel = new Transaction($db);
    }

    /**
     * No11 - Lấy danh sách sách có thể mượn (quantity > 0)
     * GET /borrow.php?action=get_books
     */
    public function no11_getAvailableBooks() {
        try {
            $query = "SELECT id, name, author, quantity, category 
                      FROM books 
                      WHERE quantity > 0 
                      ORDER BY name ASC";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            sendResponse(200, 'Lấy danh sách sách thành công', $books);
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi: ' . $e->getMessage());
        }
    }

    /**
     * No11 - Lấy danh sách người dùng có thể mượn sách
     * Điều kiện: Không có sách nào đang mượn quá hạn
     * GET /borrow.php?action=get_users
     */
    public function no11_getEligibleUsers() {
        try {
            $overdueUserIds = $this->transactionModel->no11_getOverdueUserIds();
            
            if (!empty($overdueUserIds)) {
                $placeholders = implode(',', array_fill(0, count($overdueUserIds), '?'));
                $query = "SELECT id, name, identity_code, type 
                          FROM users 
                          WHERE id NOT IN ($placeholders)
                          ORDER BY name ASC";
                $stmt = $this->db->prepare($query);
                $stmt->execute($overdueUserIds);
            } else {
                $query = "SELECT id, name, identity_code, type 
                          FROM users 
                          ORDER BY name ASC";
                $stmt = $this->db->prepare($query);
                $stmt->execute();
            }
            
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($users as &$user) {
                $user['type_name'] = ($user['type'] == 1) ? 'Sinh viên' : 'Giáo viên';
            }
            
            sendResponse(200, 'Lấy danh sách người dùng thành công', $users);
        } catch (Exception $e) {
            sendResponse(500, 'Lỗi: ' . $e->getMessage());
        }
    }

    /**
     * No11 - Thực hiện mượn sách
     * POST /borrow.php?action=borrow
     * Body: book_id, user_id, borrowed_date, return_plan_date
     */
    public function no11_borrowBook() {
        try {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            
            if (stripos($contentType, 'application/json') !== false) {
                $data = json_decode(file_get_contents('php://input'), true);
            } else {
                $data = $_POST;
            }
            
            $bookId = isset($data['book_id']) ? (int)$data['book_id'] : null;
            $userId = isset($data['user_id']) ? (int)$data['user_id'] : null;
            $borrowedDate = isset($data['borrowed_date']) ? inputClean($data['borrowed_date']) : null;
            $returnPlanDate = isset($data['return_plan_date']) ? inputClean($data['return_plan_date']) : null;
            $description = isset($data['description']) ? inputClean($data['description']) : '';

            $errors = $this->no11_validateBorrowData($bookId, $userId, $borrowedDate, $returnPlanDate);
            if (!empty($errors)) {
                sendResponse(400, $errors[0], ['errors' => $errors]);
            }

            $bookQuery = "SELECT id, name, quantity FROM books WHERE id = :id";
            $bookStmt = $this->db->prepare($bookQuery);
            $bookStmt->execute([':id' => $bookId]);
            $book = $bookStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$book) {
                sendResponse(404, 'Sách không tồn tại');
            }
            
            if ($book['quantity'] <= 0) {
                sendResponse(400, 'Sách đã hết, không thể mượn');
            }

            if ($this->transactionModel->no11_isUserOverdue($userId)) {
                sendResponse(400, 'Người dùng đang có sách quá hạn, không thể mượn thêm');
            }

            $this->db->beginTransaction();

            $transactionId = $this->transactionModel->no11_insertTransaction([
                'book_id' => $bookId,
                'user_id' => $userId,
                'borrowed_date' => $borrowedDate,
                'return_plan_date' => $returnPlanDate,
                'description' => $description
            ]);

            if (!$transactionId) {
                $this->db->rollBack();
                sendResponse(500, 'Lỗi khi tạo phiếu mượn');
            }

            $updateBookQuery = "UPDATE books SET quantity = quantity - 1 WHERE id = :id";
            $updateBookStmt = $this->db->prepare($updateBookQuery);
            $updateBookStmt->execute([':id' => $bookId]);

            $this->db->commit();

            $userQuery = "SELECT name FROM users WHERE id = :id";
            $userStmt = $this->db->prepare($userQuery);
            $userStmt->execute([':id' => $userId]);
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);

            sendResponse(200, 'Mượn sách thành công', [
                'transaction_id' => $transactionId,
                'book_name' => $book['name'],
                'user_name' => $user['name'],
                'borrowed_date' => $borrowedDate,
                'return_plan_date' => $returnPlanDate
            ]);

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            sendResponse(500, 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }

    /**
     * No11 - Validate dữ liệu mượn sách
     * Theo spec: required cho tất cả 4 fields
     */
    private function no11_validateBorrowData($bookId, $userId, $borrowedDate, $returnPlanDate) {
        $errors = [];

        if (empty($bookId)) {
            $errors[] = 'Hãy chọn sách';
        }

        if (empty($userId)) {
            $errors[] = 'Hãy chọn người dùng';
        }

        if (empty($borrowedDate)) {
            $errors[] = 'Hãy nhập ngày mượn';
        } elseif (!$this->no11_isValidDate($borrowedDate)) {
            $errors[] = 'Ngày mượn không đúng định dạng (YYYY-MM-DD)';
        }

        if (empty($returnPlanDate)) {
            $errors[] = 'Hãy nhập ngày trả';
        } elseif (!$this->no11_isValidDate($returnPlanDate)) {
            $errors[] = 'Ngày trả không đúng định dạng (YYYY-MM-DD)';
        }

        if (!empty($borrowedDate) && !empty($returnPlanDate)) {
            if ($returnPlanDate <= $borrowedDate) {
                $errors[] = 'Ngày trả phải sau ngày mượn';
            }
        }

        return $errors;
    }

    /**
     * No11 - Kiểm tra định dạng ngày YYYY-MM-DD hoặc YYYY-MM-DD HH:MM:SS
     */
    private function no11_isValidDate($date) {
        $datePattern = "/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/";
        $datetimePattern = "/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1]) ([01][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/";
        
        return preg_match($datePattern, $date) || preg_match($datetimePattern, $date);
    }
}
