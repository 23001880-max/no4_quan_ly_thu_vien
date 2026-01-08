<?php
require_once __DIR__ . '/../model/Transaction.php';
require_once __DIR__ . '/../model/Book.php';
require_once __DIR__ . '/../model/User.php';

class LedgerController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Lấy danh sách Sách & Người dùng cho 2 ô Selectbox
     */
    public function getInitialData() {
        $bookModel = new Book($this->db);
        $userModel = new User($this->db);

        $data = [
            'books' => $bookModel->getSearchList(),
            'users' => $userModel->getSearchList()
        ];
        sendResponse(200, "OK", $data);
    }

    /**
     * Thực hiện tìm kiếm nâng cao
     */
    public function advancedSearch() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $filters = [
            'book_id' => $input['book_id'] ?? null,
            'user_id' => $input['user_id'] ?? null,
            'status' => $input['status'] ?? null,
            'overdue_level' => $input['overdue_level'] ?? null
        ];
        $page = $input['page'] ?? 1;

        $transactionModel = new Transaction($this->db);
        $result = $transactionModel->no10_advancedSearch($filters, $page);

        sendResponse(200, "Tìm thấy " . $result['pagination']['total'] . " bản ghi", $result);
    }
}