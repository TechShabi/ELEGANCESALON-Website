<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if(isset($_GET['id'])) {
    $client_id = $_GET['id'];
    
    $result = mysqli_query($conn, "SELECT * FROM clients WHERE id='$client_id'");
}

?>

<?php include('../includes/topbar-admin.php'); ?>
<?php include('../includes/sidebar-admin.php'); ?>

    <div class="mb-4">
        <h3>Details for client with id:<?= $client_id ?></h3>
    </div>

    <div class="card">
        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Client Name</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Phone</th>
                        <th class="text-center">Preferences</th>
                        <th class="text-center">Visits</th>
                        <th class="text-center">Created_at</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="text-center"><?= $row['id']; ?></td>
                        <td class="text-center"><?= $row['name']; ?></td>
                        <td class="text-center"><?= $row['email']; ?></td>
                        <td class="text-center"><?= $row['phone']; ?></td>
                        <td class="text-center"><?= $row['preferences']; ?></td>
                        <td class="text-center"><?= $row['visits']; ?></td>
                        <td class="text-center"><?= $row['created_at']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>

        </div>
    </div>

</div> <!-- Sidebar wrapper close -->

<?php include('../includes/footer-admin.php'); ?>