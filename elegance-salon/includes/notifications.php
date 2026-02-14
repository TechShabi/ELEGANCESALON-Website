<?php
include_once("../config/database.php");

// Upcoming appointments (today)
$today = date('Y-m-d');
$upcoming = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM appointments
WHERE appointment_date='$today' AND status='booked'
");

// Low stock
$lowStock = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM inventory
WHERE quantity <= min_level
");
