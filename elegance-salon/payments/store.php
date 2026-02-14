<?php
include_once('../config/config.php');
include_once('../config/database.php');
include_once("../includes/auth.php");

if (isset($_POST['save'])) {
    $appointment_id = $_POST['appointment_id'];
    $total_amount = $_POST['total_amount'];
    $received_amount = $_POST['received_amount'];
    $remaining = $total_amount - $received_amount;
    $method = $_POST['payment_method'];
    $date = $_POST['payment_date'];

    $query = "
    INSERT INTO payments (appointment_id, total_amount, received_amount, remaining_amount, payment_method, payment_date)
    VALUES ('$appointment_id', '$total_amount', '$received_amount', '$remaining', '$method', '$date')
    ";

    if (mysqli_query($conn, $query)) {
        $query = "UPDATE appointments SET status='completed' WHERE id='$appointment_id'";
        mysqli_query($conn, $query);
        
        $_SESSION['success'] = "Payment added successfully";
        header("Location: payment_slip.php?id=$appointment_id");
    } else {
        $_SESSION['error'] = "Something went wrong: " . mysqli_error($conn);
        header("Location: form.php");
    }
    exit;
}

if (isset($_POST['update'])) {
    $payment_id = $_POST['id'];
    $total_amount = $_POST['total_amount'];
    $received_amount = $_POST['received_amount'];
    $remaining = $total_amount - $received_amount;
    $method = $_POST['payment_method'];
    
    $query = "
    UPDATE payments 
    SET total_amount='$total_amount', received_amount='$received_amount', remaining_amount = '$remaining', payment_method='$method'
    WHERE id='$payment_id'
    ";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Payment updated successfully";
    } else {
        $_SESSION['error'] = "Update failed!: " . mysqli_error($conn);
    }

    header("Location: form.php");
    exit;
}
