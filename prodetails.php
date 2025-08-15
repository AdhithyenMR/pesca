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

// Get the product ID from the URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id > 0) {
    // Fetch the product details from the database
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        // Store product details in session
        $_SESSION['product_name'] = $product['names'];
        $_SESSION['product_price'] = $product['price'];
        $_SESSION['product_quantity'] = 1;
    } else {
        echo "<p>Product not found.</p>";
    }
} else {
    echo "<p>Invalid product ID.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="prodetails.css">
    <title><?php echo htmlspecialchars($product['names']); ?></title>
</head>
<body>
    <section>
        <div class="container flex">
            <div class="left">
                <div class="main_image">
                    <img src="uploads/<?php echo htmlspecialchars($product['images']); ?>" alt="Product Image" class="product-image">
                </div>
            </div>
            <div class="right">
                <h1><?php echo htmlspecialchars($product['names']); ?></h1>
                <h2>₹<?php echo htmlspecialchars($product['price']); ?></h2>
                <p><?php echo htmlspecialchars($product['descriptions']); ?></p>
                <h3>Tips and how to use</h3>
                <p><?php echo htmlspecialchars($product['tips']); ?></p>
                <h3>Quantity</h3>
                <div class="add flex1">
                    <button type="button" id="decrease-btn">-</button>
                    <label id="quantity-label" class="quantity-label">1</label>
                    <button type="button" id="increase-btn">+</button>
                </div>
                <button type="button" id="buyNowBtn">Buy Now</button>
                <button type="button" id="addToCartBtn">Add to Cart</button>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section>
        <div class="reviews-container">
            <h3>User Reviews</h3>
            <?php
            $review_sql = "SELECT u.username, r.rating, r.review, r.review_date
                           FROM reviews r
                           JOIN users u ON r.user_id = u.id
                           WHERE r.product_id = ?
                           ORDER BY r.review_date DESC";
            $review_stmt = $conn->prepare($review_sql);
            $review_stmt->bind_param("i", $product_id);
            $review_stmt->execute();
            $review_result = $review_stmt->get_result();

            if ($review_result->num_rows > 0) {
                while ($review = $review_result->fetch_assoc()) {
                    // Convert rating to stars
                    $rating = $review['rating'];
                    $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                    echo "<div class='review'>";
                    echo "<h4>" . htmlspecialchars($review['username']) . " <small>(" . htmlspecialchars($review['review_date']) . ")</small></h4>";
                    echo "<div class='stars'>" . $stars . "</div>"; // Display stars instead of numeric rating
                    echo "<p>" . htmlspecialchars($review['review']) . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>No reviews yet. Be the first to leave a review!</p>";
            }
            $review_stmt->close();
            ?>
        </div>
    </section>

    <script>
        // JavaScript for quantity increase/decrease
        let quantity = 1;
        const quantityLabel = document.getElementById('quantity-label');
        const increaseBtn = document.getElementById('increase-btn');
        const decreaseBtn = document.getElementById('decrease-btn');
        const buyNowBtn = document.getElementById('buyNowBtn');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const loginPopup = document.getElementById('loginPopup');

        // Increase quantity
        increaseBtn.addEventListener('click', () => {
            quantity++;
            quantityLabel.innerText = quantity;
        });

        // Decrease quantity but not less than 1
        decreaseBtn.addEventListener('click', () => {
            if (quantity > 1) {
                quantity--;
                quantityLabel.innerText = quantity;
            }
        });

        // Check login status and handle "Buy Now" button click
        buyNowBtn.addEventListener('click', () => {
            <?php if (isset($_SESSION['username'])): ?>
                window.location.href = `checkouts.php?name=<?php echo urlencode($product['names']); ?>&price=<?php echo urlencode($product['price']); ?>&quantity=${quantity}`;
            <?php else: ?>
                loginPopup.style.display = 'flex';
            <?php endif; ?>
        });

        // Add to cart functionality
        addToCartBtn.addEventListener('click', () => {
            <?php if (isset($_SESSION['username'])): ?>
                fetch('add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: <?php echo json_encode($product_id); ?>,
                        quantity: quantity
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Product added to cart successfully!');
                    } else {
                        alert('Failed to add product to cart.');
                    }
                });
            <?php else: ?>
                loginPopup.style.display = 'flex';
            <?php endif; ?>
        });
    </script>
</body>
</html>
