<?php
include('db.php');

/* Query with schema-qualified tables and correct column names */
$query = "
SELECT 
    b.b_id,
    b.b_generateddate,
    b.b_duedate,
    b.b_amount,
    b.b_status,
    b.b_latefee,
    b.b_period,
    c.c_name,
    t.t_units
FROM electricity.bill b
JOIN electricity.customer c ON b.c_id = c.c_id
JOIN electricity.tariff t ON b.t_id = t.t_id
ORDER BY b.b_id ASC
";

$result = pg_query($conn, $query);

/* Error handling */
if (!$result) {
    die('Query failed: ' . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">⚡ Electricity Bills</h2>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Bill ID</th>
                <th>Generated Date</th>
                <th>Due Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Late Fee</th>
                <th>Billing Period</th>
                <th>Customer Name</th>
                <th>Units Consumed</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['b_id'] ?></td>
                <td><?= $row['b_generateddate'] ?></td>
                <td><?= $row['b_duedate'] ?></td>
                <td><?= $row['b_amount'] ?></td>
                <td><?= $row['b_status'] ?></td>
                <td><?= $row['b_latefee'] ?></td>
                <td><?= $row['b_period'] ?></td>
                <td><?= $row['c_name'] ?></td>
                <td><?= $row['t_units'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-2">Back to Dashboard</a>
</div>
</body>
</html>
