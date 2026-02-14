<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if(isset($_GET['id'])) {
    mysqli_query($conn, "UPDATE appointments SET status='cancelled' WHERE id=".$_GET['id']);
    header("Location: ../admin/appointments.php");
}
?>
