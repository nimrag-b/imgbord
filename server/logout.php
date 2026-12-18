<?php
session_start();

// Unset all session variables
unset($_SESSION['username']);

header("Location: login.php");
exit();
?>