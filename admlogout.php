<?php
// Start the session
session_start();

// Destroy the session
session_unset();
session_destroy();

// Clear the cookies (if used)
setcookie('username', '', time() - 3600, '/'); // Expire the cookie
setcookie('password', '', time() - 3600, '/'); // Expire the cookie

// Redirect to the login page
header("Location: index.php");
exit;
?>
