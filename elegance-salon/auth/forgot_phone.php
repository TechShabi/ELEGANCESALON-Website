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

                        <form method="POST" action="send_code.php">

                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle me-1"></i> Phone Verification is temporarily unavailable.
                                <br>
                                Please use email Verification instead.
                            </div>

                            <p class="text-center mt-3 mb-0">
                                <a href="forgot_email.php" class="nav-link d-inline-block">Search by email instead</a>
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
