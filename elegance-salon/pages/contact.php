<?php include('../includes/header-public.php'); ?>

    <!-- ===================== CONTACT SECTION START ===================== -->
    <section class="py-5">
        <div class="container my-5 py-4">
            <div class="row g-5">

                <!-- Contact Form -->
                <div class="col-md-7">
                    <div class="card p-4">
                        <h3 class="fw-bold mb-3">Get in Touch</h3>
                        <p class="text-muted small mb-4">Send us a message and we will get back to you shortly.</p>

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
                        
                        <!-- Backend: Form action will be added -->
                        <form method="post" action="<?= BASE_URL ?>messages/save.php">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="phone" phone="phone" class="form-control" placeholder="Your Phone" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" name="message" rows="5" placeholder="Type your message..." required></textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="contact-save" class="btn btn-gold-outline">
                                    <i class="bi bi-send me-1"></i>Send Message</button>
                            </div>

                            <!-- Backend: Success / Error message here -->

                        </form>
                    </div>
                </div>

                <!-- Salon Info -->
                <div class="col-md-5">
                    <div class="card p-4">
                        <h4 class="fw-bold mb-3">Contact Info</h4>
                        <p class="small mb-1"><strong>Address:</strong> 123 Elegance Street, Karachi, Pakistan</p>
                        <p class="small mb-1"><strong>Email:</strong> info@elegancesalon.com</p>
                        <p class="small mb-1"><strong>Phone:</strong> 0300-1234567</p>

                        <div class="mt-4">
                            <h5 class="fw-bold mb-2">Working Hours</h5>
                            <p class="small mb-1">Mon - Sat: 10:00 AM - 9:00 PM</p>
                            <p class="small mb-1">Sunday: Closed</p>
                        </div>

                        <!-- Backend: Optional Map integration -->
                        <div class="mt-4 bg-light text-center p-3">
                            <small>Map Placeholder</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- ===================== CONTACT SECTION END ===================== -->

<?php include('../includes/footer-public.php'); ?>
