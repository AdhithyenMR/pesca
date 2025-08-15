<?php

session_start();

$servername = "localhost";
$username_db = "root";  
$password_db = "";      
$dbname = "pesca";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed.']));
}

$data = json_decode(file_get_contents('php://input'), true);
$order_id = $data['order_id'] ?? null;

if (!$order_id) {
    echo json_encode(['success' => false, 'error' => 'Order ID is required.']);
    exit();
}

$sql = "SELECT * FROM orders WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Order not found.']);
    exit();
}

$order = $result->fetch_assoc();

$cancel_sql = "INSERT INTO cancel_order (user_id, order_id, product_name, user_name) VALUES (?, ?, ?, ?)";
$cancel_stmt = $conn->prepare($cancel_sql);
$cancel_stmt->bind_param("iiss", $order['user_id'], $order_id, $order['product'], $order['customer']);

if (!$cancel_stmt->execute()) {
    echo json_encode(['success' => false, 'error' => 'Failed to insert into cancel_order table.']);
    exit();
}

echo json_encode(['success' => true]);

$cancel_stmt->close();
$stmt->close();
$conn->close();

?>
