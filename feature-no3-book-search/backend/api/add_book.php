<?php
require_once 'cors.php';
// Set headers to allow cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include required files
require_once '../../backend/config/Database.php';
require_once '../../backend/models/Book.php';
require_once '../../backend/utils/ApiResponse.php';

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate required fields
$required_fields = ['name', 'category', 'author', 'quantity', 'description'];
$errors = [];

foreach ($required_fields as $field) {
    if (empty($data->$field)) {
        $errors[$field] = "$field is required";
    }
}

// Check for validation errors
if (!empty($errors)) {
    ApiResponse::error("Validation failed", 400, $errors);
}

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Initialize Book object
$book = new Book($db);

// Set book properties
$book->name = $data->name;
$book->category = $data->category;
$book->author = $data->author;
$book->quantity = $data->quantity;
$book->description = $data->description;
$book->avatar = $data->avatar ?? ''; // Optional field

try {
    // Create the book
    if ($book->create()) {
        // Get the created book data
        $createdBook = $book->getById($book->id);
        
        // Return success response with created book data
        ApiResponse::success(
            ['book' => $createdBook],
            'Book created successfully',
            201 // 201 Created
        );
    } else {
        ApiResponse::error("Unable to create book. Please try again.", 500);
    }
} catch (Exception $e) {
    // Log the error for debugging
    error_log("Add book error: " . $e->getMessage());
    
    // Return error response
    ApiResponse::error("An error occurred while creating the book.", 500);
}
?>
