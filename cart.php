<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['remove'])) {
    $rid = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$rid])) {
        unset($_SESSION['cart'][$rid]);
    }
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty']) && is_array($_POST['qty'])) {
    // Accept updates based on the presence of the qty[] inputs rather than
    // relying on the submit button name. Some browsers or form submits
    // (e.g. pressing Enter) don't include the submit button name.
    foreach ($_POST['qty'] as $id => $newQty) {
        $id = intval($id);
        $newQty = intval($newQty);
        if ($newQty > 0) {
            $_SESSION['cart'][$id] = $newQty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    header('Location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-4">Shopping Cart</h2>

    <?php
    if (empty($_SESSION['cart'])) {
        echo "<div class='alert alert-warning text-center'>Your cart is empty!</div>";
    } else {
     
        echo "<form method='post'><div class='table-responsive'>
            <table class='table table-hover align-middle text-center shadow'>
                <thead class='table-success'>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>";
        $grandTotal = 0.0;

        
        foreach ($_SESSION['cart'] as $id => $qty) {
            $id = intval($id);
            $qty = intval($qty);

            if ($id <= 0 || $qty <= 0) {
                
                unset($_SESSION['cart'][$id]);
                continue;
            }

            $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id LIMIT 1");
            if (!$res) {
                unset($_SESSION['cart'][$id]);
                continue;
            }
            $product = mysqli_fetch_assoc($res);

            if (!$product) {
              
                unset($_SESSION['cart'][$id]);
                continue;
            }

           
            $title = htmlspecialchars($product['product_title']);
            $image = htmlspecialchars($product['image']);
            $price = floatval($product['price']);
            $subtotal = $price * $qty;
            $grandTotal += $subtotal;

       
            $imgSrc = !empty($image) ? "uploads/{$image}" : "https://via.placeholder.com/80?text=No+Image";

            echo "<tr data-id='{$id}'>
                <td><img src='{$imgSrc}' alt='{$title}' width='60' class='img-thumbnail'></td>
                <td>{$title}</td>
                <td>
                    <input type='number' name='qty[{$id}]' value='{$qty}' min='1' class='form-control' style='width:80px; margin:auto;'>
                </td>
                <td>" . number_format($price, 2) . " EGP</td>
                <td class='subtotal'>" . number_format($subtotal, 2) . " EGP</td>
                <td>
                    <a href='cart.php?remove={$id}' class='btn btn-danger btn-sm' onclick='return confirm(\"Remove this product?\")'>Delete</a>
                </td>
            </tr>";
        }

       
        if ($grandTotal == 0 && empty($_SESSION['cart'])) {
            echo "</tbody></table></div></form>";
            echo "<div class='alert alert-warning text-center'>Your cart is empty (items removed because they no longer exist).</div>";
        } else {
            echo "<tr class='fw-bold'>
                <td colspan='6' class='text-center'>
                    <span class='d-inline-block'>Grand Total: <strong>" . number_format($grandTotal, 2) . " EGP</strong></span>
                </td>
            </tr>";
            echo "</tbody></table></div>
            <div class='d-flex justify-content-center gap-3 mt-3'>
                <button type='submit' name='update_qty' class='btn btn-primary'>Update Cart</button>
                
            </div>
            </form>";
        }
    }
    ?>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">⬅ Back to Products</a>
    </div>
</div>

</body>
</html>
