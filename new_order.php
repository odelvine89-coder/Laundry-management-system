<?php
require_once 'auth.php';
requireLogin();
$db = getDb();
$message = '';
$error = '';

$customers = $db->query('SELECT id, first_name, last_name FROM customers ORDER BY first_name, last_name')->fetchAll();
$services = $db->query('SELECT id, name, price FROM services ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerId = filter_input(INPUT_POST, 'customer_id', FILTER_VALIDATE_INT);
    $serviceId = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);
    $itemCount = filter_input(INPUT_POST, 'item_count', FILTER_VALIDATE_INT);
    $pickupDate = trim($_POST['pickup_date'] ?? '');
    $deliveryDate = trim($_POST['delivery_date'] ?? '');
    $specialInstructions = trim($_POST['special_instructions'] ?? '');

    if (!$customerId || !$serviceId || !$itemCount || $itemCount < 1) {
        $error = 'Please select a customer, service, and enter a valid item count.';
    } else {
        $service = $db->prepare('SELECT price FROM services WHERE id = ?');
        $service->execute([$serviceId]);
        $serviceData = $service->fetch();

        if (!$serviceData) {
            $error = 'Selected service is not valid.';
        } else {
            $totalAmount = $serviceData['price'] * $itemCount;
            $orderNumber = 'LR-' . strtoupper(uniqid()) ;

            $stmt = $db->prepare('INSERT INTO orders (order_number, customer_id, service_id, item_count, total_amount, pickup_date, delivery_date, special_instructions) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $orderNumber,
                $customerId,
                $serviceId,
                $itemCount,
                $totalAmount,
                $pickupDate ?: null,
                $deliveryDate ?: null,
                $specialInstructions,
            ]);

            $message = 'Order created successfully. Order number: ' . htmlspecialchars($orderNumber);
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Order | <?= APP_NAME ?></title>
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
                <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="customers.php">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link active" href="new_order.php">New Order</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h1>Create New Order</h1>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php elseif ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (count($customers) === 0): ?>
        <div class="alert alert-warning">No customers found. Please add a customer first on the <a href="customers.php">Customers</a> page.</div>
    <?php elseif (count($services) === 0): ?>
        <div class="alert alert-warning">No services found. Please add services in the database before creating orders.</div>
    <?php else: ?>
        <div class="card">
            <div class="card-body">
                <form method="post" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Customer</label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">Select customer</option>
                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service</label>
                            <select name="service_id" class="form-select" required>
                                <option value="">Select service</option>
                                <?php foreach ($services as $service): ?>
                                    <option value="<?= $service['id'] ?>"><?= htmlspecialchars($service['name']) ?> ($<?= number_format($service['price'], 2) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Item Count</label>
                            <input type="number" name="item_count" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pickup Date</label>
                            <input type="date" name="pickup_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Delivery Date</label>
                            <input type="date" name="delivery_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Special Instructions</label>
                            <textarea name="special_instructions" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Order</button>
                        <a href="orders.php" class="btn btn-secondary">View All Orders</a>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
