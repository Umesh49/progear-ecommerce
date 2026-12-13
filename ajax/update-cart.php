<?php

session_start();

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($data['cart_id']) || !isset($data['quantity'])) {
    echo json_encode(['success' => false]);
    exit;
}

$cart_id = intval($data['cart_id']);
$quantity = intval($data['quantity']);

// Validate quantity
if ($quantity <= 0) {
    echo json_encode(['success' => false]);
    exit;
}

// Get cart item to verify user owns it
$sql = "SELECT c.* FROM cart c WHERE c.id = ? AND c.user_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt->close();

// Update cart quantity
$result = updateCartQuantity($cart_id, $quantity);
echo json_encode(['success' => $result]);

?>