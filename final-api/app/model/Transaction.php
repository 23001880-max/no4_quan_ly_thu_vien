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

    // Thêm vào class Transaction trong app/model/Transaction.php

    public function no10_advancedSearch($filters, $page = 1, $perPage = 8) {
        $offset = ($page - 1) * $perPage;
        
        // 1. Câu query cơ bản kèm tính toán trạng thái và ngày quá hạn
        $sql = "SELECT bt.*, b.name as book_name, u.name as user_name,
                DATEDIFF(CURRENT_DATE(), bt.return_plan_date) as overdue_days,
                CASE 
                    WHEN bt.return_actual_date IS NOT NULL THEN 'Đã trả'
                    WHEN CURRENT_DATE() > bt.return_plan_date THEN 'Quá hạn'
                    ELSE 'Đang mượn'
                END as current_status
                FROM " . $this->table_name . " bt
                JOIN books b ON bt.book_id = b.id
                JOIN users u ON bt.user_id = u.id
                WHERE 1=1";

        $params = [];

        // 2. Xử lý các bộ lọc động
        if (!empty($filters['book_id'])) {
            $sql .= " AND bt.book_id = :book_id";
            $params[':book_id'] = $filters['book_id'];
        }
        if (!empty($filters['user_id'])) {
            $sql .= " AND bt.user_id = :user_id";
            $params[':user_id'] = $filters['user_id'];
        }
        
        // Lọc theo trạng thái
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'Đã trả') {
                $sql .= " AND bt.return_actual_date IS NOT NULL";
            } elseif ($filters['status'] === 'Quá hạn') {
                $sql .= " AND bt.return_actual_date IS NULL AND CURRENT_DATE() > bt.return_plan_date";
            } elseif ($filters['status'] === 'Đang mượn') {
                $sql .= " AND bt.return_actual_date IS NULL AND CURRENT_DATE() <= bt.return_plan_date";
            }
        }

        // Lọc theo cấp độ quá hạn (Chỉ có tác dụng nếu chưa trả)
        if (!empty($filters['overdue_level']) && $filters['status'] !== 'Đã trả') {
            $sql .= " AND bt.return_actual_date IS NULL AND CURRENT_DATE() > bt.return_plan_date";
            $diff = "DATEDIFF(CURRENT_DATE(), bt.return_plan_date)";
            switch ($filters['overdue_level']) {
                case 'Dưới 1 ngày': $sql .= " AND $diff <= 1"; break;
                case 'Từ 2 - 5 ngày': $sql .= " AND $diff BETWEEN 2 AND 5"; break;
                case 'Từ 6 - 10 ngày': $sql .= " AND $diff BETWEEN 6 AND 10"; break;
                case 'Trên 10 ngày': $sql .= " AND $diff > 10"; break;
            }
        }

        // 3. Đếm tổng số bản ghi (cho phân trang)
        $countSql = "SELECT COUNT(*) FROM (" . $sql . ") as total_count";
        $countStmt = $this->conn->prepare($countSql);
        $countStmt->execute($params);
        $totalRecords = $countStmt->fetchColumn();

        // 4. Thêm Order và Phân trang
        $sql .= " ORDER BY bt.id DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'pagination' => [
                'total' => (int)$totalRecords,
                'total_pages' => ceil($totalRecords / $perPage),
                'current_page' => (int)$page
            ]
        ];
    }
}