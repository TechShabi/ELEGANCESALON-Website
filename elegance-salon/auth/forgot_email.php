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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <section class="d-flex align-items-center justify-content-center" style="min-height: 90vh;">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-md-5">
                    <div class="card p-4">

                        <div class="text-start mb-4">
                            <h3 class="fw-bold">Find Your Account</h3>
                        </div>

                        <!-- SHOW ERROR --> 
                        <?php if(isset($_SESSION['error'])): ?>        
                          <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
                            <i class="bi bi-exclamation-triangle me-1"></i><?= $_SESSION['error']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>
                        <?php unset($_SESSION['error']); endif; ?>
                        
                        <form method="POST" action="generate_code.php">

                            <div class="mb-4">
                                <input type="email" name="email" required class="form-control">
                            </div>

                            <div class="d-grid mt-4">
                                <button name="by_email" class="btn btn-gold-outline">
                                    <i class="bi bi-search me-1"></i>Search
                                </button>
                            </div>

                            <p class="text-center mt-3 mb-0">
                                <a href="forgot_phone.php" class="nav-link d-inline-block">Search by phone instead</a>
                            </p>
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

