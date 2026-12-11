
<?php

session_start();

// Protect the page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: products.php");
    exit;
}

// Connect to database
require_once "../config/database.php";

// Collect submitted information
$product_id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$product_name = trim($_POST['product_name'] ?? '');
$category_id = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');
$price = $_POST['price'] ?? '';

$stock_quantity = filter_var(
    $_POST['stock_quantity'] ?? '',
    FILTER_VALIDATE_INT
);

// Validate product information
if (
    !$product_id ||
    $product_id < 1 ||
    $product_name === '' ||
    !$category_id ||
    !is_numeric($price) ||
    !is_finite((float)$price) ||
    (float)$price < 0 ||
    $stock_quantity === false ||
    $stock_quantity < 0
) {
    die("Invalid product information.");
}

try {

    // Retrieve existing product
    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE id = :id"
    );

    $stmt->execute(['id' => $product_id]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("Product not found.");
    }

    // Confirm category exists
    $stmt = $conn->prepare(
        "SELECT id FROM categories WHERE id = :id"
    );

    $stmt->execute(['id' => $category_id]);

    if (!$stmt->fetch()) {
        die("Selected category does not exist.");
    }

    // Keep the existing image by default
    $image_path = $product['image'];

    // Check whether a new image was selected
    $new_image_uploaded = (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    );

    $new_destination = null;

    if ($new_image_uploaded) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            die("There was a problem uploading the new image.");
        }

        // Maximum image size: 5 MB
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            die("Image size must not exceed 5 MB.");
        }

        // Verify actual image
        $image_info = getimagesize($_FILES['image']['tmp_name']);

        if ($image_info === false) {
            die("Invalid image file.");
        }

        // Allowed image formats
        $allowed_types = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp'
        ];

        $image_type = $image_info[2];

        if (!isset($allowed_types[$image_type])) {
            die("Only JPG, PNG and WebP images are allowed.");
        }

        // Generate unique filename
        $extension = $allowed_types[$image_type];

        $new_image_name = bin2hex(random_bytes(16)) . '.' . $extension;

        $upload_directory = "../public/uploads/products/";

        $image_path = "public/uploads/products/" . $new_image_name;

        $new_destination = $upload_directory . $new_image_name;

        // Save new image
        if (!move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $new_destination
        )) {
            die("Unable to upload the new image.");
        }
    }

    // Update product information
    $sql = "UPDATE products SET
            category_id = :category_id,
            product_name = :product_name,
            description = :description,
            price = :price,
            stock_quantity = :stock_quantity,
            image = :image
            WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'category_id' => $category_id,
        'product_name' => $product_name,
        'description' => $description,
        'price' => $price,
        'stock_quantity' => $stock_quantity,
        'image' => $image_path,
        'id' => $product_id
    ]);

    // Delete the old image only after successful update
    if ($new_image_uploaded && !empty($product['image'])) {

        $old_image_name = basename($product['image']);

        $old_image_path = "../public/uploads/products/" . $old_image_name;

        $old_image_folder = realpath("../public/uploads/products/");

        $old_image_real_path = realpath($old_image_path);

        if (
            $old_image_folder !== false &&
            $old_image_real_path !== false &&
            dirname($old_image_real_path) === $old_image_folder &&
            is_file($old_image_real_path)
        ) {
            unlink($old_image_real_path);
        }
    }

    // Redirect after successful update
    header("Location: products.php?updated=1");
    exit;

} catch (PDOException $e) {

    // Remove newly uploaded image if database update fails
    if (
        isset($new_destination) &&
        $new_destination !== null &&
        file_exists($new_destination)
    ) {
        unlink($new_destination);
    }

    die("Unable to update product. Please try again.");

}

?>
