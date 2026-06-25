<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT cart_items.*, products.name, products.price, products.image_url
        FROM cart_items
        JOIN products ON cart_items.product_id = products.product_id
        WHERE cart_items.user_id = $user_id";

$result = mysqli_query($conn, $sql);

$total = 0;
?>

<div class="cart-container">

    <h1>Shopping Cart</h1>

    <?php if(mysqli_num_rows($result) == 0) { ?>
        <p style="text-align:center;">Your cart is empty.</p>
    <?php } ?>

    <?php while($item = mysqli_fetch_assoc($result)) {
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
    ?>

<table class="cart-table">
    <tr>
        <th>Image</th>
        <th>Product</th>
        <th>Price</th>
        <th>Subtotal</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

    <tr>
        <td>
            <img src="<?php echo $item['image_url']; ?>" width="100">
        </td>

        <td>
            <?php echo $item['name']; ?>
        </td>

        <td>
            $<?php echo $item['price']; ?>
        </td>

        <td>
            $<?php echo $subtotal; ?>
        </td>

        <td>
            <form action="update_cart.php" method="POST">
                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
                <button type="submit">Update</button>
            </form>
        </td>

        <td>
            <a href="remove_from_cart.php?cart_id=<?php echo $item['cart_id']; ?>" class="remove-btn">
                Remove
            </a>
        </td>
    </tr>

</table>

    <?php } ?>

    <h2>Total: $<?php echo $total; ?></h2>

    <?php if($total > 0) { ?>
        <a href="checkout.php" class="checkout-btn">Proceed To Checkout</a>
    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>