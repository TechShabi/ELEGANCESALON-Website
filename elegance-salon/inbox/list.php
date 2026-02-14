<?php
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/auth.php");

/* ================= SEARCH ================= */
$search = "";
$where = "";

if(isset($_GET['search']) && $_GET['search'] != ''){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE name LIKE '%$search%' 
              OR subject LIKE '%$search%' 
              OR email LIKE '%$search%'";
}

/* ================= SORT ================= */
$order = "ORDER BY is_seen ASC, created_at DESC"; // default: unseen first, then latest

if(isset($_GET['sort'])){
    if($_GET['sort'] === 'sender'){
        $order = "ORDER BY name ASC";
    } elseif($_GET['sort'] === 'date'){
        $order = "ORDER BY created_at DESC";
    }
}

/* ================= MAIN QUERY ================= */
$msgs = mysqli_query($conn, "SELECT * FROM messages $where $order");

/* ================= UNREAD COUNT ================= */
$count_res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM messages WHERE is_seen=0");
$count = 0;
if($count_res){
    $count = mysqli_fetch_assoc($count_res)['c'];
}

/* ================= GET EMAIL FOR REPLY ================= */
$msg = null;
if(isset($_GET['id'])) {
    $msg_id = (int) $_GET['id'];
    $res = mysqli_query($conn,"SELECT email FROM messages WHERE id=$msg_id LIMIT 1");
    if($res) $msg = mysqli_fetch_assoc($res);
}
?>
