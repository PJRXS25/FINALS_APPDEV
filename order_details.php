<?php
require_once __DIR__ . '/includes/init.php';

require_customer();

$customerId = current_customer_id();
$orderId = (int) ($_GET['id'] ?? 0);

$orderStmt = db()->prepare('SELECT * FROM orders WHERE id = :id AND customer_id = :customer_id LIMIT 1');
$orderStmt->execute(['id' => $orderId, 'customer_id' => $customerId]);
$order = $orderStmt->fetch();

if (!$order) {
    set_flash('warning', 'Order not found.');
    redirect('order_history.php');
}

$itemsStmt = db()->prepare('SELECT * FROM order_items WHERE order_id = :order_id');
$itemsStmt->execute(['order_id' => $orderId]);
$items = $itemsStmt->fetchAll();

$paymentStmt = db()->prepare('SELECT * FROM payments WHERE order_id = :order_id LIMIT 1');
$paymentStmt->execute(['order_id' => $orderId]);
$payment = $paymentStmt->fetch();

$pageTitle = 'Order Details';
include __DIR__ . '/templates/header.php';
?>
<section class="section-band py-4">
    <div class="container">
        <h1 class="h2 fw-bold mb-1">Order Details</h1>
        <p class="text-muted mb-0">Reference Number: <?= e($order['reference_number']) ?></p>
    </div>
</section>
<section class="py-4">
    <div class="container">
        <?php display_flash(); ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Items</h2>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= e($item['product_name']) ?></td>
                                        <td><?= e(money($item['price'])) ?></td>
                                        <td><?= (int) $item['quantity'] ?></td>
                                        <td><?= e(money($item['subtotal'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Summary</h2>
                        <p><strong>Status:</strong> <span class="badge text-bg-<?= badge_class($order['order_status']) ?>"><?= e(ucfirst($order['order_status'])) ?></span></p>
                        <p><strong>Payment:</strong> <?= e($payment['method'] ?? $order['payment_method']) ?></p>
                        <p><strong>Payment Status:</strong> <?= e(ucfirst($order['payment_status'])) ?></p>
                        <p><strong>Shipping Address:</strong><br><?= nl2br(e($order['shipping_address'])) ?></p>
                        <p class="h5"><strong>Total:</strong> <?= e(money($order['total_amount'])) ?></p>
                        <a class="btn btn-outline-primary w-100" href="<?= url('order_history.php') ?>">Back to Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/templates/footer.php'; ?>

