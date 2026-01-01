<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user not logged in → redirect to login
if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit;
}
?>
