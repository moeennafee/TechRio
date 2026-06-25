<?php
include 'includes/config.php';
include 'includes/header.php';

$where = "WHERE 1";

if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = $_GET['search'];
    $where .= " AND products.name LIKE '%$search%'";
}

if(isset($_GET['category_id']) && $_GET['category_id'] != ""){
    $category_id = $_GET['category_id'];
    $where .= " AND products.category_id = $category_id";
}

$order = "ORDER BY products.created_at DESC";

if(isset($_GET['sort'])){
    if($_GET['sort'] == "price_low"){
        $order = "ORDER BY products.price ASC";
    } elseif($_GET['sort'] == "price_high"){
        $order = "ORDER BY products.price DESC";
    }
}

$sql = "SELECT products.*, categories.name AS category_name
        FROM products
        LEFT JOIN categories ON products.category_id = categories.category_id
        $where
        $order";

$result = mysqli_query($conn, $sql);
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<section class="page-title">
    <h1>All Products</h1>
</section>

<form method="GET" class="filter-form">
    <input type="text" name="search" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

    <select name="category_id">
        <option value="">All Categories</option>

        <?php while($category = mysqli_fetch_assoc($categories)){ ?>
            <option value="<?php echo $category['category_id']; ?>" <?php if(isset($_GET['category_id']) && $_GET['category_id'] == $category['category_id']) echo 'selected'; ?>>
                <?php echo $category['name']; ?>
            </option>
        <?php } ?>

    </select>

    <select name="sort">
        <option value="">Default Sort</option>

        <option value="price_low" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'price_low') echo 'selected'; ?>>
            Price: Low to High
        </option>

        <option value="price_high" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'price_high') echo 'selected'; ?>>
            Price: High to Low
        </option>
    </select>

    <button type="submit">Apply</button>
</form>

<section class="featured-products">
    <div class="products-container">

        <?php while($product = mysqli_fetch_assoc($result)) { ?>
            <div class="product-card">

                <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>">

                <h3><?php echo $product['name']; ?></h3>

                <p>$<?php echo $product['price']; ?></p>

                <small>Category: <?php echo $product['category_name']; ?></small>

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