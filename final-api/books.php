<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers for CORS
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include required files
require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/controller/BookController.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Initialize BookController
$bookController = new BookController($db);

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request (Search books)
if ($method === 'GET') {
    // Get query parameters
    $category = isset($_GET['category']) ? $_GET['category'] : null;
    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : null;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    
    // Validate page number
    if ($page < 1) {
        $page = 1;
    }
    
    try {
        // Call search method
        $result = $bookController->search($category, $keyword, $page);
        
        // Send response
        if ($result['success']) {
            sendResponse(200, 'Books retrieved successfully', $result['data']);
        } else {
            sendResponse(500, $result['message'], [
                'error' => $result['error'] ?? null,
                'debug' => $result['debug'] ?? null
            ]);
        }
    } catch (Exception $e) {
        sendResponse(500, 'An error occurred', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);
    }
}
// Handle other HTTP methods (POST, PUT, DELETE) as needed
else {
    sendResponse(405, 'Method not allowed');
}
?>