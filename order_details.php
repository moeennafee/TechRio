<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: order_history.php");
    exit;
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$order_sql = "SELECT * FROM orders
              WHERE order_id=$order_id AND user_id=$user_id";

$order_result = mysqli_query($conn, $order_sql);

if(mysqli_num_rows($order_result) == 0){
    echo "<h2 style='text-align:center; padding:50px;'>Order not found.</h2>";
    include 'includes/footer.php';
    exit;
}

$order = mysqli_fetch_assoc($order_result);

$items_sql = "SELECT order_items.*, products.name, products.image_url
              FROM order_items
              JOIN products ON order_items.product_id = products.product_id
              WHERE order_items.order_id = $order_id";

$items_result = mysqli_query($conn, $items_sql);
?>

<div class="cart-container">
    <br>

    <div class="grid-details">
    <?php while($item = mysqli_fetch_assoc($items_result)){ ?>

            <div class="product-card">

               <img src="<?php echo $item['image_url']; ?>">

                <h3><?php echo $item['name']; ?></h3>

                <p>Quantity: <?php echo $item['quantity']; ?></p>

                <p>Unit Price: $<?php echo $item['unit_price']; ?></p>

                <p>Subtotal: $<?php echo $item['quantity'] * $item['unit_price']; ?></p>

                <br>    
                
            </div>
            <?php } ?>
        </div>

    <a href="order_history.php" class="details-btn">Back To Orders</a>
</div>

<?php include 'includes/footer.php'; ?>