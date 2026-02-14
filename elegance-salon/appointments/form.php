<?php
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');

include_once('list.php');
?>

  <main class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-4"><?= $appointment_id ? 'Edit Appointment' : 'New Appointment' ?></h3>

    <div class="card">
      <div class="card-body">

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
        
        <form method="POST" action="save.php">

          <input type="hidden" name="redirect_page" value="admin">

          <input type="hidden" name="id" value="<?= $appointment_id ?>">

          <!-- CLIENT -->
          <div class="mb-3">
              <label class="form-label">Client Name</label>
              <input type="text" name="client_name" class="form-control" value="<?= $editData['client_name'] ?? '' ?>" required>
          </div>

          <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="client_phone" class="form-control" value="<?= $editData['client_phone'] ?? '' ?>" required>
              <?php if(isset($_SESSION['number_error'])): ?>             
                  <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                    <?= $_SESSION['number_error'] ?></span>
              <?php unset($_SESSION['number_error']); endif; ?>
          </div>

          <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="client_email" class="form-control" value="<?= $editData['client_email'] ?? '' ?>" required>
              <?php if(isset($_SESSION['email_error'])): ?>             
                  <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                    <?= $_SESSION['email_error'] ?></span>
              <?php unset($_SESSION['email_error']); endif; ?>
          </div>

          <div class="dropdown custom-select mb-3">
            <label class="form-label">Service</label>

            <button type="button"
              class="btn form-select text-start dd-toggle" data-redirect="<?= basename($_SERVER['PHP_SELF']) ?>"
              data-appointment="<?= isset($appointment_id) ? $appointment_id : '' ?>"
              data-bs-toggle="dropdown">
              <?= ($selectedService) ?? 'Select Service' ?>
            </button>

            <input type="hidden" name="service_id" class="select-value"
              value="<?= $serviceId ?>" required>

            <ul class="dropdown-menu w-100">
              <?php while($s=mysqli_fetch_assoc($services)): ?>
                <li>
                  <a class="dropdown-item select-option <?= ($s['id'] == $serviceId)?'active':'' ?>"
                   href="#" data-value="<?= $s['id'] ?>">
                    <?= $s['service_name'] ?>
                  </a>
                </li>
              <?php endwhile; ?>
            </ul>
          </div>
          
          <!-- DATE TIME -->
          <div class="row mb-3">
            <div class="col-md-6 custom-select">
              <label class="form-label">Date</label>
              <input type="date" name="appointment_date" class="form-control" value="<?= $selectedDate ?>" required>
              <?php if(isset($_SESSION['day_error'])): ?>             
                  <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                    <?= $_SESSION['day_error'] ?></span>
              <?php unset($_SESSION['day_error']); endif; ?>
            </div>

            <div class="col-md-6 dropdown custom-select">
              <label class="form-label">Time</label>
              <button class="btn form-select text-start dd-toggle
                <?= (!$serviceId || !$selectedDate) ? 'disabled' : '' ?>"
                data-bs-toggle="dropdown">
                <?= $selectedTime ?: 'Select Time' ?>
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
              <?= ($selectedStylist) ?? 'Select Stylist' ?>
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

          <div class="mb-3">
            <label class="form-label">Preferences (Optional)</label>
            <textarea name="preferences" class="form-control" rows="3" value="<?= $editData['preferences']?: '' ?>"></textarea>
          </div>
          
          <div class="d-grid mt-4 gap-2">
            <button name="<?= $appointment_id ? 'update' : 'book' ?>"
              class="btn btn-primary-brand">
              <?= $appointment_id ? "<i class='bi bi-pencil-square me-1'></i>Update Appointment" : 
              "<i class='bi bi-save me-1'></i>Save Appointment" ?>
            </button>
            <button type="button" class="btn btn-neutral border" onclick="cancelForm()">
                Cancel
            </button>
          </div>

        </form>

      </div>
    </div>
  </main>

</div>

<script src="../assets/js/appointments.js"></script>

<?php include('../includes/footer-admin.php'); ?>