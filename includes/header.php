<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <title>TechRio website</title>

    <link rel="stylesheet" href="/ecommerce_project/assets/css/style.css">
</head>

<body>

<header>

    <nav class="navbar">

        <div class="logo">
            <h2>TechRio⚡</h2>
        </div>
        <div class="menu-toggle" onclick="toggleMenu()">
        ☰
        </div>

        <ul class="nav-links" id="navLinks">
            
            <li><a href="/ecommerce_project/index.php">Home</a></li>
            <li><a href="/ecommerce_project/products.php">Products</a></li>
            <li><a href="/ecommerce_project/cart.php">Cart</a></li>
            <li><a href="/ecommerce_project/contact.php">Contact</a></li>

            <?php if(isset($_SESSION['user_id'])) { ?>

                <li><a href="/ecommerce_project/profile.php">Profile</a></li>
                <li><a href="/ecommerce_project/order_history.php">Order History</a></li>
                <li><a href="/ecommerce_project/logout.php">Logout</a></li>

            <?php } else { ?>

                <li><a href="/ecommerce_project/login.php">Login</a></li>
                <li><a href="/ecommerce_project/register.php">Register</a></li>

            <?php } ?>

        </ul>

    </nav>

</header>