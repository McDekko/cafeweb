<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$users = get_all_users();
?>
<?php include __DIR__ . '/header.php'; ?>
<section class="admin-page-section">
    <div class="section-header admin-section-header">
        <span>Users</span>
        <h2>Registered members and roles.</h2>
    </div>
    <div class="admin-table">
        <div class="table-row table-header">
            <span>Name</span>
            <span>Email</span>
            <span>Role</span>
        </div>
        <?php foreach ($users as $user): ?>
            <div class="table-row">
                <span><?= sanitize($user['name']) ?></span>
                <span><?= sanitize($user['email']) ?></span>
                <span><?= sanitize($user['role']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>


