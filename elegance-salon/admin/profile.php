<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile Form</title>

  <!-- Bootstrap 5 -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
  <?php
  include_once('../config/config.php');
  include_once('../config/database.php');
  
  // Current user info
  $id = $_SESSION['user_id'];
  $role    = $_SESSION['role'] ?? '';
  
  // Fetch user data
  $userQuery = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
  $user = mysqli_fetch_assoc($userQuery);
  
  // Fetch stylist profile if stylist
  $profile = null;
  if ($role == 'stylist') {
      $query = mysqli_query($conn, "SELECT * FROM staff_profiles WHERE user_id = $id");
      $profile = mysqli_fetch_assoc($query);
  }
  
  // Check if stylist AND profile not completed
  $show_sidebar = true; // by default show sidebar
  if ($role == 'stylist' && (!$profile || $profile['profile_completed'] == 0)) {
      $show_sidebar = false; // hide sidebar/topbar
  }
  
  // Include topbar/sidebar ONLY if allowed
  if ($show_sidebar) {
      include('../includes/topbar-admin.php');
      include('../includes/sidebar-admin.php');
  }
  
  // Include list.php if needed
  include_once('../profile/list.php');
  ?>
  
  <div class="container px-4 py-4">
  
    <?php if($role == 'stylist' && (!$profile || $profile['profile_completed'] == 0)): ?>
      <!-- Stylist profile incomplete: show ONLY form page -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h3 class="fw-bold mb-1">My Profile</h3>
          <p class="text-muted mb-0">Manage your personal and professional information</p>
        </div>
        <span class="badge bg-success px-3 py-2">Active</span>
      </div>
  
      <div class="row">
        <!-- PROFILE FORM ONLY -->
        <div class="col-12">
          <div class="card">
            <div class="card-body p-4">
      
              <h5 class="fw-bold mb-4"><i class="bi bi-pencil-square me-2"></i>Edit Profile</h5>
      
              <!-- ERROR & SUCCESS -->
              <?php if(isset($_SESSION['error'])): ?>        
                <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
                  <i class="bi bi-exclamation-triangle me-2"></i><?= $_SESSION['error'] ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php unset($_SESSION['error']); endif; ?>
              
              <?php if(isset($_SESSION['success'])): ?>      
                <div class="alert alert-success alert-dismissible fade show" id="flashMessage">
                  <i class="bi bi-check-circle me-2"></i><?= $_SESSION['success']; ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php unset($_SESSION['success']); endif; ?>
              
              <form id="profileForm" method="POST" action="<?= BASE_URL ?>profile/save.php" enctype="multipart/form-data">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" type="text" name="name" value="<?= $user['name'] ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input class="form-control" type="text" name="phone" value="<?= $user['phone'] ?? '' ?>" required>
                  </div>
                </div>
              
                <div class="mb-3">
                  <label class="form-label">Email Address</label>
                  <input class="form-control" type="email" name="email" value="<?= $user['email'] ?>" required>
                </div>
              
                <hr class="my-4">
                <h6 class="fw-bold mb-3">Professional Details</h6>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label class="form-label">Experience (Years)</label>
                    <input class="form-control" type="number" name="experience" value="<?= $profile['experience'] ?? '' ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Bio</label>
                    <textarea class="form-control" rows="3" name="bio" required><?= $profile['bio'] ?? '' ?></textarea>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Extra Skills (Optional)</label>
                  <div class="d-flex flex-wrap gap-3">
                    <?php while($s = mysqli_fetch_assoc($skills)): ?>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skills[]" value="<?= $s['id'] ?>"
                          <?= in_array($s['id'], explode(',', $profile['extra_skills'] ?? '')) ? 'checked' : '' ?>>
                        <label class="form-check-label"><?= $s['service_name'] ?></label>
                      </div>
                    <?php endwhile; ?>
                  </div>
                </div>
                    
                <div class="d-grid mt-4">
                  <button name="save" class="btn btn-primary-brand px-4">
                    <i class="bi bi-save me-1"></i> Save Changes
                  </button>
                </div>
              </form>
                    
            </div>
          </div>
        </div>
      </div>
    <?php else: ?>
      <!-- Normal page layout for other users / completed stylists -->
      <!-- Your original code including sidebar/topbar remains here -->
      <div class="container px-4 py-4">
      
       <div class="d-flex justify-content-between align-items-center mb-4">
         <div>
           <h3 class="fw-bold mb-1">My Profile</h3>
           <p class="text-muted mb-0">Manage your personal and professional information</p>
         </div>
         <span class="badge bg-success px-3 py-2">Active</span>
       </div>
      
       <div class="row">
         <!-- LEFT: PROFILE CARD -->
         <div class="col-lg-4 mb-4">
           <div class="card text-center">
             <div class="card-body">
               <div class="position-relative d-inline-block mb-3">
                 <img src="../assets/images/staff/<?= $profile['profile_image'] ?? 'default.png' ?>"
                      class="rounded-circle border"
                      width="130" height="130">
                 <label class="position-absolute bottom-0 end-0 btn-primary-brand text-white rounded-circle px-2 py-1"
                        style="cursor:pointer;">
                   <i class="bi bi-camera">
                     <input type="file" name="image" form="profileForm" hidden>
                   </i>
                 </label>
               </div>
               <h5 class="fw-bold mb-1"><?= $user['name'] ?></h5>
               <span class="badge bg-secondary text-uppercase"><?= $user['role'] ?></span>
               <hr>
               <div class="text-start small">
                 <p class="mb-2"><strong>Email:</strong> <?= $user['email'] ?></p>
                 <p class="mb-0"><strong>Joined:</strong> <?= explode(' ', $user['created_at'])[0] ?></p>
               </div>
             </div>
           </div>
         </div>
      
         <!-- RIGHT: PROFILE FORM -->
         <div class="col-lg-8">
           <div class="card">
             <div class="card-body p-4">
      
               <h5 class="fw-bold mb-4"><i class="bi bi-pencil-square me-2"></i>Edit Profile</h5>
      
               <!-- ERROR & SUCCESS -->
               <?php if(isset($_SESSION['error'])): ?>        
                 <div class="alert alert-danger alert-dismissible fade show" id="flashMessage">
                   <i class="bi bi-exclamation-triangle me-2"></i><?= $_SESSION['error'] ?>
                   <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                 </div>
               <?php unset($_SESSION['error']); endif; ?>
              
               <?php if(isset($_SESSION['success'])): ?>      
                 <div class="alert alert-success alert-dismissible fade show" id="flashMessage">
                   <i class="bi bi-check-circle me-2"></i><?= $_SESSION['success']; ?>
                   <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                 </div>
               <?php unset($_SESSION['success']); endif; ?>
              
               <form id="profileForm" method="POST" action="<?= BASE_URL ?>profile/save.php" enctype="multipart/form-data">
                 <div class="row mb-3">
                   <div class="col-md-6">
                     <label class="form-label">Full Name</label>
                     <input class="form-control" type="text" name="name" value="<?= $user['name'] ?>" required>
                   </div>
                   <div class="col-md-6">
                     <label class="form-label">Phone</label>
                     <input class="form-control" type="text" name="phone" value="<?= $user['phone'] ?? '' ?>" required>
                   </div>
                 </div>
              
                 <div class="mb-3">
                   <label class="form-label">Email Address</label>
                   <input class="form-control" type="email" name="email" value="<?= $user['email'] ?>" required>
                 </div>
              
                 <?php if($role == 'stylist'): ?>
                   <hr class="my-4">
                   <h6 class="fw-bold mb-3">Professional Details</h6>
                   <div class="row mb-3">
                     <div class="col-md-6">
                       <label class="form-label">Experience (Years)</label>
                       <input class="form-control" type="number" name="experience" value="<?= $profile['experience'] ?? '' ?>" required>
                     </div>
                     <div class="col-md-6">
                       <label class="form-label">Bio</label>
                       <textarea class="form-control" rows="3" name="bio" required><?= $profile['bio'] ?? '' ?></textarea>
                     </div>
                   </div>
                   <div class="mb-3">
                     <label class="form-label">Extra Skills (Optional)</label>
                     <div class="d-flex flex-wrap gap-3">
                       <?php while($s = mysqli_fetch_assoc($skills)): ?>
                         <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="skills[]" value="<?= $s['id'] ?>"
                             <?= in_array($s['id'], explode(',', $profile['extra_skills'] ?? '')) ? 'checked' : '' ?>>
                           <label class="form-check-label"><?= $s['service_name'] ?></label>
                         </div>
                       <?php endwhile; ?>
                     </div>
                   </div>
                 <?php endif; ?>
                      
                 <div class="d-grid mt-4">
                   <button name="save" class="btn btn-primary-brand px-4">
                     <i class="bi bi-save me-1"></i> Save Changes
                   </button>
                 </div>
               </form>
                      
             </div>
           </div>
         </div>
       </div>
      </div>
    
    <?php endif; ?>
  </div>
  
  <?php
  if ($show_sidebar) {
      include('../includes/footer-admin.php');
  }
  ?>
  
    
  <!-- ================= ADMIN FOOTER (SCRIPTS ONLY) ================= -->

  <!-- Bootstrap JS -->
  <script src="../assets/js/bootstrap.bundle.min.js"></script>

  <!-- Admin Custom JS -->
  <script src="../assets/js/main.js"></script>
</body>
</html>

