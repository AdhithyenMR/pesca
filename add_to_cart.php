<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pesca";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

// Get data from the AJAX request
$data = json_decode(file_get_contents('php://input'), true);

$product_id = $data['product_id'];
$quantity = $data['quantity'];
$username = $_SESSION['username'];

// Fetch product price
$sql = "SELECT price FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
    $product_price = $product['price'];

    // Insert product into the cart table
    $sql = "INSERT INTO cart (username, product_id, quantity, added_at, price) VALUES (?, ?, ?, CURRENT_TIMESTAMP, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siid", $username, $product_id, $quantity, $product_price);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product added to cart successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add product to cart.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
}

$stmt->close();
$conn->close();
?>
