
<?php
include('db.php');
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Consumer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h2 class="mb-4"> Add Consumer</h2>
<form action="" method="post">
<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" class="form-control" name="c_name" required>
</div>
<div class="mb-3">
<label class="form-label">Address</label>
<input type="text" class="form-control" name="c_address" required>
</div>
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" class="form-control" name="c_email" required>
</div>
<div class="mb-3">
<label class="form-label">Contact Number</label>
<input type="text" class="form-control" name="c_contactno" required>
</div>
<div class="mb-3">
<label class="form-label">NIC</label>
<input type="text" class="form-control" name="nic" required>
</div>
<button type="submit" class="btn btn-primary">Add Consumer</button>
<a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</form>
</div>
</body>
</html>