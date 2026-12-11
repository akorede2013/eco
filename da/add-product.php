
<?php

session_start();

// Protect the page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Connect to database
require_once "../config/database.php";

// Retrieve product categories
$sql = "SELECT * FROM categories ORDER BY category_name ASC";
$stmt = $conn->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product | Ecom Store</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="admin-dashboard">

    <!-- Sidebar -->
    <aside class="admin-sidebar">

        <h2>Ecom Store</h2>

        <p class="admin-label">ADMIN PANEL</p>

        <a href="dashboard.php">Dashboard</a>

        <a href="products.php" class="active">Products</a>

        <a href="categories.php">Categories</a>

        <a href="customers.php">Customers</a>

        <a href="orders.php">Orders</a>

        <a href="logout.php">Logout</a>

    </aside>

    <!-- Main Content -->
    <main class="admin-main-content">

        <h1>Add New Product</h1>

        <p>Enter the product information below.</p>

        <form action="save-product.php" method="POST"
              enctype="multipart/form-data"
              class="account-form">

            <label>Product Name</label>

            <input type="text" name="product_name" required>

            <label>Product Category</label>

            <select name="category_id" required>

                <option value="">Select Category</option>

                <?php foreach ($categories as $category): ?>

                    <option value="<?php echo $category['id']; ?>">
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Product Description</label>

            <textarea name="description" rows="5"></textarea>

            <label>Product Price (₦)</label>

            <input type="number" name="price" min="0"
                   step="0.01" required>

            <label>Stock Quantity</label>

            <input type="number" name="stock_quantity"
                   min="0" step="1" required>

            <label>Product Image</label>

            <input type="file" name="image"
                   accept="image/jpeg,image/png,image/webp" required>

            <button type="submit">Save Product</button>

        </form>

        <br>

        <a href="products.php">Back to Products</a>

    </main>

</div>

</body>
</html>
