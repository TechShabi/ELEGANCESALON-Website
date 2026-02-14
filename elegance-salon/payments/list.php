<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

/* =========================
   SEARCH & SORT
========================= */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sort   = isset($_GET['sort']) ? $_GET['sort'] : 'date';

// Allowed sort fields
$allowedSort = ['date', 'amount'];
if(!in_array($sort, $allowedSort)) $sort = 'date';

// WHERE clause
$where = '';
if($search) {
    $where = "WHERE appointment_id LIKE '%$search%'
            OR payment_method LIKE '%$search%'
            OR received_amount LIKE '%$search%'";
}

// ORDER BY clause
$orderBy = "ORDER BY ";
switch($sort){
    case 'amount': $orderBy .= "received_amount DESC"; break;
    default: $orderBy .= "payment_date DESC"; break;
}

/* =========================
   MAIN QUERY
========================= */
$query = "SELECT * FROM payments $where $orderBy";
$result = mysqli_query($conn, $query);

/* =========================
   SINGLE PAYMENT FETCH (EDIT MODE)
========================= */
$payment_id = isset($_GET['payment_id']) ? (int) $_GET['payment_id'] : null;
$payment = null;
if($payment_id){
    $res = mysqli_query($conn, "SELECT * FROM payments WHERE id=$payment_id LIMIT 1");
    if($res) $payment = mysqli_fetch_assoc($res);
}
?>
