<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "../includes/auth.php";
include "../includes/header.php";
?>

<div class="container">
    <div class="card">
        <h2>Admin Dashboard</h2>

        <p>
            Welcome,
            <strong><?php echo $_SESSION['username']; ?></strong>
            (<?php echo ucfirst($_SESSION['user_type']); ?>)
        </p>

        <ul class="dashboard-menu">
            <li><a href="diet_plans.php">Diet Plans</a></li>
            <li><a href="bmi.php">BMI Calculator</a></li>
            <li><a href="bmi_chart.php">BMI Chart</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
