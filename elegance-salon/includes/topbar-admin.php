<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");
include_once("../profile/list.php");

$userName = $_SESSION['name'];
$role     = $_SESSION['role'];
$id       = $_SESSION['user_id'];

$page     = basename($_SERVER['PHP_SELF']);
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

    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
  
  <div class="topbar-admin d-flex justify-content-between sticky-top align-items-center p-2">
  
    <h5 class="mb-0"><?= ($page=='dashboard.php') ? 'Dashboard' : ucfirst(str_replace('.php','',$page)); ?></h5>
  
    <div class="dropdown d-flex align-items-center">
      <div class="position-relative d-inline-block">
        <form method="POST" action="<?= BASE_URL ?>profile/save.php" enctype="multipart/form-data" id="topbarProfileForm">

          <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">

          <img src="../assets/images/staff/<?= $profile['profile_image'] ?? 'default.png' ?>"
            class="rounded-circle border"
            width="55" height="55">

          <label class="position-absolute end-0 bottom-0 rounded-circle bg-transparent px-1" style="cursor:pointer;">
            <i class="bi bi-pencil"></i>
            <input type="file" name="profile_image" hidden onchange="document.getElementById('topbarProfileForm').submit();">
          </label>

        </form>
      </div>
      <a class="text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
        <div class="d-none d-md-block form-select bg-transparent border-0 ps-2">
          <h6 class="fw-bold mb-0"><?= $userName ?></h6>
          <small class="text-muted"><?= ucfirst($role) ?></small>
        </div>
      </a>
  
      <ul class="dropdown-menu dropdown-menu-end px-2 w-75">
        <li>
          <a class="dropdown-item  mb-1 <?= ($page=='profile.php')?'active':'' ?>" href="<?= BASE_URL ?>admin/profile.php">
            <i class="bi bi-person me-2"></i> My Profile
          </a>
        </li>
        <li>
          <a class="dropdown-item  <?= ($page=='settings.php')?'active':'' ?>" href="<?= BASE_URL ?>admin/settings.php">
            <i class="bi bi-gear me-2"></i> Settings
          </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <a class="dropdown-item text-danger" href="<?= BASE_URL ?>auth/logout.php">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  
  </div>




