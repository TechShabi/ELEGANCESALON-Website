<?php
include('../includes/topbar-admin.php'); 
include('../includes/sidebar-admin.php'); 
?>

  <div class="container py-4">

    <!-- HEADER -->
    <div class="mb-4">
      <h3 class="fw-bold mb-0">Account Security</h3>
      <small class="text-muted">
        Change your password & secure your account
      </small>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-7">

        <div class="card">
          <div class="card-body">

            <h5 class="fw-bold mb-3">
              <i class="bi bi-shield-lock me-2 text-warning"></i>
              Change Password
            </h5>

            <div class="alert alert-warning small">
              <i class="bi bi-exclamation-triangle me-1"></i>
              Use a strong password to protect your account.
            </div>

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

            <form method="POST" action="<?= BASE_URL ?>settings/update.php">
              <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input name="old_password" type="password" class="form-control" required>
                <?php if(isset($_SESSION['pass_error'])): ?>             
                  <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                    <?= $_SESSION['pass_error'] ?></span>
                <?php unset($_SESSION['pass_error']); endif; ?>
              </div>

              <div class="mb-3">
                <label class="form-label">New Password</label>
                <input name="new_password" type="password" class="form-control" required>
              </div>

              <div class="mb-4">
                <label class="form-label">Confirm New Password</label>
                <input name="confirm_password" type="password" class="form-control" required>
                <?php if(isset($_SESSION['new_pass_error'])): ?>             
                    <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                      <?= $_SESSION['new_pass_error'] ?></span>
                <?php unset($_SESSION['new_pass_error']); endif; ?>
              </div>

              <button name="change_password" class="btn btn-primary-brand px-4">
                <i class="bi bi-key me-1"></i> Update Password
              </button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include('../includes/footer-admin.php'); ?>

