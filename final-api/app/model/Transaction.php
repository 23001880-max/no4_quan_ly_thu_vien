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

    // ========================================
    // NO11 FUNCTIONS - MƯỢN SÁCH
    // ========================================

    /**
     * No11 - Thêm giao dịch mượn sách mới
     * @param array $data - book_id, user_id, borrowed_date, return_plan_date, description
     * @return int|false - ID của transaction hoặc false
     */
    public function no11_insertTransaction($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (book_id, user_id, borrowed_date, return_plan_date, description) 
                  VALUES (:book_id, :user_id, :borrowed_date, :return_plan_date, :description)";
        
        $stmt = $this->conn->prepare($query);
        $result = $stmt->execute([
            ':book_id' => $data['book_id'],
            ':user_id' => $data['user_id'],
            ':borrowed_date' => $data['borrowed_date'],
            ':return_plan_date' => $data['return_plan_date'],
            ':description' => $data['description'] ?? ''
        ]);
        
        return $result ? $this->conn->lastInsertId() : false;
    }

    /**
     * No11 - Lấy danh sách user_id đang có sách quá hạn
     * @return array - Mảng các user_id
     */
    public function no11_getOverdueUserIds() {
        $today = date('Y-m-d');
        $query = "SELECT DISTINCT user_id FROM " . $this->table_name . " 
                  WHERE return_actual_date IS NULL 
                  AND return_plan_date < :today";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':today' => $today]);
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * No11 - Kiểm tra user có đang quá hạn không
     * @param int $userId
     * @return bool
     */
    public function no11_isUserOverdue($userId) {
        $today = date('Y-m-d');
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " 
                  WHERE user_id = :user_id 
                  AND return_actual_date IS NULL 
                  AND return_plan_date < :today";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':user_id' => $userId, ':today' => $today]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'] > 0;
    }
}