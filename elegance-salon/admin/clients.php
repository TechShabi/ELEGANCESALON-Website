<?php 
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php'); 
include_once('../clients/list.php');
?>

<main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-4">Clients</h3>
        <div>
            <a href="<?= BASE_URL ?>clients/form.php" class="btn btn-dark">
                <i class="bi bi-plus-circle me-1"></i> Add Client
            </a>
        </div>
    </div>

    <!-- Search & Sort Form -->
    <div class="mb-4">
        <form method="GET" action="clients.php">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search Clients" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                </div>
                <div class="dropdown filter-select col-md-6">
                    <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                        Sort by <?= ucfirst(htmlspecialchars($_GET['sort'] ?? 'name')) ?>
                    </button>
                    
                    <input type="hidden" name="sort" class="select-value" value="<?= htmlspecialchars($_GET['sort'] ?? 'name') ?>">

                    <ul class="dropdown-menu w-100">
                        <?php 
                        $sortFields = ['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone'];
                        foreach($sortFields as $field => $label): 
                            $active = (isset($_GET['sort']) && $_GET['sort'] === $field) ? 'active' : '';
                        ?>
                        <li>
                            <a class="dropdown-item select-option mb-1 <?= $active ?>" href="#" data-value="<?= $field ?>"><?= "Sort by $label" ?></a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </form>
    </div>

    <!-- Clients Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Client Name</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Phone</th>
                        <th class="text-center">Preferences</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="text-center"><?= $row['id'];?></td>
                                <td class="text-center"><?= htmlspecialchars($row['name']);?></td>
                                <td class="text-center"><?= htmlspecialchars($row['email']);?></td>
                                <td class="text-center"><?= htmlspecialchars($row['phone']);?></td>
                                <td class="text-center"><?= htmlspecialchars($row['preferences']);?></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>clients/view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="<?= BASE_URL ?>clients/form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="<?= BASE_URL ?>clients/delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No clients found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="../assets/js/clients.js"></script>

<?php include('../includes/footer-admin.php'); ?>
