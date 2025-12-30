<?php

class Admin {
    private $conn;
    private $table_name = "admins";

    public $id;
    public $login_id;
    public $password;
    public $active_flag;
    public $reset_password_token;
    public $updated;
    public $created;

    public function __construct($db)
    {
        $this->conn = $db;
    }
}