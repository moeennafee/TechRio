<?php
include 'includes/config.php';

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$user_query = "SELECT * FROM users WHERE user_id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

$cart_query = "SELECT cart_items.*, products.price
               FROM cart_items
               JOIN products ON cart_items.product_id = products.product_id
               WHERE cart_items.user_id = $user_id";

$cart_result = mysqli_query($conn, $cart_query);

$total = 0;

while($item = mysqli_fetch_assoc($cart_result)){
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
}

$order_sql = "INSERT INTO orders(user_id, total_amount, shipping_address)
              VALUES($user_id, $total, '{$user['address']}')";

mysqli_query($conn, $order_sql);

$order_id = mysqli_insert_id($conn);

$cart_result = mysqli_query($conn, $cart_query);

while($item = mysqli_fetch_assoc($cart_result)){

    $product_id = $item['product_id'];
    $quantity = $item['quantity'];
    $unit_price = $item['price'];

    $order_item_sql = "INSERT INTO order_items(order_id, product_id, quantity, unit_price)
                       VALUES($order_id, $product_id, $quantity, $unit_price)";

    mysqli_query($conn, $order_item_sql);
}

$delete_cart = "DELETE FROM cart_items WHERE user_id = $user_id";

mysqli_query($conn, $delete_cart);

header("Location: order_success.php");
exit;
?>