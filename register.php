
<?php

require_once "config/database.php";

// Store registration messages
$message = "";

// Check whether the registration form was submitted
if (isset($_POST['register'])) {

    // Get customer information
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check whether passwords match
    if ($password !== $confirm_password) {

        $message = "Passwords do not match.";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        // Hash the customer's password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {

            // Insert customer information into the database
            $sql = "INSERT INTO users
                    (full_name, email, phone, address, password)
                    VALUES
                    (:full_name, :email, :phone, :address, :password)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                'full_name' => $full_name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'password' => $hashed_password
            ]);

            $message = "Registration successful! You can now log in.";

        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {

                $message = "This email address is already registered.";

            } else {

                $message = "Registration failed. Please try again.";

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Registration | Ecom Store</title>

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

    <h2>Create Customer Account</h2>
<?php if (!empty($message)): ?>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

<?php endif; ?>
    <form action="register.php" method="POST" class="account-form">

        <label>Full Name:</label>
        <input type="text" name="full_name" required>

        <br><br>

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Phone Number:</label>
        <input type="tel" name="phone">

        <br><br>

        <label>Delivery Address:</label>
        <textarea name="address" rows="4"></textarea>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required minlength="8">

        <br><br>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required minlength="8">

        <br><br>

        <button type="submit" name="register" class="add-cart-btn">
            Register
        </button>

    </form>

</main>

    <footer>

        <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>

    </footer>

</body>

</html>
