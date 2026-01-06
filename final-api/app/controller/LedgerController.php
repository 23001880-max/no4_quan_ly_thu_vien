<?php
require_once 'app/model/transaction.php';
require_once 'app/common/helper.php';

class LedgerController {
    private $db;
    private $transactionModel;

    public function __construct($db) {
        $this->db = $db;
        $this->transactionModel = new Transaction($db);
    }

    public function no9_list() {
        try {
            $data = $this->transactionModel->no9_getAllTransactions();
            sendResponse(200, "Lấy danh sách mượn trả thành công", $data);
        } catch (Exception $e) {
            sendResponse(500, "Lỗi Server: " . $e->getMessage());
        }
    }
}
