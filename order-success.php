
<?php

session_start();

// Check whether an order was successfully placed
if (!isset($_SESSION['order_id'])) {

    header("Location: index.php");
    exit;

}

// Retrieve the order ID
$order_id = $_SESSION['order_id'];

// Clear the stored order ID
unset($_SESSION['order_id']);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Successful | Ecom Store</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <header>

        <h1>Ecom Store</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Shopping Cart</a>
        </nav>

    </header>

    <main>

        <h2>Order Placed Successfully!</h2>

        <p>Thank you for shopping with Ecom Store.</p>

        <h3>Your Order Number: #<?php echo htmlspecialchars((string) $order_id); ?></h3>

        <p>Your order has been received and is awaiting processing.</p>

        <a href="products.php">Continue Shopping</a>

    </main>

    <footer>

        <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>

    </footer>

</body>

</html>
