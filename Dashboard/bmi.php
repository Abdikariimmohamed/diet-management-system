<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "../includes/auth.php";
include "../includes/header.php";

$bmi = null;
$status = "";
$statusClass = "";

if (isset($_POST['calc'])) {
    $weight = $_POST['weight'];
    $height = $_POST['height'] / 100;

    if ($height > 0) {
        $bmi = $weight / ($height * $height);

        if ($bmi < 18.5) {
            $status = "Underweight";
            $statusClass = "bmi-under";
        } elseif ($bmi < 25) {
            $status = "Normal";
            $statusClass = "bmi-normal";
        } elseif ($bmi < 30) {
            $status = "Overweight";
            $statusClass = "bmi-over";
        } else {
            $status = "Obese";
            $statusClass = "bmi-obese";
        }
    }
}
?>

<div class="container">
    <div class="card bmi-card">
        <h2>BMI Calculator</h2>

        <form method="post" class="bmi-form">
            <label>Weight (kg)</label>
            <input type="number" step="0.1" name="weight"
                   placeholder="e.g. 70" required>

            <label>Height (cm)</label>
            <input type="number" step="0.1" name="height"
                   placeholder="e.g. 170" required>

            <button type="submit" name="calc" class="btn">
                Calculate BMI
            </button>
        </form>

        <?php if ($bmi !== null) { ?>
            <div class="bmi-result <?php echo $statusClass; ?>">
                <h3>Your BMI: <?php echo round($bmi, 2); ?></h3>
                <p>Status: <strong><?php echo $status; ?></strong></p>
            </div>
        <?php } ?>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
