<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

$data = [];

// ===================== GET Filters =====================
$startDate = !empty($_GET['start_date']) ? $_GET['start_date'] : null;
$endDate   = !empty($_GET['end_date']) ? $_GET['end_date'] : null;

// Sanitize dates
$startDateSafe = $startDate ? mysqli_real_escape_string($conn, $startDate) : null;
$endDateSafe   = $endDate ? mysqli_real_escape_string($conn, $endDate) : null;

// Build date condition
$dateCondition = "";
if ($startDateSafe && $endDateSafe) {
    $dateCondition = " AND DATE(column_date) BETWEEN '$startDateSafe' AND '$endDateSafe'"; 
    // Note: Replace column_date with appropriate column in each query
}

// ===================== Total Revenue =====================
$revQuery = "SELECT SUM(received_amount) as total_revenue FROM payments WHERE 1";
if ($startDateSafe && $endDateSafe) {
    $revQuery .= " AND payment_date BETWEEN '$startDateSafe' AND '$endDateSafe'";
}
$revResult = mysqli_query($conn, $revQuery);
$data['totalRevenue'] = mysqli_fetch_assoc($revResult)['total_revenue'] ?? 0;

// ===================== Total Appointments =====================
$appQuery = "SELECT COUNT(*) as total_appointments FROM appointments WHERE 1";
if ($startDateSafe && $endDateSafe) {
    $appQuery .= " AND appointment_date BETWEEN '$startDateSafe' AND '$endDateSafe'";
}
$appResult = mysqli_query($conn, $appQuery);
$data['totalAppointments'] = mysqli_fetch_assoc($appResult)['total_appointments'] ?? 0;

// ===================== New Clients =====================
$clientQuery = "SELECT COUNT(*) as new_clients FROM clients WHERE 1";
if ($startDateSafe && $endDateSafe) {
    $clientQuery .= " AND created_at BETWEEN '$startDateSafe' AND '$endDateSafe'";
} else {
    // Default: current month
    $month = date('m'); $year = date('Y');
    $clientQuery .= " AND MONTH(created_at) = '$month' AND YEAR(created_at) = '$year'";
}
$clientResult = mysqli_query($conn, $clientQuery);
$data['newClients'] = mysqli_fetch_assoc($clientResult)['new_clients'] ?? 0;

// ===================== Top Service =====================
$serviceQuery = "SELECT service_id, COUNT(*) as count FROM appointments WHERE 1";
if ($startDateSafe && $endDateSafe) {
    $serviceQuery .= " AND appointment_date BETWEEN '$startDateSafe' AND '$endDateSafe'";
}
$serviceQuery .= " GROUP BY service_id ORDER BY count DESC LIMIT 1";
$serviceResult = mysqli_query($conn, $serviceQuery);
$topServiceId = mysqli_fetch_assoc($serviceResult)['service_id'] ?? 0;

$data['topService'] = "N/A";
if ($topServiceId) {
    $sNameQuery = "SELECT name FROM services WHERE id='$topServiceId'";
    $sNameResult = mysqli_query($conn, $sNameQuery);
    $data['topService'] = mysqli_fetch_assoc($sNameResult)['name'] ?? 'N/A';
}

// ===================== Monthly Reports =====================
$reportQuery = "
    SELECT 
        MONTH(appointment_date) as month,
        YEAR(appointment_date) as year,
        COUNT(*) as appointments,
        (SELECT COUNT(*) FROM clients 
            WHERE MONTH(created_at)=MONTH(a.appointment_date) 
              AND YEAR(created_at)=YEAR(a.appointment_date)) as clients,
        (SELECT SUM(received_amount) FROM payments 
            WHERE MONTH(appointment_date)=MONTH(a.appointment_date) 
              AND YEAR(appointment_date)=YEAR(a.appointment_date)) as revenue
    FROM appointments a
    WHERE 1
";

if ($startDateSafe && $endDateSafe) {
    $reportQuery .= " AND appointment_date BETWEEN '$startDateSafe' AND '$endDateSafe'";
}

$reportQuery .= " GROUP BY YEAR(appointment_date), MONTH(appointment_date)
                  ORDER BY YEAR(appointment_date) DESC, MONTH(appointment_date) DESC";

$reportResult = mysqli_query($conn, $reportQuery);

$data['monthlyReports'] = [];
while($row = mysqli_fetch_assoc($reportResult)) {
    $data['monthlyReports'][] = [
        'monthName'    => date("F Y", mktime(0, 0, 0, $row['month'], 1, $row['year'])),
        'appointments' => $row['appointments'],
        'clients'      => $row['clients'],
        'revenue'      => $row['revenue'] ?? 0
    ];
}
?>
