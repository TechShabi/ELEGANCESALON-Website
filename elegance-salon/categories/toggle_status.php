<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if(isset($_GET['id'])) {
    $query = mysqli_query($conn, "SELECT status FROM categories WHERE id=".$_GET['id']);
    $row = mysqli_fetch_assoc($query);

    $new = $row['status'] ? 0 : 1;

    mysqli_query($conn, "UPDATE categories SET status='$new' WHERE id=".$_GET['id']);

    header("Location: ../admin/categories.php");
    exit;
}

?>