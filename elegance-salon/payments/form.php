<?php
include_once('list.php');
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
?>

<main class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-4"><?= $payment_id ? 'Edit Payment' : 'Add Payment' ?></h3>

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
                <input type="hidden" name="id" value="<?= $payment_id ?>">

                <div class="mb-3">
                    <label class="form-label">Appointment</label>
                    <input name="appointment_id" value="#<?=$appointment_id ?? $payment['appointment_id'] ?? '' ?>" readonly class="form-control">
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label>Total Amount</label>
                        <input type="number" name="total_amount" value="<?= $payment['total_amount'] ?? '' ?>" class="form-control" readonly>
                    </div>

                    <div class="col-md-4">
                        <label>Received Amount</label>
                        <input type="number" name="received_amount" value="<?= $payment['received_amount'] ?? '' ?>" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label>Remaining</label>
                        <input type="number" name="remaining_amount" value="<?= $payment['remaining_amount'] ?? '' ?>" class="form-control" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-control" required>
                        <option value="cash" <?= $payment['payment_method'] == 'cash' ? 'selected' : '' ?>>Cash</option>
                        <option value="card" <?= $payment['payment_method'] == 'card' ? 'selected' : '' ?>>Card</option>
                        <option value="online" <?= $payment['payment_method'] == 'online' ? 'selected' : '' ?>>Online</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date" value="<?= $payment['payment_date'] ?? '' ?>" class="form-control" required>
                </div>

                <div class="d-grid mt-4 gap-2">
                    <button name="<?= $payment_id ? 'update' : 'save' ?>" class="btn btn-primary-brand">
                        <?= $payment_id ? 'Update Payment' : 'Save Payment' ?>
                    </button>
                    <button class="btn btn-neutral border" onclick="cancelForm()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script src="../assets/js/payments.js"></script>

<?php include('../includes/footer-admin.php'); ?>
