
<?php

session_start();

// Initialize an empty cart if one does not exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | Ecom Store</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>Ecom Store</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Shopping Cart</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>

</header>

<main>

    <h2>My Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>

    <p>Your shopping cart is empty.</p>

    <a href="products.php" class="back-products-btn">
        Continue Shopping
    </a>

<?php else: ?>

        <div class="product-grid">

            <?php foreach ($_SESSION['cart'] as $item): ?>

                <div class="product-card">

                    <img
                        src="<?php echo htmlspecialchars($item['image']); ?>"
                        alt="<?php echo htmlspecialchars($item['name']); ?>"
                        class="product-image"
                    >

                    <h3>
                        <?php echo htmlspecialchars($item['name']); ?>
                    </h3>

                    <p>
                        Price: ₦<?php echo number_format($item['price'], 2); ?>
                    </p>

                    <form action="update-cart.php" method="POST" class="cart-quantity-form">
    <input
        type="hidden"
        name="product_id"
        value="<?php echo array_search($item, $_SESSION['cart']); ?>"
    >

    <label>Quantity:</label>

    <input
        type="number"
        name="quantity"
        value="<?php echo $item['quantity']; ?>"
        min="1"
        required
    >

    <button type="submit" class="update-cart-btn">
    Update Cart
</button>

</form>

                    <p>
                        Subtotal: ₦<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </p>
<form action="remove-from-cart.php" method="POST">

    <input
        type="hidden"
        name="product_id"
        value="<?php echo array_search($item, $_SESSION['cart']); ?>"
    >

    <button type="submit" class="remove-cart-btn">
        Remove
    </button>

</form>
                </div>

                        <?php endforeach; ?>

        </div>

        <?php

        // Calculate the total cart amount
        $total = 0;

        foreach ($_SESSION['cart'] as $item) {

            $total += $item['price'] * $item['quantity'];

        }

        ?>

        <h2>
            Total Amount: ₦<?php echo number_format($total, 2); ?>
        </h2>
		<a href="checkout.php" class="checkout-btn">
    Proceed to Checkout
</a>
<form action="clear-cart.php" method="POST">

    <button type="submit" class="remove-cart-btn">
        Clear Cart
    </button>

</form>
    <?php endif; ?>

</main>

<footer>

    <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>

</footer>

</body>

</html>
