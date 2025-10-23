<?php
session_start();
include 'includes/config.php';


if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


if (isset($_POST['add_to_cart'])) {
    $pid = intval($_POST['product_id']);
    if ($pid > 0) {
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid] += 1; 
        } else {
            $_SESSION['cart'][$pid] = 1; 
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container table-container">
    <h2>Product List</h2>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Actions</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>SKU</th>
                    <th>Rating</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM products");
                while ($row = mysqli_fetch_assoc($result)) {
                    $is_in_stock = ($row['stock'] == 'In Stock');

                    echo "<tr>
                        <td>
                            <form method='post'>
                                <input type='hidden' name='product_id' value='{$row['id']}'>
                                <button type='submit' name='add_to_cart' class='btn btn-success btn-sm' ".(!$is_in_stock ? "disabled" : "").">
                                    Add to Cart
                                </button>
                            </form>
                        </td>
                        <td>{$row['product_title']}</td>
                        <td>{$row['category']}</td>
                        <td>{$row['sku']}</td>
                        <td>";
                    
                    $rating = (int)$row['rating'];
                    for ($i = 5; $i >= 1; $i--) {
                        echo $i <= $rating ? "<span style='color: gold;'>&#9733;</span>" : "<span style='color: lightgray;'>&#9733;</span>";
                    }

                    echo "</td>
                        <td>".($is_in_stock 
                            ? "<span class='text-success'>In Stock</span>" 
                            : "<span class='text-danger'>Out of Stock</span>")."</td>
                        <td>{$row['price']} EGP</td>
                        <td><img src='uploads/{$row['image']}' width='50'></td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-4">
        <a href="cart.php" class="btn btn-primary btn-lg">Go to Cart</a>
    </div>
</div>

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Navigation toggle handled globally in includes/header.php -->
</body>
</html>
