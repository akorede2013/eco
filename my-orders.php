<?php

session_start();

// Check whether the customer is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
// Load the database connection
// Retrieve orders belonging to the logged-in customer
// Load the database connection
require_once "config/database.php";

// Retrieve orders belonging to the logged-in customer
$sql = "SELECT * FROM orders
        WHERE user_id = :user_id
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    'user_id' => $_SESSION['user_id']
]);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | Ecom Store</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Ecom Store</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Shopping Cart</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>

        <h2>My Order History</h2>
<?php if (count($orders) > 0): ?>

    <table class="orders-table">

        <thead>
            <tr>
                <th>Order Number</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Order Status</th>
				<th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($orders as $order): ?>

                <tr>
                    <td>
                        #<?php echo htmlspecialchars($order['id']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($order['created_at']); ?>
                    </td>

                    <td>
                        ₦<?php echo number_format($order['total_amount'], 2); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($order['order_status']); ?>
						<td>
   <a href="order-details.php?id=<?php echo urlencode((string) $order['id']); ?>" class="view-details-btn">
    View Details
</a>
</td>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php else: ?>

    <p>You have not placed any orders yet.</p>

<?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>
    </footer>

</body>
</html>