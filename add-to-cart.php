
<?php

session_start();

require_once "config/database.php";

// Get the product ID submitted from the form
$product_id = $_POST['product_id'] ?? null;

// Check whether a product ID was submitted
if (!$product_id || !filter_var($product_id, FILTER_VALIDATE_INT) || $product_id < 1) {
    die("Invalid product selected.");
}

// Retrieve the product from the database
$sql = "SELECT * FROM products WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute(['id' => $product_id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether the product exists
if (!$product) {
    die("Product not found.");
}

// Add the product to the shopping cart
if (isset($_SESSION['cart'][$product_id])) {

    $_SESSION['cart'][$product_id]['quantity']++;

} else {

    $_SESSION['cart'][$product_id] = [
        'name' => $product['product_name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'quantity' => 1
    ];

}

// Return the customer to the shopping cart
header("Location: cart.php");
exit;

?>
