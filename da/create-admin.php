
<?php

require_once "../config/database.php";

$message = "";

// Check whether an administrator already exists
$stmt = $conn->query("SELECT COUNT(*) FROM admins");
$admin_count = $stmt->fetchColumn();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($admin_count > 0) {

        $message = "An administrator account already exists.";

    } else {

        $full_name = trim($_POST['full_name'] ?? "");
        $email = trim($_POST['email'] ?? "");
        $password = $_POST['password'] ?? "";

        if ($full_name === "" || $email === "" || $password === "") {

            $message = "All fields are required.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $message = "Please enter a valid email address.";

        } elseif (strlen($password) < 8) {

            $message = "Password must contain at least 8 characters.";

        } else {

            // Encrypt the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Save the administrator account
            $sql = "INSERT INTO admins (full_name, email, password)
                    VALUES (:full_name, :email, :password)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                'full_name' => $full_name,
                'email' => $email,
                'password' => $hashed_password
            ]);

            header("Location: login.php?registered=1");
			exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Admin Account | Ecom Store</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <main class="admin-auth-container">

        <h2>Create Administrator Account</h2>

        <?php if ($message !== ""): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <?php if ($admin_count == 0): ?>

            <form method="POST">

                <label>Full Name</label>
                <input type="text" name="full_name" required>

                <br><br>

                <label>Email Address</label>
                <input type="email" name="email" required>

                <br><br>

                <label>Password</label>
                <input type="password" name="password" minlength="8" required>

                <br><br>

                <button type="submit">Create Admin Account</button>

            </form>

        <?php endif; ?>

    </main>

</body>
</html>
