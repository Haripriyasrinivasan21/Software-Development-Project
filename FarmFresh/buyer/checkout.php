<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit;
}

$buyer_id = $_SESSION['user']['id'];

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: dashboard.php");
    exit;
}

$total_price = 0;
$product_details = [];
$product_ids = array_column($_SESSION['cart'], 'product_id');
$product_ids_str = implode(",", $product_ids);
$cart_items = $conn->query("SELECT id, name, price FROM products WHERE id IN ($product_ids_str)");

while ($item = $cart_items->fetch_assoc()) {
    $product_details[$item['id']] = $item;
}

foreach ($_SESSION['cart'] as $item) {
    $product = $product_details[$item['product_id']];
    $subtotal = $product['price'] * $item['quantity'];
    $total_price += $subtotal;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = $_POST['address'];
    $contact_number = $_POST['contact_number'];

    $stmt = $conn->prepare("INSERT INTO orders (buyer_id, status, price, address, contact_number) VALUES (?, 'pending', ?, ?, ?)");
    $stmt->bind_param("idss", $buyer_id, $total_price, $address, $contact_number);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    foreach ($_SESSION['cart'] as $item) {
        $stmt = $conn->prepare("INSERT INTO ordered_products (order_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $order_id, $item['product_id'], $item['quantity']);
        $stmt->execute();
    }

    unset($_SESSION['cart']);

    header("Location: order_confirmation.php?order_id=$order_id");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Farm Fresh</title>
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
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="cart.php">Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h2 class="text-center text-success">Checkout</h2>
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h4 class="text-center">Order Summary</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        foreach ($_SESSION['cart'] as $item) {
                            $product = $product_details[$item['product_id']];
                            $subtotal = $product['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td><?= $product['name']; ?></td>
                                <td><?= $item['quantity']; ?></td>
                                <td>$<?= number_format($product['price'], 2); ?></td>
                                <td>$<?= number_format($subtotal, 2); ?></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="3" class="text-end">Grand Total:</td>
                            <td class="text-success">$<?= number_format($total_price, 2); ?></td>
                        </tr>
                    </tbody>
                </table>

                <form method="POST">
                    <div class="mb-3">
                        <label for="address" class="form-label">Shipping Address</label>
                        <textarea class="form-control" id="address" name="address" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contact_number" name="contact_number" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Place Order</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
