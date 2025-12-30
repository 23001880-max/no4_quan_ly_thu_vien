<?php
class User {
    private $conn;
    private $table_name = "users";
    
    private $id;
    private $type;
    private $name;
    private $identity_code; // Đây là trường id char(15) trong DB
    private $avatar;
    private $description;
    private $updated;
    private $created;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getType() { return $this->type; }
    public function getName() { return $this->name; }
    public function getIdentityCode() { return $this->identity_code; }
    public function getAvatar() { return $this->avatar; }
    public function getDescription() { return $this->description; }
    public function getUpdated() { return $this->updated; }
    public function getCreated() { return $this->created; }

    // Setters
    public function setType($val) { 
        if (!in_array($val, [1, 2])) throw new Exception("Loại người dùng không hợp lệ.");
        $this->type = $val; 
    }
    public function setName($val) { $this->name = htmlspecialchars(strip_tags(trim($val))); }
    public function setIdentityCode($val) { $this->identity_code = htmlspecialchars(strip_tags(trim($val))); }
    public function setAvatar($val) { $this->avatar = $val; }
    public function setDescription($val) { $this->description = htmlspecialchars($val); }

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
}