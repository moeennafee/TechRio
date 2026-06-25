<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders
        WHERE user_id = $user_id
        ORDER BY order_date DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="cart-container">
    <h1>Order History</h1>

    <?php if(mysqli_num_rows($result) == 0){ ?>
        <p style="text-align:center;">No Orders Found.</p>
    <?php } ?>

<table class="orders-table">
    <tr>
        <th>Order ID</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
        <th>Address</th>
        <th>Details</th>
    </tr>

    <?php while($order = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td>#<?php echo $order['order_id']; ?></td>
            <td>$<?php echo $order['total_amount']; ?></td>
            <td><?php echo $order['status']; ?></td>
            <td><?php echo $order['order_date']; ?></td>
            <td><?php echo $order['shipping_address']; ?></td>
            <td>
                <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="details-btn">
                    View Details
                </a>
            </td>
        </tr>
    <?php } ?>

</table>
</div>

<?php include 'includes/footer.php'; ?>