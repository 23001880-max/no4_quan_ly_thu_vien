<?php
class Admin {
    private $conn;
    private $table_name = "admins";

    private $id;
    private $login_id;
    private $password;
    private $actived_flag;
    private $reset_password_token;
    private $updated;
    private $created;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getLoginId() { return $this->login_id; }
    public function getPassword() { return $this->password; }
    public function getActivedFlag() { return $this->actived_flag; }
    public function getResetPasswordToken() { return $this->reset_password_token; }
    public function getUpdated() { return $this->updated; }
    public function getCreated() { return $this->created; }

    // Setters với Validation
    public function setLoginId($val) { $this->login_id = htmlspecialchars(strip_tags(trim($val))); }
    public function setPassword($val) { $this->password = $val; } // Hashing thực hiện ở Controller
    public function setActivedFlag($val) { $this->actived_flag = in_array($val, [0, 1]) ? $val : 1; }
    public function setResetPasswordToken($val) { $this->reset_password_token = $val; }

    // Đổ dữ liệu từ mảng SQL vào đối tượng
    public function fill($data) {
        $this->id = $data['id'] ?? null;
        $this->login_id = $data['login_id'] ?? null;
        $this->password = $data['password'] ?? null;
        $this->actived_flag = $data['actived_flag'] ?? 1;
        $this->reset_password_token = $data['reset_password_token'] ?? null;
        $this->updated = $data['updated'] ?? null;
        $this->created = $data['created'] ?? null;
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'login_id' => $this->login_id,
            'actived_flag' => $this->actived_flag,
            'updated' => $this->updated,
            'created' => $this->created
        ];
    }
}