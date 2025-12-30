<?php
require_once 'cors.php';
// Set headers to allow cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include required files
require_once '../../backend/config/Database.php';
require_once '../../backend/models/Book.php';
require_once '../../backend/utils/ApiResponse.php';

// Get the HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Handle preflight OPTIONS request
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Get the book ID from the URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);
$id = isset($uri[count($uri) - 1]) ? (int)$uri[count($uri) - 1] : null;

// Validate ID
if (empty($id) || $id <= 0) {
    ApiResponse::error("Invalid book ID", 400);
}

try {
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();

    // Initialize Book object
    $book = new Book($db);
    $book->id = $id;

    // Check if book exists before deleting
    $existingBook = $book->getById($id);
    
    if (!$existingBook) {
        ApiResponse::error("Book not found", 404);
    }

    // Delete the book
    if ($book->delete()) {
        ApiResponse::success(
            ['id' => $id],
            'Book deleted successfully',
            200
        );
    } else {
        ApiResponse::error("Unable to delete book. Please try again.", 500);
    }
    
} catch (Exception $e) {
    // Log the error for debugging
    error_log("Delete book error: " . $e->getMessage());
    
    // Return error response
    ApiResponse::error("An error occurred while deleting the book.", 500);
}
?>
