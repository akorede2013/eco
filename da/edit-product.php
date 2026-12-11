
<?php

session_start();

// Protect the page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Connect to database
require_once "../config/database.php";

// Get product ID from URL
$product_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$product_id || $product_id < 1) {
    die("Invalid product selected.");
}

// Retrieve selected product
$sql = "SELECT * FROM products WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute(['id' => $product_id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

// Retrieve categories
$sql = "SELECT * FROM categories ORDER BY category_name ASC";

$stmt = $conn->query($sql);

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product | Ecom Store</title>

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

        <h1>Edit Product</h1>

        <p>Update the product information below.</p>

        <form action="update-product.php" method="POST"
              enctype="multipart/form-data"
              class="account-form">

            <input type="hidden" name="id"
                   value="<?php echo $product['id']; ?>">

            <label>Product Name</label>

            <input type="text" name="product_name"
                   value="<?php echo htmlspecialchars($product['product_name']); ?>"
                   required>

            <label>Product Category</label>

            <select name="category_id" required>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?php echo $category['id']; ?>"
                        <?php echo ($product['category_id'] == $category['id']) ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Product Description</label>

            <textarea name="description" rows="5"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>

            <label>Product Price (₦)</label>

            <input type="number" name="price"
                   value="<?php echo htmlspecialchars($product['price']); ?>"
                   min="0" step="0.01" required>

            <label>Stock Quantity</label>

            <input type="number" name="stock_quantity"
                   value="<?php echo htmlspecialchars($product['stock_quantity']); ?>"
                   min="0" step="1" required>

            <label>Current Product Image</label>

            <?php if (!empty($product['image'])): ?>

                <img
                    src="../<?php echo htmlspecialchars($product['image']); ?>"
                    alt="Current Product Image"
                    width="150"
                    style="display:block; margin-bottom:15px;"
                >

            <?php else: ?>

                <p>No product image available.</p>

            <?php endif; ?>

            <label>Choose a New Image (Optional)</label>

            <input type="file" name="image"
                   accept="image/jpeg,image/png,image/webp">

            <button type="submit">Update Product</button>

        </form>

        <br>

        <a href="products.php">Back to Products</a>

    </main>

</div>

</body>
</html>
