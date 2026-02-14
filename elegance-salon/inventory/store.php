<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

if(isset($_POST['save'])) {
    $item = $_POST['item_name'];
    $qty = $_POST['quantity'];
    $min = $_POST['min_level'];
    $category_id = $_POST['category_id'];
    $supplier = $_POST['supplier'];
    $cost = $_POST['cost'];

    $query = "INSERT INTO inventory 
    (item_name, category_id, quantity, min_level, supplier, cost)
    VALUES ('$item','$category_id','$qty','$min','$supplier','$cost')";

    if(mysqli_query($conn,$query)) {
        $_SESSION['success'] = "Item added successfully";
    } else {
        $_SESSION['error'] = "Something went wrong!: ". mysqli_error($conn);
    }
    header("Location: form.php");
    exit;
}

if(isset($_POST['update'])) {

    $product_id = $_POST['id'];
    $item = $_POST['item_name'];
    $qty = $_POST['quantity'];
    $min = $_POST['min_level'];
    $supplier = $_POST['supplier'];
    $cost = $_POST['cost'];

    $query = "UPDATE inventory SET
    (item_name, quantity, min_level, supplier, cost)
    VALUES ('$item','$qty','$min','$supplier','$cost') WHERE id='$product_id'";

    if(mysqli_query($conn,$query)) {
        $_SESSION['success'] = "item updated successfully";
    } else {
        $_SESSION['error'] = "Update failed!: " . mysqli_error($conn);
    }
    header("Location: form.php");
    exit;
}
?>