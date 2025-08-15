<!--user logout-->
<?php
session_start();
session_destroy();

// Unset cookies
setcookie("username", "", time() - 3600, "/");
setcookie("password", "", time() - 3600, "/");

// Redirect to login page
header("Location: login.html");
exit();
?>
