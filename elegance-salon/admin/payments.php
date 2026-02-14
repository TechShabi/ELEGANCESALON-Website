<?php
include('../includes/topbar-admin.php'); 
include('../includes/sidebar-admin.php'); 
include_once('../payments/list.php');
?>

<main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-4">Payments</h3>
    </div>

    <!-- Search & Sort -->
    <div class="mb-4">
        <form method="GET" action="payments.php">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search Payments" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                </div>
                <div class="dropdown filter-select col-md-6">
                    <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                        Sort by <?= ucfirst(htmlspecialchars($_GET['sort'] ?? 'date')) ?>
                    </button>
                    
                    <input type="hidden" name="sort" class="select-value" value="<?= htmlspecialchars($_GET['sort'] ?? 'date') ?>">

                    <ul class="dropdown-menu w-100">
                        <?php 
                        $sortOptions = ['date'=>'Date', 'amount'=>'Amount'];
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

    <!-- Payments Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Appointment</th>
                        <th class="text-center">Amount</th>
                        <th class="text-center">Method</th>
                        <th class="text-center">Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="text-center"><?= $row['id'] ?></td>
                                <td class="text-center">#<?= $row['appointment_id'] ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['amount']) ?></td>
                                <td class="text-center"><?= ucfirst(htmlspecialchars($row['payment_method'])) ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['payment_date']) ?></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>payments/form.php?payment_id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No payments found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="../assets/js/payments.js"></script>

<?php include('../includes/footer-admin.php'); ?>
