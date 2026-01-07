<?php
/**
 * User Model
 * Shared by: No 6 (Search), No 7 (Create), No 8 (Edit), No 13 (History)
 * 
 * Quy tắc: Không sửa code của người khác, chỉ thêm hàm mới với tiền tố No#
 */

class User {
    private $conn;
    private $table_name = "users";
    
    // Các thuộc tính Private bảo mật dữ liệu
    private $id;
    private $type;
    private $name;
    private $identity_code; // Mã định danh (SV001, GV001...)
    private $avatar;
    private $description;
    private $updated;
    private $created;

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- GETTERS ---
    public function getId() { return $this->id; }
    public function getType() { return $this->type; }
    public function getName() { return $this->name; }
    public function getIdentityCode() { return $this->identity_code; }
    public function getAvatar() { return $this->avatar; }
    public function getDescription() { return $this->description; }
    public function getUpdated() { return $this->updated; }
    public function getCreated() { return $this->created; }

    // --- SETTERS (Kèm Sanitization) ---
    public function setType($val) { 
        if (!in_array($val, [1, 2])) throw new Exception("Loại người dùng không hợp lệ.");
        $this->type = $val; 
    }
    public function setName($val) { $this->name = htmlspecialchars(strip_tags(trim($val))); }
    public function setIdentityCode($val) { 
        if (strlen($val) > 15) throw new Exception("Mã định danh quá dài.");
        $this->identity_code = htmlspecialchars(strip_tags(trim($val))); 
    }
    public function setAvatar($val) { $this->avatar = $val; }
    public function setDescription($val) { $this->description = htmlspecialchars($val); }

    // --- HELPERS ---
    public function fill($data) {
        $this->id = $data['id'] ?? null;
        $this->type = $data['type'] ?? 1;
        $this->name = $data['name'] ?? null;
        $this->identity_code = $data['identity_code'] ?? null;
        $this->avatar = $data['avatar'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->updated = $data['updated'] ?? null;
        $this->created = $data['created'] ?? null;
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'name' => $this->name,
            'identity_code' => $this->identity_code,
            'avatar' => $this->avatar,
            'description' => $this->description,
            'updated' => $this->updated,
            'created' => $this->created
        ];
    }

    // ========================================
    // NO 7 FUNCTIONS - USER CREATE
    // ========================================
    
    /**
     * No 7: Kiểm tra xem identity_code đã tồn tại chưa
     * (Đã sửa từ user_code thành identity_code cho khớp Schema)
     */
    public function no7_checkIdentityCodeExists($identity_code) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE identity_code = :identity_code LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':identity_code', $identity_code);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * No 7: Thêm người dùng mới
     */
    public function no7_insertUser($data) {
        $query = "INSERT INTO " . $this->table_name . "
                  (type, name, identity_code, avatar, description)
                  VALUES (:type, :name, :identity_code, :avatar, :description)";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters (Khớp với mảng data từ Controller truyền vào)
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':identity_code', $data['identity_code']);
        $stmt->bindParam(':avatar', $data['avatar']);
        $stmt->bindParam(':description', $data['description']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }
    /**
     * No 6: Tìm kiếm người dùng
     * - type: Filter chính xác (1 hoặc 2)
     * - keyword: Filter gần đúng (name hoặc description)
     */
    public function no6_searchUsers($type, $keyword) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE 1=1";
        
        // 1. Điều kiện Type (Chính xác)
        if (!empty($type) && in_array($type, [1, 2])) {
            $query .= " AND type = :type";
        }
        
        // Điều kiện Keyword (Gần đúng: name OR description)
        if (!empty($keyword)) {
            $query .= " AND (name LIKE :keyword OR description LIKE :keyword)";
        }
        
        // Sắp xếp giảm dần theo ID
        $query .= " ORDER BY id DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($type) && in_array($type, [1, 2])) {
            $stmt->bindParam(':type', $type);
        }
        
        if (!empty($keyword)) {
            $keyword = "%{$keyword}%";
            $stmt->bindParam(':keyword', $keyword);
        }
        
        $stmt->execute();
        
        return $stmt;
    }
}