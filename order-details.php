<?php

session_start();

// Check whether the customer is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
// Load the database connection
require_once "config/database.php";
// Retrieve the order ID from the URL
$order_id = $_GET['id'] ?? null;
// Validate the order ID
if (!filter_var($order_id, FILTER_VALIDATE_INT) || $order_id < 1) {
    die("Invalid order selected.");
}
// Retrieve the selected order belonging to the logged-in customer
$sql = "SELECT * FROM orders
        WHERE id = :id
        AND user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    'id' => $order_id,
    'user_id' => $_SESSION['user_id']
]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether the order exists
if (!$order) {
    die("Order not found.");
}
// Retrieve products belonging to the selected order
$sql = "SELECT order_items.*, products.product_name, products.image
        FROM order_items
        INNER JOIN products
        ON order_items.product_id = products.id
        WHERE order_items.order_id = :order_id";
$stmt = $conn->prepare($sql);

$stmt->execute([
    'order_id' => $order_id
]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Validate the order ID

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Details | Ecom Store</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Ecom Store</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Shopping Cart</a>
            <a href="my-orders.php">My Orders</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>

        <h2>Order Details</h2>
<div class="order-information">

    <h3>Order Number: #<?php echo htmlspecialchars($order['id']); ?></h3>

    <p>
        <strong>Order Date:</strong>
        <?php echo htmlspecialchars($order['created_at']); ?>
    </p>

    <p>
        <strong>Order Status:</strong>
        <?php echo htmlspecialchars($order['order_status']); ?>
    </p>

    <p>
        <strong>Delivery Address:</strong>
        <?php echo htmlspecialchars($order['delivery_address']); ?>
    </p>

</div>
<h3>Products Purchased</h3>

<table class="orders-table">

    <thead>
        <tr>
			<th>Image</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach ($items as $item): ?>

            <tr>
                <td>
    <img src="<?php echo htmlspecialchars($item['image']); ?>"
         alt="<?php echo htmlspecialchars($item['product_name']); ?>"
         width="80">
</td>

<td>
    <?php echo htmlspecialchars($item['product_name']); ?>
</td>

                <td>
                    <?php echo htmlspecialchars($item['quantity']); ?>
                </td>

                <td>
                    ₦<?php echo number_format($item['price'], 2); ?>
                </td>

                <td>
                    ₦<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </tbody>

</table>

<h3>
    Total Amount: ₦<?php echo number_format($order['total_amount'], 2); ?>
</h3>

<a href="my-orders.php">Back to My Orders</a>
    </main>

    <footer>
        <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>
    </footer>

</body>
</html>