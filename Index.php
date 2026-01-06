<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "includes/header.php";
?>

<div class="container">
    <div class="card home-card">
        <h2>Welcome to Diet Management System</h2>

        <p>
            Manage diet plans, calculate BMI, and live a healthy life
            using our smart system.
        </p>

        <?php if (!isset($_SESSION['user_id'])) { ?>
            <div class="home-actions">
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn btn-outline">Register</a>
            </div>
        <?php } else { ?>
            <div class="home-actions">
                <a href="dashboard/index.php" class="btn">
                    Go to Dashboard
                </a>
            </div>
        <?php } ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>
