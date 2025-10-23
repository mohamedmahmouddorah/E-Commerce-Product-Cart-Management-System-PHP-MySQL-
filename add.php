<?php
session_start();
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $product_title = mysqli_real_escape_string($conn, $_POST['product_title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $sku = mysqli_real_escape_string($conn, $_POST['sku']);
    $rating = intval($_POST['rating']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);

    if (!isset($_FILES['image']) || $_FILES['image']['error'] != UPLOAD_ERR_OK) {
        $_SESSION['error'] = "Please upload a product image.";
    } else {
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_name = basename($_FILES['image']['name']);
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        move_uploaded_file($image_tmp_name, $upload_dir . $image_name);

        $insert_query = "INSERT INTO products (product_title, category, sku, rating, stock, price, quantity, image) 
                         VALUES ('$product_title', '$category', '$sku', $rating, '$stock', $price, $quantity, '$image_name')";

        if (mysqli_query($conn, $insert_query)) {
            $_SESSION['message'] = "Product added successfully!";
            header("Location: products.php");
            exit;
        } else {
            $_SESSION['error'] = "Error adding product: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Product</title>
    <link rel="stylesheet" href="style/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container add-product-form-container">
    <h2>Add New Product</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert success'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    if (isset($_SESSION['error'])) {
        echo "<div class='alert danger'>" . $_SESSION['error'] . "</div>";
        unset($_SESSION['error']);
    }
    ?>

    <form action="add.php" method="POST" enctype="multipart/form-data" class="add-product-form">
        <div class="form-group">
            <label for="product_title">Product Title</label>
            <input type="text" id="product_title" name="product_title" required>
        </div>

        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" required>
        </div>

        <div class="form-group">
            <label for="sku">SKU</label>
            <input type="text" id="sku" name="sku" required>
        </div>

        <div class="form-group">
            <label for="rating">Rating (1-5)</label>
            <input type="number" id="rating" name="rating" min="1" max="5" required>
        </div>

        <div class="form-group">
            <label for="stock">Stock</label>
            <select id="stock" name="stock" required>
                <option value="In Stock">In Stock</option>
                <option value="Out of Stock">Out of Stock</option>
            </select>
        </div>

        <div class="form-group">
            <label for="price">Price (EGP)</label>
            <input type="number" id="price" name="price" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" required>
        </div>

        <div class="form-group">
            <label for="image">Product Image <span style="color: red;">*</span></label>
            <input type="file" id="image" name="image" accept="image/*" required>
        </div>

        <div class="form-actions">
            <button type="submit" name="add_product" class="btn btn-add-product">Add Product</button>
        </div>
    </form>
</div>

<!-- Navigation toggle handled globally in includes/header.php -->
</body>
</html>
