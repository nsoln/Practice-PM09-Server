<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
require_once __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../controllers/ItemController.php';
require __DIR__ . '/../controllers/BasketController.php';
require __DIR__ . '/../controllers/CustomerController.php';
require __DIR__ . '/../controllers/AuthController.php';
require __DIR__ . '/../controllers/OrderController.php';


$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/api/medicines' && $method === 'GET') {
    ItemController::getItems($conn);
} 
elseif ($path === '/api/medicines' && $method === 'POST') {
    ItemController::createItem($conn);
} 
elseif ($path === '/api/add/basket' && $method === 'POST') {
    BasketController::addItemBasket($conn);
} 
elseif ($path === '/api/basketItems' && $method === 'GET') {
    BasketController::getItemsBasket($conn);
} 
elseif ($path === '/api/customers' && $method === 'GET') {
    CustomerController::getCustomers($conn);
} 
elseif ($path === '/api/auth/register' && $method === 'POST') { 
    AuthController::registerCustomer($conn);
} 
elseif ($path === '/api/auth/login' && $method === 'POST') { 
    AuthController::loginCustomer($conn);
} 
elseif ($path === '/api/auth/me' && $method === 'GET') { 
    AuthController::getMe($conn);
} 
elseif ($path === '/api/auth/logout' && $method === 'POST') { 
    AuthController::logoutCustomer($conn);
} 
elseif ($path === '/api/order' && $method === 'POST') { 
    OrderController::addOrder($conn);
} 
else {
    http_response_code(404);
    echo json_encode([
        "message" => "Not found"
    ]);
}
