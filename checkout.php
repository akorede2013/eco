

<?php

session_start();

// Check whether the customer is logged in
if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}

require_once "config/database.php";

// Check whether the shopping cart is empty
if (empty($_SESSION['cart'])) {

    header("Location: cart.php");
    exit;

}

// Retrieve the customer's saved delivery address
$sql = "SELECT address FROM users WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    'id' => $_SESSION['user_id']
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Store the customer's delivery address
$delivery_address = $user ? $user['address'] : '';

// Calculate the total amount
$total = 0;

foreach ($_SESSION['cart'] as $item) {

    $total += $item['price'] * $item['quantity'];

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | Ecom Store</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <header>

        <h1>Ecom Store</h1>

       
<nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="cart.php">Shopping Cart</a>

    <?php if (isset($_SESSION['user_id'])): ?>

        <span class="welcome-message">
            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
        </span>

        <a href="logout.php">Logout</a>

    <?php else: ?>

        <a href="login.php">Login</a>
        <a href="register.php">Register</a>

    <?php endif; ?>

</nav>

    </header>

    
<main>

    <h2>Checkout</h2>

    <h3>Order Summary</h3>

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

                <p>
                    Quantity: <?php echo $item['quantity']; ?>
                </p>

                <p>
                    Subtotal: ₦<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>

    <h2>
        Total Amount: ₦<?php echo number_format($total, 2); ?>
    </h2>

<h3>Delivery Information</h3>

<form action="place-order.php" method="POST">

    <label for="delivery_address">Delivery Address:</label>

    <textarea
    name="delivery_address"
    id="delivery_address"
    rows="5"
    required
    placeholder="Enter your complete delivery address"
><?php echo htmlspecialchars($delivery_address); ?></textarea>

    <br><br>

    <button type="submit" class="checkout-btn">
    Confirm Order
</button>

</form>

</main>


    <footer>

        <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>

    </footer>

</body>

</html>
