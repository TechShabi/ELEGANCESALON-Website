<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

/* =========================
   SEARCH & SORT
========================= */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sort   = isset($_GET['sort']) ? $_GET['sort'] : 'name';

// Allowed sort fields
$allowedSort = ['name', 'category', 'quantity'];
if(!in_array($sort, $allowedSort)) $sort = 'name';

// WHERE clause
$where = '';
if($search) {
    $where = "WHERE inventory.item_name LIKE '%$search%'
            OR c.name LIKE '%$search%'
            OR inventory.supplier LIKE '%$search%'";
}

// ORDER BY clause
$orderBy = "ORDER BY ";
switch($sort){
    case 'category': $orderBy .= "c.name ASC"; break;
    case 'quantity': $orderBy .= "inventory.quantity DESC"; break;
    default: $orderBy .= "inventory.item_name ASC"; break;
}

/* =========================
   MAIN QUERY
========================= */
$result = mysqli_query($conn,
    "SELECT inventory.*, c.name AS category_name
     FROM inventory
     JOIN categories c ON inventory.category_id = c.id
     $where
     $orderBy"
);

/* =========================
   SINGLE PRODUCT FETCH (EDIT MODE)
========================= */
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$product = null;
$category_name = null;

if($product_id){
    $res = mysqli_query($conn, "SELECT * FROM inventory WHERE id=$product_id LIMIT 1");
    if($res) $product = mysqli_fetch_assoc($res);

    $category_id = $product['category_id'];
    $category = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id,name FROM categories WHERE id=$category_id LIMIT 1"));
    if($category) $category_name = $category['name'];
}

/* =========================
   CATEGORY LIST FOR FORM
========================= */
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");


?>
