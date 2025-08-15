<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost";
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "pesca"; // replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = ""; // Initialize the error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encrypt the password

    // Check if the username already exists
    $checkUser = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($checkUser);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Username already exists
        $error = "Username already taken. Please choose another.";
    } else {
        // Insert data into the database
        $sql = "INSERT INTO users (fullname, username, email, phone_number, passwords)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $fullname, $username, $email, $phone_number, $password);

        if ($stmt->execute()) {
            echo "Registration successful!";
        } else {
            $error = "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
    //redirection
    if ($error !== "") {
        header("Location: /pesca/registration.html?error=" . urlencode($error));
        exit();
    }
    
}
?>
