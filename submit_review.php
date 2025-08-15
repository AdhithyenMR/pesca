<?php
// Start the session
session_start();

// Check if the user is logged in (by checking the session variable)
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in.']);
    exit();
}

// Get data from the AJAX request
$data = json_decode(file_get_contents("php://input"), true);

// Ensure the required fields are present
if (!isset($data['product_id'], $data['rating'], $data['review'])) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
    exit();
}

// Extract data
$product_id = (int) $data['product_id'];
$rating = (int) $data['rating'];
$review = trim($data['review']);

// Validate rating value
if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'error' => 'Rating must be between 1 and 5.']);
    exit();
}

// Database connection
$servername = "localhost";
$username_db = "root";  // Database username
$password_db = "";
$dbname = "pesca";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

// Get the logged-in user's ID from the session
$username = $_SESSION['username'];
$sql = "SELECT id FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row) {
    $user_id = $row['id'];
} else {
    echo json_encode(['success' => false, 'error' => 'User not found.']);
    exit();
}

$stmt->close();

// Fetch the product name from the products table using the product_id
$product_sql = "SELECT names FROM products WHERE id = ? LIMIT 1"; // Get product name from 'names' column
$product_stmt = $conn->prepare($product_sql);
$product_stmt->bind_param("i", $product_id);
$product_stmt->execute();
$product_result = $product_stmt->get_result();

if ($product_row = $product_result->fetch_assoc()) {
    $product_name = $product_row['names']; // Retrieve the product name from the 'names' column
} else {
    echo json_encode(['success' => false, 'error' => 'Product not found for the given product ID.']);
    exit();
}

$product_stmt->close();

// Prepare and insert the review into the reviews table
$insert_sql = "INSERT INTO reviews (user_id, product_id, product_name, rating, review) VALUES (?, ?, ?, ?, ?)";
$insert_stmt = $conn->prepare($insert_sql);
$insert_stmt->bind_param("iisis", $user_id, $product_id, $product_name, $rating, $review);

// Execute the query and check for errors
if ($insert_stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Review submitted successfully.']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to submit review. Error: ' . $insert_stmt->error]);
}

$insert_stmt->close();
$conn->close();
?>
