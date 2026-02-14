<?php
include_once('../config/config.php');
include_once('../config/database.php');
include_once("../includes/auth.php");

// ===================== ADD NEW SERVICE =====================
if(isset($_POST['save'])){
    $name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);

    // IMAGE UPLOAD
    $imagePath = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $fileTmp  = $_FILES['image']['tmp_name'];
        $fileName = time().'_'.$_FILES['image']['name'];
        $fileDir  = "../assets/images/services/";
        if(!is_dir($fileDir)) mkdir($fileDir, 0755, true);
        if(move_uploaded_file($fileTmp, $fileDir.$fileName)){
            $imagePath = "assets/images/services/".$fileName;
        } else {
            $_SESSION['error'] = "Image upload failed!";
            header("Location: form.php");
            exit();
        }
    }

    // DUPLICATE CHECK
    $check = mysqli_query($conn, "SELECT * FROM services WHERE service_name='$name'");
    if(mysqli_num_rows($check) > 0){
        $_SESSION['name_error'] = "Service already exists!";
        header("Location: form.php");
        exit();
    }

    // INSERT
    $query = "INSERT INTO services (service_name, price, duration, service_image) 
              VALUES ('$name', '$price', '$duration', '$imagePath')";
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Added successfully";
    } else {
        $_SESSION['error'] = "Failed to add service: ".mysqli_error($conn);
    }

    header("Location: form.php");
    exit();
}

// ===================== UPDATE EXISTING SERVICE =====================
if(isset($_POST['update'])){
    $service_id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);

    // IMAGE UPLOAD (optional)
    $imagePath = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $fileTmp  = $_FILES['image']['tmp_name'];
        $fileName = time().'_'.$_FILES['image']['name'];
        $fileDir  = "../assets/images/services/";
        if(!is_dir($fileDir)) mkdir($fileDir, 0755, true);
        if(move_uploaded_file($fileTmp, $fileDir.$fileName)){
            $imagePath = "assets/images/services/".$fileName;
        } else {
            $_SESSION['error'] = "Image upload failed!";
            header("Location: form.php?id=$service_id");
            exit();
        }
    }

    // DUPLICATE CHECK
    $check = mysqli_query($conn, "SELECT * FROM services WHERE service_name='$name' AND id != '$service_id'");
    if(mysqli_num_rows($check) > 0){
        $_SESSION['name_error'] = "Service already exists!";
        header("Location: form.php?id=$service_id");
        exit();
    }

    // UPDATE
    $updateQuery = "UPDATE services SET service_name='$name', price='$price', duration='$duration'";
    if($imagePath) $updateQuery .= ", service_image='$imagePath'";
    $updateQuery .= " WHERE id='$service_id'";

    if(mysqli_query($conn, $updateQuery)){
        $_SESSION['success'] = "Updated successfully";
    } else {
        $_SESSION['error'] = "Failed to update service: ".mysqli_error($conn);
    }

    header("Location: form.php?id=$service_id");
    exit();
}
