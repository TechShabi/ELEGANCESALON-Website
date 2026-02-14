<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if(isset($_GET['id'])) {

    $msg_id = (int) $_GET['id'];

    mysqli_query($conn,"UPDATE messages SET is_seen=1 WHERE id=$msg_id");
    
    $msg = mysqli_fetch_assoc(
      mysqli_query($conn,"SELECT * FROM messages WHERE id=$msg_id")
    );
}

include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
?>

    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-1"><?= $msg['subject'] ?: 'No Subject' ?></h5>
          <small class="text-muted">
            From <?= $msg['name'] ?> (<?= $msg['email'] ?>) • 
            <?= date('d M Y, h:i A', strtotime($msg['created_at'])) ?>
          </small>
        </div>

        <div class="card-body">
          <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
        </div>

        <div class="card-footer d-flex justify-content-between">
          <a href="<?= BASE_URL ?>admin/inbox.php" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Back
          </a>

          <div>
            <a href="reply.php?id=<?= $msg_id ?>" class="btn btn-success">
              <i class="bi bi-reply"></i> Reply
            </a>

            <a href="delete.php?id=<?= $msg_id ?>" 
               class="btn btn-danger"
               onclick="return confirm('Delete this message?')">
              <i class="bi bi-trash"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
    
</div> <!-- Sidebar wrapper close -->

<?php include('../includes/footer-admin.php'); ?>