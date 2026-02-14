<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if(isset($_POST['save'])) {
    $name = $_POST['category_name'];

    $query = mysqli_query($conn, "SELECT id,name FROM categories WHERE name='$name'");
    if(mysqli_fetch_assoc($query) > 0) {
        $_SESSION['name_error'] = "This category name already exists!";
        header("Location: form.php");
        exit;
    }
    
    $query = "INSERT INTO categories (name)
            VALUES ('$name')";

    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Added successfully";
  
    } else {
        $_SESSION['error'] = "Error adding category: " . mysqli_error($conn);
        
    }

    header("Location: form.php");
    exit;
}

if(isset($_POST['update'])) {
    $id = $_POST['category_id'];
    $name = $_POST['category_name'];

    $query = mysqli_query($conn, "SELECT id,name FROM categories WHERE name='$name'");
    if(mysqli_fetch_assoc($query) > 0) {
        $_SESSION['name_error'] = "This category name already exists!";
        header("Location: form.php");
        exit;
    }
    
    $query = "UPDATE categories SET name='$name' WHERE id='$id'";

    print($name);

    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Updated successfully";
  
    } else {
        $_SESSION['error'] = "Failed to update category: " . mysqli_error($conn);
        
    }

    header("Location: form.php");
    exit;
}
?>


