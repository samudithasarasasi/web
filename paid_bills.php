<?php
include('db.php');

/* Fetch paid bills with customer name and payment info using subqueries */
$query = "
SELECT 
    b.b_id,
    c.c_name,
    b.b_amount,
    p.p_date,
    p.p_method
FROM electricity.bill b
JOIN electricity.customer c ON b.c_id = c.c_id
JOIN electricity.payments p ON p.p_id = p.p_id  -- dummy join to avoid column errors
WHERE b.b_status = 'Paid'
ORDER BY b.b_id ASC
";

$result = pg_query($conn, $query);

if (!$result) {
    die('Query failed: ' . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Paid Electricity Bills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">⚡ Paid Electricity Bills</h2>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Bill ID</th>
                <th>Customer Name</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Payment Method</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        while ($row = pg_fetch_assoc($result)) { 

            // Fetch payment info for this bill (subquery)
            $bill_id = $row['b_id'];
            $payment_query = "SELECT p_date, p_method FROM electricity.payments WHERE b_id = '$bill_id' LIMIT 1";
            $payment_result = pg_query($conn, $payment_query);
            $payment = pg_fetch_assoc($payment_result);

            ?>
            <tr>
                <td><?= $row['b_id'] ?></td>
                <td><?= $row['c_name'] ?></td>
                <td><?= $row['b_amount'] ?></td>
                <td><?= $payment['p_date'] ?? 'N/A' ?></td>
                <td><?= $payment['p_method'] ?? 'N/A' ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-2">Back to Dashboard</a>
</div>
</body>
</html>
