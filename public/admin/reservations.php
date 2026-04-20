<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$reservations = get_all_reservations();
?>
<?php include __DIR__ . '/header.php'; ?>
<section class="admin-page-section">
    <div class="section-header admin-section-header">
        <span>Reservations</span>
        <h2>Upcoming bookings from your guests.</h2>
    </div>
    <div class="admin-table">
        <div class="table-row table-header">
            <span>Guest</span>
            <span>Date</span>
            <span>Time</span>
            <span>People</span>
            <span>Email</span>
        </div>
        <?php foreach ($reservations as $reservation): ?>
            <div class="table-row">
                <span><?= sanitize($reservation['user_name']) ?></span>
                <span><?= sanitize($reservation['date']) ?></span>
                <span><?= sanitize($reservation['time']) ?></span>
                <span><?= sanitize($reservation['people']) ?></span>
                <span><?= sanitize($reservation['email']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>


