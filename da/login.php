
<?php

session_start();

require_once "../config/database.php";

$error = "";
$success = "";

// Display registration success message
if (isset($_GET['registered'])) {
    $success = "Administrator account created successfully. Please log in.";
}

// Process login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($email === "" || $password === "") {

        $error = "Please enter your email and password.";

    } else {

        // Find administrator by email
        $sql = "SELECT * FROM admins WHERE email = :email";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify administrator password
        if ($admin && password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];

            header("Location: dashboard.php");
            exit;

        } else {

            $error = "Invalid email address or password.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Ecom Store</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <main class="admin-auth-container">

        <h2>Administrator Login</h2>

        <?php if ($success !== ""): ?>
            <p style="color: green; text-align: center;">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <p style="color: red; text-align: center;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                required
            >

            <button type="submit">
                Login
            </button>

        </form>

    </main>

</body>
</html>
