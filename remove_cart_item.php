<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    echo 'not_logged_in';
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "pesca");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the cart_id from the AJAX request
if (isset($_POST['cart_id'])) {
    $cart_id = $_POST['cart_id'];

    // Prepare the DELETE query
    $sql = "DELETE FROM cart WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cart_id);

    if ($stmt->execute()) {
        echo 'success';  // Item removed successfully
    } else {
        echo 'error';  // Error while removing
    }

    $stmt->close();
} else {
    echo 'error';  // Invalid cart_id
}

$conn->close();
?>
