<?php
include_once('../config/config.php');
include_once('../config/database.php');
include_once('../includes/auth.php');

$porduct_id = isset($_GET['id']) ? $_GET['id'] : null;

if($porduct_id) {
    mysqli_query($conn, "DELETE FROM inventory WHERE id='$porduct_id'");
    header("Location: ../admin/inventory.php");
}
?>