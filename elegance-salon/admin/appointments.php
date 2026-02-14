<?php  
include('../includes/topbar-admin.php'); 
include('../includes/sidebar-admin.php'); 
include_once('../appointments/list.php');
?>

    <main class="flex-grow-1 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold"><?= $pageTitle; ?></h3>

            <?php if($role != 'stylist'): ?>
                <a href="<?= BASE_URL ?>appointments/form.php" class="btn btn-primary-brand">
                    <i class="bi bi-plus-circle me-1"></i>New Appointment
                </a>
            <?php endif; ?>
        </div>

        <div class="p-4">
            <form method="GET" action="appointments.php">

                <div class="row pb-3">
                    <!-- SEARCH -->
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search Client / Service / Staff"
                            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
    
                    <!-- STATUS -->
                    <div class="dropdown filter-select col-md-3">
                        <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                            <?=
                                ($_GET['status'] ?? '') === 'booked' ? 'Booked' :
                                (($_GET['status'] ?? '') === 'completed' ? 'Completed' :
                                (($_GET['status'] ?? '') === 'cancelled' ? 'Cancelled' :
                                'All Status'))
                            ?>
                        </button>

    
                        <input type="hidden" name="status" class="select-value" value="<?= htmlspecialchars($_GET['status'] ?? '') ?>">
    
                        <ul class="dropdown-menu w-100">
                            <li><a class="dropdown-item select-option <?= ($_GET['status'] ?? '')=='all' ? 'active' : '' ?>"
                             href="#" data-value="all">All Status</a></li>
                            <li><a class="dropdown-item select-option <?= ($_GET['status'] ?? '')=='booked' ? 'active' : '' ?>"
                             href="#" data-value="booked">Booked</a></li>
                            <li><a class="dropdown-item select-option <?= ($_GET['status'] ?? '')=='completed' ? 'active' : '' ?>"
                             href="#" data-value="completed">Completed</a></li>
                            <li><a class="dropdown-item select-option <?= ($_GET['status'] ?? '')=='cancelled' ? 'active' : '' ?>"
                             href="#" data-value="cancelled">Cancelled</a></li>
                        </ul>
                    </div>
    
                    <!-- SORT -->
                    <div class="dropdown filter-select col-md-3">
                        <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                            <?=
                                ($_GET['sort'] ?? '') === 'date_desc' ? 'Newest' :
                                (($_GET['sort'] ?? '') === 'date_asc' ? 'Oldest' :
                                (($_GET['sort'] ?? '') === 'status' ? 'Status' :
                                'Sort By'))
                            ?>
                        </button>
    
                        <input type="hidden" name="sort" class="select-value" value="<?= htmlspecialchars($_GET['sort'] ?? '') ?>">
    
                        <ul class="dropdown-menu w-100">
                            <li><a class="dropdown-item select-option <?= ($_GET['sort'] ?? '')=='date_desc' ? 'active' : '' ?>"
                             href="#" data-value="date_desc">Newest</a></li>
                            <li><a class="dropdown-item select-option <?= ($_GET['sort'] ?? '')=='date_asc' ? 'active' : '' ?>"
                             href="#" data-value="date_asc">Oldest</a></li>
                            <li><a class="dropdown-item select-option <?= ($_GET['sort'] ?? '')=='status' ? 'active' : '' ?>"
                             href="#" data-value="status">Status</a></li>
                        </ul>
                    </div>
                </div>

            </form>
        </div>


        <!-- ===================== APPOINTMENTS TABLE ===================== -->
        <div class="card">
            <div class="card-body p-0">

                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">#</th>
                            <?php if($role === "admin"): ?>
                                <th class="text-center">Client Name</th>
                            <?php endif ?>
                            <th class="text-center">Service</th>
                            <th class="text-center">Staff</th>
                            <th class="text-center">Date & Time</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="text-center"><?= $row['id']; ?></td>
                                    <?php if ($role === 'admin'): ?>
                                        <td class="text_center"><?= htmlspecialchars($row['client_name']); ?></td>
                                    <?php endif; ?>
                                    <td class="text-center"><?= $row['service_name']; ?></td>
                                    <td class="text-center"><?= $row['stylist_name']; ?></td>
                                    <td class="text-center"><?= $row['appointment_date']; ?> <?= $row['appointment_time']; ?></td>

                                    <?php if($row['status'] === 'booked'): ?>
                                        <td class="text-center">
                                            <span class="badge bg-warning text-dark"><?= $row['status']; ?></span>
                                        </td>
                                    <?php elseif($row['status'] === 'cancelled'): ?>
                                        <td class="text-center">
                                            <span class="badge bg-danger"><?= $row['status']; ?></span>
                                        </td>
                                    <?php elseif($row['status'] === 'completed'): ?>
                                        <td class="text-center">
                                            <span class="badge bg-success"><?= $row['status']; ?></span>
                                        </td>
                                    <?php endif; ?>
                                    
                                    <td class="text-end">
                                        <a href="<?= BASE_URL ?>appointments/form.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="<?= BASE_URL ?>appointments/cancel.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger">Cancel</a>
                                        <a href="<?= BASE_URL ?>payments/add.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-success">Complete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No appointments found
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>

            </div>
        </div>

    </main>
    <!-- ===================== MAIN CONTENT END ===================== -->

</div> <!-- Sidebar wrapper close -->

<script src="../assets/js/appointments.js"></script>

<?php include('../includes/footer-admin.php'); ?>
