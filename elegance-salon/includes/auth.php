<?php
    include_once("../config/database.php");
    include_once("../config/config.php");

    if(!isset($_SESSION["user_id"])) {
        header("Location: ../pages/login.php");
        exit;
    }
?>