<?php
session_start();
$_SESSION = array(); // Clear session variables
session_destroy();   // Destroy the session data
header("Location: aLogin.php"); // Redirect to login
exit;
?>