<?php
include('db.php');

/* Query to fetch consumers with their meters */
$query = "
SELECT 
    c.c_id,
    c.c_name,
    c.c_address,
    c.c_email,
    c.c_contactno,
    c.nic,
    m.m_serial,
    m.m_status,
    m.m_asignedarea
FROM electricity.customer c
LEFT JOIN electricity.meter m ON c.c_id = m.c_id
ORDER BY c.c_id ASC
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
    <title>Electricity Consumers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">⚡ Electricity Consumers</h2>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Email</th>
                <th>Contact No</th>
                <th>NIC</th>
                <th>Meter Serial</th>
                <th>Status</th>
                <th>Assigned Area</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['c_id'] ?></td>
                <td><?= $row['c_name'] ?></td>
                <td><?= $row['c_address'] ?></td>
                <td><?= $row['c_email'] ?></td>
                <td><?= $row['c_contactno'] ?></td>
                <td><?= $row['nic'] ?></td>
                <td><?= $row['m_serial'] ?? 'N/A' ?></td>
                <td><?= $row['m_status'] ?? 'N/A' ?></td>
                <td><?= $row['m_asignedarea'] ?? 'N/A' ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-2">Back to Dashboard</a>
</div>
</body>
</html>
