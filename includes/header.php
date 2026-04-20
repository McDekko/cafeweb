<?php
if (!isset($_base)) {
    $_base = '';
}
$user = current_user();
record_visit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Ember</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="preloader" id="preloader">
    <div class="loader-ring"></div>
    <div class="loader-text">brewing your moment...</div>
</div>
<header class="main-header">
    <div class="brand">
        <a href="<?= BASE_URL ?>index.php">Cafe Ember</a>
    </div>
    <nav class="nav-bar">
        <a href="<?= BASE_URL ?>index.php">Home</a>
        <a href="<?= BASE_URL ?>pages/menu.php">Menu</a>
        <a href="<?= BASE_URL ?>pages/reserve.php">Reserve</a>
        <a href="<?= BASE_URL ?>pages/orders.php">My Orders</a>
        <?php if ($user): ?>
            <a href="<?= BASE_URL ?>pages/cart.php">Cart</a>
        <?php endif; ?>
        <?php if ($user): ?>
            <a href="<?= BASE_URL ?>pages/logout.php" class="button button-slim">Logout</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>pages/login.php" class="button button-slim">Login</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page-shell">
    <?php display_flash(); ?>
