<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /diet_management_system/login.php");
    exit;
}

if (isset($_SESSION['LAST_ACTIVITY']) && time() - $_SESSION['LAST_ACTIVITY'] > 300) {
    session_unset();
    session_destroy();
    header("Location: /diet_management_system/login.php?expired=1");
    exit;
}

$_SESSION['LAST_ACTIVITY'] = time();
