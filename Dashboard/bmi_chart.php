<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "../includes/auth.php";
include "../includes/header.php";
?>

<div class="container">
    <div class="card bmi-chart-card">
        <h2>BMI Category Chart</h2>
        <p class="chart-subtitle">
            Visual representation of BMI categories
        </p>

        <div class="chart-wrapper">
            <canvas id="bmiChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('bmiChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Underweight', 'Normal', 'Overweight', 'Obese'],
        datasets: [{
            label: 'BMI Upper Limit',
            data: [18.5, 24.9, 29.9, 40],
            backgroundColor: [
                '#3498db',  // blue
                '#2ecc71',  // green
                '#f39c12',  // orange
                '#e74c3c'   // red
            ],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 1200,
            easing: 'easeOutQuart'
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: '#2c3e50',
                titleColor: '#fff',
                bodyColor: '#fff',
                padding: 10,
                cornerRadius: 6
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#eee'
                },
                ticks: {
                    color: '#555'
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#555'
                }
            }
        }
    }
});
</script>

<?php include "../includes/footer.php"; ?>
