<?php
$servername = "localhost";
$username = "root"; // replace with your database username
$dbname = "pesca"; // replace with your database name

// Create connection
$conn = mysqli_connect($servername, $username, "", $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
