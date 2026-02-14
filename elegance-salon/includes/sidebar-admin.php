<?php

$page=basename($_SERVER['PHP_SELF']);
$count=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM messages WHERE is_seen=0"))['c'];
?>

<div class="d-flex">

  <aside class="admin-sidebar d-flex flex-column">
  
    <!-- BRAND -->
    <div class="sidebar-brand text-center py-5">
      <h4 class="fw-bold mb-0">Elegance</h4>
      <small class="sidebar-muted">Salon System</small>
    </div>
     
    <!-- Sidebar HTML -->
    <ul class="nav nav-pills flex-column px-2 gap-1 flex-grow-1">

      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="nav-link <?= ($page=='dashboard.php')?'active':'' ?>">
          <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
      </li>

      <?php if($role==='admin' || $role==='receptionist'): ?>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/appointments.php" class="nav-link <?= ($page=='appointments.php')?'active':'' ?>">
          <i class="bi bi-calendar-check me-2"></i> Appointments
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/clients.php" class="nav-link <?= ($page=='clients.php')?'active':'' ?>">
          <i class="bi bi-people me-2"></i> Clients
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/payments.php" class="nav-link <?= ($page=='payments.php')?'active':'' ?>">
          <i class="bi bi-credit-card me-2"></i> Payments
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/inbox.php" class="nav-link <?= ($page=='inbox.php')?'active':'' ?>">
          <i class="bi bi-inbox-fill me-2"></i> Inbox
          <?= $count>0 ? "<span class='badge bg-danger ms-2'>$count</span>":'' ?>
        </a>
      </li>
      <?php endif; ?>
      
      <?php if($role==='admin'): ?>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/services.php" class="nav-link <?= ($page=='services.php')?'active':'' ?>">
          <i class="bi bi-scissors me-2"></i> Services
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/staff.php" class="nav-link <?= ($page=='staff.php')?'active':'' ?>">
          <i class="bi bi-person-badge me-2"></i> Staff Management
        </a>
      </li>
      <li class="nav-item">
        <a  href="<?= BASE_URL ?>admin/inventory.php" class="nav-link <?= ($page=='inventory.php')?'active':'' ?>">
          <i class="bi bi-box-seam me-2"></i> Inventory
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/reports.php" class="nav-link <?= ($page=='reports.php')?'active':'' ?>">
          <i class="bi bi-bar-chart-line me-2"></i> Reports
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/performance.php" class="nav-link <?= ($page=='performance.php')?'active':'' ?>">
          <i class="bi bi-graph-up-arrow me-2"></i> Performance
        </a>
      </li>
      <?php endif; ?>
      
      <?php if($role==='stylist' || $role==='receptionist'): ?>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/appointments.php?id=<?= $id ?>" class="nav-link <?= ($page=='appointments.php')?'active':'' ?>">
          <i class="bi bi-calendar-event me-2"></i> My Appointments
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>admin/performance.php?id=<?= $id ?>" class="nav-link <?= ($page=='performance.php')?'active':'' ?>">
          <i class="bi bi-bar-chart-line me-2"></i> My Performance
        </a>
      </li>
      <?php endif; ?>
    </ul>

    <!-- FOOTER -->
    <div class="sidebar-footer px-2 pb-3">
      <a href="<?= BASE_URL ?>admin/profile.php" class="nav-link pb-2 <?= ($page=='profile.php')?'active':'' ?>">
        <i class="bi bi-person-circle me-2"></i>
        My Profile
      </a>
      <a href="<?= BASE_URL ?>auth/logout.php" class="nav-link text-danger">
        <i class="bi bi-box-arrow-right me-2"></i>
        Logout
      </a>
    </div>
  
  </aside>

  <!-- Sidebar wrapper start -->
