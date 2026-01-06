<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// theme class
$theme = "";
if (isset($_SESSION['user_type'])) {
    $theme = ($_SESSION['user_type'] === 'admin') ? 'admin-theme' : 'user-theme';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Diet Management System</title>

    <!-- ABSOLUTE PATH CSS (MUHIIM) -->
    <link rel="stylesheet" href="/diet_management_system/css/style.css">
</head>

<body class="<?php echo $theme; ?>">

<header>
    <h1>Diet Management System</h1>

    <nav>
        <a href="/diet_management_system/index.php">Home</a>

        <?php if (isset($_SESSION['user_id'])) { ?>
            <a href="/diet_management_system/dashboard/index.php">Dashboard</a>
            <a href="/diet_management_system/logout.php">Logout</a>
        <?php } else { ?>
            <a href="/diet_management_system/login.php">Login</a>
            <a href="/diet_management_system/register.php">Register</a>
        <?php } ?>
    </nav>
</header>
