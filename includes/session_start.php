<?php
// includes/session_start.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
