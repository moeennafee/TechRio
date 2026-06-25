<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $update = "UPDATE orders SET status='$status' WHERE order_id=$order_id";
    mysqli_query($conn, $update);

    header("Location: admin_orders.php");
    exit;
}

$sql = "SELECT orders.*, users.full_name 
        FROM orders
        JOIN users ON orders.user_id = users.user_id
        ORDER BY orders.order_date DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="admin-dashboard">

    <h1>Manage Orders</h1>

    <table class="admin-table">
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Total</th>
            <th>Status</th>
            <th>Update</th>
            <th>Details</th>
        </tr>

        <?php while($order = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $order['order_id']; ?></td>
            <td><?php echo $order['full_name']; ?></td>
            <td><?php echo $order['order_date']; ?></td>
            <td>$<?php echo $order['total_amount']; ?></td>

            <td>
                <form method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">

                    <select name="status">
                        <option value="pending" <?php if($order['status']=='pending') echo 'selected'; ?>>pending</option>
                        <option value="paid" <?php if($order['status']=='paid') echo 'selected'; ?>>paid</option>
                        <option value="shipped" <?php if($order['status']=='shipped') echo 'selected'; ?>>shipped</option>
                        <option value="delivered" <?php if($order['status']=='delivered') echo 'selected'; ?>>delivered</option>
                        <option value="cancelled" <?php if($order['status']=='cancelled') echo 'selected'; ?>>cancelled</option>
                    </select>
            </td>

            <td>
                    <button type="submit" name="update_status">
                        Update
                    </button>
                </form>
            </td>
            <td>
                 <a href="admin_order_details.php?id=<?php echo $order['order_id']; ?>" class="details-btn">
                  View Details
                 </a>
            </td>
        </tr>
        <?php } ?>

    </table>
    <div class="admin-links">
        <a href="admin_products.php">Manage Products</a>
        <a href="admin_orders.php">Manage Orders</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_messages.php">Messages</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>