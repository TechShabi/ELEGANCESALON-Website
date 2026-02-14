<?php 
include('../includes/topbar-admin.php'); 
include('../includes/sidebar-admin.php'); 
include_once('../reports/list.php');
?>

    <main class="flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Reports</h3>

        <div class="mb-4">
            <form method="GET" action="reports.php">
                <div class="row g-2 p-3">
                    <div class="col-md-5">
                        <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($_GET['start_date'] ?? '') ?>" />
                    </div>
                    <div class="col-md-5">
                        <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($_GET['end_date'] ?? '') ?>" />
                    </div>
                </div>
            </form>
        </div>


        <!-- ===================== REPORT SUMMARY CARDS ===================== -->
        <div class="row g-4 mb-4">
            <?php foreach(['totalRevenue'=>'Total Revenue','totalAppointments'=>'Appointments','newClients'=>'New Clients','topService'=>'Top Service'] as $key => $label): ?>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h6 class="text-muted"><?= $label ?></h6>
                        <h4 class="fw-bold">
                            <?php 
                                if($key=='totalRevenue') echo 'PKR '.number_format($data[$key] ?? 0);
                                else echo htmlspecialchars($data[$key] ?? 'N/A');
                            ?>
                        </h4>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- ===================== REPORT TABLE ===================== -->
        <div class="card">
            <div class="card-header bg-white fw-bold">
                Monthly Report
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Month</th>
                            <th class="text-center">Appointments</th>
                            <th class="text-center">Clients</th>
                            <th class="text-center">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($data['monthlyReports'])): ?>
                            <?php foreach($data['monthlyReports'] as $row): ?>
                                <tr>
                                    <td class='text-center'><?= htmlspecialchars($row['monthName']) ?></td>
                                    <td class='text-center'><?= $row['appointments'] ?></td>
                                    <td class='text-center'><?= $row['clients'] ?></td>
                                    <td class='text-center'>PKR <?= number_format($row['revenue']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No records found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</div>

<script src="../assets/js/reports.js"></script>

<?php include('../includes/footer-admin.php'); ?>
