<?php
$conn = mysqli_connect("localhost", "root", "", "diet_management");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
