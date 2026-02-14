<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

$id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM users WHERE id='$id'")
);

$profile = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM staff_profiles WHERE user_id='$id'")
 );
 
$skills = mysqli_query($conn,"SELECT * FROM services");
?>