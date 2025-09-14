<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'seller') {
    header("Location: ../login.php");
    exit;
}

$seller_id = $_SESSION['user']['id'];
$orders = $conn->query("
    SELECT o.id AS order_id, o.order_date, oi.quantity, oi.status AS product_status, 
           p.name, p.price 
    FROM orders o
    JOIN ordered_products oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = $seller_id 
    ORDER BY o.order_date DESC
");

$orders_data = [];
while ($row = $orders->fetch_assoc()) {
    $orders_data[$row['order_id']][] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $conn->query("UPDATE ordered_products 
                  SET status = '$status' 
                  WHERE order_id = $order_id 
                  AND product_id IN (SELECT id FROM products WHERE seller_id = $seller_id)");

    $result = $conn->query("SELECT status FROM ordered_products WHERE order_id = $order_id");
    $all_delivered = true;

    while ($item = $result->fetch_assoc()) {
        if ($item['status'] !== 'delivered') {
            $all_delivered = false;
            break;
        }
    }

    $new_order_status = $all_delivered ? 'delivered' : 'pending';
    $conn->query("UPDATE orders SET status = '$new_order_status' WHERE id = $order_id");

    header("Location: orders.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Farm Fresh</title>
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
                    <li class="nav-item"><a class="nav-link active" href="orders.php">Manage Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="text-center text-success">Orders</h1>
        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
    <?php foreach ($orders_data as $order_id => $items): ?>
        <tr>
            <!-- Show the order ID and product details only for the first product in the order -->
            <td rowspan="<?= count($items); ?>"><?= $order_id; ?></td>
            <td rowspan="<?= count($items); ?>">
                <ul>
                    <?php foreach ($items as $item): ?>
                        <li><?= $item['name'] . ' (Qty: ' . $item['quantity'] . ') - $' . number_format($item['price'], 2); ?></li>
                    <?php endforeach; ?>
                </ul>
            </td>
            <td rowspan="<?= count($items); ?>">
                <?= ucfirst($items[0]['product_status']); ?>
            </td>
            <td rowspan="<?= count($items); ?>"><?= date('Y-m-d', strtotime($items[0]['order_date'])); ?></td>
            <!-- Status dropdown only appears once per order -->
            <td rowspan="<?= count($items); ?>">
                <form method="POST">
                    <input type="hidden" name="order_id" value="<?= $order_id; ?>">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="pending" <?= $items[0]['product_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="shipped" <?= $items[0]['product_status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                        <option value="delivered" <?= $items[0]['product_status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                    </select>
                </form>
            </td>
        </tr>
        <!-- Loop through the remaining products in the order, but don't show status dropdown again -->
        <?php foreach ($items as $index => $item): ?>
            <?php if ($index > 0): ?>
                <tr>
                    
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endforeach; ?>
</tbody>

        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>