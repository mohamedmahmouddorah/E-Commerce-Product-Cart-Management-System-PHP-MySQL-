<?php
include 'includes/config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $product_title = $_POST['product_title'];
    $category = $_POST['category'];
    $sku = intval($_POST['sku']);
    $rating = floatval($_POST['rating']);
    $stock = $_POST['stock'];
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $product['image'];
    }

   
    $check_sku = "SELECT id FROM products WHERE sku = '$sku' AND id != $id";
    $sku_result = mysqli_query($conn, $check_sku);

    if (mysqli_num_rows($sku_result) > 0) {
        echo "<div class='alert alert-danger text-center'>❌ SKU already exists for another product!</div>";
    } else {
        $update = "UPDATE products SET 
                    product_title='$product_title',
                    category='$category',
                    sku='$sku',
                    image='$image',
                    rating='$rating',
                    stock='$stock',
                    price='$price',
                    quantity='$quantity'
                    WHERE id=$id";

        if (mysqli_query($conn, $update)) {
            header("Location: products.php");
            exit;
        } else {
            echo "<div class='alert alert-danger text-center'>Update Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-4 text-success fw-bold">Edit Product</h2>

    <form method="POST" enctype="multipart/form-data" class="p-4 bg-white shadow rounded">
        <div class="mb-3">
            <label class="form-label">Product Title</label>
            <input type="text" name="product_title" value="<?php echo $product['product_title']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" value="<?php echo $product['category']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">SKU</label>
            <input type="number" name="sku" value="<?php echo $product['sku']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rating</label>
            <input type="number" step="0.1" max="5" name="rating" value="<?php echo $product['rating']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Stock Status</label>
            <select name="stock" class="form-select">
                <option value="In Stock" <?php if($product['stock']=="In Stock") echo "selected"; ?>>In Stock</option>
                <option value="Out of Stock" <?php if($product['stock']=="Out of Stock") echo "selected"; ?>>Out of Stock</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Price (EGP)</label>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control">
            <div class="mt-2">
                <img src="uploads/<?php echo $product['image']; ?>" width="100" class="img-thumbnail">
            </div>
        </div>

        <div class="text-center">
            <button type="submit" name="update" class="btn btn-success px-4">Save Changes</button>
            <a href="products.php" class="btn btn-secondary px-4">⬅ Back</a>
        </div>
    </form>
</div>

</body>
</html>
