<?php
require_once 'auth.php';
requireLogin();
$db = getDb();

$orders = $db->query(
    'SELECT o.id, o.order_number, c.first_name, c.last_name, s.name AS service_name, st.name AS status_name, o.item_count, o.total_amount, o.pickup_date, o.delivery_date, o.created_at
     FROM orders o
     JOIN customers c ON o.customer_id = c.id
     JOIN services s ON o.service_id = s.id
     JOIN order_statuses st ON o.status_id = st.id
     ORDER BY o.created_at DESC'
)->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orders | <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php"><?= APP_NAME ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="orders.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="customers.php">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="new_order.php">New Order</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Orders</h1>
        <a class="btn btn-success" href="new_order.php">Create New Order</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Status</th>
                <th>Items</th>
                <th>Total</th>
                <th>Pickup</th>
                <th>Delivery</th>
                <th>Created</th>
            </tr>
            </thead>
            <tbody>
            <?php if (count($orders) === 0): ?>
                <tr><td colspan="9" class="text-center">No orders found.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['order_number']) ?></td>
                        <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                        <td><?= htmlspecialchars($order['service_name']) ?></td>
                        <td><?= htmlspecialchars($order['status_name']) ?></td>
                        <td><?= (int)$order['item_count'] ?></td>
                        <td>$<?= number_format($order['total_amount'], 2) ?></td>
                        <td><?= htmlspecialchars($order['pickup_date'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($order['delivery_date'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($order['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
