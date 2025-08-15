<head>
    <style>
        /* Overall container for the product results */
     body {
                background-color: #666666;
                margin: 0; /* Optional: To remove default margins */
                font-family: Arial, sans-serif; /* Optional: To apply a consistent font */  
            }


    .product-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        padding: 20px;
        margin-top: 20px;
    }

    /* Individual product box */
    .product {
        background-color: #f4f4f4;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        text-align: center;
        transition: transform 0.3s ease;
    }

    /* Hover effect on product card */
    .product:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    /* Product image styling */
    .product img {
        width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    /* Product name styling */
    .product h3 {
        font-size: 20px;
        color: #333;
        margin-bottom: 10px;
    }
    .product h6{
        font-size: 26px;
        text-align: center;
        color: #AAFF00;
        margin: 0;
    }

    /* Product category and price */
    .product p {
        font-size: 16px;
        color: #777;
        margin-bottom: 8px;
    }

    /* Highlighted labels like 'Category', 'Price', etc. */
    .product strong {
        color: #555;
    }


    /* Heading for search results */
    h1 {
        text-align: center;
        font-size: 24px;
        color: #C1E1C1;
        margin-top: 20px;
    }

    /* If no results found, display this */
    h1.no-results {
        color: #d9534f;
    }

    /* Search bar and button styling */
    input[type="text"] {
        padding: 10px;
        width: 250px;
        border: 1px solid #ddd;
        border-radius: 30px;
        transition: width 0.3s ease;
        outline: none;
    }

    input[type="text"]:focus {
        width: 350px;
        border-color: #fff;
    }

    button {
        text-align: center;
        font-size: 24px;
        color: #666666;
        background-color: #666666;
        width: 100%;
        padding: 15px;
        border: 0;
        outline: none;
        cursor: pointer;
        margin-top: 5px;
        border-bottom-right-radius: 20px;
        border-top-left-radius: 20px;
    }
    button a {
        text-decoration: none; /* Remove underline from the link */
        color: #C1E1C1; /* Set text color to white */
    }


    button:hover {
        background-color: #848884;
    }

    button i {
        color: white;
        font-size: 18px;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .product-container {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 480px) {
        .product-container {
            grid-template-columns: 1fr;
        }
    }


    </style>
</head>

<?php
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

// Get the search query and category from the URL (using GET method)
$query = isset($_GET['query']) ? $_GET['query'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Sanitize inputs to prevent SQL injection
$query = $conn->real_escape_string($query);
$category = $conn->real_escape_string($category);

// Build the SQL query based on the provided search parameters
$sql = "SELECT * FROM products WHERE 1=1"; // Start with a base condition

// If query is provided, search in product names
if ($query) {
    $sql .= " AND LOWER(names) LIKE LOWER('%$query%')";
}

// If category is provided, search in product category
if ($category) {
    $sql .= " AND LOWER(category) LIKE LOWER('%$category%')";
}

// Execute the query
$result = $conn->query($sql);

// Check if any products match the query
if ($result->num_rows > 0) {
    echo "<h1>Search Results</h1>";
    echo "<div class='product-container'>";

    while ($row = $result->fetch_assoc()) {
        // Display product details
        echo "<div class='product'>";
        echo "<img src='uploads/" . $row['images'] . "' alt='" . $row['names'] . "' class='product-image'>";
        echo "<h3>" . $row['names'] . "</h3>";
        echo "<h6> ₹" . $row['price'] . "</h6>";
        echo "<p> " . $row['descriptions'] . "</p>";
        echo '<button class="view"><a href="prodetails.php?id=' . $row["id"] . '">View</a></button>';
        echo "</div>";
    }

    echo "</div>";
} else {
    echo "<h1 class='no-results'>No results found for your search.</h1>";
}

// Close the database connection
$conn->close();
?>
