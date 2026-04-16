<?php
include('db.php');

/* Safe function to get single value */
function getValue($conn, $sql) {
    $result = pg_query($conn, $sql);
    if (!$result) {
        die("Query failed: " . pg_last_error($conn));
    }
    return pg_fetch_result($result, 0, 0);
}

/* Dashboard summary values */
$total_consumers = getValue($conn, "SELECT COUNT(*) FROM electricity.customer");
$total_bills     = getValue($conn, "SELECT COUNT(*) FROM electricity.bill");
$paid            = getValue($conn, "SELECT COUNT(*) FROM electricity.bill WHERE b_status = 'Paid'");
$unpaid          = getValue($conn, "SELECT COUNT(*) FROM electricity.bill WHERE b_status = 'Unpaid'");
$current_month_units = getValue($conn, "
    SELECT COALESCE(SUM(CAST(t_units AS INTEGER)),0)
    FROM electricity.bill
    WHERE EXTRACT(MONTH FROM b_generateddate) = EXTRACT(MONTH FROM CURRENT_DATE)
");

/* Monthly usage for chart (current year) */
$monthly_usage_result = pg_query($conn, "
    SELECT EXTRACT(MONTH FROM b_generateddate) AS month,
           COALESCE(SUM(CAST(t_units AS INTEGER)),0) AS total_units
    FROM electricity.bill
    WHERE EXTRACT(YEAR FROM b_generateddate) = EXTRACT(YEAR FROM CURRENT_DATE)
    GROUP BY month
    ORDER BY month
");

$months = [];
$units  = [];
while($row = pg_fetch_assoc($monthly_usage_result)) {
    $months[] = (int)$row['month'];
    $units[]  = (int)$row['total_units'];
}

/* Month names array for labels */
$month_names = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
$labels = [];
foreach($months as $m) {
    $labels[] = $month_names[$m-1];
}

$labels_json = json_encode($labels);
$units_json  = json_encode($units);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Electricity Manager Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card-body h6 { font-weight: 600; }
        .card { border-radius: 12px; }
        .chart-container { position: relative; height: 180px; }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">⚡ Electricity Manager Dashboard</h2>

    <!-- Summary Cards -->
    <div class="row g-4">
        <div class="col-md-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Total Consumers</h6>
                    <h3><?= $total_consumers ?></h3>
                    <a href="view_consumers.php" class="btn btn-primary btn-sm">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Total Bills</h6>
                    <h3><?= $total_bills ?></h3>
                    <a href="view_bills.php" class="btn btn-success btn-sm">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Paid Bills</h6>
                    <h3><?= $paid ?></h3>
                    <a href="paid_bills.php" class="btn btn-info btn-sm">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Unpaid Bills</h6>
                    <h3><?= $unpaid ?></h3>
                    <a href="unpaid_bills.php" class="btn btn-danger btn-sm">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6>Current Month Usage</h6>
                    <h3><?= $current_month_units ?> Units</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Usage Line Chart -->
    <div class="card mt-4 shadow-sm" style="max-width: 700px; margin: auto;">
        <div class="card-body">
            <h5>📊 Monthly Electricity Usage</h5>
            <div class="chart-container">
                <canvas id="monthlyUsageChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-4 text-center">
        <a href="add_consumer.php" class="btn btn-dark m-1">Add Consumer</a>
        <a href="generate_report.php" class="btn btn-warning m-1">Generate Report</a>
        <a href="complaints.php" class="btn btn-secondary m-1">Complaints</a>
        <a href="notifications.php" class="btn btn-outline-danger m-1">Notifications</a>
    </div>
</div>

<script>
const ctx = document.getElementById('monthlyUsageChart').getContext('2d');
const unitsData = <?= $units_json ?>;
const labelsData = <?= $labels_json ?>;

// Gradient fill under line
const gradient = ctx.createLinearGradient(0, 0, 0, 180);
gradient.addColorStop(0, 'rgba(54, 162, 235, 0.5)');
gradient.addColorStop(1, 'rgba(54, 162, 235, 0.05)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labelsData,
        datasets: [{
            label: 'Units Consumed',
            data: unitsData,
            fill: true,
            backgroundColor: gradient,
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 3,
            tension: 0.4,
            pointBackgroundColor: 'rgba(54, 162, 235, 1)',
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: { 
                grid: { display: false },
                title: { display: true, text: 'Month', color: '#555' }
            },
            y: { 
                beginAtZero: true,
                grid: { drawBorder: false, color: 'rgba(0,0,0,0.05)' },
                title: { display: true, text: 'Units', color: '#555' }
            }
        },
        plugins: {
            legend: { display: false },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(0,0,0,0.8)',
                titleColor: '#fff',
                bodyColor: '#fff'
            }
        }
    }
});
</script>

</body>
</html>
