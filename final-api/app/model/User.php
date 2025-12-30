<?php

class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $type;
    public $name;
    public $identity_code;
    public $avatar;
    public $description;
    public $updated;
    public $created;

    public function __construct($db)
    {
        $this->conn = $db;
    }
}