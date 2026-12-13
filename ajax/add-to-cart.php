<?php

session_start();

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Please login to add items to cart'
    ]);
    exit;
}

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate product_id exists
if (!isset($data['product_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid product'
    ]);
    exit;
}

$product_id = intval($data['product_id']);
$quantity = isset($data['quantity']) ? intval($data['quantity']) : 1;
$user_id = $_SESSION['user_id'];

// Validate quantity
if ($quantity <= 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid quantity'
    ]);
    exit;
}

// Check if product exists
$product = getProductById($product_id);
if (!$product) {
    echo json_encode([
        'success' => false, 
        'message' => 'Product not found'
    ]);
    exit;
}

// Check stock availability
if ($product['stock'] < $quantity) {
    echo json_encode([
        'success' => false, 
        'message' => 'Insufficient stock available'
    ]);
    exit;
}

// Add to cart
if (addToCart($user_id, $product_id, $quantity)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Product added to cart successfully'
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Failed to add item to cart'
    ]);
}

?>