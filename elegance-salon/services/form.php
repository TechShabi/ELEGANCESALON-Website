<?php
include_once('list.php'); // Fetch service data for edit
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
?>

<main class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-4"><?= $service_id ? 'Edit Service' : 'Add New Service' ?></h3>

    <div class="card border-0">
        <div class="card-body">

            <!-- SHOW ERROR -->
            <?php if (isset($_SESSION['error'])): ?>        
                <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
                    <?= $_SESSION['error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php unset($_SESSION['error']); endif; ?>

            <!-- SHOW SUCCESS -->
            <?php if (isset($_SESSION['success'])): ?>      
                <div class="alert alert-success alert-dismissible fade show" id="flashMessage">
                    <?= $_SESSION['success']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php unset($_SESSION['success']); endif; ?>

            <form method="POST" action="save.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $service_id ?>">

                <div class="mb-3">
                    <label class='form-label'>Service Name</label>
                    <input type="text" name="service_name" class='form-control' value="<?= $service['service_name'] ?? '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class='form-label'>Price</label>
                    <input type="number" name="price" class='form-control' value="<?= $service['price'] ?? '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class='form-label'>Duration (minutes)</label>
                    <input type="number" name="duration" class='form-control' value="<?= $service['duration'] ?? '' ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Service Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" <?= $service_id ? '' : 'required' ?>>
                    <?php if(isset($service['service_image']) && $service['service_image']): ?>
                        <img src="<?= BASE_URL . $service['service_image'] ?>" alt="Service Image" class="mt-2" width="100">
                    <?php endif; ?>
                </div>

                <div class="d-grid mt-4 gap-2">
                    <button type="submit" name="<?= $service_id ? 'update' : 'save' ?>" class="btn btn-primary-brand">
                        <?= $service_id ? "Update Service" : "Save Service" ?>
                    </button>
                    <button type="button" class="btn btn-neutral border" onclick="cancelForm()">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<script src="../assets/js/services.js"></script>

<?php include('../includes/footer-admin.php'); ?>
