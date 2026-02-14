<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

$pageTitle = ($role === 'stylist') ? "My Appointments" : "Appointments";

$where = [];
$order = "ORDER BY a.appointment_date DESC, a.appointment_time DESC";

/* SEARCH */
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "(c.name LIKE '%$search%' 
                OR s.service_name LIKE '%$search%' 
                OR u.name LIKE '%$search%')";
}

/* STATUS FILTER */
if (!empty($_GET['status']) && $_GET['status'] !== 'all') {
    $status = mysqli_real_escape_string($conn, strtolower($_GET['status']));
    $where[] = "LOWER(a.status) = '$status'";
}

/* ROLE FILTER */
if ($role === 'stylist') {
    $where[] = "a.stylist_id = $user_id";
}

/* BUILD WHERE */
$whereSql = count($where) ? "WHERE " . implode(" AND ", $where) : "";

/* SORT */
if (!empty($_GET['sort'])) {

    if ($_GET['sort'] === 'date_asc') {
        $order = "ORDER BY a.appointment_date ASC, a.appointment_time ASC";
    }
    elseif ($_GET['sort'] === 'date_desc') {
        $order = "ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    }
    elseif ($_GET['sort'] === 'status') {
        $order = "ORDER BY a.status ASC";
    }
}

/* FINAL QUERY */
$query = "
SELECT
  a.id,
  c.name AS client_name,
  s.service_name,
  u.name AS stylist_name,
  a.appointment_date,
  a.appointment_time,
  a.status
FROM appointments a
JOIN clients c ON a.client_id = c.id
JOIN services s ON a.service_id = s.id
JOIN users u ON a.stylist_id = u.id
$whereSql
$order
";

$result = mysqli_query($conn, $query);

/* ======================
   EDIT MODE CHECK
====================== */
$appointment_id = isset($_GET['id']) ? $_GET['id'] : null;
$editData = null;

if ($appointment_id) {
  $editData = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM appointments WHERE id='$appointment_id'")
  );
}

/* ======================
   SERVICES
====================== */
$services = mysqli_query($conn, "SELECT * FROM services");

/* ======================
   SELECTED VALUES
====================== */
$serviceId  = $editData['service_id'] ?? ($_GET['service_id'] ?? '');
if($serviceId) {
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT service_name FROM services WHERE id = '$serviceId'"));
    $selectedService = $row['service_name'];
}

$selectedDate = $editData['appointment_date'] ?? ($_GET['date'] ?? '');
$selectedTime = $editData['appointment_time'] ?? ($_GET['time'] ?? '');

$stylistId  = $editData['stylist_id'] ?? ($_GET['stylist_id'] ?? '');
if($stylistId) {
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM users WHERE id = '$stylistId'"));
    $selectedStylist = $row['name'];
}

/* ======================
   FETCH STYLISTS (SERVICE BASED)
====================== */
$stylists = [];
if ($serviceId) {
  $q = "
    SELECT u.id, u.name
    FROM users u
    JOIN service_stylist ss ON ss.stylist_id = u.id
    WHERE ss.service_id='$serviceId'
    AND u.status=1
  ";
  $res = mysqli_query($conn, $q);
  while ($row = mysqli_fetch_assoc($res)) {
    $stylists[] = $row;
  }
}

/* ======================
   SERVICE DURATION
====================== */
$serviceDuration = 0;
if ($serviceId) {
  $sd = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT duration FROM services WHERE id='$serviceId'")
  );
  $serviceDuration = $sd['duration'];
}

function generateSlots($duration, $date) {
  if(!$date || !$duration) return [];

  $day = date('w', strtotime($date)); // 0 = Sunday
  if($day == 0) {
    $_SESSION['day_error'] = 'Salon is closed on Sunday';
    return [];
  }

  $open  = "10:00";
  $close = "21:00";

  $slots = [];
  $start = strtotime($open);
  $end   = strtotime($close);

  while (($start + ($duration * 60)) <= $end) {
    $slots[] = date("H:i", $start);
    $start += ($duration * 60);
  }

  return $slots;
}


function stylistAvailable($conn, $stylist_id, $date, $time, $duration) {
  if (!$date || !$time) return false;

  $start = strtotime("$date $time");
  $end   = $start + ($duration * 60);

  $query = "
    SELECT a.*, s.duration
    FROM appointments a
    JOIN services s ON s.id = a.service_id
    WHERE a.stylist_id='$stylist_id'
    AND a.appointment_date='$date'
    AND a.status!='cancelled'
  ";

  $res = mysqli_query($conn, $query);
  while ($a = mysqli_fetch_assoc($res)) {
    $aStart = strtotime($a['appointment_date'].' '.$a['appointment_time']);
    $aEnd   = $aStart + ($a['duration'] * 60);

    if ($start < $aEnd && $end > $aStart) {
      return false;
    }
  }
  return true;
}

?>