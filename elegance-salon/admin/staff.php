<?php 
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
include_once('../staff/list.php');
?>

    <main class="flex-grow-1 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-4">Staff Management</h3>
            <a href="<?= BASE_URL ?>staff/form.php" class="btn btn-dark">
                <i class="bi bi-plus-circle me-1"></i> Add Staff
            </a>
        </div>

        <!-- ===================== FILTERS ===================== -->
        <div class="mb-4">
            <form method="GET" action="staff.php">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Search by Name or Phone" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                    </div>
                    <div class="dropdown filter-select col-md-6">
                        <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                            Sort by <?= isset($_GET['sort']) ? ucfirst($_GET['sort']) : 'Role' ?>
                        </button>

                        <input type="hidden" name="sort" class="select-value" value="<?= htmlspecialchars($_GET['sort'] ?? '') ?>" required>

                        <ul class="dropdown-menu w-100">
                            <li>
                                <a class="dropdown-item select-option mb-1 <?= ($_GET['sort'] ?? '')=='role' ? 'active' : '' ?>"
                                 href="#" data-value="role">Sort by Role</a>
                            </li>
                            <li>
                                <a class="dropdown-item select-option mb-1 <?= ($_GET['sort'] ?? '')=='status' ? 'active' : '' ?>"
                                 href="#" data-value="status">Sort by Status</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </form>
        </div>

        <!-- ===================== STAFF TABLE ===================== -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Phone</th>
                            <th class="text-center">Role</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="text-center"><?= $row['id'];?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['name']);?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['phone']);?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['role']);?></td>
                                    <td class="text-center">
                                        <?= $row['status'] ? 
                                            '<span class="badge bg-success">Active</span>' :
                                            '<span class="badge bg-secondary">Inactive</span>'
                                        ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= BASE_URL ?>staff/view.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                        <a href="<?= BASE_URL ?>staff/form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <?php if($row['status'] == 1): ?>
                                            <a href="<?= BASE_URL ?>staff/toggle_status.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger">Deactivate</a>
                                        <?php else: ?>
                                            <a href="<?= BASE_URL ?>staff/toggle_status.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-success">Activate</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No staff found
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</div>

<script src="../assets/js/staff.js"></script>

<?php include('../includes/footer-admin.php'); ?>
