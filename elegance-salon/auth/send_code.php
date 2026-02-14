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
                            <h3 class="fw-bold">Enter Verification Code</h3>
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
                        
                        <form method="post" action="verify_code.php">

                            <div class="mb-3">
                                <small class="text-muted">An email verification code is just sent to your email <strong><?= $_SESSION['user_email'] ?>.</strong>
                                Please check your gmail.</small>
                            </div>
                            
                            <div class="d-flex justify-content-center gap-3 pb-2">
                              <?php for($i=0;$i<6;$i++): ?>
                                <input maxlength="1" name="code[]" class="code-box text-center fw-bold"
                                 style="width:45px; height:50px; font-size:1.4rem;" placeholder="#">
                              <?php endfor; ?>
                            </div>

                            <div class="d-grid">
                                <button name="verify" class="btn btn-gold-outline mt-3">
                                    <i class="bi bi-shield-check me-1"></i>Verify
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
