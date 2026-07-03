<?php
require_once 'auth.php';
requireLogin();
$db = getDb();

$totalCustomers = $db->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$totalOrders = $db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$readyOrders = $db->query('SELECT COUNT(*) FROM orders WHERE status_id = 3')->fetchColumn();
$pendingOrders = $db->query('SELECT COUNT(*) FROM orders WHERE status_id IN (1, 2)')->fetchColumn();

$latestOrders = $db->query(
    'SELECT o.order_number, c.first_name, c.last_name, s.name AS service_name, st.name AS status_name, o.total_amount, o.updated_at
     FROM orders o
     JOIN customers c ON o.customer_id = c.id
     JOIN services s ON o.service_id = s.id
     JOIN order_statuses st ON o.status_id = st.id
     ORDER BY o.updated_at DESC
     LIMIT 5'
)->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | <?= APP_NAME ?></title>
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
                <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="customers.php">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="new_order.php">New Order</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h1 class="mb-4">Dashboard</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body">
                    <h5 class="card-title">Customers</h5>
                    <p class="display-6 mb-0"><?= number_format($totalCustomers) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <p class="display-6 mb-0"><?= number_format($totalOrders) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body">
                    <h5 class="card-title">Ready Orders</h5>
                    <p class="display-6 mb-0"><?= number_format($readyOrders) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-secondary">
                <div class="card-body">
                    <h5 class="card-title">Pending</h5>
                    <p class="display-6 mb-0"><?= number_format($pendingOrders) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Latest Orders</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Updated</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($latestOrders) === 0): ?>
                    <tr><td colspan="6" class="text-center">No orders have been created yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($latestOrders as $order): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['order_number']) ?></td>
                            <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                            <td><?= htmlspecialchars($order['service_name']) ?></td>
                            <td><?= htmlspecialchars($order['status_name']) ?></td>
                            <td>$<?= number_format($order['total_amount'], 2) ?></td>
                            <td><?= htmlspecialchars($order['updated_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
