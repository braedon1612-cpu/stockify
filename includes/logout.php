<?php
// includes/logout.php

include_once 'session_start.php';

// Clear all session variables
$_SESSION = [];

// Destroy session completely
session_destroy();

// Redirect to home page
header("Location: index.php");
exit();
?>
