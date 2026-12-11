
<?php

session_start();

// Get the submitted product ID and quantity
$product_id = $_POST['product_id'] ?? null;
$quantity = $_POST['quantity'] ?? null;

// Validate the product ID and quantity
if (
    !filter_var($product_id, FILTER_VALIDATE_INT) ||
    $product_id < 1 ||
    !filter_var($quantity, FILTER_VALIDATE_INT) ||
    $quantity < 1
) {
    die("Invalid product ID or quantity.");
}

// Check whether the product exists in the cart
if (!isset($_SESSION['cart'][$product_id])) {

    die("Product not found in shopping cart.");

}

// Update the product quantity
$_SESSION['cart'][$product_id]['quantity'] = $quantity;

// Return to the shopping cart
header("Location: cart.php");
exit;

?>
