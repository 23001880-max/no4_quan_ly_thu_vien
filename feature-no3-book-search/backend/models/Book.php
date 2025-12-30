<?php
class Book {
    // Database connection and table name
    private $conn;
    private $table_name = "books";

    // Object properties
    public $id;
    public $name;
    public $category;
    public $author;
    public $quantity;
    public $avatar;
    public $description;
    public $created;
    public $updated;

    // Categories
    const CATEGORIES = ['SCIENCE', 'NOVEL', 'MANGA', 'TEXTBOOK'];

    // Constructor with database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Search books with pagination
    public function search($category = null, $keyword = null, $page = 1, $records_per_page = 8) {
        error_log("Search called with - Category: " . ($category ?? 'null') . ", Keyword: " . ($keyword ?? 'null') . ", Page: $page");
        try {
            // Calculate offset for pagination
            $offset = ($page - 1) * $records_per_page;
            
            // Base query with placeholders
            $query = "SELECT * FROM " . $this->table_name . " WHERE 1=1";
            $params = [];
            
            // Add category filter if provided and valid
            if (!empty($category) && in_array($category, self::CATEGORIES)) {
                $query .= " AND category = :category";
                $params[':category'] = $category;
            }
            
            // Process keyword if provided
            if (!empty($keyword)) {
                error_log("Original keyword: " . $keyword);
                $keyword = trim($keyword);
                $keywords = array_filter(explode(' ', $keyword));
                
                error_log("Split keywords: " . print_r($keywords, true));
                
                if (!empty($keywords)) {
                    $keywordConditions = [];
                    
                    foreach ($keywords as $word) {
                        if (strlen($word) < 2) {
                            error_log("Skipping short word: " . $word);
                            continue;
                        }
                        $searchPattern = "%" . strtolower($word) . "%";
                        $keywordConditions[] = "(LOWER(name) LIKE ? OR LOWER(description) LIKE ?)";
                        $params[] = $searchPattern;
                        $params[] = $searchPattern; // Add twice for both name and description
                        error_log("Search condition - ?: $searchPattern");
                    }
                    
                    if (!empty($keywordConditions)) {
                        $keywordCondition = "(" . implode(" OR ", $keywordConditions) . ")";
                        $query .= " AND " . $keywordCondition;
                        error_log("Final keyword condition: " . $keywordCondition);
                    } else {
                        error_log("No valid keywords after filtering short words");
                    }
                }
            }
            
            // Log the final query and parameters
            error_log("Final query: " . $query);
            error_log("Query parameters: " . print_r($params, true));
            
            // Get total count for pagination (using the same parameters)
            $count_query = "SELECT COUNT(*) as total FROM (" . str_replace("SELECT *", "SELECT id", $query) . ") as count_table";
            error_log("Count query: " . $count_query);
            
            // Execute count query with parameters
            $countStmt = $this->conn->prepare($count_query);
            $countStmt->execute($params);
            $total_rows = $countStmt->fetch()['total'];
            
            // Prepare main query with pagination
            $query .= " ORDER BY id DESC LIMIT ? OFFSET ?";
            error_log("Final query with pagination: " . $query);
            
            // Add pagination parameters
            $params[] = (int)$records_per_page;
            $params[] = (int)$offset;
            
            // Prepare and execute main query
            $stmt = $this->conn->prepare($query);
            
            // Log the final parameters being bound
            error_log("Final parameters: " . print_r($params, true));
            
            error_log("Executing query with limit: $records_per_page, offset: $offset");
            $stmt->execute($params);
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            error_log("Found " . count($results) . " results");
            if (count($results) > 0) {
                error_log("First result: " . print_r($results[0], true));
            }
            
            // Return both data and pagination info
            return [
                'data' => $results,
                'total' => (int)$total_rows,
                'current_page' => (int)$page,
                'per_page' => $records_per_page,
                'total_pages' => ceil($total_rows / $records_per_page)
            ];
            
        } catch (PDOException $e) {
            // Log error and return empty result
            error_log("Search error: " . $e->getMessage());
            return [
                'data' => [],
                'total' => 0,
                'current_page' => (int)$page,
                'per_page' => $records_per_page,
                'total_pages' => 0
            ];
        }
    }
    
    // Add a new book
    public function create() {
        try {
            $query = "INSERT INTO " . $this->table_name . " 
                     (name, category, author, quantity, avatar, description, created, updated) 
                     VALUES (:name, :category, :author, :quantity, :avatar, :description, NOW(), NOW())";
            
            $stmt = $this->conn->prepare($query);
            
            // Sanitize input
            $this->name = htmlspecialchars(strip_tags($this->name));
            $this->category = in_array($this->category, self::CATEGORIES) ? $this->category : 'NOVEL';
            $this->author = htmlspecialchars(strip_tags($this->author));
            $this->quantity = max(0, (int)$this->quantity);
            $this->avatar = htmlspecialchars(strip_tags($this->avatar));
            $this->description = htmlspecialchars(strip_tags($this->description));
            
            // Bind parameters
            $stmt->bindParam(':name', $this->name);
            $stmt->bindParam(':category', $this->category);
            $stmt->bindParam(':author', $this->author);
            $stmt->bindParam(':quantity', $this->quantity, PDO::PARAM_INT);
            $stmt->bindParam(':avatar', $this->avatar);
            $stmt->bindParam(':description', $this->description);
            
            // Execute query
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
            
            return false;
            
        } catch (PDOException $e) {
            error_log("Create book error: " . $e->getMessage());
            return false;
        }
    }
    
    // Delete a book
    public function delete() {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            // Sanitize input
            $this->id = (int)$this->id;
            
            // Bind parameter
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            
            // Execute query
            return $stmt->execute() && $stmt->rowCount() > 0;
            
        } catch (PDOException $e) {
            error_log("Delete book error: " . $e->getMessage());
            return false;
        }
    }
    
    // Get single book by ID
    public function getById($id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            
            // Sanitize input
            $id = (int)$id;
            
            // Bind parameter
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            // Execute query
            $stmt->execute();
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row) {
                // Set properties from database
                $this->id = $row['id'];
                $this->name = $row['name'];
                $this->category = $row['category'];
                $this->author = $row['author'];
                $this->quantity = (int)$row['quantity'];
                $this->avatar = $row['avatar'];
                $this->description = $row['description'];
                $this->created = $row['created'];
                $this->updated = $row['updated'];
                
                return $row;
            }
            
            return null;
            
        } catch (PDOException $e) {
            error_log("Get book by ID error: " . $e->getMessage());
            return null;
        }
    }
    
    // Get all categories
    public static function getCategories() {
        return self::CATEGORIES;
    }
}
?>
