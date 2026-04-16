<?php
include('db.php');

/* Fetch complaints with schema-qualified tables and correct column names */
$query = "
SELECT 
    cp.cp_id, 
    c.c_name, 
    cp.cp_description, 
    cp.cp_status, 
    cp.cp_createddate, 
    cp.cp_rsolveddate
FROM electricity.complaint cp
JOIN electricity.customer c ON cp.c_id = c.c_id
ORDER BY cp.cp_createddate DESC
";

$result = pg_query($conn, $query);

if (!$result) {
    die('Query failed: ' . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Electricity Complaints</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">⚡ Electricity Complaints</h2>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Complaint ID</th>
                <th>Customer Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Resolved Date</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = pg_fetch_assoc($result)) { ?>
            <tr class="<?= ($row['cp_status'] != 'Resolved') ? 'table-danger' : 'table-success' ?>">
                <td><?= $row['cp_id'] ?></td>
                <td><?= $row['c_name'] ?></td>
                <td><?= $row['cp_description'] ?></td>
                <td><?= $row['cp_status'] ?></td>
                <td><?= $row['cp_createddate'] ?></td>
                <td><?= $row['cp_rsolveddate'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <a href="dashboard.php" class="btn btn-secondary mt-2">Back to Dashboard</a>
</div>
</body>
</html>
