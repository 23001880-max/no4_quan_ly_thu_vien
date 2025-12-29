<?php
/**
 * Hàm trả về JSON chuẩn cho toàn nhóm
 */
function sendResponse($status, $message, $data = []) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

/**
 * Hàm hỗ trợ tính toán ngày quá hạn
 */
function calculateOverdueDays($plan_date) {
    $today = new DateTime();
    $plan = new DateTime($plan_date);
    if ($today > $plan) {
        $diff = $today->diff($plan);
        return $diff->days;
    }
    return 0;
}