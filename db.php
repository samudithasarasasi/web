<?php
$conn = pg_connect("host=localhost dbname=utility_management user=postgres password=s123");
if (!$conn) {
die("Database connection failed: " . pg_last_error());
}
?>