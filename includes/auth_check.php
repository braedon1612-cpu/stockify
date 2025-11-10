<?php
// includes/auth_check.php

include_once 'session_start.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
