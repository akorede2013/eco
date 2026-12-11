
<?php

require_once "config/database.php";

// Get the product ID from the URL
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Retrieve the selected product
    $sql = "SELECT products.*, categories.category_name
        FROM products
        INNER JOIN categories
        ON products.category_id = categories.id
        WHERE products.id = :id";
    $stmt = $conn->prepare($sql);

    $stmt->execute(['id' => $id]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

} else {

    die("Product ID not provided.");

}

// Check if the product exists
if (!$product) {
    die("Product not found.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details | Ecom Store</title>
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

    <h2>Product Details</h2>

    <div class="product-card">

        <img
            src="<?php echo htmlspecialchars($product['image']); ?>"
            alt="<?php echo htmlspecialchars($product['product_name']); ?>"
            class="product-image"
        >

        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>

        <p><?php echo htmlspecialchars($product['description']); ?></p>

        <p>
            Price: ₦<?php echo number_format($product['price'], 2); ?>
        </p>

        <p>
            Available Stock: <?php echo $product['stock_quantity']; ?>
        </p>

       <p>
    Category: <?php echo htmlspecialchars($product['category_name']); ?>
</p>


<div class="product-actions">

    <form action="add-to-cart.php" method="POST">

        <input
            type="hidden"
            name="product_id"
            value="<?php echo $product['id']; ?>"
        >

        <button type="submit" class="add-cart-btn">
            Add to Cart
        </button>

    </form>

    <a href="products.php" class="back-products-btn">
        Back to Products
    </a>

</div>

    </div>

</main>

<footer>
    <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>
</footer>

</body>
</html>
