<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$orderId = intval($_GET['order_id'] ?? 0);
$order = null;
$items = [];

if ($orderId) {
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->bind_param('ii', $orderId, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    if ($order) {
        $items = get_order_items($orderId);
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="section-intro">
    <div class="section-header">
        <span>Payment success</span>
        <h2>Your order is confirmed.</h2>
    </div>
    <?php if (!$order): ?>
        <div class="empty-state">
            <p>We could not find the order. Please return to the <a href="menu.php">menu</a> or check your <a href="orders.php">order history</a>.</p>
        </div>
    <?php else: ?>
        <div class="success-card">
            <h3>Order #<?= sanitize($order['id']) ?> completed</h3>
            <p>Thanks for your purchase. Your payment has been recorded and your order is being prepared.</p>
            <div class="success-details">
                <span>Total</span>
                <strong>$<?= number_format($order['total_price'], 2) ?></strong>
            </div>
            <div class="success-details">
                <span>Status</span>
                <strong><?= sanitize($order['status']) ?></strong>
            </div>
            <div class="success-items">
                <?php foreach ($items as $item): ?>
                    <div class="success-item">
                        <span><?= sanitize($item['name']) ?> x <?= sanitize($item['quantity']) ?></span>
                        <span>$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <a href="orders.php" class="button button-primary">View Order History</a>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


