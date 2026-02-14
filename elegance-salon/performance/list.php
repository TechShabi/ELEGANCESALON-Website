<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];
$pageTitle = "Staff Performance";

/* =========================
   FILTER (Admin Only)
========================= */
$filter = $_GET['role_filter'] ?? '';

$where = "WHERE u.role IN ('stylist','receptionist')";

if($role === 'stylist') {
    $where .= " AND u.id = $user_id AND u.role = 'stylist'";
    $pageTitle = "My Performance";
} elseif($role === 'receptionist') {
    $where .= " AND u.id = $user_id AND u.role = 'receptionist'";
    $pageTitle = "My Performance";
} else {
    // Admin filter
    if($filter === 'stylist') $where .= " AND u.role = 'stylist'";
    elseif($filter === 'receptionist') $where .= " AND u.role = 'receptionist'";
}

/* =========================
   MAIN PERFORMANCE QUERY
========================= */
$query = "
SELECT 
    u.id,
    u.name,
    u.role,

    COUNT(CASE WHEN u.role='stylist' THEN a1.id
               WHEN u.role='receptionist' THEN a2.id END) AS total,

    SUM(CASE WHEN u.role='stylist' AND a1.status='completed' THEN 1
             WHEN u.role='receptionist' AND a2.status='completed' THEN 1 ELSE 0 END) AS completed,

    SUM(CASE WHEN u.role='stylist' AND a1.status='cancelled' THEN 1
             WHEN u.role='receptionist' AND a2.status='cancelled' THEN 1 ELSE 0 END) AS cancelled,

    SUM(CASE WHEN u.role='stylist' AND a1.status='completed' THEN s.price ELSE 0 END) AS revenue

FROM users u
LEFT JOIN appointments a1 ON u.id = a1.stylist_id
LEFT JOIN appointments a2 ON u.id = a2.created_by
LEFT JOIN services s ON a1.service_id = s.id

$where
GROUP BY u.id
";

$result = mysqli_query($conn, $query);
?>
