<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit;
}

$buyer_id = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $product_id) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = ['product_id' => $product_id, 'quantity' => $quantity];
    }

    header("Location: cart.php");
    exit;
}

if (isset($_GET['remove_id'])) {
    $remove_id = $_GET['remove_id'];

    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['product_id'] == $remove_id) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }

    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

$cart_items = [];
if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    $product_ids = array_column($_SESSION['cart'], 'product_id');
    $product_ids_str = implode(",", $product_ids);
    $cart_items = $conn->query("SELECT id, name, price FROM products WHERE id IN ($product_ids_str)");
} else {
    echo "<script>alert('Your cart is empty!'); window.location.href = 'dashboard.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Farm Fresh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Farm Fresh</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="cart.php">Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h2 class="text-center text-success">Your Cart</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                $product_details = [];
                while ($item = $cart_items->fetch_assoc()) {
                    $product_details[$item['id']] = $item;
                }
                foreach ($_SESSION['cart'] as $item):
                    $product = $product_details[$item['product_id']];
                    $subtotal = $product['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><?= $product['name']; ?></td>
                        <td><?= $item['quantity']; ?></td>
                        <td>$<?= number_format($product['price'], 2); ?></td>
                        <td>$<?= number_format($subtotal, 2); ?></td>
                        <td>
                            <a href="cart.php?remove_id=<?= $item['product_id']; ?>" class="btn btn-danger btn-sm">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" class="text-end">Grand Total:</td>
                    <td colspan="2" class="text-success">$<?= number_format($total, 2); ?></td>
                </tr>
            </tbody>
        </table>
        <a href="checkout.php" class="btn btn-success w-100">Proceed to Checkout</a>
        <br>
        <a href="dashboard.php" class="btn btn-warning w-100 mt-3">Order More</a>
    </div>
</body>
</html>
