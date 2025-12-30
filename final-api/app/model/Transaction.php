<?php

class Transaction {
    private $conn;
    private $table_name = "book_transactions";

    public $id;
    public $book_id;
    public $user_id;
    public $borrowed_date;
    public $return_plan_date;
    public $return_actual_date;
    public $description;
    public $updated;
    public $created;

    public function __construct($db) {
        $this->conn = $db;
    }
}