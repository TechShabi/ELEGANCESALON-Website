<?php
include('../includes/header-public.php');

// FETCH SERVICES
$services = mysqli_query($conn, "SELECT * FROM services");
?>

<!-- ===== SUBTLE TOP STRIP IMAGE ===== -->
<section class="services-hero-strip">
  <div class="overlay"></div>
  <div class="container text-center position-relative">
      <h1 class="fw-bold text-white">Refined Grooming. Timeless Elegance.</h1>

      <div class="hero-divider mx-auto my-3"></div>

      <p class="text-light">Experience precision styling and premium care designed to elevate your confidence.</p>
  </div>
</section>

<div class="container py-5">

  <?php 
    $index = 0;
    while($service = mysqli_fetch_assoc($services)): 

    $index++;
    $stylists = mysqli_query($conn,"
        SELECT u.name, sp.*
        FROM service_stylist ss
        JOIN users u ON ss.stylist_id = u.id
        JOIN staff_profiles sp ON u.id = sp.user_id
        WHERE ss.service_id = {$service['id']}
        AND sp.profile_completed = 1
    ");
  ?>
    
    <div class="card border-0 shadow-sm mb-5 services-card scroll-animate <?= $index % 2 == 0 ? 'from-right' : 'from-left' ?>">
    
      <div class="row g-0 align-items-center">
    
        <div class="service-img-wrapper col-md-5">
          <img src="<?= BASE_URL . $service['service_image'] ?>"
               class="service-img">
        </div>
    
        <div class="col-md-7">
          <div class="card-body">
    
            <h4 class="fw-bold"><?= $service['service_name'] ?></h4>
    
            <div class="d-flex align-items-center gap-5 mt-3">
              <div>
                <small class="text-muted d-block">Starting From</small>
                <h5 class="fw-bold mb-0 text-dark">Rs <?= $service['price'] ?></h5>
              </div>
              <div>
                <small class="text-muted d-block">Duration</small>
                <h6 class="fw-bold mb-0"><?= $service['duration'] ?> mins</h6>
              </div>
            </div>

    
            <p class="small text-muted mt-2">
              Experience premium grooming with our certified professionals.
            </p>
    
            <button class="btn btn-gold-outline btn-sm toggle-stylists me-2">
              View Stylists
            </button>
    
            <a href="appointment.php?service_id=<?= $service['id'] ?>"
              class="btn btn-primary-brand btn-sm mt-2">
              Book Appointment
            </a>
          </div>
        </div>
    
      </div>
      <!-- STYLIST SECTION SAME -->
      <div class="stylists-wrapper px-4 pb-4 mt-3 d-none">
        <div class="row g-4">
        <?php if(mysqli_num_rows($stylists) > 0): ?>
          <?php while($sty = mysqli_fetch_assoc($stylists)): ?>
            <div class="col-md-4">
              <div class="card border-0 shadow-sm h-100 stylist-card">
                <div class="card-body text-center">
          
                  <img src="../assets/images/staff/<?= $sty['profile_image'] ?>"
                    class="stylist-img mb-3">

          
                  <h6 class="fw-bold mb-1"><?= $sty['name'] ?></h6>
          
                  <small class="text-muted d-block mb-2">
                    <?= $service['service_name'] ?> Specialist
                  </small>
          
                  <p class="small mb-2"><?= $sty['bio'] ?></p>
          
                  <p class="small mb-1">
                    <strong>Experience:</strong> <?= $sty['experience'] ?> yrs
                  </p>
    
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-muted">No stylists assigned yet.</p>
        <?php endif; ?>
        </div>
      </div>
    </div>

  <?php endwhile; ?>
</div>

<?php include('../includes/footer-public.php'); ?>
