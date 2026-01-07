<?php
/**
 * File kiểm tra kết nối Database MySQL XAMPP
 * Truy cập: http://localhost/no4_quan_ly_thu_vien/final-api/test_connection.php
 */

require_once 'app/common/db.php';

// CSS cho giao diện đẹp
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Database Connection</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 800px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        .status {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .info-box h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: 600;
            color: #495057;
        }
        .value {
            color: #6c757d;
            font-family: 'Courier New', monospace;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }
        th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #dee2e6;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success {
            background: #28a745;
            color: white;
        }
        .badge-info {
            background: #17a2b8;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Kiểm Tra Kết Nối Database</h1>
        
        <?php
        try {
            // Bước 1: Kết nối Database
            $database = new Database();
            $conn = $database->getConnection();
            
            echo '<div class="status success">✅ Kết nối Database thành công!</div>';
            
            // Bước 2: Hiển thị thông tin cấu hình
            echo '<div class="info-box">';
            echo '<h3>📊 Thông Tin Cấu Hình</h3>';
            echo '<div class="info-item"><span class="label">Host:</span><span class="value">localhost</span></div>';
            echo '<div class="info-item"><span class="label">Database:</span><span class="value">library_db</span></div>';
            echo '<div class="info-item"><span class="label">Username:</span><span class="value">root</span></div>';
            echo '<div class="info-item"><span class="label">Charset:</span><span class="value">utf8mb4</span></div>';
            echo '</div>';
            
            // Bước 3: Kiểm tra các bảng trong database
            echo '<div class="info-box">';
            echo '<h3>📋 Danh Sách Bảng Trong Database</h3>';
            
            $query = "SHOW TABLES";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (count($tables) > 0) {
                echo '<table>';
                echo '<tr><th>#</th><th>Tên Bảng</th><th>Số Dòng</th><th>Trạng Thái</th></tr>';
                
                foreach ($tables as $index => $table) {
                    // Đếm số dòng trong mỗi bảng
                    $countQuery = "SELECT COUNT(*) as total FROM `$table`";
                    $countStmt = $conn->prepare($countQuery);
                    $countStmt->execute();
                    $count = $countStmt->fetch()['total'];
                    
                    echo '<tr>';
                    echo '<td>' . ($index + 1) . '</td>';
                    echo '<td><strong>' . $table . '</strong></td>';
                    echo '<td>' . $count . ' dòng</td>';
                    echo '<td><span class="badge badge-success">OK</span></td>';
                    echo '</tr>';
                }
                
                echo '</table>';
            } else {
                echo '<p style="color: #856404; padding: 10px; background: #fff3cd; border-radius: 5px;">';
                echo '⚠️ Database chưa có bảng nào. Hãy import file database.sql và seed_data.sql';
                echo '</p>';
            }
            echo '</div>';
            
            // Bước 4: Hiển thị dữ liệu mẫu từ bảng users (nếu có)
            if (in_array('users', $tables)) {
                echo '<div class="info-box">';
                echo '<h3>👥 Dữ Liệu Mẫu - Bảng Users</h3>';
                
                $userQuery = "SELECT * FROM users LIMIT 5";
                $userStmt = $conn->prepare($userQuery);
                $userStmt->execute();
                $users = $userStmt->fetchAll();
                
                if (count($users) > 0) {
                    echo '<table>';
                    echo '<tr><th>ID</th><th>Loại</th><th>Tên</th><th>Mã</th><th>Avatar</th></tr>';
                    
                    foreach ($users as $user) {
                        $type = $user['type'] == 1 ? 'Sinh viên' : 'Giáo viên';
                        $badgeClass = $user['type'] == 1 ? 'badge-info' : 'badge-success';
                        
                        echo '<tr>';
                        echo '<td>' . $user['id'] . '</td>';
                        echo '<td><span class="badge ' . $badgeClass . '">' . $type . '</span></td>';
                        echo '<td>' . $user['name'] . '</td>';
                        echo '<td>' . $user['user_code'] . '</td>';
                        echo '<td>' . $user['avatar'] . '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</table>';
                } else {
                    echo '<p style="color: #856404;">Bảng users chưa có dữ liệu</p>';
                }
                echo '</div>';
            }
            
            // Bước 5: Hiển thị dữ liệu mẫu từ bảng books (nếu có)
            if (in_array('books', $tables)) {
                echo '<div class="info-box">';
                echo '<h3>📚 Dữ Liệu Mẫu - Bảng Books</h3>';
                
                $bookQuery = "SELECT * FROM books LIMIT 5";
                $bookStmt = $conn->prepare($bookQuery);
                $bookStmt->execute();
                $books = $bookStmt->fetchAll();
                
                if (count($books) > 0) {
                    echo '<table>';
                    echo '<tr><th>ID</th><th>Tên Sách</th><th>Danh Mục</th><th>Tác Giả</th><th>Số Lượng</th></tr>';
                    
                    foreach ($books as $book) {
                        echo '<tr>';
                        echo '<td>' . $book['id'] . '</td>';
                        echo '<td><strong>' . $book['name'] . '</strong></td>';
                        echo '<td><span class="badge badge-info">' . $book['category_code'] . '</span></td>';
                        echo '<td>' . $book['author'] . '</td>';
                        echo '<td>' . $book['quantity'] . '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</table>';
                } else {
                    echo '<p style="color: #856404;">Bảng books chưa có dữ liệu</p>';
                }
                echo '</div>';
            }
            
        } catch (PDOException $e) {
            echo '<div class="status error">';
            echo '❌ Lỗi kết nối Database!<br><br>';
            echo '<strong>Chi tiết lỗi:</strong><br>';
            echo $e->getMessage();
            echo '</div>';
            
            echo '<div class="info-box">';
            echo '<h3>🔧 Hướng Dẫn Khắc Phục</h3>';
            echo '<ol style="padding-left: 20px; line-height: 1.8;">';
            echo '<li>Kiểm tra XAMPP đã khởi động MySQL chưa</li>';
            echo '<li>Kiểm tra tên database là <code>library_db</code></li>';
            echo '<li>Kiểm tra username là <code>root</code> và password để trống</li>';
            echo '<li>Truy cập phpMyAdmin: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a></li>';
            echo '</ol>';
            echo '</div>';
        }
        ?>
        
        <div style="margin-top: 30px; padding: 15px; background: #e7f3ff; border-radius: 10px; text-align: center;">
            <p style="color: #004085; margin-bottom: 10px;">
                <strong>📝 Các File SQL Cần Import:</strong>
            </p>
            <p style="color: #004085; font-size: 14px;">
                1. <code>final-api/ref/database.sql</code> (Tạo cấu trúc bảng)<br>
                2. <code>final-api/ref/seed_data.sql</code> (Thêm dữ liệu mẫu)
            </p>
        </div>
    </div>
</body>
</html>
