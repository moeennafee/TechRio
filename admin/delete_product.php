<?php
include '../includes/config.php';

session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM products WHERE product_id = $id";
    mysqli_query($conn, $sql);
}

header("Location: admin_products.php");
exit;
?>