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
}