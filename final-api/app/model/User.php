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
    // (To be implemented by No 8)
    // ========================================
    
    // ========================================
    // NO 13 FUNCTIONS - USER BORROW HISTORY
    // (To be implemented by No 13)
    // ========================================
}
?>