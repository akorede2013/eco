
<?php

session_start();

// Store customer information
$_SESSION['customer_name'] = "David";

// Retrieve customer information
echo "Welcome " . $_SESSION['customer_name'];

echo "<br>";

echo "Your session is active.";

?>
