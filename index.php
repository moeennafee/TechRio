<?php
include 'includes/config.php';
include 'includes/header.php';

$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 6";
$result = mysqli_query($conn, $sql);
?>

<section class="hero">
    <div class="hero-content">
        <div class="hero-text">
            <h1>Welcome To TechRio</h1>
            <p>Your Digital Shopping Destination</p>

            <form action="products.php" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search products...">
                <button type="submit">Search</button>
            </form>
            <br>
            <a href="products.php" class="shop-btn">Shop Now</a>
        </div>
    </div>
</section>

<section class="featured-products">
    <h2>Featured Products</h2>

    <div class="products-container">
        <?php while($product = mysqli_fetch_assoc($result)) { ?>
            <div class="product-card">
                <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>">
                <h3><?php echo $product['name']; ?></h3>
                <p>$<?php echo $product['price']; ?></p>

                
                
                <br>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit">Add To Cart</button>
                </form>
                <br>
                <a href="product_detail.php?id=<?php echo $product['product_id']; ?>" class="details-btn">View Details</a>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>