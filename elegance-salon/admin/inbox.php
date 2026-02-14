<?php
include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
include_once('../inbox/list.php');
?>

<main class="flex-grow-1 p-4">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-inbox-fill me-2"></i> Inbox
                </h5>

                <?php if($count > 0): ?>  
                    <span class="badge bg-danger"><?= $count ?> New</span>
                <?php endif; ?>
            </div>

            <div class="card-body p-0">
                <!-- Search & Sort Form -->
                <form method="GET" action="inbox.php">
                    <div class="row p-3">
                        <div class="col-md-6">
                            <input type="text" name="search" class="form-control" placeholder="Search Messages" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                        </div>
                        <div class="dropdown filter-select col-md-6">
                            <button type="button" class="btn form-select text-start dd-toggle" data-bs-toggle="dropdown">
                                Sort by <?= ucfirst(htmlspecialchars($_GET['sort'] ?? 'date')) ?>
                            </button>

                            <input type="hidden" name="sort" class="select-value" value="<?= htmlspecialchars($_GET['sort'] ?? 'date') ?>">

                            <ul class="dropdown-menu w-100">
                                <?php
                                $sortOptions = ['date'=>'Date', 'sender'=>'Sender'];
                                foreach($sortOptions as $key => $label):
                                    $active = (isset($_GET['sort']) && $_GET['sort'] === $key) ? 'active' : '';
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

                <!-- Messages Table -->
                <table class="table table-hover mb-0">
                    <tbody>
                        <?php if($msgs && mysqli_num_rows($msgs) > 0): ?>
                            <?php while($msgRow = mysqli_fetch_assoc($msgs)): ?>
                                <tr onclick="window.location='<?= BASE_URL ?>inbox/view.php?id=<?= $msgRow['id'] ?>'"
                                    style="cursor:pointer"
                                    class="<?= $msgRow['is_seen'] ? '' : 'fw-bold bg-light' ?>">
                                    <td width="25%"><?= htmlspecialchars($msgRow['name']) ?></td>
                                    <td width="45%"><?= $msgRow['subject'] ?: '<span class="text-muted">No subject</span>' ?></td>
                                    <td width="15%">
                                        <span class="badge <?= $msgRow['type']=='contact' ? 'bg-primary' : 'bg-success' ?>">
                                            <?= ucfirst($msgRow['type']) ?>
                                        </span>
                                    </td>
                                    <td width="15%" class="text-end text-muted">
                                        <?= date('d M', strtotime($msgRow['created_at'])) ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No messages found
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</main>

<script src="../assets/js/inbox.js"></script>

<?php include('../includes/footer-admin.php'); ?>
