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

// Validate cart_id exists
if (!isset($data['cart_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$cart_id = intval($data['cart_id']);
$user_id = $_SESSION['user_id'];

// Verify user owns this cart item before deleting
$sql = "SELECT id FROM cart WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt->close();

// Remove from cart
$result = removeFromCart($cart_id);
echo json_encode(['success' => $result]);

?>