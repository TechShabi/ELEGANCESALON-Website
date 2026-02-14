<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

$id   = $_SESSION['user_id'];
$role = $_SESSION['role'];

function uploadProfileImage($file, $userId){
    if($file['error']!==0) return '';
    $allowed=['jpg','jpeg','png','webp'];
    $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    if(!in_array($ext,$allowed)) return '';
    $imageName='user_'.$userId.'_'.time().'.'.$ext;
    $path="../assets/images/staff/".$imageName;
    if(move_uploaded_file($file['tmp_name'],$path)) return $imageName;
    return '';
}

if(isset($_FILES['profile_image']) && !isset($_POST['save'])){
    $image=uploadProfileImage($_FILES['profile_image'],$id);
    if($image) mysqli_query($conn,"UPDATE staff_profiles SET profile_image='$image' WHERE user_id='$id'");
    $_SESSION['success']=$image ? "Profile image updated successfully":"Invalid image file";
    header("Location:".$_SERVER['HTTP_REFERER']); exit;
}

if(isset($_POST['save'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $bio   = $_POST['bio'] ?? '';
    $exp   = $_POST['experience'] ?? 0;
    $skills= isset($_POST['skills']) ? implode(',', $_POST['skills']) : '';

    $image='';
    if(!empty($_FILES['image']['name'])) $image=uploadProfileImage($_FILES['image'],$id);

    mysqli_query($conn,"UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id='$id'");

    $check=mysqli_query($conn,"SELECT id FROM staff_profiles WHERE user_id='$id'");
    if(mysqli_num_rows($check)==0){
        mysqli_query($conn,"INSERT INTO staff_profiles
            (user_id,bio,experience,extra_skills,profile_image,profile_completed)
            VALUES ('$id','$bio','$exp','$skills','$image',1)");
    } else {
        mysqli_query($conn,"UPDATE staff_profiles SET
            bio='$bio',
            experience='$exp',
            extra_skills='$skills'
            ".($image?", profile_image='$image'":"").",
            profile_completed=1
            WHERE user_id='$id'");
    }

    $_SESSION['success']="Profile saved successfully";

    // save.php ke end me bas:
    header("Location: ../admin/profile.php"); // ya ek generic dashboard redirect
    exit;

}
