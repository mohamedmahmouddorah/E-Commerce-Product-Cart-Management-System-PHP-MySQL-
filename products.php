<?php
session_start();
include 'includes/config.php';


if (isset($_GET['add_to_cart'])) {
    $id = intval($_GET['add_to_cart']);
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $stock_query = mysqli_query($conn, "SELECT stock FROM products WHERE id = $id");
    $stock_row = mysqli_fetch_assoc($stock_query);

    if ($stock_row && $stock_row['stock'] === 'In Stock') {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }
    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Products</title>
    <link rel="stylesheet" href="style/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container table-container">
    <h2>Product List</h2>

    <div class="add-product-main-btn-container">
        <a href="add.php" class="btn btn-add-product-table">
            <i class="fas fa-plus-circle"></i> Add New Product
        </a>
    </div>

    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Add to Cart</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>SKU</th>
                    <th>Rating</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM products");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $is_in_stock = ($row['stock'] === 'In Stock');

                        $add_to_cart_btn = $is_in_stock
                            ? "<a href='products.php?add_to_cart={$row['id']}' class='btn btn-cart'><i class='fas fa-cart-plus'></i> Add to Cart</a>"
                            : "<span class='btn btn-cart disabled'><i class='fas fa-times-circle'></i> Out of Stock</span>";

                        $rating = intval($row['rating']);
                        $stars_html = "<div class='rating-stars'>";
                        for ($i = 1; $i <= 5; $i++) {
                            $stars_html .= "<span class='star" . ($i <= $rating ? " filled" : "") . "'>&#9733;</span>";
                        }
                        $stars_html .= "</div>";

                        echo "<tr>
                            <td data-label='Add to Cart'>{$add_to_cart_btn}</td>
                            <td data-label='Image'><img src='uploads/" . htmlspecialchars($row['image']) . "' width='50'></td>
                            <td data-label='Product Name'>" . htmlspecialchars($row['product_title']) . "</td>
                            <td data-label='Category'>" . htmlspecialchars($row['category']) . "</td>
                            <td data-label='SKU'>" . htmlspecialchars($row['sku']) . "</td>
                            <td data-label='Rating'>{$stars_html}</td>
                            <td data-label='Stock'>" . ($is_in_stock ? '<span class="in-stock">Available</span>' : '<span class="out-stock">Out of Stock</span>') . "</td>
                            <td data-label='Price' class='price-cell'>" . htmlspecialchars($row['price']) . "<span class='egp'>EGP</span></td>
                            <td data-label='Actions'>
                                <div class='actions-group'>
                                    <a href='view.php?id={$row['id']}' class='btn btn-info'><i class='fas fa-eye'></i> View</a>
                                    <a href='edit.php?id={$row['id']}' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a>
                                    <a href='delete.php?id={$row['id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this product?\");'><i class='fas fa-trash-alt'></i> Delete</a>
                                </div>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>No products found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Navigation toggle handled globally in includes/header.php -->

<style>
.rating-stars {
    color: #ddd;
}
.rating-stars .filled {
    color: gold;
}
</style>
</body>
</html>
