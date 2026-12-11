
<?php

session_start();

require_once "config/database.php";

// Store login messages
$message = "";

// Check whether the login form was submitted
if (isset($_POST['login'])) {

    // Get the submitted login details
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Find the customer using their email address
    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify the customer's password
    if ($user && password_verify($password, $user['password'])) {

        // Regenerate the session ID for security
        session_regenerate_id(true);

        // Store customer information in the session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];

        // Redirect to the checkout page
        header("Location: checkout.php");
        exit;

    } else {

        $message = "Invalid email address or password.";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Login | Ecom Store</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <header>

        <h1>Ecom Store</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Shopping Cart</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>

    </header>

    
<main>

    <h2>Customer Login</h2>
<?php if (!empty($message)): ?>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

<?php endif; ?>
    <form action="login.php" method="POST" class="account-form">

        <label>Email Address:</label>

        <input
            type="email"
            name="email"
            required
        >

        <label>Password:</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit" name="login">
            Login
        </button>

    </form>

</main>

    <footer>

        <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>

    </footer>

</body>

</html>
