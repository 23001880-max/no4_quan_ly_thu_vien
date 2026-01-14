<?php
/**
 * Transaction Model
 * Shared by: No 9, 10, 11, 12, 13
 * Quy tắc: Add-only, giữ tiền tố No# để tránh xung đột hàm.
 */

class Transaction {
    private $conn;
    private $table_name = "book_transactions";
    
    // Thuộc tính Private theo chuẩn Trưởng nhóm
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

    // --- GETTERS ---
    public function getId() { return $this->id; }
    public function getBookId() { return $this->book_id; }
    public function getUserId() { return $this->user_id; }
    public function getBorrowedDate() { return $this->borrowed_date; }
    public function getReturnPlanDate() { return $this->return_plan_date; }
    public function getReturnActualDate() { return $this->return_actual_date; }
    public function getDescription() { return $this->description; }

    // --- SETTERS KÈM VALIDATION ---
    private function validateDate($date) {
        // Accept both DATE (YYYY-MM-DD) and DATETIME (YYYY-MM-DD HH:MM:SS)
        $datePattern = "/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/";
        $datetimePattern = "/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1]) ([01][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/";
        
        return preg_match($datePattern, $date) || preg_match($datetimePattern, $date);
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

    // --- HELPERS ---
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
            'current_status' => $this->calculateStatus()
        ];
    }

    private function calculateStatus() {
        if ($this->return_actual_date) return "Đã trả";
        $today = date('Y-m-d');
        return ($today > $this->return_plan_date) ? "Quá hạn" : "Đang mượn";
    }

    // =========================================================================
    // NO9 - LEDGER LIST
    // =========================================================================
    public function no9_getAllTransactions() {
        $query = "SELECT t.*, b.name as book_name, u.name as user_name,
                  CASE 
                      WHEN t.return_actual_date IS NOT NULL THEN 'Đã trả'
                      WHEN CURRENT_DATE() > t.return_plan_date THEN 'Quá hạn'
                      ELSE 'Đang mượn'
                  END as status
                  FROM " . $this->table_name . " t
                  JOIN books b ON t.book_id = b.id
                  JOIN users u ON t.user_id = u.id
                  ORDER BY t.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $results = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $this->fill($row);
            $item = $this->toArray();
            $item['book_name'] = $row['book_name'];
            $item['user_name'] = $row['user_name'];
            $item['status'] = $row['status'];
            $results[] = $item;
        }
        return $results;
    }

    /**
     * No9: Tìm kiếm giao dịch theo sách và/hoặc người dùng
     */
    public function no9_searchTransactions($bookId = null, $userId = null) {
        $query = "SELECT t.*, b.name as book_name, u.name as user_name,
                  CASE 
                      WHEN t.return_actual_date IS NOT NULL THEN 'Đã trả'
                      WHEN CURRENT_DATE() > t.return_plan_date THEN 'Quá hạn'
                      ELSE 'Đang mượn'
                  END as status
                  FROM " . $this->table_name . " t
                  JOIN books b ON t.book_id = b.id
                  JOIN users u ON t.user_id = u.id
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($bookId)) {
            $query .= " AND t.book_id = :book_id";
            $params[':book_id'] = (int)$bookId;
        }
        
        if (!empty($userId)) {
            $query .= " AND t.user_id = :user_id";
            $params[':user_id'] = (int)$userId;
        }
        
        $query .= " ORDER BY t.id DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        
        $results = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $this->fill($row);
            $item = $this->toArray();
            $item['book_name'] = $row['book_name'];
            $item['user_name'] = $row['user_name'];
            $item['status'] = $row['status'];
            $results[] = $item;
        }
        return $results;
    }

    /**
     * No9: Trả sách - Update return_actual_date
     */
    public function no9_returnBook($transactionId) {
        $query = "UPDATE " . $this->table_name . " 
                  SET return_actual_date = NOW() 
                  WHERE id = :id 
                  AND return_actual_date IS NULL";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', (int)$transactionId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // =========================================================================
    // NO10 - ADVANCED SEARCH
    // =========================================================================
    public function no10_advancedSearch($filters, $page = 1, $perPage = 8) {
        $offset = ($page - 1) * $perPage;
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
        if (!empty($filters['book_id'])) { $sql .= " AND bt.book_id = :book_id"; $params[':book_id'] = $filters['book_id']; }
        if (!empty($filters['user_id'])) { $sql .= " AND bt.user_id = :user_id"; $params[':user_id'] = $filters['user_id']; }
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'Đã trả') $sql .= " AND bt.return_actual_date IS NOT NULL";
            elseif ($filters['status'] === 'Quá hạn') $sql .= " AND bt.return_actual_date IS NULL AND CURRENT_DATE() > bt.return_plan_date";
            elseif ($filters['status'] === 'Đang mượn') $sql .= " AND bt.return_actual_date IS NULL AND CURRENT_DATE() <= bt.return_plan_date";
        }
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
        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM (" . $sql . ") as t");
        $countStmt->execute($params);
        $totalRecords = $countStmt->fetchColumn();
        $sql .= " ORDER BY bt.id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $val) { $stmt->bindValue($key, $val); }
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'pagination' => ['total' => (int)$totalRecords, 'total_pages' => ceil($totalRecords / $perPage), 'current_page' => (int)$page]
        ];
    }

    // ========================================
    // NO11 FUNCTIONS - MƯỢN SÁCH
    // ========================================

    public function no11_insertTransaction($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (book_id, user_id, borrowed_date, return_plan_date, description) 
                  VALUES (:book_id, :user_id, :borrowed_date, :return_plan_date, :description)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':book_id' => $data['book_id'],
            ':user_id' => $data['user_id'],
            ':borrowed_date' => $data['borrowed_date'],
            ':return_plan_date' => $data['return_plan_date'],
            ':description' => $data['description'] ?? ''
        ]) ? $this->conn->lastInsertId() : false;
    }

    public function no11_getOverdueUserIds() {
        $today = date('Y-m-d');
        $query = "SELECT DISTINCT user_id FROM " . $this->table_name . " 
                  WHERE return_actual_date IS NULL 
                  AND return_plan_date < :today";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':today' => $today]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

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

    // =========================================================================
    // NO12: BOOK BORROW HISTORY (LỊCH SỬ MƯỢN SÁCH)
    // =========================================================================
    public function no12_searchBorrowHistory($bookId = null, $userId = null, $page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT bt.*, b.name as book_name, u.name as user_name, u.identity_code as user_code
                FROM " . $this->table_name . " bt
                JOIN books b ON bt.book_id = b.id
                JOIN users u ON bt.user_id = u.id
                WHERE 1=1";
        $params = [];
        if (!empty($bookId)) { $sql .= " AND bt.book_id = :book_id"; $params[':book_id'] = (int)$bookId; }
        if (!empty($userId)) { $sql .= " AND bt.user_id = :user_id"; $params[':user_id'] = (int)$userId; }

        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM (" . $sql . ") as temp");
        $countStmt->execute($params);
        $total = $countStmt->fetchColumn();

        $sql .= " ORDER BY bt.id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $val) { $stmt->bindValue($key, $val); }
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'pagination' => ['total' => (int)$total, 'total_pages' => ceil($total / $perPage), 'current_page' => (int)$page]
        ];
    }

    // =========================================================================
    // NO13: USER BORROW HISTORY (LỊCH SỬ MƯỢN NGƯỜI DÙNG)
    // =========================================================================
    public function no13_getHistory($filters = []) {
        $where = " WHERE 1=1 ";
        $params = [];
        if (!empty($filters['book_id'])) { $where .= " AND t.book_id = :book_id "; $params[":book_id"] = (int)$filters['book_id']; }
        if (!empty($filters['user_id'])) { $where .= " AND t.user_id = :user_id "; $params[":user_id"] = (int)$filters['user_id']; }

        $sql = "SELECT 
            t.*,
            u.name AS user_name,
            b.name AS book_name,
            u.identity_code,
            CASE
              WHEN t.return_actual_date IS NOT NULL THEN 'returned'
              WHEN CURDATE() > t.return_plan_date THEN 'overdue'
              ELSE 'borrowing'
            END AS status
        FROM " . $this->table_name . " t
        JOIN users u ON u.id = t.user_id
        JOIN books b ON b.id = t.book_id
        $where ORDER BY t.id DESC";

        $st = $this->conn->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function no13_getBooks() {
        $st = $this->conn->prepare("SELECT id, name FROM books ORDER BY name ASC");
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function no13_getUsers() {
        $st = $this->conn->prepare("SELECT id, name, identity_code FROM users ORDER BY name ASC");
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}