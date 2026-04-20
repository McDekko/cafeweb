<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$orders = get_all_orders();
$reservations = get_all_reservations();
$users = get_all_users();
$menuItems = get_admin_menu();
$totalSales = array_reduce($orders, fn($sum, $order) => $sum + $order['total_price'], 0);
$totalVisits = get_visit_count();
$uniqueVisitors = get_unique_visitors();
?>
<?php include __DIR__ . '/header.php'; ?>
<section class="admin-dashboard">
    <div class="dashboard-welcome">
        <h1>Welcome back, Admin.</h1>
        <p>Overview of orders, reservations, and menu management.</p>
    </div>
    <div class="dashboard-stats">
        <div class="stat-card">
            <span>Total Orders</span>
            <strong><?= count($orders) ?></strong>
        </div>
        <div class="stat-card">
            <span>Total Reservations</span>
            <strong><?= count($reservations) ?></strong>
        </div>
        <div class="stat-card">
            <span>Users</span>
            <strong><?= count($users) ?></strong>
        </div>
        <div class="stat-card">
            <span>Visitors</span>
            <strong><?= number_format($totalVisits) ?></strong>
        </div>
        <div class="stat-card">
            <span>Unique Visits</span>
            <strong><?= number_format($uniqueVisitors) ?></strong>
        </div>
        <div class="stat-card">
            <span>Revenue</span>
            <strong>$<?= number_format($totalSales, 2) ?></strong>
        </div>
    </div>
    <div class="admin-preview-grid">
        <div class="admin-preview-card">
            <h3>Recent Orders</h3>
            <?php foreach (array_slice($orders, 0, 4) as $order): ?>
                <div class="preview-row">
                    <span>#<?= sanitize($order['id']) ?> - <?= sanitize($order['user_name']) ?></span>
                    <strong>$<?= number_format($order['total_price'], 2) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="admin-preview-card">
            <h3>Upcoming Reservations</h3>
            <?php foreach (array_slice($reservations, 0, 4) as $reservation): ?>
                <div class="preview-row">
                    <span><?= sanitize($reservation['user_name']) ?> • <?= sanitize($reservation['date']) ?></span>
                    <strong><?= sanitize($reservation['time']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>


