<?php
include_once("list.php");

include('../includes/topbar-admin.php');
include('../includes/sidebar-admin.php');
?>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-reply"></i> Reply</h5>
            </div>

            <!-- SHOW ERROR --> 
            <?php if(isset($_SESSION['error'])): ?>        
              <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
                <i class="bi bi-exclamation-triangle me-1"></i><?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php unset($_SESSION['error']); endif; ?>

            <!-- SHOW MESSAGE --> 
            <?php if(isset($_SESSION['success'])): ?>      
              <div class="alert alert-success alert-dismissible fade show" id="flashMessage">
                <i class="bi bi-check-circle me-1"></i><?= $_SESSION['success']; ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); endif; ?>
            
            <form method="POST" action="send_reply.php">
                <div class="card-body">
                    <input type="hidden" name="email" value="<?= $msg['email'] ?>">
                    <textarea name="reply" rows="6" class="form-control" placeholder="Write your reply..."></textarea>
                </div>

                <div class="card-footer text-end">
                    <button name="send" class="btn btn-primary-brand">
                        <i class="bi bi-send"></i> Send
                    </button>
                </div>
            </form>
        </div>
    </div>

</div> <!-- Sidebar wrapper close -->

<?php include('../includes/footer-admin.php'); ?>
