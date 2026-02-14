<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

/* ================= COUNTS ================= */

// Total appointments
$q1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments");
$totalAppointments = mysqli_fetch_assoc($q1)['total'];

// Total clients
$q2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM clients");
$totalClients = mysqli_fetch_assoc($q2)['total'];

// Total staff (including receptionist)
$q3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role IN ('stylist', 'receptionist')");
$totalStaff = mysqli_fetch_assoc($q3)['total'];

// Total products
$q4 = mysqli_query($conn, "SELECT COUNT(*) as total FROM inventory");
$totalProducts = mysqli_fetch_assoc($q4)['total'];

/* ================= RECENT APPOINTMENTS ================= */

$recentAppointments = [];

$sql = "
SELECT 
    a.id,
    c.name AS client_name,
    s.service_name AS service,
    a.appointment_date,
    a.status
FROM appointments a
JOIN clients c ON a.client_id = c.id
JOIN services s ON a.service_id = s.id
ORDER BY a.appointment_date DESC
LIMIT 5
";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $recentAppointments[] = $row;
}
?>
