<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"));
$orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"));
$users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"));
$messages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM contacts WHERE is_read = 0"));
?>

<div class="admin-dashboard">
    <h1>Admin Dashboard</h1>

    <div class="dashboard-cards">
        <div class="dashboard-card">
            <h3>Total Products</h3>
            <p><?php echo $products['total']; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Orders</h3>
            <p><?php echo $orders['total']; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Users</h3>
            <p><?php echo $users['total']; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Unread Messages</h3>
            <p><?php echo $messages['total']; ?></p>
        </div>
    </div>
    
    <div class="admin-links">
        <a href="admin_products.php">Manage Products</a>
        <a href="admin_orders.php">Manage Orders</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_messages.php">Messages</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>