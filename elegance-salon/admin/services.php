<?php 
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
include_once('../services/list.php');
?>

<main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-4">Services</h3>
        <a href="<?= BASE_URL ?>services/form.php" class="btn btn-dark">
            <i class="bi bi-plus-circle me-1"></i> Add Service
        </a>
    </div>

    <!-- ===================== FILTERS ===================== -->
    <div class="mb-4">
        <form method="GET" action="services.php">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search Services" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                </div>
                <div class="dropdown filter-select col-md-6">
                    <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                        Sort by <?= isset($_GET['sort']) ? ucfirst($_GET['sort']) : 'Name' ?>
                    </button>
                    <input type="hidden" name="sort" class="select-value" value="<?= htmlspecialchars($_GET['sort'] ?? '') ?>" required>

                    <ul class="dropdown-menu w-100">
                        <li>
                            <a class="dropdown-item select-option mb-1 <?= ($_GET['sort'] ?? '')=='name' ? 'active' : '' ?>" href="#" data-value="name">Sort by Name</a>
                        </li>
                        <li>
                            <a class="dropdown-item select-option mb-1 <?= ($_GET['sort'] ?? '')=='price' ? 'active' : '' ?>" href="#" data-value="price">Sort by Price</a>
                        </li>
                        <li>
                            <a class="dropdown-item select-option mb-1 <?= ($_GET['sort'] ?? '')=='duration' ? 'active' : '' ?>" href="#" data-value="duration">Sort by Duration</a>
                        </li>
                    </ul>
                </div>
            </div>
        </form>
    </div>

    <!-- ===================== SERVICES TABLE ===================== -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Service Name</th>
                        <th class="text-center">Price</th>
                        <th class="text-center">Duration</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="text-center"><?= $row['id'];?></td>
                                <td class="text-center"><?= htmlspecialchars($row['service_name']);?></td>
                                <td class="text-center"><?= number_format($row['price']);?></td>
                                <td class="text-center"><?= htmlspecialchars($row['duration']);?></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>services/form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="<?= BASE_URL ?>services/delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No services found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<script src="../assets/js/services.js"></script>

<?php include('../includes/footer-admin.php'); ?>
