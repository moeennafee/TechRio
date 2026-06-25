<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_GET['id'])){
    header("Location: products.php");
    exit;
}

$product_id = $_GET['id'];

$sql = "SELECT products.*, categories.name AS category_name
        FROM products
        LEFT JOIN categories ON products.category_id = categories.category_id
        WHERE products.product_id = $product_id";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    echo "<h2 style='text-align:center; padding:50px;'>Product not found.</h2>";
    include 'includes/footer.php';
    exit;
}

$product = mysqli_fetch_assoc($result);
?>

<div class="product-detail-page">
    <div class="product-detail-card">
        <div class="product-detail-image">
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <div class="product-detail-info">
            <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
            <h2 class="product-price">$<?php echo htmlspecialchars($product['price']); ?></h2>

            <p class="product-stock">
                Available Stock:
                <strong><?php echo htmlspecialchars($product['stock_quantity']); ?></strong>
            </p>

            <form action="add_to_cart.php" method="POST" class="detail-cart-form">
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                <label>Quantity</label>
                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" required>
                <button type="submit">Add To Cart</button>
            </form>

            <a href="products.php" class="back-products-btn">Back To Products</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>