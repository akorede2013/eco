
<?php

session_start();

// Remove all session variables
session_unset();

// Destroy the customer session
session_destroy();

// Return the customer to the homepage
header("Location: index.php");
exit;

?>
