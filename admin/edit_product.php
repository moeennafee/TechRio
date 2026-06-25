<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: admin_products.php");
    exit;
}

$id = $_GET['id'];

$product_query = "SELECT * FROM products WHERE product_id = $id";
$product_result = mysqli_query($conn, $product_query);
$product = mysqli_fetch_assoc($product_result);

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['update_product'])){

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    $category_id = $_POST['category_id'];
    $image_url = $_POST['image_url'];

    $sql = "UPDATE products SET 
            name='$name',
            description='$description',
            price='$price',
            stock_quantity='$stock',
            image_url='$image_url',
            category_id='$category_id'
            WHERE product_id=$id";

    mysqli_query($conn, $sql);

    header("Location: admin_products.php");
    exit;
}
?>

<div class="form-container">
    <form method="POST">
        <h2>Edit Product</h2>

        <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
        <textarea name="description"><?php echo $product['description']; ?></textarea>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
        <input type="number" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" required>
        <input type="text" name="image_url" value="<?php echo $product['image_url']; ?>">

        <select name="category_id" required>
            <?php while($category = mysqli_fetch_assoc($categories)){ ?>
                <option value="<?php echo $category['category_id']; ?>"
                    <?php if($category['category_id'] == $product['category_id']) echo 'selected'; ?>>
                    <?php echo $category['name']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="update_product">
            Update Product
        </button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>