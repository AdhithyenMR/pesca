<?php
session_start(); // Start the session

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

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // Redirect to the login page if the user is not logged in
    header("Location: login.php");
    exit();
}

// Retrieve user_id from the database based on the logged-in username
$username = $_SESSION['username'];
$sql = "SELECT id FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists and fetch user_id
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $user_id = $row['id']; // Store user_id in a variable
} else {
    // Redirect to login page if user is not found
    header("Location: login.php");
    exit();
}

// Retrieve the data passed from the cart page
$subtotal = isset($_GET['subtotal']) ? (float)$_GET['subtotal'] : 0;
$tax = isset($_GET['tax']) ? (float)$_GET['tax'] : 0;
$total = isset($_GET['total']) ? (float)$_GET['total'] : 0;

// Retrieve the product details passed from the cart page
$product_names = isset($_GET['product_name']) ? $_GET['product_name'] : [];
$product_prices = isset($_GET['product_price']) ? $_GET['product_price'] : [];
$product_quantities = isset($_GET['product_quantity']) ? $_GET['product_quantity'] : [];

// Database connection for inserting orders
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs
    $email = htmlspecialchars($_POST['email']);
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $address = htmlspecialchars($_POST['address']);
    $city = htmlspecialchars($_POST['city']);
    $state = htmlspecialchars($_POST['state']);
    $pincode = htmlspecialchars($_POST['pincode']);
    $phone = htmlspecialchars($_POST['phone']);
    $delivery = htmlspecialchars($_POST['delivery']);
    $payment_method = htmlspecialchars($_POST['payment-method']);

    // Combine first and last name into a single customer field
    $customer = $firstname . ' ' . $lastname;

    // Combine address, city, state, and pincode into a single address field
    $full_address = $address . ', ' . $city . ', ' . $state . ' - ' . $pincode;

    $order_placed = false;

    // Loop through products and insert each order
    for ($i = 0; $i < count($product_names); $i++) {
        $product_name = htmlspecialchars($product_names[$i]);
        $product_price = (float)$product_prices[$i];
        $product_quantity = (int)$product_quantities[$i];

        // Retrieve product_id based on product_name stored in the 'names' column
        $sql_product = "SELECT id FROM products WHERE names = ?";
        $stmt_product = $conn->prepare($sql_product);
        $stmt_product->bind_param("s", $product_name);
        $stmt_product->execute();
        $result_product = $stmt_product->get_result();

        // Check if the product exists in the products table
        if ($result_product->num_rows > 0) {
            $product_row = $result_product->fetch_assoc();
            $product_id = $product_row['id'];
        } else {
            die("Error: Product not found in the database.");
        }

        // Insert order for each product
        $total_item = $product_price * $product_quantity;
        $sql = "INSERT INTO orders (user_id, customer, contact, delivery_date, address, email, product, quantity, price, payment, product_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "issssssdsdi",
            $user_id,          // user_id
            $customer,         // customer (first + last name)
            $phone,            // contact (phone)
            $delivery,         // delivery date
            $full_address,     // full address
            $email,            // email
            $product_name,     // product name
            $product_quantity, // quantity
            $total_item,       // price (total for this product)
            $payment_method,   // payment method
            $product_id        // product_id
        );

        if ($stmt->execute()) {
            $order_placed = true;
        } else {
            $order_placed = false;
        }
    }

    $stmt->close();

    if ($order_placed) {
        echo "<script>
                alert('Order placed successfully');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>alert('Failed to place order. Please try again.');</script>";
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
</head>
<body>
    <div class="checkout-container">
        <h2>Checkout</h2>

        <form action="" method="POST">
            <!-- Contact Section -->
            <div class="section contact-section">
                <h3>Contact</h3>
                <input type="email" name="email" placeholder="Email" required>
                <div class="checkbox">
                    <input type="checkbox" id="newsletter" name="newsletter">
                    <label for="newsletter">Email me with news and offers</label>
                </div>
            </div>

            <!-- Delivery Section -->
            <div class="section delivery-section">
                <h3>Delivery</h3>
                <div class="row">
                    <input type="text" name="firstname" placeholder="First Name" required>
                    <input type="text" name="lastname" placeholder="Last Name" required>
                </div>
                <input type="text" name="address" placeholder="Address" required>
                <div class="row">
                    <input type="text" name="city" placeholder="City" required>
                    <input type="text" name="state" placeholder="State" required>
                    <input type="text" name="pincode" placeholder="Pincode" required>
                </div>
                <input type="tel" name="phone" placeholder="Phone Number" required>
                <h3>Delivery date</h3>
                <input type="date" name="delivery" placeholder="Delivery date" required>
            </div>

            <!-- Payment Section -->
            <div class="section payment-section">
                <h3>Payment</h3>
                <div class="payment-options">
                    <div>
                        <input type="radio" name="payment-method" value="razorpay" checked>
                        <label for="razorpay">UPI</label>
                    </div>
                    <div>
                        <input type="radio" name="payment-method" value="cod">
                        <label for="cod">Cash on Delivery (COD)</label>
                    </div>
                </div>
            </div>

            <!-- Order Summary Section -->
            <div class="section order-summary">
                <h3>Order Summary</h3>

                <?php
                // Loop through all the products passed from the cart page
                for ($i = 0; $i < count($product_names); $i++):
                    $total_item = $product_prices[$i] * $product_quantities[$i];
                ?>
                    <div class="product">
                        <span><?php echo htmlspecialchars($product_names[$i]); ?></span>
                        <span>₹<?php echo number_format($product_prices[$i], 2); ?></span>
                        <span>Quantity: <?php echo $product_quantities[$i]; ?></span>
                        <span>Total: ₹<?php echo number_format($total_item, 2); ?></span>
                    </div>
                <?php endfor; ?>

                <div class="total">
                    <p>Subtotal: ₹<?php echo number_format($subtotal, 2); ?></p>
                    <p>Tax: ₹<?php echo number_format($tax, 2); ?></p>
                    <p>Total: ₹<?php echo number_format($total, 2); ?></p>
                    <button type="submit" class="pay-now">Pay Now</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
