<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "../includes/auth.php";
require_once __DIR__ . "/../includes/db.php";
include "../includes/header.php";

if (isset($_POST['add'])) {
    $name = $_POST['plan_name'];
    $desc = $_POST['description'];
    $cal  = $_POST['calories'];

    mysqli_query(
        $conn,
        "INSERT INTO diet_plans (plan_name, description, calories)
         VALUES ('$name', '$desc', '$cal')"
    );

    header("Location: diet_plans.php");
    exit;
}
?>

<div class="container">
    <div class="card add-diet-card">
        <h2>Add Diet Plan</h2>

        <form method="post" class="add-diet-form">
            <label>Plan Name</label>
            <input type="text" name="plan_name"
                   placeholder="e.g. Weight Loss Plan" required>

            <label>Description</label>
            <textarea name="description"
                      placeholder="Describe the diet plan..."
                      rows="4"></textarea>

            <label>Calories (per day)</label>
            <input type="number" name="calories"
                   placeholder="e.g. 1800" required>

            <div class="form-actions">
                <button type="submit" name="add" class="btn">
                    Save Diet Plan
                </button>
                <a href="diet_plans.php" class="btn btn-outline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
