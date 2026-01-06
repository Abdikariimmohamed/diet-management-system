<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
session_unset();
session_destroy();

// Header + CSS
include "includes/header.php";
?>

<div class="container">
    <div class="card logout-card">
        <h2>You have been logged out</h2>
        <p>Thank you for using Diet Management System.</p>

        <a href="login.php" class="btn">Login Again</a>
        <a href="index.php" class="btn btn-outline">Go to Home</a>
    </div>
</div>

<?php include "includes/footer.php"; ?>
