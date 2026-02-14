<?php
include_once('list.php');
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
?>

<main class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-4"><?= $product_id ? 'Edit Product' : 'Add New Product' ?></h3>

    <div class="card border-0">
        <div class="card-body">
            <!-- SHOW ERROR --> 
            <?php if (isset($_SESSION['error'])): ?>        
                <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
                    <i class="bi bi-exclamation-triangle me-1"></i><?= $_SESSION['error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php unset($_SESSION['error']); endif; ?>

            <!-- SHOW MESSAGE --> 
            <?php if (isset($_SESSION['success'])): ?>      
                <div class="alert alert-success alert-dismissible fade show" id="flashMessage">
                    <i class="bi bi-check-circle me-1"></i><?= $_SESSION['success']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php unset($_SESSION['success']); endif; ?>

            <form method="POST" action="store.php">
                <input type="hidden" name="id" value="<?= $product_id ?>">

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" name="item_name" class="form-control" value="<?= $product['item_name'] ?? '' ?>" required>
                </div>
                
                <div class="dropdown custom-select mb-3">
                    <label class="form-label">Category</label>
                    <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                        <?= ($category_name) ?? 'Select Category' ?>
                    </button>
                    <input type="hidden" name="category_id" class="select-value" value="<?= $category_id ?>" required>

                    <ul class="dropdown-menu w-100">
                        <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                            <li>
                                <a class="dropdown-item select-option <?= ($c['id'] == $category_id) ? 'active' : '' ?>"
                                 href="#" data-value="<?= $c['id'] ?>">
                                    <?= $c['name'] ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Min Level</label>
                        <input type="number" name="min_level" class="form-control" value="<?= $product['min_level'] ?? '' ?>" required>
                    </div>      
                </div>

                <div class="mb-3">
                    <label class="form-label">Supplier</label>
                    <input type="text" name="supplier" class="form-control" value="<?= $product['supplier'] ?? '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cost</label>
                    <input type="number" name="cost" class="form-control" value="<?= $product['cost'] ?? '' ?>" required>
                </div>

                <div class="d-grid mt-4 gap-2">
                    <button name="<?= $product_id ? 'update' : 'save' ?>" class="btn btn-primary-brand">
                        <?= $product_id ? "<i class='bi bi-pencil-square me-1'></i>Update Product" : "<i class='bi bi-save me-1'></i>Save Product" ?>
                    </button>
                   <button type="button" class="btn btn-neutral border" 
                        onclick="cancelForm()">
                        Cancel
                    </button>

                </div>
            </form>
        </div>
    </div>
</main>

<script src="../assets/js/inventory.js"></script>

<?php include('../includes/footer-admin.php'); ?>
