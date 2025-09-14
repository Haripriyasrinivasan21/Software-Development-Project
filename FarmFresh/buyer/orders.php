<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit;
}

$buyer_id = $_SESSION['user']['id'];
$orders = $conn->query("SELECT o.id, o.order_date, o.status, o.address, o.contact_number FROM orders o WHERE o.buyer_id = $buyer_id ORDER BY o.order_date DESC");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'], $_POST['product_id'], $_POST['status'])) {
    $order_id = $_POST['order_id'];
    $product_id = $_POST['product_id'];
    $status = $_POST['status'];

    $product_query = $conn->query("SELECT seller_id FROM products WHERE id = $product_id");
    if ($product_query && $product = $product_query->fetch_assoc()) {
        $seller_id = $_SESSION['user']['id'];

        if ($product['seller_id'] == $seller_id) {
            $update_status_query = "UPDATE ordered_products SET status = '$status' WHERE order_id = $order_id AND product_id = $product_id";
            $conn->query($update_status_query);

            $order_status_query = $conn->query("SELECT DISTINCT status FROM ordered_products WHERE order_id = $order_id");
            $statuses = [];
            while ($row = $order_status_query->fetch_assoc()) {
                $statuses[] = $row['status'];
            }

            if (count($statuses) == 1) {
                $order_status = $statuses[0];
                $update_order_status_query = "UPDATE orders SET status = '$order_status' WHERE id = $order_id";
                $conn->query($update_order_status_query);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Farm Fresh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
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
                    <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                    <li class="nav-item"><a class="nav-link active" href="orders.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="text-center text-success">My Orders</h1>
        <?php while ($order = $orders->fetch_assoc()): ?>
            <div class="order-details my-4 p-3 border">
                <h4>Order ID: #<?= $order['id']; ?></h4>
                <p><strong>Order Date:</strong> <?= date('Y-m-d', strtotime($order['order_date'])); ?></p>

                <?php
                $status_class = '';
                switch ($order['status']) {
                    case 'pending':
                        $status_class = 'status-pending';
                        break;
                    case 'shipped':
                        $status_class = 'status-shipped';
                        break;
                    case 'delivered':
                        $status_class = 'status-delivered';
                        break;
                    case 'canceled':
                        $status_class = 'status-canceled';
                        break;
                    default:
                        $status_class = 'status-pending';
                }
                ?>
                <p><strong>Status:</strong> <span class="<?= $status_class; ?>"><?= ucfirst($order['status']); ?></span></p>
                <p><strong>Shipping Address:</strong> <?= $order['address']; ?></p>
                <p><strong>Contact Number:</strong> <?= $order['contact_number']; ?></p>
                <h5>Products in this Order:</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Seller</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $order_id = $order['id'];
                        $order_products = $conn->query("
                            SELECT p.name, op.quantity, p.price, op.product_id, op.status, p.seller_id, u.fullname
                            FROM ordered_products op 
                            JOIN products p ON op.product_id = p.id 
                            JOIN users u ON p.seller_id = u.id
                            WHERE op.order_id = $order_id
                        ");
                        $total = 0;
                        while ($product = $order_products->fetch_assoc()):
                            $subtotal = $product['price'] * $product['quantity'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td><?= $product['name']; ?></td>
                                <td><?= $product['fullname']; ?></td>
                                <td><?= $product['quantity']; ?></td>
                                <td>$<?= number_format($product['price'], 2); ?></td>
                                <td>$<?= number_format($subtotal, 2); ?></td>
                                <td><?= ucfirst($product['status']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        <tr>
                            <td colspan="4" class="text-end">Grand Total:</td>
                            <td class="text-success">$<?= number_format($total, 2); ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endwhile; ?>
    </div>
</body>

</html>