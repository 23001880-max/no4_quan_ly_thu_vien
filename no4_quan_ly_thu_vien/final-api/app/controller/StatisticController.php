<?php
/**
 * StatisticController.php
 * Module: Thống kê
 * Thành viên: No14 (Statistics)
 */

require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../common/helper.php';

class StatisticController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * No14 - Thống kê số lượt mượn theo từng sách
     * Dựa vào bảng book_transactions
     */
    public function getBookBorrowCount($limit = 10) {
        try {
            // Query đếm số lượt mượn của mỗi sách
            $query = "
                SELECT 
                    b.id,
                    b.name as book_name,
                    COUNT(bt.id) as borrow_count
                FROM books b
                LEFT JOIN book_transactions bt ON b.id = bt.book_id
                GROUP BY b.id, b.name
                ORDER BY borrow_count DESC
                LIMIT :limit
            ";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $statistics = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $statistics[] = [
                    'id' => (int)$row['id'],
                    'book_name' => $row['book_name'],
                    'borrow_count' => (int)$row['borrow_count']
                ];
            }
            
            return [
                'success' => true, 
                'data' => $statistics
            ];
        } catch (Exception $e) {
            return [
                'success' => false, 
                'message' => $e->getMessage()
            ];
        }
    }
}
