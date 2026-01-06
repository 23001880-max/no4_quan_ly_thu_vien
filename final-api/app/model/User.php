<?php
/**
 * User Model
 * Shared by: No 6 (Search), No 7 (Create), No 8 (Edit), No 13 (History)
 * 
 * IMPORTANT: All functions must have prefix based on their number
 * Example: no7_insertUser(), no6_searchUsers(), no8_updateUser()
 */

class User {
    private $conn;
    private $table_name = "users";
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // ========================================
    // NO 7 FUNCTIONS - USER CREATE
    // ========================================
    
    /**
     * No 7: Check if user_code already exists
     * @param string $user_code - User code to check
     * @return bool - true if exists, false otherwise
     */
    public function no7_checkUserCodeExists($user_code) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE user_code = :user_code LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_code', $user_code);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * No 7: Insert new user into database
     * @param array $data - User data (type, name, user_code, avatar, description)
     * @return int|false - Last insert ID on success, false on failure
     */
    public function no7_insertUser($data) {
        $query = "INSERT INTO " . $this->table_name . "
                  (type, name, user_code, avatar, description)
                  VALUES (:type, :name, :user_code, :avatar, :description)";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':user_code', $data['user_code']);
        $stmt->bindParam(':avatar', $data['avatar']);
        $stmt->bindParam(':description', $data['description']);
        
        // Execute query
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }
    
    // ========================================
    // NO 6 FUNCTIONS - USER SEARCH
    // (To be implemented by No 6)
    // ========================================
    
    
    // ========================================
    // NO 8 FUNCTIONS - USER EDIT
    // ========================================
    
    /**
     * No 8: Get user by ID
     * @param int $id - User ID
     * @return array|false - User data on success, false on failure
     */
    public function no8_getUserById($id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        
        return false;
    }
    
    /**
     * No 8: Check if user_code exists (excluding current user)
     * @param string $user_code - User code to check
     * @param int $except_id - ID to exclude from check
     * @return bool - true if exists, false otherwise
     */
    public function no8_checkUserCodeExistsExcept($user_code, $except_id) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE user_code = :user_code AND id != :except_id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_code', $user_code);
        $stmt->bindParam(':except_id', $except_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * No 8: Update user data
     * @param int $id - User ID
     * @param array $data - User data (type, name, user_code, avatar, description)
     * @return bool - true on success, false on failure
     */
    public function no8_updateUser($id, $data) {
        $query = "UPDATE " . $this->table_name . "
                  SET type = :type,
                      name = :name,
                      user_code = :user_code,
                      avatar = :avatar,
                      description = :description
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':user_code', $data['user_code']);
        $stmt->bindParam(':avatar', $data['avatar']);
        $stmt->bindParam(':description', $data['description']);
        
        // Execute query
        return $stmt->execute();
    }
    
    // ========================================
    // NO 13 FUNCTIONS - USER BORROW HISTORY
    // (To be implemented by No 13)
    // ========================================
}
?>