<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['cart_id']) && isset($_POST['quantity'])){
    $cart_id = $_POST['cart_id'];
    $quantity = $_POST['quantity'];

    if($quantity > 0){
        $sql = "UPDATE cart_items SET quantity=$quantity WHERE cart_id=$cart_id";
        mysqli_query($conn, $sql);
    }
}

header("Location: cart.php");
exit;
?>