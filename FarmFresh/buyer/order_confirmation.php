<?php
session_start();
include '../db.php';

if (!isset($_GET['order_id'])) {
    header("Location: dashboard.php");
    exit;
}

$order_id = $_GET['order_id'];

$stmt = $conn->prepare("SELECT o.id, o.order_date, o.price, o.status, o.address, o.contact_number, u.fullname FROM orders o JOIN users u ON o.buyer_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

$ordered_products = $conn->query("SELECT p.name, op.quantity, p.price FROM ordered_products op JOIN products p ON op.product_id = p.id WHERE op.order_id = $order_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Farm Fresh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h2 class="text-center text-success">Order Confirmation</h2>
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
                        while ($item = $ordered_products->fetch_assoc()) {
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td><?= $item['name']; ?></td>
                                <td><?= $item['quantity']; ?></td>
                                <td>$<?= number_format($item['price'], 2); ?></td>
                                <td>$<?= number_format($subtotal, 2); ?></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="3" class="text-end">Grand Total:</td>
                            <td class="text-success">$<?= number_format($total, 2); ?></td>
                        </tr>
                    </tbody>
                </table>

                <p><strong>Order ID:</strong> #<?= $order['id']; ?></p>
                <p><strong>Order Date:</strong> <?= date('Y-m-d', strtotime($order['order_date'])); ?></p>
                <p><strong>Buyer:</strong> <?= $order['fullname']; ?></p>
                <p><strong>Shipping Address:</strong> <?= $order['address']; ?></p>
                <p><strong>Contact Number:</strong> <?= $order['contact_number']; ?></p>

                <a href="dashboard.php" class="btn btn-primary mt-3">Order More</a>

            </div>
        </div>
    </div>
</body>
</html>
