<?php 
include('../includes/header-public.php'); 

/* ======================
   SERVICES
====================== */
$services = mysqli_query($conn, "SELECT * FROM services");

$service_id  = $_GET['service_id'] ?? '';
$service_name = null;

if($service_id) {
  $service = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id,service_name FROM services WHERE id='$service_id'"));
  if($service) $service_name = $service['service_name'];
}

/* ======================
   FETCH STYLISTS (SERVICE BASED)
====================== */
$stylists = [];
if ($service_id) {
  $q = "
    SELECT u.id, u.name
    FROM users u
    JOIN service_stylist ss ON ss.stylist_id = u.id
    WHERE ss.service_id='$service_id'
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
if ($service_id) {
  $sd = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT duration FROM services WHERE id='$service_id'")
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

  <section class="py-5">
    <div class="container py-5">
      <div class="row g-4">

        <!-- Appointment Form -->
        <div class="col-lg-8">
          <div class="card">
            <div class="card-body p-4">
              <h4 class="mb-4">Book Your Appointment</h4>

              <!-- SHOW ERROR --> 
              <?php if(isset($_SESSION['error'])): ?>        
                <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
                  <i class="bi bi-exclamation-triangle me-2"></i><?= $_SESSION['error'] ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php unset($_SESSION['error']); endif; ?>
              
              <!-- SHOW MESSAGE --> 
              <?php if(isset($_SESSION['success'])): ?>      
                <div class="alert alert-success alert-dismissible fade show" id="flashMessage">
                  <i class="bi bi-check-circle me-2"></i><?= $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
              <?php unset($_SESSION['success']); endif; ?>

              <form method="POST" action="<?= BASE_URL ?>appointments/save.php">

                <input type="hidden" name="redirect_page" value="client">
                
                <!-- CLIENT INFO -->
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="client_name" class="form-control" required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="client_phone" class="form-control" required>
                    <?php if(isset($_SESSION['number_error'])): ?>             
                        <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                          <?= $_SESSION['number_error'] ?></span>
                    <?php unset($_SESSION['number_error']); endif; ?>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="client_email" class="form-control" required>
                  <?php if(isset($_SESSION['email_error'])): ?>             
                      <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                        <?= $_SESSION['email_error'] ?></span>
                  <?php unset($_SESSION['email_error']); endif; ?>
                </div>

                <!-- SERVICE -->
                <div class="dropdown custom-select mb-3">
                  <label class="form-label">Service</label>

                  <button type="button"
                    class="btn form-select text-start dd-toggle" data-redirect="<?= basename($_SERVER['PHP_SELF']) ?>"
                    data-appointment="<?= isset($appointment_id) ? $appointment_id : '' ?>"
                    data-bs-toggle="dropdown">
                    <?= ($service_name) ?? 'Select Service' ?>
                  </button>

                  <input type="hidden" name="service_id" class="select-value"
                    value="<?= $service_id ?>" required>

                  <ul class="dropdown-menu w-100">
                    <?php while($s=mysqli_fetch_assoc($services)): ?>
                      <li>
                        <a class="dropdown-item select-option <?= ($s['id'] == $service_id)?'active':'' ?>"
                         href="#" data-value="<?= $s['id'] ?>">
                          <?= $s['service_name'] ?>
                        </a>
                      </li>
                    <?php endwhile; ?>
                  </ul>
                </div>  <!-- <-- CLOSE SERVICE ROW HERE -->

                <!-- DATE TIME -->
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="appointment_date" class="form-control" required>
                    <?php if(isset($_SESSION['day_error'])): ?>             
                        <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                          <?= $_SESSION['day_error'] ?></span>
                    <?php unset($_SESSION['day_error']); endif; ?>
                  </div>
                    
                  <div class="col-md-6 dropdown custom-select">
                    <label class="form-label">Time</label>
                    <button class="btn form-select text-start dd-toggle
                      <?= (!$service_id || !$selectedDate) ? 'disabled' : '' ?>"
                      data-bs-toggle="dropdown">
                      Select Time
                    </button>

                    <input type="hidden" name="appointment_time" class="select-value"
                      value="<?= $selectedTime ?>" required>

                    <ul class="dropdown-menu w-100" id="slotList">
                      <?php $slots = generateSlots($serviceDuration, $selectedDate);
                      foreach($slots as $s): ?>
                        <li>
                          <a class="dropdown-item select-option <?= ($s == $selectedTime)?'active':'' ?>"
                           href="#" data-value="<?= $s ?>">
                            <?= $s ?>
                          </a>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                </div>

                <!-- Stylist -->
                <div class="dropdown custom-select mb-3">
                  <label class="form-label">Stylist</label>

                  <button type="button" class="btn form-select text-start dd-toggle
                    <?= (!$selectedService || !$selectedDate || !$selectedTime) ? 'disabled' : '' ?>"
                    data-bs-toggle="dropdown">
                    Select Stylist
                  </button>

                  <input type="hidden" name="stylist_id" class="select-value" value="<?= $stylistId ?>" required>

                  <ul class="dropdown-menu w-100">
                    <?php foreach($stylists as $st): 
                      $available = stylistAvailable(
                        $conn,
                        $st['id'],
                        $selectedDate,
                        $selectedTime,
                        $serviceDuration
                      );
                    ?>
                      <li>
                        <a class="dropdown-item select-option
                           <?= !$available ? 'disabled opacity-50' : '' ?> <?= $st['id'] == $stylistId?'active':'' ?>"
                           href="#"
                           data-value="<?= $st['id'] ?>">
                    
                          <?= $st['name'] ?>
                    
                          <span class="badge ms-2
                            <?= $available ? 'border text-dark' : 'bg-light text-muted border' ?>">
                            <?= $available ? 'Available' : 'Unavailable' ?>
                          </span>
                    
                          <?php if(!$available): ?>
                            <small class="d-block text-muted">
                              Not available at selected time
                            </small>
                          <?php endif; ?>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                  <small class="text-muted">
                    Select service first, then date & time to see availability
                  </small>
                </div>

                <!-- PREFERENCES -->
                <div class="mb-3">
                  <label class="form-label">Preferences (optional)</label>
                  <textarea name="preferences" class="form-control" rows="3"></textarea>
                </div>

                <div class="d-grid mt-4 gap-2">
                  <button type="submit" name="book" class="btn btn-primary-brand">
                    <i class="bi bi-calendar-check me-1"></i>Confirm Appointment
                  </button>
                  <button class="btn btn-neutral" onclick="window.history.back()">Cancel</button>
                </div>

              </form>
            </div>
          </div>
        </div>

        <!-- INFO -->
        <div class="col-lg-4">
          <div class="card border-0">
            <div class="card-body">
              <h5>Salon Info</h5>
              <hr>
              <p><strong>Mon – Sat:</strong> 10 AM – 9 PM</p>
              <p><strong>Phone:</strong> +92 300 1234567</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

<?php include('../includes/footer-public.php'); ?>

