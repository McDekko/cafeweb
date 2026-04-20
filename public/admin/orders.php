<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$orders = get_all_orders();
?>
<?php include __DIR__ . '/header.php'; ?>
<section class="admin-page-section">
    <div class="section-header admin-section-header">
        <span>Orders</span>
        <h2>Full order history and payment details.</h2>
    </div>
    <div class="admin-table">
        <div class="table-row table-header">
            <span>Order</span>
            <span>Customer</span>
            <span>Total</span>
            <span>Payment</span>
            <span>Proof</span>
            <span>Date</span>
        </div>
        <?php foreach ($orders as $order): ?>
            <div class="table-row">
                <span>#<?= sanitize($order['id']) ?> (<?= get_order_item_count($order['id']) ?> items)</span>
                <span><?= sanitize($order['user_name']) ?></span>
                <span>$<?= number_format($order['total_price'], 2) ?></span>
                <span><?= sanitize($order['payment_method'] ?? 'N/A') ?> / <?= sanitize($order['payment_status'] ?? 'N/A') ?></span>
                <span><?= sanitize($order['payment_proof'] ?? '—') ?></span>
                <span><?= date('M j, Y', strtotime($order['created_at'])) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>


