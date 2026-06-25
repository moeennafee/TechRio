<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_GET['cart_id'])){
    $cart_id = $_GET['cart_id'];

    $sql = "DELETE FROM cart_items WHERE cart_id=$cart_id";
    mysqli_query($conn, $sql);
}

header("Location: cart.php");
exit;
?>