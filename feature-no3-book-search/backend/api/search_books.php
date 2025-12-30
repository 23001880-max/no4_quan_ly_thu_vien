<?php
require_once 'cors.php';
// Set headers to allow cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include required files
require_once '../../backend/config/Database.php';
require_once '../../backend/models/Book.php';
require_once '../../backend/utils/ApiResponse.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Initialize Book object
$book = new Book($db);

try {
    // Get query parameters
    $category = isset($_GET['category']) ? $_GET['category'] : null;
    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : null;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    
    // Validate page number
    if ($page < 1) {
        $page = 1;
    }
    
    // Search for books
    $result = $book->search($category, $keyword, $page);
    
    // Return success response with data
    ApiResponse::success([
        'books' => $result['data'],
        'pagination' => [
            'current_page' => $result['current_page'],
            'per_page' => $result['per_page'],
            'total' => $result['total'],
            'total_pages' => $result['total_pages']
        ]
    ]);
    
} catch (Exception $e) {
    // Log the error for debugging
    error_log("Search books error: " . $e->getMessage());
    
    // Return error response
    ApiResponse::error("An error occurred while searching for books.", 500);
}
?>
