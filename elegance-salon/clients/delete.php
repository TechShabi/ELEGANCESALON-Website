<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if(isset($_GET['id'])) {
    mysqli_query($conn,"DELETE FROM clients WHERE id=".$_GET['id']);
    header("Location: ../admin/clients.php");
}
?>
