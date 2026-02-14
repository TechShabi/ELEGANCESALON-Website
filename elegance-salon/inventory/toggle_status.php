<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

$low_stock = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM inventory WHERE quantity <= min_level AND quantity > 0")
)['total'];

$in_stock = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM inventory WHERE quantity > min_level")
)['total'];

$out_stock = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM inventory WHERE quantity = 0")
)['total'];

?>
