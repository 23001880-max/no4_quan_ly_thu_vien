<?php

class Book {
    private $conn;
    private $table_name = "books";

    public $id;
    public $name;
    public $category;
    public $author;
    public $quantity;
    public $avatar;
    public $description;
    public $updated;
    public $created;

    public function __construct($db)
    {
        $this->conn = $db;
    }
}