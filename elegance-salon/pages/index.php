<?php
// =====================
// Elegance Salon - Frontend Entry
// =====================

// Agar future me dynamic content add karna ho
// backend integration ke liye
?>

<!-- ===================== HOME PAGE START ===================== -->
<?php include('../includes/header-public.php'); ?>


  <!-- HERO CAROUSEL -->
  <section class="position-relative">
  
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="../assets/images/carousel/carousel1.png" class="w-100 vh-100 object-fit-cover">
        </div>
        <div class="carousel-item">
          <img src="../assets/images/carousel/carousel2.webp" class="w-100 vh-100 object-fit-cover">
        </div>
        <div class="carousel-item">
          <img src="../assets/images/carousel/carousel3.webp" class="w-100 vh-100 object-fit-cover">
        </div>
      </div>
    </div>
  
    <!-- OVERLAY + GRADIENT -->
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay"></div>
  
    <!-- HERO TEXT -->
    <div class="position-absolute top-50 start-50 translate-middle text-center text-white z-2 hero-text">
      <h1 class="fw-bold">Elegance Salon</h1>
      <p class="lead">Where Style Meets Confidence</p>
  
      <div class="mt-4">
        <a href="appointment.php" class="btn btn-primary-brand btn-lg me-2">
          Book Appointment
        </a>
        <a href="services.php" class="btn btn-gold-outline btn-lg">
          Our Services
        </a>
      </div>
    </div>
  
  </section>


  <!-- ===================== SERVICES SECTION ===================== -->
  <section class="py-5">
    <div class="container">
      <h2 class="fw-bold text-center mb-5">Our Services</h2>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card service-card text-center h-60">
            <img src="../assets/images/categories/hairStyling.jpg" class="img-fluid" style="height: 300px; object-fit: cover;">
            <div class="card-body">
              <h5 class="fw-bold">Hair Styling</h5>
              <p class="text-muted small">
                Trendy haircuts and styling.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card service-card text-center h-100">
            <img src="../assets/images/categories/facialSkinCare.jpg" class="img-fluid" style="height: 300px; object-fit: cover;">
            <div class="card-body">
              <h5 class="fw-bold">Facial & Skincare</h5>
              <p class="text-muted small">
                Professional skin treatments.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card service-card text-center h-100">
            <img src="../assets/images/categories/maniAndPadi.jpg" class="img-fluid" style="height: 300px; object-fit: cover;">
            <div class="card-body">
              <h5 class="fw-bold">Manicure & Pedicure</h5>
              <p class="text-muted small">
                Luxury nail care services.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-2">Why Choose Elegance Salon</h2>
      <p class="text-muted mb-5">Quality, comfort & care</p>
  
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card why-card p-4 h-100">
            <i class="bi bi-award fs-1 text-gold"></i>
            <h5 class="mt-3">Certified Professionals</h5>
            <p class="text-muted">
              Skilled & trained staff.
            </p>
          </div>
        </div>
  
        <div class="col-md-4">
          <div class="card why-card p-4 h-100">
            <i class="bi bi-stars fs-1 text-gold"></i>
            <h5 class="mt-3">Premium Products</h5>
            <p class="text-muted">
              High-quality beauty brands.
            </p>
          </div>
        </div>
  
        <div class="col-md-4">
          <div class="card why-card p-4 h-100">
            <i class="bi bi-heart fs-1 text-gold"></i>
            <h5 class="mt-3">Client Satisfaction</h5>
            <p class="text-muted">
              Comfort comes first.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- ===================== TESTIMONIAL / FEEDBACK PREVIEW ===================== -->
  <section class="py-5">
    <div class="container">
      <h2 class="fw-bold text-center mb-5">What Our Clients Say</h2>

      <div class="row g-4 mb-2">
        <div class="col-md-6">
          <div class="testimonial-card d-flex gap-3 p-3">
            <img src="../assets/images/clients/client1.jpg" class="testimonial-img">
            <div>
              <h6 class="mb-0">Ayesha Khan</h6>
              <small class="text-muted">Bridal Makeup</small>
              <p class="mt-2 mb-0">
                Absolutely loved the service. The staff was professional and the results were amazing.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="testimonial-card d-flex gap-3 p-3">
            <img src="../assets/images/clients/client2.webp" class="testimonial-img">
            <div>
              <h6 class="mb-0">Ali Mughal</h6>
              <small class="text-muted">Hair Cut</small>
              <p class="mt-2 mb-0">
                Premium quality service with a relaxing environment. Highly recommended.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-md-6">
          <div class="testimonial-card d-flex gap-3 p-3">
            <img src="../assets/images/clients/client3.jpg" class="testimonial-img">
            <div>
              <h6 class="mb-0">Hassan Gul</h6>
              <small class="text-muted">Facial Treatment</small>
              <p class="mt-2 mb-0">
                My skin feels refreshed and glowing. Truly professional salon experience.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="testimonial-card d-flex gap-3 p-3">
            <img src="../assets/images/clients/client4.jpg" class="testimonial-img">
            <div>
              <h6 class="mb-0">Maryam Sheikh</h6>
              <small class="text-muted">Manicure & Pedicure</small>
              <p class="mt-2 mb-0">
                Clean, calm, and very professional. I’ll definitely visit again.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php include('../includes/footer-public.php'); ?>
