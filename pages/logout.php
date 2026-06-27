<?php
session_start();

// Clear session array
$_SESSION = array();

// Destroy session completely
session_destroy();

// Redirect to login
header("Location: ../login.php");
exit();
?>