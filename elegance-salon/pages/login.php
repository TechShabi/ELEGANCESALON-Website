<?php include('../includes/header-public.php'); ?>

<!-- ===================== LOGIN SECTION START ===================== -->
<section class="d-flex align-items-center justify-content-center" style="min-height: 90vh;">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-md-5">
                <div class="card p-4">
                    
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Login</h3>
                        <p class="text-muted small">
                            Elegance Salon Management System
                        </p>
                    </div>

                    <!-- Backend: Login form action will be added -->
                    <form method="post" action="<?= BASE_URL ?>auth/login.php">
                        
                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input 
                                type="email" 
                                name="email"
                                class="form-control form-control-lg" 
                                placeholder="admin@salon.com"
                                required
                            >
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input 
                                type="password" 
                                name="password"
                                class="form-control form-control-lg" 
                                placeholder="********"
                                required
                            >
                            <?php if(isset($_SESSION['error'])): ?>             
                                <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                                  <i class="bi bi-exclamation-triangle me-1"></i><?= $_SESSION['error'] ?></span>
                            <?php unset($_SESSION['error']); endif; ?>
                        </div>

                        <!-- Remember Me -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox">
                                <label class="form-check-label small">
                                    Remember me
                                </label>
                            </div>

                            <!-- Backend: Forgot password link -->
                            <a href="<?= BASE_URL ?>auth/forgot_email.php" class="small nav-link">
                                Forgot Password?
                            </a>
                        </div>

                        <!-- Login Button -->
                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-primary-brand btn-lg">
                                Login
                            </button>
                        </div>

                    </form>

                    <!-- Backend: Error / success message here -->
                    
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ===================== LOGIN SECTION END ===================== -->

<?php include('../includes/footer-public.php'); ?>
