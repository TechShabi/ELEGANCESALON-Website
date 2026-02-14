<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

/* =========================
   SEARCH
========================= */
$where = [];

if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "name LIKE '%$search%'";
}

/* =========================
   SORT (SAFE)
========================= */
$allowedSort = ['name', 'status'];
$sort = isset($_GET['sort']) && in_array($_GET['sort'], $allowedSort)
    ? $_GET['sort']
    : 'name';

$orderBy = "ORDER BY $sort " . ($sort === 'name' ? "ASC" : "DESC");

/* =========================
   BUILD WHERE
========================= */
$whereSql = count($where) ? "WHERE " . implode(" AND ", $where) : "";

/* =========================
   MAIN QUERY
========================= */
$query = "SELECT * FROM categories $whereSql $orderBy";
$categories = mysqli_query($conn, $query);

/* =========================
   FETCH SINGLE CATEGORY (EDIT MODE)
========================= */
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$category = null;

if ($category_id) {
    $singleQuery = "SELECT * FROM categories WHERE id = $category_id LIMIT 1";
    $result = mysqli_query($conn, $singleQuery);
    if ($result) {
        $category = mysqli_fetch_assoc($result);
    }
}
?>
