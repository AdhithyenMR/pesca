<?php
// Database connection
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "pesca";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);
$orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
$status = isset($data['status']) ? $data['status'] : '';

// Update the order status in the database
if ($orderId > 0 && !empty($status)) {
    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Order status updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update order status']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
}

$conn->close();
?>
