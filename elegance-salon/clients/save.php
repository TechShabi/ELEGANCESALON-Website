<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

// ADD CLIENTS
if(isset($_POST['save'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = strtolower(trim($_POST['email']));
    $preferences = isset($_POST['preferences']) ? $_POST['preferences'] : '';

    // CHECK DUPLICATE PHONE (ignore same client)
    $phone_check = mysqli_query($conn, "SELECT * FROM clients WHERE phone='$phone'");
    if(mysqli_num_rows($phone_check) > 0) {
      $_SESSION['number_error'] = "This phone number already exists!";
      header("Location: form.php");
      exit;        
    } 

    // CHECK DUPLICATE EMAIL (ignore same client)
    $email_check = mysqli_query($conn, "SELECT * from clients WHERE email='$email'");
    if(mysqli_num_rows($email_check) > 0) {
      $_SESSION['email_error'] = "This email already exists!";
      header("Location: form.php");
      exit;        
    } 

    $query = "INSERT INTO clients (name, phone, email, preferences)
            VALUES ('$name','$phone','$email','$preferences')";

    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Client added successfully";
  
    } else {
        $_SESSION['error'] = "Error adding client: " . mysqli_error($conn);
        
    }

    header("Location: form.php");
    exit;
}

// UPDATE CLIENTS
if(isset($_POST['update'])) {
    
    $client_id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = strtolower(trim($_POST['email']));
    $preferences = isset($_POST['preferences']) ? $_POST['preferences'] : '';

    // Duplicate check for phone (ignore same client)
    $phone_check = mysqli_query($conn, "SELECT id FROM clients WHERE phone='$phone' AND id != '$client_id'");
    if(mysqli_num_rows($phone_check) > 0) {
        $_SESSION['number_error'] = "This phone number already exists!";
        header("Location: form.php");
        exit;
    }

    // Duplicate check for email (ignore same client)
    $email_check = mysqli_query($conn, "SELECT id FROM clients WHERE email='$email' AND id != '$client_id'");
    if(mysqli_num_rows($email_check) > 0) {
        $_SESSION['email_error'] = "This email already exists!";
        header("Location: form.php");
        exit;
    }

    $query = "UPDATE clients SET 
    name='$name', phone='$phone', email='$email', preferences='$preferences'
    WHERE id='$client_id'";
              
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Client updated successfully";
        
    } else {
        $_SESSION['error'] = "Failed to update client: " . mysqli_error($conn);
        
    }

    header("Location: form.php");
    exit;
}

?>



