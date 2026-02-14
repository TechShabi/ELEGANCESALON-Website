<?php include_once("../config/config.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Manager</title>

    <!-- Bootstrap 5 -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <section class="d-flex align-items-center justify-content-center" style="min-height: 90vh;">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-md-5">
                    <div class="card p-4">

                        <div class="text-start mb-4">
                            <h3 class="fw-bold">Create New Password</h3>
                        </div>

                        <!-- SHOW ERROR --> 
                        <?php if(isset($_SESSION['error'])): ?>        
                          <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
                            <i class="bi bi-exclamation-triangle me-1"></i><?= $_SESSION['error'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>
                        <?php unset($_SESSION['error']); endif; ?>

    
                        <form method="POST" action="update_password.php">

                            <div class="mb-4">
                                <input type="password" name="new_pass" class="form-control" placeholder="New Password" required>
                            </div>
                            <div class="mb-4">
                                <input type="password" name="confirm_pass" class="form-control" placeholder="Confirm Password" required>
                            </div>
                        
                            <div class="d-grid">
                                <button name="update" class="btn btn-primary-brand mt-2">
                                    <i class="bi bi-key me-1"></i>Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div> 
            </div> 
        </div> 
    </section>

    <!-- Bootstrap 5 JS -->
    <script src="../assets/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>

</body>
</html>
    