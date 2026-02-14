<?php
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');

include_once('../dashboard/list.php');
?>

<main class="flex-grow-1 p-4">

    <!-- ===================== PAGE HEADER ===================== -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Dashboard</h3>
            <small class="text-muted">
                Welcome back, <?= htmlspecialchars($userName) ?>
            </small>
        </div>
    </div>

    <!-- ===================== STATS CARDS ===================== -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Appointments</h6>
                    <h3 class="fw-bold mb-0"><?= $totalAppointments ?? 0 ?></h3>
                </div>
            </div>
        </div>

        <?php if ($_SESSION['role'] !== 'stylist'): ?>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Clients</h6>
                    <h3 class="fw-bold mb-0"><?= $totalClients ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($_SESSION['role'] === 'admin'): ?>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Staff</h6>
                    <h3 class="fw-bold mb-0"><?= $totalStaff ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Products</h6>
                    <h3 class="fw-bold mb-0"><?= $totalProducts ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== RECENT APPOINTMENTS ===================== -->
    <div class="card">
        <div class="card-header bg-white fw-bold">
            Recent Appointments
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Client</th>
                        <th class="text-center">Service</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($recentAppointments)): ?>
                    <?php foreach ($recentAppointments as $i => $row): ?>
                        <tr>
                            <td class="text-center"><?= $i + 1 ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['client_name']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['service']) ?></td>
                            <td class="text-center"><?= date('d M Y', strtotime($row['date'])) ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $row['status'] === 'completed' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No appointments found
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>

        </div>
    </div>

</main>

</div>
<?php include('../includes/footer-admin.php'); ?>
