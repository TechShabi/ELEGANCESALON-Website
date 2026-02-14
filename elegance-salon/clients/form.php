<?php 
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php'); 

include_once('list.php')
?>

  <main class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-4"><?= $client_id ? 'Edit Client' : 'Add New Client' ?></h3>

    <div class="card border-0">
      <div class="card-body">

        <!-- SHOW ERROR --> 
        <?php if(isset($_SESSION['error'])): ?>        
          <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
            <i class="bi bi-exclamation-triangle me-1"></i><?= $_SESSION['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php unset($_SESSION['error']); endif; ?>

        <!-- SHOW MESSAGE --> 
        <?php if(isset($_SESSION['success'])): ?>      
          <div class="alert alert-success alert-dismissible fade show" id="flashMessage">
            <i class="bi bi-check-circle me-1"></i><?= $_SESSION['success']; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); endif; ?>

        <form method="POST" action="save.php">

          <input type="hidden" name="id" value="<?= $client_id ?>">
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Client Name</label>
              <input type="text" name="name" class="form-control" value="<?= $client['name'] ?? '' ?>" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input type="phone" name="phone" class="form-control" value="<?= $client['phone'] ?? '' ?>" required>
              <?php if(isset($_SESSION['number_error'])): ?>             
                  <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                    <i class="bi bi-exclamation-triangle me-l"></i><?= $_SESSION['number_error'] ?></span>
              <?php unset($_SESSION['number_error']); endif; ?>
            </div>
          </div>

          <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= $client['email'] ?? '' ?>" required>
              <?php if(isset($_SESSION['email_error'])): ?>             
                  <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                    <i class="bi bi-exclamation-triangle me-l"></i><?= $_SESSION['email_error'] ?></span>
              <?php unset($_SESSION['email_error']); endif; ?>
          </div>

          <div class="mb-3">
              <label class="form-label">Preferences (Optional)</label>
              <textarea name="preferences" class="form-control" rows="3"><?= $client['preferences'] ?? '' ?></textarea>
          </div>

          <div class="d-grid mt-4 gap-2">
            <button name="<?= $client_id ? 'update' : 'save' ?>"
              class="btn btn-primary-brand">
              <?= $client_id ? "<i class='bi bi-pencil-square me-1'></i>Update Client" :
               "<i class='bi bi-save me-1'></i>Save Client" ?>
            </button>
            <button class="btn btn-neutral border" onclick="cancelForm()">
              Cancel
            </button>
          </div>
        </form>

      </div>
    </div>
  </main> 

</div>

<script src="../assets/js/clients.js"></script>

<?php include('../includes/footer-admin.php'); ?>
