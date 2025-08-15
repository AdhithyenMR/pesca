<?php
session_start();

// Database connection
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "pesca";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo "You must log in first!";
    exit();
}

// Retrieve user_id based on logged-in username
$username = $_SESSION['username'];
$sql = "SELECT id FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User not found.";
    exit();
}

$user = $result->fetch_assoc();
$user_id = $user['id'];

// Retrieve product details
$product_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : '';
$product_price = isset($_GET['price']) ? (float)$_GET['price'] : 0.0;
$product_quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;

// Tax calculation (5%)
$subtotal = $product_price * $product_quantity;
$tax = $subtotal * 0.05; // Assuming 5% tax
$total_price = $subtotal + $tax;

// Fetch product_id from the products table based on product name
$sql_product = "SELECT id FROM products WHERE names = ?";
$stmt_product = $conn->prepare($sql_product);
$stmt_product->bind_param("s", $product_name);
$stmt_product->execute();
$result_product = $stmt_product->get_result();

if ($result_product->num_rows === 0) {
    error_log("Product not found in column 'names': " . $product_name);
    echo "<script>alert('The product \"$product_name\" is not found in the database. Please try again.');</script>";
    exit();
}

$product = $result_product->fetch_assoc();
$product_id = $product['id'];

// Handle form submission
$order_success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $first_name = htmlspecialchars($_POST['firstname']);
    $last_name = htmlspecialchars($_POST['lastname']);
    $customer = $first_name . ' ' . $last_name;

    $address_line = htmlspecialchars($_POST['address']);
    $city = htmlspecialchars($_POST['city']);
    $state = htmlspecialchars($_POST['state']);
    $pincode = htmlspecialchars($_POST['pincode']);
    $addresses = $address_line . ', ' . $city . ', ' . $state . ' - ' . $pincode;

    $phone = htmlspecialchars($_POST['phone']);
    $delivery_date = $_POST['delivery_date']; // Capturing delivery date
    $payment = htmlspecialchars($_POST['payment-method']);
    $order_status = "Pending"; // Default order status

    // Insert order into the database
    $sql_order = "INSERT INTO orders (
                    user_id, product_id, customer, contact, address, email, product, quantity, price, payment, order_status, order_date, delivery_date
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";
    $stmt_order = $conn->prepare($sql_order);

    if ($stmt_order) {
        $stmt_order->bind_param(
            "iissssssdsss", // Type string for all fields
            $user_id,
            $product_id,
            $customer,
            $phone,
            $addresses,
            $email,
            $product_name,
            $product_quantity,
            $total_price,
            $payment,
            $order_status,
            $delivery_date
        );

        if ($stmt_order->execute()) {
            $order_success = true;
        } else {
            error_log("Order execution failed: " . $stmt_order->error);
        }
    } else {
        error_log("Prepare failed: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Page</title>
    <link rel="stylesheet" href="purchase.css">
    <script>
        function showConfirmation() {
            alert('Your order has been confirmed!');
        }
        function showError() {
            alert('There was an error processing your order. Please try again.');
        }
    </script>
</head>
<body>
    <?php if ($order_success): ?>
        <script>showConfirmation();</script>
    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <script>showError();</script>
    <?php endif; ?>

    <div class="checkout-container">
        <h2>Checkout</h2>

        <form method="POST">
            <!-- Contact Section -->
            <div class="section contact-section">
                <h3>Contact</h3>
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <!-- Delivery Section -->
            <div class="section delivery-section">
                <h3>Delivery</h3>
                <input type="text" name="firstname" placeholder="First Name" required>
                <input type="text" name="lastname" placeholder="Last Name" required>
                <input type="text" name="address" placeholder="Address" required>
                <input type="text" name="city" placeholder="City" required>
                <input type="text" name="state" placeholder="State" required>
                <input type="text" name="pincode" placeholder="Pincode" required>
                <input type="tel" name="phone" placeholder="Phone Number" required>
                <h3>Delivery date</h3>
                <input type="date" name="delivery_date" placeholder="Delivery date" required>
            </div>

            <!-- Payment Section -->
            <div class="section payment-section">
                <h3>Payment</h3>
                <input type="radio" name="payment-method" value="razorpay" checked> UPI
                <input type="radio" name="payment-method" value="cod"> Cash on Delivery (COD)
            </div>

            <!-- Order Summary Section -->
            <div class="section order-summary">
                <h3>Order Summary</h3>
                <p>Product: <?php echo htmlspecialchars($product_name); ?></p>
                <p>Price: ₹<?php echo number_format($product_price, 2); ?></p>
                <p>Quantity: <?php echo htmlspecialchars($product_quantity); ?></p>
                <p>Subtotal: ₹<?php echo number_format($subtotal, 2); ?></p>
                <p>Tax (5%): ₹<?php echo number_format($tax, 2); ?></p>
                <p><strong>Total: ₹<?php echo number_format($total_price, 2); ?></strong></p>
                <button type="submit">Place Order</button>
            </div>
        </form>
    </div>
</body>
</html>
