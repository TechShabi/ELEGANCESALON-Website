<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if (isset($_GET['id'])) {
    $query = mysqli_query($conn, "SELECT status FROM users WHERE id=" . $_GET['id']);
    $row = mysqli_fetch_assoc($query);

    $newStatus = $row['status'] ? 0 : 1;

    mysqli_query($conn, "UPDATE users SET status='$newStatus' WHERE id=" . $_GET['id']);

    header("Location: ../admin/staff.php");
    exit;
}
?>
