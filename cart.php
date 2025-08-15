<?php
session_start();

// Fetch cart details for the logged-in user
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$conn = new mysqli("localhost", "root", "", "pesca");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle removal of an item from the cart
if (isset($_POST['remove_product_id'])) {
    $remove_product_id = $_POST['remove_product_id'];
    
    // Delete the product from the cart
    $delete_sql = "DELETE FROM cart WHERE id = ? AND username = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("is", $remove_product_id, $username);
    $stmt->execute();
    $stmt->close();
    
    // Redirect to the same page after removal
    header("Location: cart.php");
    exit();
}

$cart_items = [];
$subtotal = 0;

if ($username !== 'Guest') {
    $sql = "
        SELECT 
            cart.id AS cart_id,
            cart.quantity, 
            cart.price, 
            products.names AS product_name, 
            products.images AS image_path 
        FROM 
            cart 
        JOIN 
            products 
        ON 
            cart.product_id = products.id 
        WHERE 
            cart.username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        // Calculate the subtotal
        $row['total'] = $row['price'] * $row['quantity'];
        $subtotal += $row['total'];
        $cart_items[] = $row;
    }

    $stmt->close();
}

$conn->close();

// Calculate tax and total
$tax = $subtotal * 0.05;
$total = $subtotal + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Page</title>
    <link rel="stylesheet" href="cart.css">
</head>
<body>
    <header class="cart-header">
        <h1><?php echo htmlspecialchars($username); ?>'s Cart</h1>
    </header>
    <main class="cart-container">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($cart_items)): ?>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><img src="uploads/<?php echo htmlspecialchars($item['image_path']); ?>" alt="Product Image" class="product-image"></td>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td>₹<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>₹<?php echo number_format($item['total'], 2); ?></td>
                            <td>
                                <!-- Form to remove the product -->
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="remove_product_id" value="<?php echo $item['cart_id']; ?>">
                                    <button type="submit" class="remove-btn">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <h3>Cart Summary</h3>
            <p>Subtotal: ₹<?php echo number_format($subtotal, 2); ?></p>
            <p>Tax (5%): ₹<?php echo number_format($tax, 2); ?></p>
            <p>Total: ₹<?php echo number_format($total, 2); ?></p>
            <form action="purchase.php" method="GET">
                <input type="hidden" name="subtotal" value="<?php echo $subtotal; ?>">
                <input type="hidden" name="tax" value="<?php echo $tax; ?>">
                <input type="hidden" name="total" value="<?php echo $total; ?>">
                <?php foreach ($cart_items as $index => $item): ?>
                    <input type="hidden" name="product_name[]" value="<?php echo htmlspecialchars($item['product_name']); ?>">
                    <input type="hidden" name="product_price[]" value="<?php echo $item['price']; ?>">
                    <input type="hidden" name="product_quantity[]" value="<?php echo $item['quantity']; ?>">
                <?php endforeach; ?>
                <button type="submit" class="checkout-btn">Proceed to Checkout</button>
            </form>
        </div>
    </main>
</body>
</html>
