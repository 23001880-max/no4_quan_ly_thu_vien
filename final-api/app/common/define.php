<?php

// 1. Cấu hình đường dẫn thư mục (Dùng cho lệnh require, include trong PHP)
define('ROOT_PATH', dirname(__DIR__, 2)); 
define('UPLOAD_PATH', ROOT_PATH . '/final-api/web/image/avatar/');


// 2. Cấu hình URL (Dùng cho Frontend gọi API hoặc nhúng CSS/JS)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];


// Lấy tên thư mục dự án (Ví dụ: /final-project)
$project_folder = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', ROOT_PATH));
define('BASE_URL', $protocol . '://' . $host . $project_folder . '/');


// 3. Định nghĩa Logic nghiệp vụ (Theo yêu cầu đề bài)
define('USER_TYPE_STUDENT', 1);
define('USER_TYPE_TEACHER', 2);


// Trạng thái mượn (Dùng cho label hiển thị)
define('TRANSACTION_STATUS_BORROWING', 'Đang mượn');
define('TRANSACTION_STATUS_OVERDUE', 'Quá hạn');
define('TRANSACTION_STATUS_RETURNED', 'Đã trả');


// Khoảng thời gian quá hạn (Dùng cho ô Search của No10)
define('OVERDUE_LEVEL_1', 'Dưới 1 ngày');
define('OVERDUE_LEVEL_2', 'Từ 2 - 5 ngày');
define('OVERDUE_LEVEL_3', 'Từ 6 - 10 ngày');
define('OVERDUE_LEVEL_4', 'Trên 10 ngày');