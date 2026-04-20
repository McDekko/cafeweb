<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$totalVisits = get_visit_count();
$uniqueVisitors = get_unique_visitors();
$visits = get_recent_visits(15);
?>
<?php include __DIR__ . '/header.php'; ?>
<section class="admin-page-section">
    <div class="section-header admin-section-header">
        <span>Visitors</span>
        <h2>Website traffic and recent page activity.</h2>
    </div>
    <div class="dashboard-stats">
        <div class="stat-card">
            <span>Total Visits</span>
            <strong><?= number_format($totalVisits) ?></strong>
        </div>
        <div class="stat-card">
            <span>Unique Visitors</span>
            <strong><?= number_format($uniqueVisitors) ?></strong>
        </div>
    </div>
    <div class="admin-table" style="margin-top:1.5rem;">
        <div class="table-row table-header">
            <span>IP Address</span>
            <span>Page</span>
            <span>Visited</span>
        </div>
        <?php foreach ($visits as $visit): ?>
            <div class="table-row">
                <span><?= sanitize($visit['ip_address']) ?></span>
                <span><?= sanitize($visit['path']) ?></span>
                <span><?= date('M j, Y H:i', strtotime($visit['created_at'])) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>


