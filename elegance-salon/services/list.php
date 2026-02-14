<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

$search = $_GET['search'] ?? '';
$sort   = $_GET['sort'] ?? 'name'; // Default sort

$whereClause = "";
if($search) {
    $safeSearch = mysqli_real_escape_string($conn, $search);
    $whereClause = "WHERE service_name LIKE '%$safeSearch%'";
}

// Sorting
$orderBy = "ORDER BY ";
switch($sort) {
    case 'price': $orderBy .= "price ASC"; break;
    case 'duration': $orderBy .= "duration ASC"; break;
    default: $orderBy .= "service_name ASC"; break;
}

// Query
$query = "SELECT * FROM services $whereClause $orderBy";
$result = mysqli_query($conn, $query);

// Fetch single service if ID provided
$service_id = $_GET['id'] ?? null;
$service = null;
if($service_id) {
    $service_id = mysqli_real_escape_string($conn, $service_id);
    $service = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM services WHERE id='$service_id'"));
}
?>
