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
     * No 10: Thực hiện tìm kiếm nâng cao (Phần của Trưởng nhóm)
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
            $page = $input['page'] ?? 1;

            // Sử dụng hàm search nâng cao mà bạn đã viết trong Model
            $result = $this->transactionModel->no10_advancedSearch($filters, $page);

            sendResponse(200, "Tìm thấy " . $result['pagination']['total'] . " bản ghi", $result);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi tìm kiếm: " . $e->getMessage());
        }
    }
    /**
    * No12: Lịch sử mượn trả theo sách
    */
    public function getBookHistory() {
        try {
            $bookId = $_GET['book_id'] ?? null;
            $page = $_GET['page'] ?? 1;
        
            if (!$bookId) {
                sendResponse(400, "Thiếu book_id");
            }
        
            // Lấy thông tin sách
            $bookModel = new Book($this->db);
            $book = $bookModel->getBookById($bookId);
        
            if (!$book) {
                sendResponse(404, "Không tìm thấy sách");
            }
        
            $result = $this->transactionModel->no12_getBookHistory($bookId, $page);
            $result['book_info'] = $book; // Thêm thông tin sách
        
            sendResponse(200, "Lấy lịch sử thành công", $result);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi: " . $e->getMessage());
        }
    }
}