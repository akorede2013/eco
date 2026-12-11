<?php

require_once "config/database.php";

$sql = "SELECT * FROM products ORDER BY id DESC";

$stmt = $conn->prepare($sql);

$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | Ecom Store</title>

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

    <h2>Our Products</h2>

    <p>Explore our collection of quality products.</p>

   <div class="product-grid">

    <?php foreach ($products as $product): ?>

        <div class="product-card">
<img
    src="<?php echo htmlspecialchars($product['image']); ?>"
    alt="<?php echo htmlspecialchars($product['product_name']); ?>"
    class="product-image"
>
            <h3>
                <?php echo htmlspecialchars($product['product_name']); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($product['description']); ?>
            </p>

            <p>
                Price: ₦<?php echo number_format($product['price'], 2); ?>
            </p>

            <p>
                Available Stock:
                <?php echo $product['stock_quantity']; ?>
            </p>
<a href="product-details.php?id=<?php echo $product['id']; ?>">
    View Details
</a>
               </div>

    <?php endforeach; ?>

</div>

</main>


    <footer>

        <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>

    </footer>

</body>

</html>
