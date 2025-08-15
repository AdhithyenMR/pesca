<!--php for login-->
<?php
session_start();
if (isset($_SESSION['username'])) {
    echo "<div class='user-info'>Welcome, " . htmlspecialchars($_SESSION['username']) . "!</div>";
} else {
    echo "<div class='user-info'>Please log in.</div>";
}

// Show "Login Successful" using an alert box
if (isset($_SESSION['login_success']) && $_SESSION['login_success'] === true) {
    echo "<script>alert('Login successful!');</script>";
    unset($_SESSION['login_success']); // Unset the login_success after showing the alert
}
?>
<!--php for login-->





<!--php for cart-->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pesca";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT products.names, products.price, products.images, cart.quantity 
            FROM cart 
            JOIN products ON cart.product_id = products.id 
            WHERE cart.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $cart_items = [];
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
    }

    echo json_encode($cart_items);
} else {
    echo json_encode(["error" => "User not logged in"]);
}

$conn->close();
?>
<!--cart end php-->

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesca Fishing</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Leckerli+One&family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Font -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!--header section-->
    <header>
        <a href="#" class="logo">
            <img src="logo.png" alt="Pesca Logo">
        </a>
        <!--brand name-->
        <div class="brand">
            <h1>Pesca</h1>
        </div>
        <!--search bar-->
        <div class="box">
            <form action="search.php" method="GET">
                <input type="text" name="query" placeholder="Search for products..." id="searchInput">
                <i class='bx bx-search'></i>
            </form>
        </div>

        <ul class="navbar">
            <li><a href="aboutpesca.html">About</a></li>
            <li><a href="#product-gallery">Products</a></li>
            <li><a href="login.html">Login</a></li>
            <li><a href="adminlog.html">Admin</a></li>
        </ul>
        <!--account profile-->
        <!--account profile-->
        <i class='bx bx-user-circle user-pic' onclick="toggleMenu()"></i>
        <div class="sub-menu-wrap" id="subMenu">
            <div class="sub-menu">
                <?php if (isset($_SESSION['username'])): ?>
                    <!-- User is logged in, show profile options -->
                    <div class="user-info">
                        <h2><?php echo htmlspecialchars($_SESSION['username']); ?></h2>
                    </div>
                    <hr>
                    <a href="editprofile.php" class="sub-menu-link">
                        <p>Edit profile</p>
                        <span>></span>
                    </a>
                    <a href="myorders.php" class="sub-menu-link">
                        <p>Orders</p>
                        <span>></span>
                    </a>
                    <a href="cart.php" class="sub-menu-link cart">
                    <p>Cart</p>
                    <span>></span>
                    </a>

                    <a href="logout.php" class="sub-menu-link">
                        <p>Logout</p>
                        <span>></span>
                    </a>
                <?php else: ?>
                    <!-- User is not logged in, show only Login button -->
                    <a href="login.html" class="sub-menu-link">
                        <p>Login</p>
                        <span>></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <!--account profile-->

        <!--account profile-->

    </header>
    <!--home poster-->
    <section class="home">
        <div class="home-text">
            <h1>Find premium quality products with up to 50% off</h1>
            <p>Start fishing with Pesca</p>
        </div>
    </section>
    <!--end poster-->

    <!--categories section-->
    <section class="categories">
    <h1>Categories</h1>
    <br>
    <div class="slider-wrapper">
        <div class="slider">
            <div class="cimg">
                <a href="#fishing-reels">
                    <img id="slide-1" src="img/fishingreels.jpeg" alt="Fishing Reels">
                </a>
            </div>
            <div class="cimg">
                <a href="#fishing-rods">
                    <img id="slide-2" src="img/fishingrods.jpeg" alt="Fishing Rods">
                </a>
            </div>
            <div class="cimg">
                <a href="#fishing-lures">
                    <img id="slide-3" src="img/fishinglures.jpeg" alt="Fishing Lures">
                </a>
            </div>
            <div class="cimg">
                <a href="#fishing-hooks">
                    <img id="slide-4" src="img/fishinghooks.jpeg" alt="Fishing Hooks">
                </a>
            </div>
            <div class="cimg">
                <a href="#fishing-traps">
                    <img id="slide-5" src="img/fishingtraps.jpeg" alt="Fishing Nets">
                </a>
            </div>
            <div class="cimg">
                <a href="#fishing-accessories">
                    <img id="slide-6" src="img/fishingaccessories.jpeg" alt="Fishing Accessories">
                </a>
            </div>
            <div class="cimg">
                <a href="#fishing-apparel">
                    <img id="slide-7" src="img/fishingapparel.jpeg" alt="Fishing Apparel">
                </a>
            </div>
            <div class="cimg">
                <a href="#camping-gear">
                    <img id="slide-8" src="img/campinggear.jpeg" alt="Camping Gear">
                </a>
            </div>
            <div class="cimg">
                <a href="#fishing-boats">
                    <img id="slide-9" src="img/fishingboats.jpeg" alt="Fishing Boats">
                </a>
            </div>
            <div class="slider-nav">
                <a href="#slide-1"></a>
                <a href="#slide-2"></a>
                <a href="#slide-3"></a>
                <a href="#slide-4"></a>
                <a href="#slide-5"></a>
                <a href="#slide-6"></a>
                <a href="#slide-7"></a>
                <a href="#slide-8"></a>
                <a href="#slide-9"></a>
            </div>
        </div>
    </div>
</section>
<br>

    <!--category section end-->

    <!-- Product Gallery -->
    <section class="product-gallery" id="product-gallery">
        <h1>Our Products</h1>
        <br>
        <br>
        <!--fishing reels-->
        <h2>Fishing Reels</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'fishing-reels'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--section to display fishing luress-->
    <section class="product-gallery">
        <br>
        <h2>Fishing lures</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'fishing-lures'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--section to display fishing rods-->
    <section class="product-gallery">
        <br>
        <h2>Fishing Rods</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'fishing-rods'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--section to display fishing hooks-->
    <section class="product-gallery">
        <br>
        <h2>Fishing hooks</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'fishing-hooks'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--section to display fishing nets-->
    <section class="product-gallery">
        <br>
        <h2>Fishing nets</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'fishing-traps'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--section to display fishing accessories-->
    <section class="product-gallery">
        <br>
        <h2>Fishing accessories</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'fishing-accessories'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--section to display fishing apparel-->
    <section class="product-gallery">
        <br>
        <h2>Fishing apparel</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'fishing-apparel'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--section to camping gears-->
    <section class="product-gallery">
        <br>
        <h2>Camping gears</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'camping-gear'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--section to display fishing boats-->
    <section class="product-gallery">
        <br>
        <h2>Fishing boats</h2>
        <br>
        <div class="gallery">
            <?php
            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pesca";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch products with category 'fishing reel'
            $sql = "SELECT id, names, descriptions, price, images, category FROM products WHERE category = 'fishing-boats'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data for each product
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="content" id="' . $row["category"] . '">';
                    echo '<img src="uploads/' . $row["images"] . '" alt="' . $row["names"] . '">';
                    echo '<h3>' . $row["names"] . '</h3>';
                    echo '<p>' . $row["descriptions"] . '</p>';
                    echo '<h6>₹' . $row["price"] . '</h6>';
                    // Pass product ID in the URL
                    echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
                    echo '</div>';
                }
            } else {
                echo '<p>No products available in this category.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </section>

    <!--product gallery-->

    <!--footer-->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Pesca. All rights reserved.</p>
            <h2>Contact Us</h2>
            <p>Got questions or need assistance? Reach out to us anytime at:</p>
            <p>Email: pescafishingonline@gmail.com | Phone: +91 9037245256</p>
        </div>
    </footer>
    <!--footer-->
    
    
   <!--custom js link-->
   <script src="jscript/menu.js"></script>
   <script>
    function toggleMenu() {
    let subMenu = document.getElementById("subMenu");
    subMenu.classList.toggle("open-menu");
    }

   </script>
   <!--cart-->
   <script>
    document.querySelector('.sub-menu-link.cart').addEventListener('click', function () {
        fetch('cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert(data.error);
                } else {
                    const cartItemsContainer = document.getElementById('cart-items');
                    cartItemsContainer.innerHTML = ''; // Clear existing items

                    data.forEach(item => {
                        const itemElement = document.createElement('div');
                        itemElement.classList.add('cart-item');
                        itemElement.innerHTML = `
                            <img src="uploads/${item.images}" alt="${item.names}">
                            <div>
                                <h3>${item.names}</h3>
                                <p>₹${item.price}</p>
                                <p>Quantity: ${item.quantity}</p>
                            </div>
                        `;
                        cartItemsContainer.appendChild(itemElement);
                    });

                    // Display the cart container
                    cartItemsContainer.style.display = 'block';
                }
            })
            .catch(error => console.error('Error fetching cart items:', error));
    });
</script>


</body>
</html>
