<?php
include('../includes/topbar-admin.php'); 
include('../includes/sidebar-admin.php'); 
include_once('../performance/list.php');
?>

<main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-4"><?= htmlspecialchars($pageTitle); ?></h3>
    </div>

    <?php if($role === 'admin'): ?>
        <form method="GET" action="performance.php">

            <div class="dropdown filter-select filter col-md-2 mb-4">
                <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                    <?= $filter ? ucfirst(htmlspecialchars($filter)) : 'All Staff' ?>
                </button>
                <input type="hidden" name="role_filter" class="select-value" value="<?= htmlspecialchars($filter) ?>" required>
                <ul class="dropdown-menu w-100">
                    <li>
                        <a class="dropdown-item select-option mb-1 <?= $filter=='' ? 'active' : '' ?>" data-value="" href="#">All Staff</a>
                    </li>
                    <li>
                        <a class="dropdown-item select-option mb-1 <?= $filter=='stylist' ? 'active' : '' ?>" data-value="stylist" href="#">Stylist</a>
                    </li>
                    <li>
                        <a class="dropdown-item select-option mb-1 <?= $filter=='receptionist' ? 'active' : '' ?>" data-value="receptionist" href="#">Receptionist</a>
                    </li>
                </ul>
            </div>
        </form>
    <?php endif; ?>

    <!-- Performance Table -->
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <?php if ($role === 'admin'): ?>
                            <th class="text-center">#</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Role</th>
                        <?php endif; ?>
                        <th class="text-center">Total</th>
                        <th class="text-center">Completed</th>
                        <th class="text-center">Cancelled</th>
                        <?php if($role !== 'receptionist'): ?>
                            <th class="text-center">Revenue</th>
                        <?php endif; ?>
                        <th class="text-center">Completion %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)):
                            $completion = $row['total'] > 0 ? round(($row['completed']/$row['total'])*100) : 0;
                        ?>
                            <tr>
                                <?php if ($role === 'admin'): ?>
                                    <td class="text-center"><?= $row['id']; ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['name']); ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $row['role']=='stylist' ? 'bg-primary' : 'bg-info' ?>">
                                            <?= ucfirst(htmlspecialchars($row['role'])); ?>
                                        </span>
                                    </td>
                                <?php endif; ?>
                                <td class="text-center"><?= $row['total']; ?></td>
                                <td class="text-center"><?= $row['completed']; ?></td>
                                <td class="text-center"><?= $row['cancelled']; ?></td>
                                <?php if($role !== 'receptionist'): ?>
                                    <td><?= number_format($row['revenue']); ?></td>
                                <?php endif; ?>
                                <td class="text-center">
                                    <span class="badge <?= $completion>=70 ? 'bg-success' : ($completion>=40 ? 'bg-warning' : 'bg-danger') ?>">
                                        <?= $completion; ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $role==='admin'?8:5 ?>" class="text-center text-muted py-4">
                                No results found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="../assets/js/performance.js"></script>

<?php include('../includes/footer-admin.php'); ?>
