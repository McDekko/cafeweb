<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_logged_in()) {
    flash('Please login to view your orders.', 'error');
    header('Location: login.php');
    exit;
}

$orders = get_order_history($_SESSION['user_id']);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="section-intro">
    <div class="section-header">
        <span>My Orders</span>
        <h2>Track completed purchases and payment details.</h2>
    </div>
    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <p>You have not placed any orders yet. Start with the <a href="menu.php">menu</a>.</p>
        </div>
    <?php else: ?>
        <div class="history-grid">
            <?php foreach ($orders as $order): ?>
                <article class="history-card hover-rise">
                    <div class="history-meta">
                        <span>Order #<?= sanitize($order['id']) ?></span>
                        <span><?= date('M j, Y', strtotime($order['created_at'])) ?></span>
                    </div>
                    <div class="history-details">
                        <span>Total</span>
                        <strong>$<?= number_format($order['total_price'], 2) ?></strong>
                    </div>
                    <div class="history-status">
                        <span>Status</span>
                        <strong><?= sanitize($order['status']) ?></strong>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


