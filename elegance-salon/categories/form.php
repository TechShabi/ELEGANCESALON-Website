<?php 
include_once('list.php');

include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php'); 
?>

  <main class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-4"><?= $category_id ? 'Edit Category' : 'Add New Category' ?></h3>

    <div class="card border-0">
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

          <?php if($category_id): ?>
            <div class="mb-3">
              <label class="form-label">Category ID</label>
              <input type="text" name="category_id" value="<?= $category_id ?>" class="form-control" readonly>

            </div>
          <?php endif; ?>

          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="category_name" class="form-control" value="<?= $category['name'] ?? '' ?>" required> 
            <?php if(isset($_SESSION['name_error'])): ?>             
                <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                  <?= $_SESSION['name_error'] ?></span>
            <?php unset($_SESSION['name_error']); endif; ?>
          </div>

          <div class="d-grid mt-4 gap-2">
            <button name="<?= $category_id ? 'update' : 'save' ?>"
              class="btn btn-primary-brand">
              <?= $category_id ? "<i class='bi bi-pencil-square me-1'></i>Update Category" :
               "<i class='bi bi-save me-1'></i>Save Category" ?>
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

<script src="../assets/js/categories.js"></script>

<?php include('../includes/footer-admin.php'); ?>
