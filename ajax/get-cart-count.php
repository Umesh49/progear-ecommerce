<?php

session_start();

require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

// Return 0 if user not logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['count' => 0]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get total cart quantity for user
$sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['count' => 0]);
    exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

$count = $row['total'] ?? 0;

echo json_encode(['count' => intval($count)]);

?>