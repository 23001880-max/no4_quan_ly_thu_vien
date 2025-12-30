<?php
require_once 'cors.php';
// Set headers to allow cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include required files
require_once '../../backend/models/Book.php';
require_once '../../backend/utils/ApiResponse.php';

try {
    // Get all categories from the Book class
    $categories = Book::getCategories();
    
    // Return the list of categories
    ApiResponse::success([
        'categories' => $categories
    ]);
    
} catch (Exception $e) {
    // Log the error for debugging
    error_log("Get categories error: " . $e->getMessage());
    
    // Return error response
    ApiResponse::error("An error occurred while fetching categories.", 500);
}
?>
