<?php
session_start();
include 'includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<div class='container' style='text-align: center; padding: 50px;'>
            <h2>Product not found.</h2>
            <a href='products.php' class='btn btn-success'>⬅ Back to Products</a>
          </div>";
    exit;
}

$is_in_stock = ($product['stock'] == 'In Stock');

if (isset($_GET['add_to_cart'])) {
    if ($is_in_stock) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = 1;
        } else {
            $_SESSION['cart'][$id]++;
        }
        header("Location: cart.php");
        exit;
    } else {
        $_SESSION['message'] = "Cannot add '{$product['product_title']}' to cart. It is out of stock.";
        header("Location: view_product.php?id=$id");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['product_title']; ?> - Product Details</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .product-details {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 30px auto;
            max-width: 900px;
        }
        .product-image {
            max-width: 300px;
            border-radius: 8px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #ddd;
            padding: 5px 0;
        }
        .detail-name {
            font-weight: bold;
            text-align: right;
        }
        .detail-value {
            text-align: left;
        }
        .in-stock {
            color: green;
        }
        .out-stock {
            color: red;
        }
        .rating-stars .star {
            font-size: 18px;
            color: gold;
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>
    <div class="container product-details">
        <?php
        if (isset($_SESSION['message'])) {
            echo "<div class='alert alert-info'>" . $_SESSION['message'] . "</div>";
            unset($_SESSION['message']);
        }
        ?>
        <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['product_title']; ?>" class="product-image">
        <div class="details">
            <h2><?php echo $product['product_title']; ?></h2>

            <div class="detail-row">
                <span class="detail-value"><?php echo $product['category']; ?></span>
                <span class="detail-name">: Category</span>
            </div>
            <div class="detail-row">
                <span class="detail-value"><?php echo $product['sku']; ?></span>
                <span class="detail-name">: SKU</span>
            </div>
           <div class="detail-row">
                <span class="detail-value rating-stars">
                    <?php 
                    $rating = intval($product['rating']); 
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $rating) {
                            echo "<span class='star' style='color: gold;'>&#9733;</span>";
                        } else {
                            echo "<span class='star' style='color: #ccc;'>&#9733;</span>";
                        }
                    }
                    ?>
                </span>
                <span class="detail-name">: Rating</span>
            </div>
            <div class="detail-row">
                <span class="detail-value"><?php echo ($product['stock'] == 'In Stock') ? "<span class='in-stock'>In Stock</span>" : "<span class='out-stock'>Out of Stock</span>"; ?></span>
                <span class="detail-name">: Stock</span>
            </div>
            <div class="detail-row">
                <span class="detail-value"><?php echo $product['price']; ?> EGP</span>
                <span class="detail-name">: Price</span>
            </div>
            <?php if (isset($product['quantity'])): ?>
            <div class="detail-row">
                <span class="detail-value"><?php echo $product['quantity']; ?></span>
                <span class="detail-name">: Quantity in Stock</span>
            </div>
            <?php endif; ?>

            <a href="products.php" class="btn btn-success" style="margin-top: 15px;">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>
</body>
</html>
