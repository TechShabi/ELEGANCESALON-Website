<?php

$conn = mysqli_connect("localhost","root","","elegance_salon");

if(!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>