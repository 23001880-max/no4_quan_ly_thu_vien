<?php
class Book {
    private $conn;
    private $table_name = "books";

    private $id;
    private $name;
    private $category;
    private $author;
    private $quantity;
    private $avatar;
    private $description;
    private $updated;
    private $created;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Getters đầy đủ
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getCategory() { return $this->category; }
    public function getAuthor() { return $this->author; }
    public function getQuantity() { return $this->quantity; }
    public function getAvatar() { return $this->avatar; }
    public function getDescription() { return $this->description; }
    public function getUpdated() { return $this->updated; }
    public function getCreated() { return $this->created; }

    // Setters đầy đủ
    public function setName($val) { $this->name = htmlspecialchars(strip_tags(trim($val))); }
    public function setCategory($val) { $this->category = htmlspecialchars(strip_tags(trim($val))); }
    public function setAuthor($val) { $this->author = htmlspecialchars(strip_tags(trim($val))); }
    public function setQuantity($val) { 
        if (!is_numeric($val) || $val < 0) throw new Exception("Số lượng không hợp lệ.");
        $this->quantity = (int)$val; 
    }
    public function setAvatar($val) { $this->avatar = $val; }
    public function setDescription($val) { $this->description = htmlspecialchars($val); }

    public function fill($data) {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? null;
        $this->category = $data['category'] ?? null;
        $this->author = $data['author'] ?? null;
        $this->quantity = $data['quantity'] ?? 0;
        $this->avatar = $data['avatar'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->updated = $data['updated'] ?? null;
        $this->created = $data['created'] ?? null;
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'author' => $this->author,
            'quantity' => $this->quantity,
            'avatar' => $this->avatar,
            'description' => $this->description
        ];
    }

    /**
     * No4 - Hàm thêm sách mới vào database
     * @param array $data - Mảng chứa thông tin sách (name, category, author, quantity, avatar, description)
     * @return int|false - Trả về ID của sách vừa thêm hoặc false nếu thất bại
     */
    public function no4_insertBook($data) {
        try {
            // Validate dữ liệu đầu vào
            if (empty($data['name'])) {
                throw new Exception("Tên sách không được để trống");
            }
            
            if (!isset($data['quantity']) || !is_numeric($data['quantity']) || $data['quantity'] < 0) {
                throw new Exception("Số lượng không hợp lệ");
            }

            $query = "INSERT INTO " . $this->table_name . " 
                     (name, category, author, quantity, avatar, description) 
                     VALUES 
                     (:name, :category, :author, :quantity, :avatar, :description)";

            $stmt = $this->conn->prepare($query);

            // Bind các tham số
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':category', $data['category']);
            $stmt->bindParam(':author', $data['author']);
            $stmt->bindParam(':quantity', $data['quantity'], PDO::PARAM_INT);
            $stmt->bindParam(':avatar', $data['avatar']);
            $stmt->bindParam(':description', $data['description']);

            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * No4 - Hàm kiểm tra sách đã tồn tại chưa (theo tên và tác giả)
     * @param string $name - Tên sách
     * @param string $author - Tác giả
     * @return bool - True nếu đã tồn tại, false nếu chưa
     */
    public function no4_checkBookExists($name, $author) {
        $query = "SELECT id FROM " . $this->table_name . " 
                 WHERE name = :name AND author = :author LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':author', $author);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    /**
     * No5 - Lấy chi tiết 1 cuốn sách theo ID
     */
    public function getBookById($id) {
        $sql = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC); // Trả về mảng dữ liệu thô
    }

    /**
     * No5 - Cập nhật thông tin sách
     */
    public function no5_updateBook($id, $data) {
        $sql = "UPDATE " . $this->table_name . " SET 
                    name = :name, 
                    category = :category, 
                    author = :author, 
                    quantity = :quantity, 
                    avatar = :avatar, 
                    description = :description
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            ':name' => $data['name'],
            ':category' => $data['category'],
            ':author' => $data['author'],
            ':quantity' => $data['quantity'],
            ':avatar' => $data['avatar'],
            ':description' => $data['description'],
            ':id' => $id
        ]);
    }

    /**
     * Lay ra thong tin ID, name cua toan bo sach
     */
    public function getSearchList() {
        $sql = "SELECT id, name FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * No3 - Xóa sách
     */
    public function deleteBook($id) {
        $sql = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * No3 - Kiểm tra sách có đang được mượn
     */
    public function isBookBorrowed($bookId) {
        $sql = "SELECT COUNT(*) as count FROM book_transactions 
                WHERE book_id = :book_id AND return_actual_date IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':book_id' => $bookId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    /**
     * No3 - Lấy danh sách ID sách đang được mượn
     */
    public function getBorrowedBookIds() {
        $sql = "SELECT DISTINCT book_id FROM book_transactions 
                WHERE return_actual_date IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(function($row) { 
            return (int)$row['book_id']; 
        }, $results);
    }
}