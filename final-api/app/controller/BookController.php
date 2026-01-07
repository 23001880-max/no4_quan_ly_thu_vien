<?php
require_once __DIR__ . '/../common/helper.php';
require_once __DIR__ . '/../model/Book.php';

class BookController {
    private $db;
    private $book;

    public function __construct($db) {
        $this->db = $db;
        $this->book = new Book($db);
    }

    /**
     * Search for books with pagination, category filter, and keyword search
     * 
     * @param string $category (optional) Filter by category
     * @param string $keyword (optional) Search term to match against book names and descriptions
     * @param int $page (optional) Page number for pagination (default: 1)
     * @param int $perPage (optional) Number of items per page (default: 8)
     * @return array Array containing books and pagination info
     */
    public function search($category = null, $keyword = null, $page = 1, $perPage = 8) {
        try {
            // Calculate offset for pagination
            $offset = max(0, ($page - 1) * $perPage);
            
            // Base query
            $query = "SELECT * FROM books WHERE 1=1";
            $params = [];
            $types = [];
            
            // Debug info
            $debug = [
                'query' => $query,
                'params' => [],
                'category' => $category,
                'keyword' => $keyword,
                'page' => $page,
                'perPage' => $perPage
            ];
            
            // Add category filter if provided
            if (!empty($category)) {
                $query .= " AND category = :category";
                $params[':category'] = $category;
                $debug['params'][':category'] = $category;
            }
            
            // Process keyword if provided
            if (!empty($keyword)) {
                $keyword = trim($keyword);
                $keywords = array_filter(explode(' ', $keyword));
                
                if (!empty($keywords)) {
                    $keywordConditions = [];
                    
                    foreach ($keywords as $word) {
                        if (strlen($word) < 2) continue;
                        
                        $searchPattern = "%" . strtolower($word) . "%";
                        $paramName = ':keyword_' . count($params);
                        $keywordConditions[] = "(LOWER(name) LIKE $paramName OR LOWER(description) LIKE $paramName)";
                        $params[$paramName] = $searchPattern;
                        $debug['params'][$paramName] = $searchPattern;
                    }
                    
                    if (!empty($keywordConditions)) {
                        $query .= " AND (" . implode(" OR ", $keywordConditions) . ")";
                    }
                }
            }
            
            // Get total count for pagination
            $countQuery = "SELECT COUNT(*) as total FROM (" . str_replace("SELECT *", "SELECT id", $query) . ") as count_table";
            
            // Debug info
            $debug['countQuery'] = $countQuery;
            
            try {
                $countStmt = $this->db->prepare($countQuery);
                $countStmt->execute($params);
                $totalRows = (int)$countStmt->fetch()['total'];
                $totalPages = max(1, ceil($totalRows / $perPage));
                
                $debug['totalRows'] = $totalRows;
                $debug['totalPages'] = $totalPages;
                
                // Add pagination to main query
                $query .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
                $params[':limit'] = (int)$perPage;
                $params[':offset'] = (int)$offset;
                
                $debug['finalQuery'] = $query;
                $debug['finalParams'] = $params;
            
                // Execute main query
                $stmt = $this->db->prepare($query);
                
                // Bind parameters for main query
                foreach ($params as $key => $value) {
                    $paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                    $stmt->bindValue($key, $value, $paramType);
                }
                
                $stmt->execute();
                
                // Process results
                $books = [];
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $book = new Book($this->db);
                    $book->fill($row);
                    $books[] = $book->toArray();
                }
            
                return [
                    'success' => true,
                    'data' => [
                        'books' => $books,
                        'pagination' => [
                            'current_page' => (int)$page,
                            'per_page' => (int)$perPage,
                            'total' => (int)$totalRows,
                            'total_pages' => $totalPages
                        ]
                    ]
                ];
            } catch (PDOException $e) {
                $debug['error'] = $e->getMessage();
                $debug['errorInfo'] = $e->errorInfo ?? null;
                throw new Exception('Database error: ' . $e->getMessage(), 0, $e);
            }
            
        } catch (Exception $e) {
            error_log("Book search error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            return [
                'success' => false,
                'message' => 'An error occurred while searching for books: ' . $e->getMessage(),
                'error' => $e->getMessage(),
                'debug' => $debug ?? null,
                'trace' => $e->getTraceAsString()
            ];
        }
    }
}
?>