<?php
session_start();

// Define hardcoded admin credentials
$adminUsername = 'PescaAdmin';
$adminPassword = 'pescaadmin'; // This should be hashed in a real-world scenario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate credentials
    if ($username === $adminUsername && $password === $adminPassword) {
        // Credentials are correct
        $_SESSION['username'] = $username; // Start the session

        // Set cookies for username (do not store passwords in cookies)
        setcookie('username', $username, time() + (86400 * 30), "/"); // 86400 = 1 day

        // Redirect to the admin panel
        header("Location: adminpg.php");
        exit;
    } else {
        // Invalid credentials
        echo "Invalid username or password";
    }
}
?>
