<?php
// auth.php
session_start();

function checkLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Content-Type: application/json');
        echo json_encode(["status" => 401, "message" => "Vui lòng đăng nhập"]);
        exit;
    }
}