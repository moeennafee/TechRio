<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['add_product'])){

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    $category_id = $_POST['category_id'];
    $image_url = $_POST['image_url'];

    $sql = "INSERT INTO products(name, description, price, stock_quantity, image_url, category_id)
            VALUES('$name', '$description', '$price', '$stock', '$image_url', '$category_id')";

    mysqli_query($conn, $sql);

    header("Location: admin_products.php");
    exit;
}
?>

<div class="form-container">
    <form method="POST">
        <h2>Add New Product</h2>

        <input type="text" name="name" placeholder="Product Name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="number" name="stock_quantity" placeholder="Stock Quantity" required>
        <input type="text" name="image_url" placeholder="Image URL مثل assets/images/product.jpg">

        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php while($category = mysqli_fetch_assoc($categories)){ ?>
                <option value="<?php echo $category['category_id']; ?>">
                    <?php echo $category['name']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="add_product">
            Add Product
        </button>
    </form>
    <div class="admin-links">
        <a href="admin_products.php">Manage Products</a>
        <a href="admin_orders.php">Manage Orders</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_messages.php">Messages</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>