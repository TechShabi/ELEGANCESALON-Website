<?php
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
include_once('../categories/list.php'); 
?>

    <!-- ===================== MAIN CONTENT START ===================== -->
    <main class="flex-grow-1 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-4">Categories</h3>

            <div>
                <a href="<?= BASE_URL ?>admin/inventory.php" class="btn btn-dark">
                    <i class="bi bi-arrow-left-circle me-1"></i> Manage Products
                </a>
                <a href="<?= BASE_URL ?>categories/form.php" class="btn btn-dark">
                    <i class="bi bi-plus-circle me-1"></i> Add Category
                </a>
            </div>
        </div>

        <!-- Search & Sort Form -->
        <div class="mb-4">
            <form method="GET" action="categories.php">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Search Categories" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"/>
                    </div>

                    <div class="dropdown filter-select filter col-md-6">
                        <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                            Sort by <?= ucfirst(htmlspecialchars($sort)) ?>
                        </button>

                        <input type="hidden" name="sort" class="select-value" value="<?= htmlspecialchars($sort) ?>">

                        <ul class="dropdown-menu w-100">
                            <li>
                                <a class="dropdown-item select-option mb-1 <?= $sort === 'name' ? 'active' : '' ?>" href="#" data-value="name">Sort by Name</a>
                            </li>
                            <li>
                                <a class="dropdown-item select-option mb-1 <?= $sort === 'status' ? 'active' : '' ?>" href="#" data-value="status">Sort by Status</a>
                            </li>
                        </ul>
                    </div>

                </div>
            </form>
        </div>

        <!-- ===================== CATEGORIES TABLE ===================== -->
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($categories && mysqli_num_rows($categories) > 0): ?>
                            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                                <tr>
                                    <td class="text-center"><?= $c['id'] ?></td>
                                    <td class="text-center"><?= htmlspecialchars($c['name']) ?></td>
                                    <td class="text-center">
                                        <?= $c['status'] 
                                            ? '<span class="badge bg-success">Active</span>' 
                                            : '<span class="badge bg-secondary">Inactive</span>' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= BASE_URL ?>categories/form.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <?php if ($c['status'] == 1): ?>
                                            <a href="<?= BASE_URL ?>categories/toggle_status.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger">Deactivate</a>
                                        <?php else: ?>
                                            <a href="<?= BASE_URL ?>categories/toggle_status.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-success">Activate</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No categories found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
    <!-- ===================== MAIN CONTENT END ===================== -->

</div> <!-- Sidebar wrapper close -->

<script src="../assets/js/categories.js"></script>

<?php include('../includes/footer-admin.php'); ?>
