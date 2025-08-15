<?php
session_start();

// If the user is already logged in, redirect to the admin page
if (isset($_SESSION['username'])) {
    header("Location: adminpg.php");
    exit;
}
?>

<html>
    <head>
        <title>loginform</title>
        <link rel="stylesheet" href="adminlogin.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    </head>
    <body>
        <div class="wrapper">
            <form action="adminlogin.php" method="post">
                <h1>Admin login</h1>
                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required>
                    <i class='bx bx-user'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <br>
                <a href="">forgot password?</a>
                <br><br>
                <button type="submit" class="btn">Login</button>
            </form>
        </div>
    </body>
</html>