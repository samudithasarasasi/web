<?php
include('db.php');

/* Fetch unpaid bills with schema-qualified tables and correct column names */
$query = "
SELECT 
    b.b_id,
    c.c_name,
    b.b_amount,
    b.b_duedate,
    b.b_latefee
FROM electricity.bill b
JOIN electricity.customer c ON b.c_id = c.c_id
WHERE b.b_status = 'Unpaid'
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
    <title>Unpaid Electricity Bills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">⚡ Unpaid Electricity Bills</h2>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Bill ID</th>
                <th>Customer Name</th>
                <th>Amount</th>
                <th>Due Date</th>
                <th>Late Fee</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = pg_fetch_assoc($result)) { ?>
            <tr class="<?= (strtotime($row['b_duedate']) < strtotime(date('Y-m-d'))) ? 'table-danger' : '' ?>">
                <td><?= $row['b_id'] ?></td>
                <td><?= $row['c_name'] ?></td>
                <td><?= $row['b_amount'] ?></td>
                <td><?= $row['b_duedate'] ?></td>
                <td><?= $row['b_latefee'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <a href="dashboard.php" class="btn btn-secondary mt-2">Back to Dashboard</a>
</div>
</body>
</html>
