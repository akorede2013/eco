
<?php

session_start();

// Protect the dashboard from unauthorized access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Connect to the database
require_once "../config/database.php";

// Count total products
$stmt = $conn->query("SELECT COUNT(*) FROM products");
$total_products = $stmt->fetchColumn();

// Count total categories
$stmt = $conn->query("SELECT COUNT(*) FROM categories");
$total_categories = $stmt->fetchColumn();

// Count total customers
$stmt = $conn->query("SELECT COUNT(*) FROM users");
$total_customers = $stmt->fetchColumn();

// Count total orders
$stmt = $conn->query("SELECT COUNT(*) FROM orders");
$total_orders = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Ecom Store</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="admin-dashboard">

    <!-- Sidebar -->
    <aside class="admin-sidebar">

        <h2>Ecom Store</h2>

        <p class="admin-label">ADMIN PANEL</p>

        <a href="dashboard.php" class="active">Dashboard</a>

        <a href="products.php">Products</a>

        <a href="categories.php">Categories</a>

        <a href="customers.php">Customers</a>

        <a href="orders.php">Orders</a>

        <a href="logout.php">Logout</a>

    </aside>

    <!-- Main Dashboard Content -->
    <main class="admin-main-content">

        <h1>Dashboard Overview</h1>

        <p>
            Welcome,
            <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong>
        </p>

        <div class="dashboard-cards">

            <div class="dashboard-card">
                <h3>Total Products</h3>
                <p><?php echo $total_products; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Total Categories</h3>
                <p><?php echo $total_categories; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Total Customers</h3>
                <p><?php echo $total_customers; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Total Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>

        </div>

    </main>

</div>

</body>
</html>
