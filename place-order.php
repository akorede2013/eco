
<?php

session_start();

// Check whether the customer is logged in
if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}

// Load the database connection
require_once "config/database.php";

// Check whether the shopping cart is empty
if (empty($_SESSION['cart'])) {

    header("Location: cart.php");
    exit;

}

// Retrieve the delivery address
$delivery_address = trim($_POST['delivery_address'] ?? '');

// Check whether the delivery address was provided
if (empty($delivery_address)) {

    die("Please provide your delivery address.");

}

// Initialize the order total
$total_amount = 0;

// Store verified products for order processing
$order_items = [];


// Retrieve current product prices and stock
foreach ($_SESSION['cart'] as $product_id => $item) {

    // Validate product ID
    if (!filter_var($product_id, FILTER_VALIDATE_INT) || $product_id < 1) {
        die("Invalid product selected.");
    }

    // Validate product quantity
    $quantity = $item['quantity'] ?? null;

    if (
        !filter_var($quantity, FILTER_VALIDATE_INT) ||
        $quantity < 1
    ) {
        die("Invalid product quantity.");
    }

    $sql = "SELECT id, product_name, price, stock_quantity
            FROM products
            WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'id' => $product_id
    ]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check whether the product exists
    if (!$product) {
        die("A product in your cart no longer exists.");
    }

    // Check product stock
    if ($quantity > $product['stock_quantity']) {
        die("Insufficient stock for " . htmlspecialchars($product['product_name']));
    }

    // Calculate subtotal using database price
    $subtotal = $product['price'] * $quantity;

    // Add subtotal to order total
    $total_amount += $subtotal;

    // Store verified product information
    $order_items[] = [
        'product_id' => $product['id'],
        'quantity' => $quantity,
        'price' => $product['price']
    ];

}


try {

    // Start a database transaction
    $conn->beginTransaction();

    // Insert the main order
    $sql = "INSERT INTO orders
            (user_id, total_amount, delivery_address)
            VALUES
            (:user_id, :total_amount, :delivery_address)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'total_amount' => $total_amount,
        'delivery_address' => $delivery_address
    ]);

    // Retrieve the new order ID
    $order_id = $conn->lastInsertId();

    // Prepare the order item insertion query
    $sql = "INSERT INTO order_items
            (order_id, product_id, quantity, price)
            VALUES
            (:order_id, :product_id, :quantity, :price)";

    $stmt = $conn->prepare($sql);

    // Save each purchased product
    foreach ($order_items as $item) {

        $stmt->execute([
            'order_id' => $order_id,
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'price' => $item['price']
        ]);

        // Reduce the available product stock
        $sql_stock = "UPDATE products
              SET stock_quantity = stock_quantity - :deduct_quantity
              WHERE id = :product_id
              AND stock_quantity >= :check_quantity";

        $stock_stmt = $conn->prepare($sql_stock);

        $stock_stmt->execute([
    'deduct_quantity' => $item['quantity'],
    'product_id' => $item['product_id'],
    'check_quantity' => $item['quantity']
]);

        // Confirm that stock was successfully reduced
        if ($stock_stmt->rowCount() !== 1) {
            throw new Exception("Unable to update product stock.");
        }

    }

    // Commit all database changes
    $conn->commit();
	// Store the successful order ID in the session
$_SESSION['order_id'] = $order_id;

// Clear the shopping cart
unset($_SESSION['cart']);

// Redirect to the order confirmation page
header("Location: order-success.php");
exit;

} catch (Exception $e) {

    // Undo all database changes if an error occurs
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    die("Order processing failed. Please try again.");

}



?>
