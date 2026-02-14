<?php
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
include_once('list.php');
?>

    <main class="flex-grow-1 p-4">
        <h3 class="fw-bold mb-4"><?= $userId ? 'Update Staff' : 'Add New Staff' ?></h3>

        <div class="card">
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

                <form method="POST" action="save.php">

                    <input type="hidden" name="id" value="<?= $user_id ?>">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="<?= $user['name'] ?? '' ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control" value="<?= $user['phone'] ?? '' ?>" required>
                            <?php if (isset($_SESSION['number_error'])): ?>             
                                <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                                    <i class="bi bi-exclamation-triangle me-1"></i><?= $_SESSION['number_error'] ?></span>
                            <?php unset($_SESSION['number_error']); endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $user['email'] ?? '' ?>" required>
                        <?php if (isset($_SESSION['email_error'])): ?>             
                            <span class="alert text-danger alert-dismissible fade show" id="flashMessage">
                                <i class="bi bi-exclamation-triangle me-1"></i><?= $_SESSION['email_error'] ?></span>
                        <?php unset($_SESSION['email_error']); endif; ?>
                    </div>

                    <div class="dropdown custom-select mb-3">
                        <label class="form-label">Role</label>
                        <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                            <?= ($user['role']) ?? 'Select Role' ?>
                        </button>
                        <input type="hidden" name="role" class="select-value" value="<?= $user['role'] ?? '' ?>" required>

                        <ul class="dropdown-menu w-100">
                            <li>
                                <a class="dropdown-item select-option mb-1 <?= (ucfirst($user['role'])=='Stylist')?'active':'' ?>" href="#" data-value="stylist">Stylist</a>
                            </li>
                            <li>
                                <a class="dropdown-item select-option mb-1 <?= (ucfirst($user['role'])=='Receptionist')?'active':'' ?>" href="#" data-value="receptionist">Receptionist</a>
                            </li>
                        </ul>
                    </div>

                    <div class="dropdown custom-select mb-3">
                        <label class="form-label">Service</label>
                        <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                            <?= ($service_name) ?? 'Choose Service' ?>
                        </button>
                        <input type="hidden" name="service_id" class="select-value" value="<?= $currentServiceId ?>" required>

                        <ul class="dropdown-menu w-100">
                            <?php while ($s = mysqli_fetch_assoc($services)): ?>
                                <li>
                                    <a class="dropdown-item select-option <?= ($s['id'] == $currentServiceId) ? 'active' : '' ?>"
                                     href="#" data-value="<?= $s['id'] ?>">
                                        <?= $s['service_name'] ?>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>

                    <div class="d-grid mt-4 gap-2">
                        <button name="<?= $userId ? 'update_staff' : 'add_staff' ?>" class="btn btn-primary-brand">
                            <?= $userId ? "<i class='bi bi-pencil-square me-1'></i>Update Staff" : "<i class='bi bi-save me-1'></i>Save Staff" ?>
                        </button>
                        <button type="button" class="btn btn-neutral border" onclick="cancelForm()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
</div>

<script src="../assets/js/staff.js"></script>

<?php include('../includes/footer-admin.php'); ?>
