
<?php

session_start();

// Protect the page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Connect to database
require_once "../config/database.php";

// Fetch all categories
$sql = "SELECT * FROM categories ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Categories | Ecom Store</title>

    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="admin-container">

    <!-- Sidebar -->
    <aside class="admin-sidebar">

        <h2>Ecom Store</h2>

        <p>ADMIN PANEL</p>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php">Products</a>
            <a href="categories.php" class="active">Categories</a>
            <a href="customers.php">Customers</a>
            <a href="orders.php">Orders</a>
            <a href="logout.php">Logout</a>
        </nav>

    </aside>

    <!-- Main Content -->
    <main class="admin-content">

        <div class="admin-header">
            <h1>Manage Categories</h1>

            <a href="add-category.php" class="add-btn">
                + Add New Category
            </a>
        </div>

        <div class="admin-table-container">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Date Created</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($categories) > 0): ?>

                        <?php foreach ($categories as $category): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($category['id']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($category['category_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($category['description'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($category['created_at']); ?>
                                </td>

                                <td>
                                    <a
                                        href="edit-category.php?id=<?php echo $category['id']; ?>"
                                        class="view-details-btn"
                                    >
                                        Edit
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">
                                No categories found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>
</html>
