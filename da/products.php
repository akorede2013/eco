
<?php

session_start();

// Protect the page from unauthorized access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Connect to the database
require_once "../config/database.php";

// Retrieve all products and their categories
$sql = "SELECT products.*, categories.category_name
        FROM products
        INNER JOIN categories
        ON products.category_id = categories.id
        ORDER BY products.created_at DESC";

$stmt = $conn->query($sql);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products | Ecom Store</title>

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

        <h1>Manage Products</h1>

        <p>View and manage products in your online store.</p>

        <a href="add-product.php">+ Add New Product</a>

        <br><br>

        <?php if (count($products) > 0): ?>

            <table class="orders-table">

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
						<th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($products as $product): ?>

                        <tr>

                            <td>
                                <?php if (!empty($product['image'])): ?>

                                    <img
                                        src="../<?php echo htmlspecialchars($product['image']); ?>"
                                        alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                        width="70"
                                    >

                                <?php else: ?>

                                    No Image

                                <?php endif; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($product['category_name']); ?>
                            </td>

                            <td>
                                ₦<?php echo number_format($product['price'], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($product['stock_quantity']); ?>
                            </td>
<td>
    <a href="edit-product.php?id=<?php echo $product['id']; ?>"
       class="view-details-btn">
        Edit
    </a>
</td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p>No products have been added yet.</p>

        <?php endif; ?>

    </main>

</div>

</body>
</html>
