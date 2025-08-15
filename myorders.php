<?php
// Start the session
session_start();

// Check if the user is logged in (by checking the session variable)
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to the login page
    header("Location: login.php");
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
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the logged-in user's details
$username = $_SESSION['username']; // Retrieve username from session

// SQL to fetch user details
$sql = "SELECT id, username FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Default user name is 'Guest' if not found
$user_name = "Guest"; 
$user_id = 0; // Default user ID

if ($row = $result->fetch_assoc()) {
    $user_name = $row['username'];
    $user_id = $row['id'];  // Get the user's ID for order filtering
}

$stmt->close();

// Fetch orders for the logged-in user
$order_sql = "SELECT orders.product, orders.quantity, orders.price, orders.order_date, orders.order_status, products.images AS image_path, orders.id AS order_id
              FROM orders 
              JOIN products ON orders.product_id = products.id 
              WHERE orders.user_id = ?";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("i", $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

$order_stmt->close();
$conn->close();
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="myorders.css">
</head>
<body>
    <header>
        <span id="user-name"><?php echo htmlspecialchars($user_name) . "'s"; ?></span> Orders
    </header>
    <div class="orders-container">
        <?php
        // Check if there are any orders for the logged-in user
        if ($order_result->num_rows > 0) {
            // Display each order
            while ($order_row = $order_result->fetch_assoc()) {
                ?>
                <div class="order-card">
                    <img src="uploads/<?php echo htmlspecialchars($order_row['image_path']); ?>" alt="Product Image">
                    <div class="order-details">
                        <div class="order-title"><?php echo htmlspecialchars($order_row['product']); ?></div>
                        <div class="order-info">Quantity: <?php echo htmlspecialchars($order_row['quantity']); ?> &nbsp; | &nbsp; Price: ₹<?php echo htmlspecialchars($order_row['price']); ?></div>
                        <div class="order-date">Ordered on: <?php echo htmlspecialchars($order_row['order_date']); ?></div>
                    </div>
                    <button type="button" class="btn cancel-order" data-order-id="<?php echo htmlspecialchars($order_row['order_id']); ?>">Cancel order</button>
                    <div class="order-status">
                        <div class="status"><?php echo htmlspecialchars($order_row['order_status']); ?></div>
                        <?php if ($order_row['order_status'] == 'Delivered') { ?>
                            <a href="javascript:void(0)" class="rate-review" 
                               data-product-id="<?php echo htmlspecialchars($order_row['order_id']); ?>" 
                               data-product-name="<?php echo htmlspecialchars($order_row['product']); ?>">Rate and Review</a>
                        <?php } ?>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No orders found for this user.</p>";
        }
        ?>
    </div>

    <div class="popup">
        <div class="popup-content">
            <span class="close">&times;</span>
            <h2>Rate and Review</h2>
            <div class="form-group">
                <label for="rating">Your Rating:</label>
                <div class="star-rating">
                    <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
                    <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                    <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                    <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                    <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                </div>
            </div>
            <div class="form-group">
                <label for="review">Your Review:</label>
                <textarea id="review" rows="4"></textarea>
            </div>
            <button class="submit-review">Submit Review</button>
        </div>
    </div>

    <script>
    const modal = document.querySelector('.popup');
    const openButtons = document.querySelectorAll('.rate-review');
    const closeButton = document.querySelector('.close');

    function openModal() {
        modal.style.display = 'flex';
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    openButtons.forEach(button => {
        button.addEventListener('click', event => {
            const productId = event.target.getAttribute('data-product-id');
            const productName = event.target.getAttribute('data-product-name');
            document.querySelector('h2').textContent = `Rate and Review: ${productName}`;
            document.querySelector('.submit-review').setAttribute('data-product-id', productId);
            openModal();
        });
    });

    closeButton.addEventListener('click', closeModal);

    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.querySelector('.submit-review').addEventListener('click', () => {
        const rating = document.querySelector('input[name="rating"]:checked')?.value;
        const review = document.querySelector('#review').value;
        const productId = document.querySelector('.submit-review').getAttribute('data-product-id');

        if (!rating || !review) {
            alert('Please fill out both the rating and review.');
            return;
        }

        console.log({ product_id: productId, rating: parseInt(rating), review });

        fetch('submit_review.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: productId, rating: parseInt(rating), review })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Review submitted successfully!');
                closeModal();
            } else {
                alert('Error: ' + (data.error || 'Unknown error.'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to submit review. Please try again later.');
        });
    });

    document.querySelectorAll('.cancel-order').forEach(button => {
        button.addEventListener('click', () => {
            const orderId = button.getAttribute('data-order-id');

            if (confirm('Are you sure you want to cancel this order?')) {
                fetch('cancel_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ order_id: orderId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Request to cancel the order has been placed.');
                        location.reload(); // Reload the page to reflect changes
                    } else {
                        alert('Error: ' + (data.error || 'Unknown error.'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to cancel order. Please try again later.');
                });
            }
        });
    });
    </script>
</body>
</html>
