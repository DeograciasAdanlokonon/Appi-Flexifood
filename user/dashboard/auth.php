<?php
// auth.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (
    !isset($_SESSION['logged']) ||
    $_SESSION['logged'] !== true ||
    empty($_SESSION['user_id'])
) {
    header('Location: ../login.php');
    exit;
}




// AUTH FOR ADMIN ONLY

// <?php
// require_once __DIR__ . '/../auth.php';

// if ($_SESSION['role'] !== 'admin') {
//     header('HTTP/1.1 403 Forbidden');
//     exit('Access denied.');
// }
