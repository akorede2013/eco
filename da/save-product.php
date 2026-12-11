
<?php

session_start();

// Protect the page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: add-product.php");
    exit;
}

// Connect to database
require_once "../config/database.php";

// Collect form information
$product_name = trim($_POST['product_name'] ?? '');
$category_id = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');
$price = $_POST['price'] ?? '';
$stock_quantity = filter_var(
    $_POST['stock_quantity'] ?? '',
    FILTER_VALIDATE_INT
);

// Validate required information
if (
    $product_name === '' ||
    !$category_id ||
    !is_numeric($price) ||
    !is_finite((float)$price) ||
    (float)$price < 0 ||
    $stock_quantity === false ||
    $stock_quantity < 0
) {
    die("Invalid product information. Please go back and check your entries.");
}

// Confirm that the selected category exists
$category_check = $conn->prepare(
    "SELECT id FROM categories WHERE id = :id"
);

$category_check->execute(['id' => $category_id]);

if (!$category_check->fetch()) {
    die("The selected category does not exist.");
}

// Check image upload
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    die("Please select a valid product image.");
}

// Limit image size to 5 MB
$max_size = 5 * 1024 * 1024;

if ($_FILES['image']['size'] > $max_size) {
    die("Image size must not exceed 5 MB.");
}

// Check actual image type
$image_info = getimagesize($_FILES['image']['tmp_name']);

if ($image_info === false) {
    die("The uploaded file is not a valid image.");
}

// Allow only JPEG, PNG and WebP
$allowed_types = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG  => 'png',
    IMAGETYPE_WEBP => 'webp'
];

$image_type = $image_info[2];

if (!isset($allowed_types[$image_type])) {
    die("Only JPG, PNG and WebP images are allowed.");
}

$extension = $allowed_types[$image_type];

// Generate a unique image filename
$new_image_name = bin2hex(random_bytes(16)) . '.' . $extension;

// Image storage location
$upload_directory = "../public/uploads/products/";

$image_path = "public/uploads/products/" . $new_image_name;

$destination = $upload_directory . $new_image_name;

// Move uploaded image
if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
    die("Unable to upload the product image.");
}

try {

    // Save product information in database
    $sql = "INSERT INTO products
            (category_id, product_name, description, price, stock_quantity, image)
            VALUES
            (:category_id, :product_name, :description, :price, :stock_quantity, :image)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'category_id' => $category_id,
        'product_name' => $product_name,
        'description' => $description,
        'price' => $price,
        'stock_quantity' => $stock_quantity,
        'image' => $image_path
    ]);

    // Redirect after successful registration
    header("Location: products.php?added=1");
    exit;

} catch (PDOException $e) {

    // Remove uploaded image if database insertion fails
    if (file_exists($destination)) {
        unlink($destination);
    }

    die("Unable to save product. Please try again.");

}

?>
