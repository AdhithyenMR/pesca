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

// Check if form is submitted and fields are set
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["username"]) && isset($_POST["password"])) {
    // Sanitize user inputs to prevent SQL Injection
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // SQL to select the user
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verify the password
        if (password_verify($password, $row['passwords'])) {  // Make sure 'passwords' matches DB column name
            
            // Regenerate session ID to prevent session hijacking
            session_regenerate_id(true);

            // Start a session and store user info
            $_SESSION['username'] = $row['username'];

            // Store username as a cookie for 30 days
            setcookie("username", $row['username'], time() + (86400 * 30), "/");

            // Optionally, you can store a hashed version of the password as a cookie
            setcookie("password", password_hash($password, PASSWORD_DEFAULT), time() + (86400 * 30), "/");

            // Redirect to index page
            header("Location: index.php");
            exit(); // Important: exit after redirection
        } else {
            echo "<p>Invalid password. Please try again.</p>";
        }
    } else {
        echo "<p>User not found. Please register first.</p>";
    }
} else {
    echo "<p>Please fill in both the username and password fields.</p>";
}
?>
