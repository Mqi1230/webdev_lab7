<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.html"); // Redirect to login if not logged in
    exit();
}
?>
