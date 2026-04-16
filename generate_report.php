<?php
include('db.php');

/* Electricity usage report using bills table, cast t_units to numeric */
$query = "
SELECT 
    c.c_name, 
    COALESCE(SUM(CAST(b.t_units AS numeric)), 0) AS total_units, 
    COALESCE(SUM(b.b_amount), 0) AS total_bill
FROM electricity.customer c
LEFT JOIN electricity.bill b ON b.c_id = c.c_id
GROUP BY c.c_name
ORDER BY total_units DESC
";

$result = pg_query($conn, $query);

if (!$result) {
    die('Query failed: ' . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Electricity Usage Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">⚡ Electricity Usage Report</h2>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Customer Name</th>
                <th>Total Units</th>
                <th>Total Bill Amount</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['c_name'] ?></td>
                <td><?= $row['total_units'] ?></td>
                <td><?= $row['total_bill'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-2">Back to Dashboard</a>
</div>
</body>
</html>
