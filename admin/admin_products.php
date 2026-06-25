<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$sql = "SELECT * FROM products ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="admin-dashboard">

    <h1>Manage Products</h1>

    <a href="add_product.php" class="checkout-btn">
        Add New Product
    </a>

    <br><br>

    <table class="admin-table">

        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>

        <?php while($product = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?php echo $product['product_id']; ?></td>

            <td>
                <img src="../<?php echo $product['image_url']; ?>" width="70">
            </td>

            <td><?php echo $product['name']; ?></td>

            <td>$<?php echo $product['price']; ?></td>

            <td><?php echo $product['stock_quantity']; ?></td>

            <td>

                <a href="edit_product.php?id=<?php echo $product['product_id']; ?>"
                 class="edit-btn">
                 Edit
                </a>

                <a href="delete_product.php?id=<?php echo $product['product_id']; ?>"
                onclick="return confirm('Delete Product?')">
                    Delete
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