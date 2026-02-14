<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

// =========================
// Search and Sort Handling
// =========================
$search = isset($_GET['search']) ? "%" . mysqli_real_escape_string($conn, $_GET['search']) . "%" : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';

// Allowed sorting fields
$validSortFields = ['name', 'email', 'phone'];
if (!in_array($sort, $validSortFields)) $sort = 'name';

// Build WHERE clause
$whereClause = '';
if ($search) {
    $whereClause = " AND (name LIKE '$search' OR email LIKE '$search' OR phone LIKE '$search' OR preferences LIKE '$search')";
}

// Build ORDER BY
$orderBy = "ORDER BY $sort ASC";

// Final query
$query = "SELECT * FROM clients WHERE 1 $whereClause $orderBy";
$result = mysqli_query($conn, $query);

// Fetch single client if ID is provided
$client_id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$client = null;
if ($client_id) {
    $res = mysqli_query($conn, "SELECT * FROM clients WHERE id=$client_id LIMIT 1");
    if($res) $client = mysqli_fetch_assoc($res);
}
?>
