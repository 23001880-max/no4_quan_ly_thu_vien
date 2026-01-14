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
    
    // Thuộc tính Private theo chuẩn của Trưởng nhóm
    private $id;
    private $type;
    private $name;
    private $identity_code; 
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
    public function setIdentityCode($val) { $this->identity_code = htmlspecialchars(strip_tags(trim($val))); }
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
    
    public function no7_checkIdentityCodeExists($identity_code) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE identity_code = :identity_code LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':identity_code', $identity_code);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    
    public function no7_insertUser($data) {
        $query = "INSERT INTO " . $this->table_name . "
                  (type, name, identity_code, avatar, description)
                  VALUES (:type, :name, :identity_code, :avatar, :description)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':type' => $data['type'],
            ':name' => $data['name'],
            ':identity_code' => $data['identity_code'],
            ':avatar' => $data['avatar'],
            ':description' => $data['description']
        ]) ? $this->conn->lastInsertId() : false;
    }

    // ========================================
    // NO 8 FUNCTIONS - USER EDIT
    // ========================================
    
    /**
     * No 8: Lấy dữ liệu thô để nạp vào Form sửa
     */
    public function getUserById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * No 8: Kiểm tra trùng ID nhưng bỏ qua chính mình (Dành cho chức năng Update)
     */
    public function no8_checkIdentityCodeExistsExcept($code, $except_id) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE identity_code = :code AND id != :except_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':except_id', $except_id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    
    /**
     * No 8: Thực thi Update SQL
     */
    public function no8_updateUser($id, $data) {
        $query = "UPDATE " . $this->table_name . "
                  SET type = :type,
                      name = :name,
                      identity_code = :identity_code,
                      avatar = :avatar,
                      description = :description
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':id' => $id,
            ':type' => $data['type'],
            ':name' => $data['name'],
            ':identity_code' => $data['identity_code'],
            ':avatar' => $data['avatar'],
            ':description' => $data['description']
        ]);
    }
    /**
     * No 6: Tìm kiếm người dùng
     * - type: Filter chính xác (1 hoặc 2)
     * - keyword: Filter gần đúng (name hoặc description)
     */
    public function no6_searchUsers($type, $keyword) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE 1=1";
        
        // Điều kiện Type (Chính xác)
        if (!empty($type) && in_array($type, [1, 2])) {
            $query .= " AND type = :type";
        }
        
        // Điều kiện Keyword (Gần đúng: name OR description, xử lý NULL)
        if (!empty($keyword)) {
            $query .= " AND (name LIKE :keyword OR COALESCE(description, '') LIKE :keyword)";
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

     /**
     * No 6: Xóa người dùng
     */
    public function no6_deleteUser($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

     /**
     * Lya ra thong tin id, name cua toan bo User
     */
    public function getSearchList() {
        $sql = "SELECT id, name FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}