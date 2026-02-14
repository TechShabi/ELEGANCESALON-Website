<?php 
include_once("../config/config.php");
include_once("../config/database.php");

if(isset($_POST['update'])) {
    $new = $_POST['new_pass'];
    $confirm = $_POST['confirm_pass'];

    if($new != $confirm) {
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: new_password.php");
        exit;
    }

    $hash = password_hash($new, PASSWORD_DEFAULT);

    if(mysqli_query($conn, "UPDATE users SET password='$hash' WHERE email='{$_SESSION['user_email']}'")) {
        session_destroy();
        header("Location: ../pages/login.php");
        exit;
    }
}

?>