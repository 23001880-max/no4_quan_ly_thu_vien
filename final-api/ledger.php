<?php
require_once __DIR__ . '/app/common/helper.php'; // Header CORS đã có ở đây
require_once __DIR__ . '/app/common/db.php';
require_once __DIR__ . '/app/controller/LedgerController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new LedgerController($db);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'no9_list':
        $controller->no9_list();
        break;
    case 'no9_search':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') sendResponse(405, "Method Not Allowed");
        $controller->no9_search();
        break;
    case 'no9_return':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') sendResponse(405, "Method Not Allowed");
        $controller->no9_returnBook();
        break;
    case 'no9_initial':
        $controller->no9_getInitialData();
        break;
    case 'initial':
        $controller->getInitialData();
        break;
    case 'search':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') sendResponse(405, "Method Not Allowed");
        $controller->advancedSearch();
        break;
    case 'book-history':
        $controller->searchBorrowHistory();
        break;
    default:
        sendResponse(400, "Action không hợp lệ");
}