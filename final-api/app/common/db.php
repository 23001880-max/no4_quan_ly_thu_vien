<?php

class Database {
    // Thông tin cấu hình (Yêu cầu 14 người đặt tên DB giống hệt nhau)
    private $host = "localhost";
    private $db_name = "library_db";
    private $username = "root";
    private $password = ""; // XAMPP mặc định là trống
    public $conn;

    /**
     * Hàm lấy kết nối Database
     */
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", 
                $this->username, 
                $this->password
            );

            // Cấu hình quan trọng:
            // 1. Chế độ báo lỗi: Ném ra Exception để dễ Debug
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // 2. Chế độ lấy dữ liệu: Trả về mảng với key là tên cột (Assoc Array)
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
        } catch(PDOException $exception) {
            // Nếu lỗi, dừng chương trình và báo lỗi rõ ràng
            die("Lỗi kết nối Database: " . $exception->getMessage());
        }
        return $this->conn;
    }
}