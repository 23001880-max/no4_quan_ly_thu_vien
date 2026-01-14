<?php

define('ROOT_PATH', dirname(__DIR__, 2)); 
define('UPLOAD_PATH', ROOT_PATH . '/web/image/avatar/');


$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];


$project_folder = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', ROOT_PATH));
define('BASE_URL', $protocol . '://' . $host . $project_folder . '/');


define('USER_TYPE_STUDENT', 1);
define('USER_TYPE_TEACHER', 2);


define('TRANSACTION_STATUS_BORROWING', 'Đang mượn');
define('TRANSACTION_STATUS_OVERDUE', 'Quá hạn');
define('TRANSACTION_STATUS_RETURNED', 'Đã trả');


define('OVERDUE_LEVEL_1', 'Dưới 1 ngày');
define('OVERDUE_LEVEL_2', 'Từ 2 - 5 ngày');
define('OVERDUE_LEVEL_3', 'Từ 6 - 10 ngày');
define('OVERDUE_LEVEL_4', 'Trên 10 ngày');