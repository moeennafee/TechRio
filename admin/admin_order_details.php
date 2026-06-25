<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: admin_orders.php");
    exit;
}

$order_id = $_GET['id'];

$order_sql = "SELECT orders.*, users.full_name, users.email
              FROM orders
              JOIN users ON orders.user_id = users.user_id
              WHERE orders.order_id = $order_id";

$order_result = mysqli_query($conn, $order_sql);

if(mysqli_num_rows($order_result) == 0){
    echo "<h2 style='text-align:center; padding:50px;'>Order not found.</h2>";
    include '../includes/footer.php';
    exit;
}

$order = mysqli_fetch_assoc($order_result);

$items_sql = "SELECT order_items.*, products.name, products.image_url
              FROM order_items
              JOIN products ON order_items.product_id = products.product_id
              WHERE order_items.order_id = $order_id";

$items_result = mysqli_query($conn, $items_sql);
?>

<div class="admin-dashboard">
    <h1>Admin Order Details #<?php echo $order['order_id']; ?></h1>

    <div class="order-summary-card">
        <p><strong>Customer:</strong> <?php echo $order['full_name']; ?></p>
        <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
        <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
        <p><strong>Status:</strong> <?php echo $order['status']; ?></p>
        <p><strong>Total:</strong> $<?php echo $order['total_amount']; ?></p>
        <p><strong>Shipping Address:</strong> <?php echo $order['shipping_address']; ?></p>
    </div>

    <table class="admin-table">
        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Subtotal</th>
        </tr>

        <?php while($item = mysqli_fetch_assoc($items_result)){ ?>
        <tr>
            <td>
                <img src="../<?php echo $item['image_url']; ?>">
            </td>
            <td><?php echo $item['name']; ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td>$<?php echo $item['unit_price']; ?></td>
            <td>$<?php echo $item['quantity'] * $item['unit_price']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>

    <a href="admin_orders.php" class="details-btn">Back To Orders</a>
</div>

<?php include '../includes/footer.php'; ?>