<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if (isset($_GET['id'])) {
    $service_id = $_GET['id'];

    $deleteQuery = "DELETE FROM services WHERE id='$service_id'";

    if (mysqli_query($conn, $deleteQuery)) {
        header("Location: ../admin/services.php");
    } else {
        $_SESSION['error'] = "Error deleting service: " . mysqli_error($conn);
        header("Location: ../admin/services.php");
    }
}
?>
