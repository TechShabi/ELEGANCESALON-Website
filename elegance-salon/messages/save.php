<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

// ADD CONTACT
if(isset($_POST['contact-save'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = strtolower(trim($_POST['email']));
    $message = $_POST['message'];

    $query = "INSERT INTO messages (name, phone, email, message, type)
            VALUES ('$name','$phone','$email','$message','contact')";

    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Message send successfully";
  
    } else {
        $_SESSION['error'] = "Error sending message: " . mysqli_error($conn);
        
    }

    header("Location: ../pages/contact.php");
    exit;
}

// ADD FEEDBACK
if(isset($_POST['feedback-save'])) {
    $name = $_POST['name'];
    $email = strtolower(trim($_POST['email']));
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $query = "INSERT INTO messages (name, email, subject, message, type)
            VALUES ('$name','$email','$subject','$message','feedback')";

    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Feedback submitted successfully";
  
    } else {
        $_SESSION['error'] = "Error sending feedback: " . mysqli_error($conn);
        
    }

    header("Location: ../pages/feedback.php");
    exit;
}


?>