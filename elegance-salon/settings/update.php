<?php
include_once("../config/database.php");
include_once("../includes/auth.php");

if(isset($_POST['change_password'])) {
  $user_id = $_SESSION['user_id'];

  $old_password = trim($_POST['old_password']);
  $new_password = trim($_POST['new_password']);
  $confirm_password = trim($_POST['confirm_password']);
}

if($new_password !== $confirm_password) {
    $_SESSION['new_pass_error'] = "New password and confirm password do not match.";
    header("Location: ../admin/settings.php");
    exit;

} elseif (strlen($new_password) < 6) {
    $_SESSION['new_pass_error'] = "Password must be at least 6 characters.";
    header("Location: ../admin/settings.php");
    exit;
    
} else {

    $query = "SELECT password FROM users WHERE id=$user_id";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        if(password_verify($old_password, $user['password'])) {

            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update = "UPDATE users SET password='$new_hashed_password' WHERE id=$user_id";

            if(mysqli_query($conn, $update)) {
              $_SESSION['success'] = "Password changed successfully.";
              header("Location: ../admin/settings.php");
              exit;

            } else {
              $_SESSION['error'] = "Something went wrong. Try again.";
              header("Location: ../admin/settings.php");
              exit;
            }

        } else {
            $_SESSION['pass_error'] = "Current password is incorrect.";
            header("Location: ../admin/settings.php");
            exit;   
        }

    } else {
        $_SESSION['error'] = "User not found!";
        header("Location: ../admin/settings.php");
        exit;
    }
}
?>