
<?php

session_start();

// Clear all products from the shopping cart
unset($_SESSION['cart']);

// Return the customer to the shopping cart
header("Location: cart.php");
exit;

?>
