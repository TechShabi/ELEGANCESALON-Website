<?php 
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
include_once('../inventory/list.php');
?>

<main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-4">Inventory</h3>

        <div>
            <a href="<?= BASE_URL ?>admin/categories.php" class="btn btn-dark">
                <i class="bi bi-tags me-1"></i> Manage Categories
            </a>
            <a href="<?= BASE_URL ?>inventory/form.php" class="btn btn-dark">
                <i class="bi bi-plus-circle me-1"></i> Add Product
            </a>
        </div>
    </div>

    <!-- Search & Sort -->
    <div class="mb-4">
        <form method="GET" action="inventory.php">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search Products" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                </div>
                <div class="dropdown filter-select col-md-6">
                    <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                        Sort by <?= ucfirst(htmlspecialchars($_GET['sort'] ?? 'name')) ?>
                    </button>
                    <input type="hidden" name="sort" class="select-value" value="<?= htmlspecialchars($_GET['sort'] ?? 'name') ?>">
                    <ul class="dropdown-menu w-100">
                        <?php 
                        $sortOptions = ['name'=>'Name', 'category'=>'Category', 'quantity'=>'Quantity'];
                        foreach($sortOptions as $key => $label):
                            $active = (isset($_GET['sort']) && $_GET['sort']==$key) ? 'active' : '';
                        ?>
                        <li>
                            <a class="dropdown-item select-option mb-1 <?= $active ?>" href="#" data-value="<?= $key ?>">
                                Sort by <?= $label ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </form>
    </div>

    <!-- Inventory Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Product Name</th>
                        <th class="text-center">Category</th>
                        <th class="text-center">Supplier</th>
                        <th class="text-center">Stock</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="text-center"><?= $row['id']; ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['item_name']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['category_name']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['supplier']); ?></td>
                            <td class="text-center"><?= $row['quantity']; ?></td>
                            <td class="text-center">
                                <?php if($row['quantity'] > 5): ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php elseif($row['quantity'] > 0): ?>
                                    <span class="badge bg-warning">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= BASE_URL ?>inventory/form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <a href="<?= BASE_URL ?>inventory/delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="../assets/js/inventory.js"></script>

<?php include('../includes/footer-admin.php'); ?>
