<?php 
    include_once("../config/config.php");
    include_once("../config/database.php");
    
    $currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elegance Salon</title>

    <!-- Bootstrap 5 -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link href="../assets/css/style.css" rel="stylesheet">
    
</head>
<body>
    
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Elegance <span>Salon</span></a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link <?= ($currentPage=='index.php')?'active':'' ?>" href="<?= BASE_URL ?>pages/index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($currentPage=='services.php')?'active':'' ?>" href="<?= BASE_URL ?>pages/services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($currentPage=='contact.php')?'active':'' ?>" href="<?= BASE_URL ?>pages/contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($currentPage=='feedback.php')?'active':'' ?>" href="<?= BASE_URL ?>pages/feedback.php">Feedback</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($currentPage=='about.php')?'active':'' ?>" href="<?= BASE_URL ?>pages/about.php">About</a></li>

                    <!-- Staff login (professional placement) -->
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-primary-brand btn-sm py-2" href="<?= BASE_URL ?>pages/login.php">
                            Staff Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
