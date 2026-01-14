<?php
/**
 * LedgerController.php
 * Module: Sổ cái mượn trả
 * Thành viên: No 9 (Danh sách cơ bản), No 10 (Tìm kiếm nâng cao - Lead)
 */

require_once __DIR__ . '/../model/Transaction.php';
require_once __DIR__ . '/../model/Book.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../common/helper.php';

class LedgerController {
    private $db;
    private $transactionModel;

    public function __construct($db) {
        $this->db = $db;
        // Khởi tạo Model Transaction dùng chung cho cả No 9 và No 10
        $this->transactionModel = new Transaction($this->db);
    }

    /**
     * No 9: Lấy danh sách mượn trả cơ bản
     */
    public function no9_list() {
        try {
            // Hàm này cần được bạn No 9 viết trong model/Transaction.php
            $data = $this->transactionModel->no9_getAllTransactions();
            sendResponse(200, "Lấy danh sách mượn trả thành công", $data);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi Server: " . $e->getMessage());
        }
    }

    /**
     * No 9: Tìm kiếm theo sách và/hoặc người dùng
     */
    public function no9_search() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            $bookId = $input['book_id'] ?? null;
            $userId = $input['user_id'] ?? null;
            
            $data = $this->transactionModel->no9_searchTransactions($bookId, $userId);
            sendResponse(200, "Tìm thấy " . count($data) . " bản ghi", $data);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi tìm kiếm: " . $e->getMessage());
        }
    }

    /**
     * No 9: Trả sách
     */
    public function no9_returnBook() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            $transactionId = $input['transaction_id'] ?? null;
            
            if (empty($transactionId)) {
                sendResponse(400, "Thiếu mã giao dịch");
            }
            
            $result = $this->transactionModel->no9_returnBook($transactionId);
            
            if ($result) {
                sendResponse(200, "Trả sách thành công");
            } else {
                sendResponse(400, "Không thể trả sách");
            }
        } catch (Exception $e) {
            sendResponse(500, "Lỗi trả sách: " . $e->getMessage());
        }
    }

    /**
     * No 9: Lấy dữ liệu khởi tạo (danh sách sách và người dùng)
     */
    public function no9_getInitialData() {
        try {
            $bookModel = new Book($this->db);
            $userModel = new User($this->db);

            $data = [
                'books' => $bookModel->getSearchList(),
                'users' => $userModel->getSearchList()
            ];
            sendResponse(200, "OK", $data);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi lấy dữ liệu: " . $e->getMessage());
        }
    }

    /**
     * No 10: Lấy danh sách Sách & Người dùng cho 2 ô Selectbox (Phục vụ Search nâng cao)
     */
    public function getInitialData() {
        try {
            $bookModel = new Book($this->db);
            $userModel = new User($this->db);

            $data = [
                'books' => $bookModel->getSearchList(),
                'users' => $userModel->getSearchList()
            ];
            sendResponse(200, "OK", $data);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi lấy dữ liệu: " . $e->getMessage());
        }
    }

    /**
     * No 10: Thực hiện tìm kiếm nâng cao
     */
    public function advancedSearch() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            $filters = [
                'book_id' => $input['book_id'] ?? null,
                'user_id' => $input['user_id'] ?? null,
                'status' => $input['status'] ?? null,
                'overdue_level' => $input['overdue_level'] ?? null
            ];

            // ÉP KIỂU VÀ KIỂM TRA PAGE (Rất quan trọng)
            $page = (isset($input['page']) && is_numeric($input['page'])) ? (int)$input['page'] : 1;

            $result = $this->transactionModel->no10_advancedSearch($filters, $page);

            sendResponse(200, "Tìm thấy " . $result['pagination']['total'] . " bản ghi", $result);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi tìm kiếm: " . $e->getMessage());
        }
    }
    /**
    * No12: Lịch sử mượn trả theo sách
    */
    public function searchBorrowHistory() {
        try {
            // Nhận input từ query string hoặc POST body
            $bookId = $_GET['book_id'] ?? $_POST['book_id'] ?? null;
            $userId = $_GET['user_id'] ?? $_POST['user_id'] ?? null;
            $page = $_GET['page'] ?? $_POST['page'] ?? 1;
        
            // Validate: ít nhất phải có 1 điều kiện
            if (empty($bookId) && empty($userId)) {
                sendResponse(400, "Vui lòng chọn ít nhất Sách hoặc Người dùng để tìm kiếm");
            }
        
            $result = $this->transactionModel->no12_searchBorrowHistory(
                $bookId, 
                $userId, 
                $page, 
                10  // 10 records per page
            );
        
            sendResponse(200, "Tìm thấy " . $result['pagination']['total'] . " bản ghi", $result);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi: " . $e->getMessage());
        }
    }
}