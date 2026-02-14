<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

$search = $_GET['search'] ?? '';
$sort   = $_GET['sort'] ?? 'role'; // Default sort by role

$whereClause = "";
if($search) {
    $safeSearch = mysqli_real_escape_string($conn, $search);
    $whereClause = "AND (name LIKE '%$safeSearch%' OR phone LIKE '%$safeSearch%')";
}

// Sorting
$orderBy = "ORDER BY ";
switch($sort) {
    case 'status': $orderBy .= "status ASC"; break;
    default: $orderBy .= "role ASC"; break;
}

// Query to fetch staff (exclude admin)
$query = "SELECT * FROM users WHERE role != 'admin' $whereClause $orderBy";
$result = mysqli_query($conn, $query);

// Fetch services for reference
$services = mysqli_query($conn, "SELECT * FROM services");

// Fetch single user if ID is passed
$userId = $_GET['id'] ?? null;
$user = null;
if($userId) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$userId'"));
}
?>
