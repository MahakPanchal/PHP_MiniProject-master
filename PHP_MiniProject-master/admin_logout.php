
<?php

session_start();

// Remove all session variables
session_unset();

// Destroy session
session_destroy();

// Redirect to Admin Login
header("Location: admin_login.html");
exit();

?>
