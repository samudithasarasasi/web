<?php
include('db.php');

/* Fetch notifications with schema-qualified tables */
$query = "
SELECT 
    n.n_id, 
    n.n_sentdate, 
    n.n_status, 
    b.b_id, 
    c.c_name
FROM electricity.notification n
LEFT JOIN electricity.bill b ON n.b_id = b.b_id
LEFT JOIN electricity.customer c ON n.c_id = c.c_id
ORDER BY n.n_sentdate DESC
";

$result = pg_query($conn, $query);

if (!$result) {
    die('Query failed: ' . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Electricity Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">⚡ Notifications</h2>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Notification ID</th>
                <th>Sent Date</th>
                <th>Status</th>
                <th>Bill ID</th>
                <th>Customer Name</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['n_id'] ?></td>
                <td><?= $row['n_sentdate'] ?></td>
                <td><?= $row['n_status'] ?></td>
                <td><?= $row['b_id'] ?></td>
                <td><?= $row['c_name'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <a href="dashboard.php" class="btn btn-secondary mt-2">Back to Dashboard</a>
</div>
</body>
</html>
