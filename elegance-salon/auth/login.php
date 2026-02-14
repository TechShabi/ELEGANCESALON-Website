<?php
include_once("../config/config.php");
include_once("../config/database.php");

if(isset($_POST['login'])) {
    $email = strtolower(trim($_POST['email']));
    $pass = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND status=1";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($pass, $user["password"])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        if ($user['role'] == 'stylist') {

            $query=mysqli_query($conn,"SELECT profile_completed FROM staff_profiles WHERE user_id=".$user['id']);
            $profile = mysqli_fetch_assoc($query);

            if(!$profile || $profile['profile_completed']==0){
                // Stylist ke liye profile form page
                header("Location: ../admin/profile.php");
            } else {
                // Dashboard
                header("Location: ../admin/dashboard.php");
            }
            exit;
        }

        header("Location:  ../admin/dashboard.php");

    } else {
        $_SESSION['error'] = "Incorrect email or password";
        header("Location: ../pages/login.php");
        exit;
    }

}
?>