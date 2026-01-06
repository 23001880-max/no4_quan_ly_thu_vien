<?php
class Transaction {
    private $conn;
    private $table_name = "book_transactions";
    
    private $id;
    private $book_id;
    private $user_id;
    private $borrowed_date;
    private $return_plan_date;
    private $return_actual_date;
    private $description;
    private $updated;
    private $created;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Getters đầy đủ
    public function getId() { return $this->id; }
    public function getBookId() { return $this->book_id; }
    public function getUserId() { return $this->user_id; }
    public function getBorrowedDate() { return $this->borrowed_date; }
    public function getReturnPlanDate() { return $this->return_plan_date; }
    public function getReturnActualDate() { return $this->return_actual_date; }
    public function getDescription() { return $this->description; }
    public function getUpdated() { return $this->updated; }
    public function getCreated() { return $this->created; }

    // Setters với logic Validation ngày tháng
    private function validateDate($date) {
        return (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/", $date));
    }

    public function setBorrowedDate($date) {
        if (!$this->validateDate($date)) throw new Exception("Ngày mượn sai định dạng.");
        $this->borrowed_date = $date;
    }

    public function setReturnPlanDate($date) {
        if (!$this->validateDate($date)) throw new Exception("Ngày hẹn trả sai định dạng.");
        $this->return_plan_date = $date;
    }

    public function setReturnActualDate($date) {
        if ($date !== NULL && !$this->validateDate($date)) throw new Exception("Ngày trả thực tế sai định dạng.");
        $this->return_actual_date = $date;
    }

    public function setBookId($val) { $this->book_id = (int)$val; }
    public function setUserId($val) { $this->user_id = (int)$val; }
    public function setDescription($val) { $this->description = htmlspecialchars($val); }

    public function fill($data) {
        $this->id = $data['id'] ?? null;
        $this->book_id = $data['book_id'] ?? null;
        $this->user_id = $data['user_id'] ?? null;
        $this->borrowed_date = $data['borrowed_date'] ?? null;
        $this->return_plan_date = $data['return_plan_date'] ?? null;
        $this->return_actual_date = $data['return_actual_date'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->updated = $data['updated'] ?? null;
        $this->created = $data['created'] ?? null;
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'book_id' => $this->book_id,
            'user_id' => $this->user_id,
            'borrowed_date' => $this->borrowed_date,
            'return_plan_date' => $this->return_plan_date,
            'return_actual_date' => $this->return_actual_date,
            'description' => $this->description,
            'status' => $this->calculateStatus() // Hàm logic gợi ý thêm cho No10
        ];
    }

    // Hàm logic phụ trợ cho bạn
    private function calculateStatus() {
        if ($this->return_actual_date) return "Đã trả";
        $today = date('Y-m-d');
        return ($today > $this->return_plan_date) ? "Quá hạn" : "Đang mượn";
    }

    // =========================================================================
    // KHU VỰC CỦA NO9 - LEDGER LIST
    // =========================================================================
    public function no9_getAllTransactions() {
        // Join 3 bảng để lấy tên Sách và tên Người dùng
        $query = "SELECT 
                    t.id, 
                    t.book_id, 
                    t.user_id, 
                    t.borrowed_date, 
                    t.return_plan_date, 
                    t.return_actual_date, 
                    t.description,
                    b.name as book_name,
                    u.name as user_name
                  FROM " . $this->table_name . " t
                  LEFT JOIN books b ON t.book_id = b.id
                  LEFT JOIN users u ON t.user_id = u.id
                  ORDER BY t.id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $transactions = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Tự fill data vào object để dùng lại hàm calculateStatus
            $this->fill($row);
            
            // Format lại data trả về cho FE
            $item = $this->toArray();
            $item['book_name'] = $row['book_name']; // Bổ sung thêm tên sách
            $item['user_name'] = $row['user_name']; // Bổ sung thêm tên user
            
            $transactions[] = $item;
        }

        return $transactions;
    }
}