<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if (isset($_GET['id'])) {
    $appointment_id = $_GET['id'];

    // Fetching appointment details
    $query = "
    SELECT
           a.id,
           c.name AS client_name,
           s.service_name, 
           u.name AS stylist_name, 
           a.appointment_date, a.appointment_time, a.status
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    JOIN services s ON a.service_id = s.id
    JOIN users u ON a.stylist_id = u.id
    WHERE a.id='$appointment_id'
    ";

    $appointment = mysqli_fetch_assoc(mysqli_query($conn, $query));

    // Fetching payment details
    $payment = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from payments WHERE appointment_id='$appointment_id'"));
}

include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
?>

<div class="container my-4">
    <div class="card shadow">

        <div class="card-header bg-dark text-white text-center">
            <h4>ELEGANCE SALON</h4>
            <small>Payment Receipt</small>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Client:</strong> <?= $appointment['client_name'] ?><br>
                    <strong>Stylist:</strong> <?= $appointment['stylist_name'] ?><br>
                    <strong>Service:</strong> <?= $appointment['service_name'] ?>
                </div>
                <div class="col-md-6 text-end">
                    <strong>Date:</strong> <?= $appointment['appointment_date'] ?><br>
                    <strong>Time:</strong> <?= $appointment['appointment_time'] ?><br>
                    <strong>Appointment ID:</strong> <?= $appointment_id ?>
                </div>
            </div>

            <table class="table table-bordered">
                <tr><th>Total</th><td><?= $payment['total_amount'] ?></td></tr>
                <tr><th>Received</th><td><?= $payment['received_amount'] ?></td></tr>
                <tr><th>Remaining</th><td><?= $payment['remaining_amount'] ?></td></tr>
            </table>

            <div class="d-grid mt-4">
                <button onclick="window.print()" class="btn btn-primary-brand">
                    Print
                </button>
                <a href="../admin/appointments.php" class="btn btn-neutral">
                    Back
                </a>
            </div>

        </div>
    </div>
</div>

<?php include('../includes/footer-admin.php') ?>
