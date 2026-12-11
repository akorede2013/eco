
<?php

session_start();

// Get the product ID
$product_id = $_POST['product_id'] ?? null;

// Validate the product ID
if (!filter_var($product_id, FILTER_VALIDATE_INT) || $product_id < 1) {

    die("Invalid product ID.");

}

// Check whether the product exists in the cart
if (isset($_SESSION['cart'][$product_id])) {

    // Remove the product from the cart
    unset($_SESSION['cart'][$product_id]);

}

// Return to the shopping cart
header("Location: cart.php");
exit;

?>
