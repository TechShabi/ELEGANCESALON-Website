<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if (isset($_POST['add_staff'])) {
    $name  = $_POST['name'];
    $phone = $_POST['phone'];
    $email = strtolower(trim($_POST['email']));
    $role  = $_POST['role'];
    $service_id = $_POST['service_id'];

    // Check for duplicate phone
    $phone_check = mysqli_query($conn, "SELECT * FROM users WHERE phone='$phone'");
    if (mysqli_num_rows($phone_check) > 0) {
        $_SESSION['number_error'] = "This phone number already exists!";
        header("Location: form.php");
        exit;        
    }

    // Check for duplicate email
    $email_check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($email_check) > 0) {
        $_SESSION['email_error'] = "This email already exists!";
        header("Location: form.php");
        exit;        
    }

    $pass = password_hash(123, PASSWORD_DEFAULT);

    // Insert staff
    if (mysqli_query($conn, "INSERT INTO users (name, phone, email, password, role, status) VALUES ('$name', '$phone', '$email', '$pass' , '$role', 1)")) {
        $user_id = mysqli_insert_id($conn);

        // Insert stylist service if role is stylist
        if ($role == 'stylist') {
            mysqli_query($conn, "INSERT INTO service_stylist (stylist_id, service_id) VALUES ('$user_id', '$service_id')");
        }

        $_SESSION['success'] = "User added successfully";
    } else {
        $_SESSION['error'] = "Failed to add user: " . mysqli_error($conn);
    }

    header("Location: form.php");
    exit;
}

if (isset($_POST['update_staff'])) {
    $user_id = $_POST['id'];
    $name  = $_POST['name'];
    $phone = $_POST['phone'];
    $email = strtolower(trim($_POST['email']));
    $role  = $_POST['role'];
    $service_id = $_POST['service_id'];

    // Check for duplicate phone
    $phone_check = mysqli_query($conn, "SELECT * FROM users WHERE phone='$phone' AND id != '$user_id'");
    if (mysqli_num_rows($phone_check) > 0) {
        $_SESSION['number_error'] = "This phone number already exists!";
        header("Location: form.php");
        exit;        
    }

    // Check for duplicate email
    $email_check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND id != '$user_id'");
    if (mysqli_num_rows($email_check) > 0) {
        $_SESSION['email_error'] = "This email already exists!";
        header("Location: form.php");
        exit;        
    }

    // Update staff
    if (mysqli_query($conn, "UPDATE users SET name='$name', phone='$phone', email='$email', role='$role' WHERE id='$user_id'")) {
        // Update stylist service if role is stylist
        if ($role == 'stylist') {
            mysqli_query($conn, "UPDATE stylist_service SET service_id='$service_id' WHERE stylist_id='$user_id'");
        }
        $_SESSION['success'] = "User updated successfully";
    } else {
        $_SESSION['error'] = "Update failed: " . mysqli_error($conn);
    }

    header("Location: form.php");
    exit;
}
