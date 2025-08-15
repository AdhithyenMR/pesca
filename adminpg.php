<?php

session_start();


if (!isset($_SESSION['username'])) {
    
    header("Location: login.php");
    exit; 
}

$username = $_SESSION['username'];
?>

<!--product management php-->
<?php
@include 'config.php'; 

if(isset($_POST['add_product'])){
    
    $product_name = mysqli_real_escape_string($conn, $_POST['names']);
    $product_category = mysqli_real_escape_string($conn, $_POST['category']);
    $product_price = mysqli_real_escape_string($conn, $_POST['price']);
    $product_description = mysqli_real_escape_string($conn, $_POST['descriptions']);
    $product_tips = mysqli_real_escape_string($conn, $_POST['tips']);

    
    if (isset($_FILES['images']) && $_FILES['images']['error'] == 0) {
        $product_image = $_FILES['images']['name'];
        $product_image_tmp_name = $_FILES['images']['tmp_name'];
        $product_image_folder = 'uploads/'.$product_image;

        if(empty($product_name) || empty($product_category) || empty($product_price) || empty($product_description) || empty($product_tips)){
            $message[] = 'Please fill out all fields';
        } else {
            if(move_uploaded_file($product_image_tmp_name, $product_image_folder)){
                // Insert product into the database using a prepared statement
                $stmt = $conn->prepare("INSERT INTO products (names, category, price, descriptions, tips, images) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssisss", $product_name, $product_category, $product_price, $product_description, $product_tips, $product_image);

                if($stmt->execute()){
                    $message[] = 'New product added successfully';
                } else {
                    $message[] = 'Could not add the product';
                }
            } else {
                $message[] = 'Failed to upload image';
            }
        }
    } else {
        $message[] = 'Image file is required or there was an error uploading the image';
    }
}


if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    
    $get_image_query = mysqli_query($conn, "SELECT images FROM products WHERE id = $id");
    $row = mysqli_fetch_assoc($get_image_query);
    $image_file = $row['images'];

    // Delete the product image file from the 'uploads' folder
    if(file_exists("uploads/" . $image_file)){
        unlink("uploads/" . $image_file); 
    }

    $delete_query = "DELETE FROM products WHERE id = $id";
    if(mysqli_query($conn, $delete_query)){
        $message[] = 'Product deleted successfully';
    } else {
        $message[] = 'Failed to delete product';
    }
}
?>

<!--product management end-->

<!--order management php-->
<?php
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "pesca";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT id, customer, contact, product, quantity, address, order_status FROM orders";
$result = $conn->query($sql);
?>
<!--order management php end-->
<!--review management php-->
<?php
// Handle review deletion
if (isset($_GET['delete_review'])) {
    $review_id = intval($_GET['delete_review']); // Sanitize the input
    $delete_query = "DELETE FROM reviews WHERE id = $review_id";

    if ($conn->query($delete_query) === TRUE) {
        echo "<script>alert('Review deleted successfully'); window.location.href='adminpg.php#review-management';</script>";
    } else {
        echo "<script>alert('Failed to delete review');</script>";
    }
}
?>

<!--review management php ends-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="adminpg.css">
</head>
<body>

    <!-- Admin Header -->
    <header>
        <h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>
        <a href="#" class="logo">
            <img src="logo.png" alt="Pesca Logo">
        </a>
        <ul class="navbar">
            <li><a href="#dashboard">Dashboard</a></li>
            <li><a href="#product-management">Products</a></li>
            <li><a href="#order-management">Orders</a></li>
            <li><a href="#cancel_request">Cancel request</a></li>
            <li><a href="#review-management">Reviews</a></li>
            <li><a href="#user-management">Customers</a></li>
            <li><a href="admlogout.php">Logout</a></li>
        </ul>
    </header>

    <!-- Admin Dashboard Overview -->
    <section id="dashboard" class="dashboard">
        <h2>Dashboard Overview</h2>
        <div class="stats">
            <div class="card">
                <h3>Total Sales</h3>
                <p>
                    <?php
                    // Fetch total sales from the orders table
                    $sales_query = "SELECT SUM(price * quantity) AS total_sales FROM orders";
                    $sales_result = $conn->query($sales_query);
                    $total_sales = $sales_result->fetch_assoc()['total_sales'] ?? 0;
                    echo "₹" . number_format($total_sales, 2);
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Products</h3>
                <p>
                    <?php
                    // Count total products
                    $products_query = "SELECT COUNT(*) AS total_products FROM products";
                    $products_result = $conn->query($products_query);
                    $total_products = $products_result->fetch_assoc()['total_products'] ?? 0;
                    echo $total_products;
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Orders</h3>
                <p>
                    <?php
                    // Count total orders
                    $orders_query = "SELECT COUNT(*) AS total_orders FROM orders";
                    $orders_result = $conn->query($orders_query);
                    $total_orders = $orders_result->fetch_assoc()['total_orders'] ?? 0;
                    echo $total_orders;
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Customers</h3>
                <p>
                    <?php
                    // Count total users (or customers based on your criteria)
                    $customers_query = "SELECT COUNT(*) AS total_customers FROM users";  // Update as needed
                    $customers_result = $conn->query($customers_query);
                    $total_customers = $customers_result->fetch_assoc()['total_customers'] ?? 0;
                    echo $total_customers;
                    ?>
                </p>
            </div>
        </div>
    </section>


    <!-- Product Management -->
    <section id="product-management" class="product-management">
        <div class="container">
            <div class="admin-product-form-container">
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
                    <h3>Add new product</h3>
                    <?php
                    if(isset($message)){
                        foreach($message as $msg){
                            echo '<span class="message">'.$msg.'</span>';
                         }
                    }
                    ?>
                    <input type="text" placeholder="Enter product name" name="names" class="box">
                    <label for="category">Select a product category:</label>
                    <select name="category" class="box" id="category">
                    <option value="fishing-reels">Fishing Reels</option>
                    <option value="fishing-hooks">Fishing Hooks</option>
                    <option value="fishing-lures">Fishing Lures</option>
                    <option value="fishing-rods">Fishing Rods</option>
                    <option value="fishing-accessories">Fishing accessories</option>
                    <option value="fishing-apparel">Fishing apparel</option>
                    <option value="camping-gear">Camping gear</option>
                    <option value="fishing-boats">Fishing boats</option>
                    <option value="fishing-traps">Fishing traps</option>
                    </select>
                    <input type="number" placeholder="Enter product price" name="price" class="box">
                    <input type="text" placeholder="Enter the description" name="descriptions" class="box">
                    <input type="text" placeholder="Enter the tips" name="tips" class="box">
                    <input type="file" accept="image/png, image/jpeg, image/jpg" name="images" class="box">
                    <input type="submit" class="btn" name="add_product" value="Add Product">
                </form>
            </div>
             
            <?php
                $select = mysqli_query($conn,"SELECT * FROM products");
            ?>
            <!--product display delete-->
            <div class="product-display">
                <table class="product-display-table">
                    <thead>
                        <tr>
                            <td>Product Image</td>
                            <td>Product Name</td>
                            <td>Product Price</td>
                            <td>Product Category</td>
                            <td>Product Description</td>
                            <td colspan="2">Action</td>
                        </tr>
                    </thead>

                    <?php
                    while($row = mysqli_fetch_assoc($select)){
                    ?>
                        <tr>
                            <td><img src="uploads/<?php echo $row['images']; ?>" height="100" alt="Product Image"></td>
                            <td><?php echo $row['names']; ?></td>
                            <td><?php echo $row['price']; ?></td>
                            <td><?php echo $row['category']; ?></td>
                            <td><?php echo $row['descriptions']; ?></td>
                            <td>
                                <a href="adminpg.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <!--product display delete end-->

        </div>
    </section>

     <!--order management-->
     <section id="order-management" class="order-management">
    <h2>Order Management</h2>
    <table class="table">
        <thead>
        <tr>
            <th scope="col">Order ID</th>
            <th scope="col">Customer Name</th>
            <th scope="col">Customer Number</th>
            <th scope="col">Product</th>
            <th scope="col">Quantity</th>
            <th scope="col">Delivery Address</th>
            <th scope="col">Order Status</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['customer']) . "</td>";
                echo "<td>" . htmlspecialchars($row['contact']) . "</td>";
                echo "<td>" . htmlspecialchars($row['product']) . "</td>";
                echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
                echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                echo "<td>";
                echo "<select class='form-control' name='orderStatus' onchange='updateOrderStatus(" . htmlspecialchars($row['id']) . ", this.value)'>";
                $statuses = ["Pending", "Processing", "Shipped", "Delivered", "Canceled"];
                foreach ($statuses as $status) {
                    $selected = $row['order_status'] === $status ? "selected" : "";
                    echo "<option value='$status' $selected>$status</option>";
                }
                echo "</select>";
                echo "</td>";
                echo "<td>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No orders found</td></tr>";
        }
        ?>
        </tbody>
    </table>
    </section>

    <!--order management ends-->

    <!--order cancelation starts-->
    <section id="cancel_request" class="order-management">
    <h2>Cancel Order</h2>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Cancel ID</th>
                <th scope="col">Order ID</th>
                <th scope="col">User ID</th>
                <th scope="col">Name (Order Name)</th>
                <th scope="col">Product</th>
                <th scope="col">Request</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $review_query = "SELECT cancel_id, user_id, order_id, user_name, product_name FROM cancel_order";
            $review_result = $conn->query($review_query);

            if ($review_result->num_rows > 0) {
                while ($row = $review_result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['cancel_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['order_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['user_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                    echo "<td>Cancel</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No orders found</td></tr>";
            }
            ?>
        </tbody>
    </table>
    </section>


    <!--order cancelation ends-->

    
    <!-- Review Management -->
        <section id="review-management" class="review-management">
        <h2>Review Management</h2>
        <div class="container mt-5">
            <h2>Customer Reviews</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Review ID</th>
                        <th scope="col">Product</th>
                        <th scope="col">Rating</th>
                        <th scope="col">Comments</th>
                        <th scope="col">Date</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch reviews from the database
                    $review_query = "SELECT id, product_name, rating, review, review_date FROM reviews"; // Adjust table and columns to match your DB
                    $review_result = $conn->query($review_query);

                    if ($review_result->num_rows > 0) {
                        while ($review = $review_result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($review['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($review['product_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($review['rating']) . "</td>";
                            echo "<td>" . htmlspecialchars($review['review']) . "</td>";
                            echo "<td>" . htmlspecialchars($review['review_date']) . "</td>";
                            echo "<td>";
                            echo "<a href='?delete_review=" . htmlspecialchars($review['id']) . "' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this review?\");'>Delete</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No reviews found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- User Management -->
    <!-- User Management -->
    <section id="user-management" class="user-management">
        <h2>User Management</h2>
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>User-name</th>
                    <th>Email</th>
                    <th>Contact</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $user_query = "SELECT id, fullname, username, email,phone_number FROM users"; // Adjust table name and columns to match your DB
                $user_result = $conn->query($user_query);

                if ($user_result->num_rows > 0) {
                    while ($user = $user_result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['fullname']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['username']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['phone_number']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>


    <!-- Footer -->
    <footer>
        <p>Admin Dashboard &copy; 2024</p>
    </footer>


    <!--script for product management-->
    <script>
    function updateOrderStatus(orderId, status) {
        // Make an AJAX request to update the order status
        fetch('update_order_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ orderId: orderId, status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Order status updated successfully!');
            } else {
                alert('Failed to update order status. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error updating order status:', error);
            alert('An error occurred. Please try again.');
        });
    }

    function viewOrderDetails(orderId) {
        // Redirect to an order details page or fetch details via modal
        alert('View details for order ID: ' + orderId);
    }

    function printOrder(orderId) {
        // Implement print functionality
        alert('Printing order ID: ' + orderId);
    }
</script>

<!--order status script-->
<script>
    function updateOrderStatus(orderId, status) {
        // Make an AJAX request to update the order status
        fetch('update_order_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ orderId: orderId, status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Order status updated successfully!');
            } else {
                alert('Failed to update order status. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error updating order status:', error);
            alert('An error occurred. Please try again.');
        });
    }
</script>

</body>
</html>