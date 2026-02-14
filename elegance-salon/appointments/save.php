<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");
include_once("../includes/mailer.php");

// BOOK APPOINTMENT

if(isset($_POST['book'])) {

    $service_id = $_POST['service_id'];
    $date       = $_POST['appointment_date'];
    $time       = $_POST['appointment_time'];
    $created_by = $_SESSION['user_id'];


    // =========================
    // 1) CLIENT ID HANDLE
    // =========================
    if(isset($_POST['client_id']) && !empty($_POST['client_id'])) {
        $client_id = $_POST['client_id'];
    } else {
        $name  = $_POST['client_name'];
        $phone = $_POST['client_phone'];
        $email = strtolower(trim($_POST['client_email']));
        $preferences = isset($_POST['preferences']) ? $_POST['preferences'] : '';

        // CHECK DUPLICATE PHONE
        $checkClient = mysqli_query($conn,
          "SELECT id FROM clients WHERE phone='$phone'"
        );

        if(mysqli_num_rows($checkClient) > 0) {
          $client = mysqli_fetch_assoc($checkClient);

          $client_id = $client['id'];
          $client_visits = $client['visits'] + 1;

          $query = "UPDATE clients SET visits='$client_visits' WHERE id='$client_id'";
          mysqli_query($conn, $query);

        } else {
          mysqli_query($conn,
            "INSERT INTO clients (name, phone, email, preferences)
             VALUES ('$name','$phone','$email','$preferences')"
          );
          $client_id = mysqli_insert_id($conn);
        }
    }

    // =========================
    // 2) STYLIST ID HANDLE
    // =========================
    if(isset($_POST['stylist_id']) && !empty($_POST['stylist_id'])) {
        $stylist_id = $_POST['stylist_id'];
    } else {
        $stylistQuery = mysqli_query($conn,
            "SELECT u.id AS stylist_id 
            FROM users u
            JOIN service_stylist ss ON ss.stylist_id = u.id
            WHERE ss.service_id='$service_id'
            AND u.status = 1
            LIMIT 1"
        );

        $stylist = mysqli_fetch_assoc($stylistQuery);
        $stylist_id = $stylist['stylist_id'];
    }

    // =========================
    // 3) INSERT APPOINTMENT
    // =========================
    $query = "INSERT INTO appointments (client_id, service_id, created_by, stylist_id, appointment_date, appointment_time, status) 
              VALUES ('$client_id', '$service_id', '$created_by', '$stylist_id', '$date', '$time', 'booked')";

    if(mysqli_query($conn, $query)) {
        // Email notification trigger
        $clientEmailQuery = "SELECT email FROM clients where id='$client_id'";
        $clientResult = mysqli_query($conn, $clientEmailQuery);
        $clientData = mysqli_fetch_assoc($clientResult);

        $service_name = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id,service_name FROM services WHERE id='$service_id'"));
        $stylist_name = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id,name FROM users WHERE id='$stylist_id'"));

        $to = $clientData['email'];
        $subject = "Elegance Salon Appointment Confirmation";
        $htmlMessage = "
        <div style='font-family:Arial; max-width:600px; margin:auto;'>
          <h2 style='color:#2c3e50;'>Appointment Confirmed 🎉</h2>

          <p>Dear <strong>$name</strong>,</p>

          <p>Your appointment has been successfully confirmed with our salon.</p>

          <table style='width:100%; border-collapse:collapse;'>
            <tr>
              <td><strong>Service:</strong></td>
              <td>$service_name</td>
            </tr>
            <tr>
              <td><strong>Date:</strong></td>
              <td>$date</td>
            </tr>
            <tr>
              <td><strong>Time:</strong></td>
              <td>$time</td>
            </tr>
            <tr>
              <td><strong>Stylist:</strong></td>
              <td>$stylist_name</td>
            </tr>
          </table>

          <p style='margin-top:20px;'>
            We look forward to serving you.<br>
            <strong>Elegance Salon Team</strong>
          </p>
        </div>
        ";

        sendEmail($to, $subject, $htmlMessage);

        $redirect = $_POST['redirect_page'] ?? 'admin';

        if($redirect == 'client'){
          $_SESSION['success'] = "Appointment booked successfully!";
          header("Location: ../pages/appointments.php");
        } else {
          $_SESSION['success'] = "Appointment booked successfully!";
          header("Location: ../admin/appointments.php");
        }
        exit;

        
    } else {

      if($redirect == 'client'){
          $_SESSION['error'] = "Failed to book appointment: " . mysqli_error($conn);  
          header("Location: ../pages/appointments.php");
        } else {
          $_SESSION['error'] = "Failed to book appointment: " . mysqli_error($conn);  
          header("Location: ../admin/appointments.php");
        }
        exit;
            
    }
}

// UPDATE APPOINTMENT

if(isset($_POST['update'])) {

    $appointment_id = $_POST['id'];
    $name  = $_POST['name'];
    $phone = $_POST['phone'];
    $email = strtolower(trim($_POST['email']));
    $preferences = isset($_POST['preferences']) ? $_POST['preferences'] : '';

    $service_id   = $_POST['service_id'];
    $stylist_id   = $_POST['stylist_id'];
    $date         = $_POST['appointment_date'];
    $time         = $_POST['appointment_time'];

    // Fetch appointment details with client info
    $appointmentQuery = "
    SELECT a.*, c.name AS client_name, c.phone, c.email, c.preferences
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    WHERE a.id='$appointment_id'
    ";

    $appointment = mysqli_fetch_assoc(mysqli_query($conn, $appointmentQuery));

    // Duplicate check for phone (ignore same client)
    $phone_check = mysqli_query($conn, "SELECT id FROM clients WHERE phone='$phone' AND id != '{$appointment['client_id']}'");
    if(mysqli_num_rows($phone_check) > 0) {
        $_SESSION['number_error'] = "This phone number already exists!";
        header("Location: form.php");
        exit;
    }

    // Duplicate check for email (ignore same client)
    $email_check = mysqli_query($conn, "SELECT id FROM clients WHERE email='$email' AND id != '{$appointment['client_id']}'");
    if(mysqli_num_rows($email_check) > 0) {
        $_SESSION['email_error'] = "This email already exists!";
        header("Location: form.php");
        exit;
    }

    // Update client info in clients table
    mysqli_query($conn, "
        UPDATE clients SET 
        name='$name',
        phone='$phone',
        email='$email',
        preferences='$preferences'
        WHERE id='{$appointment['client_id']}'
    ");

    // Update appointment
    $query = "UPDATE appointments SET 
              service_id='$service_id',
              stylist_id='$stylist_id',
              appointment_date='$date',
              appointment_time='$time',
              status='booked'
              WHERE id='$appointment_id'";

    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Updated successfully";

    } else {
        $_SESSION['error'] = "Failed to update appointment: " . mysqli_error($conn);
    }

    header("Location: form.php");
    exit;
}

?>


