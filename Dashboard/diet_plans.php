<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "../includes/auth.php";
require_once __DIR__ . "/../includes/db.php";
include "../includes/header.php";

// Fetch diet plans
$result = mysqli_query($conn, "SELECT * FROM diet_plans");
?>

<div class="container">
    <div class="card">
        <h2 style="text-align:center;">Diet Plans</h2>

        <div class="add-diet-btn">
        <a href="add_diet.php" class="btn">+ Add Diet Plan</a>
    </div>


        <?php if (mysqli_num_rows($result) > 0) { ?>
            <table class="diet-table">
                <tr>
                    <th>#</th>
                    <th>Plan Name</th>
                    <th>Description</th>
                    <th>Calories</th>
                    <th>Action</th>
                </tr>

                <?php $i = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($row['plan_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo $row['calories']; ?> kcal</td>
                    <td>
                        <a href="delete_diet.php?id=<?php echo $row['id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Delete this diet plan?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p style="text-align:center; color:#777;">
                No diet plans added yet.
            </p>
        <?php } ?>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
