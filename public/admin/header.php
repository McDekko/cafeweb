<?php
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Cafe Ember</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<header class="admin-header">
    <div class="brand"><a href="<?= BASE_URL ?>admin/dashboard.php">Cafe Ember Admin</a></div>
    <nav class="admin-nav">
        <a href="<?= BASE_URL ?>admin/dashboard.php">Dashboard</a>
        <a href="<?= BASE_URL ?>admin/orders.php">Orders</a>
        <a href="<?= BASE_URL ?>admin/transactions.php">Transactions</a>
        <a href="<?= BASE_URL ?>admin/visitors.php">Visitors</a>
        <a href="<?= BASE_URL ?>admin/reservations.php">Reservations</a>
        <a href="<?= BASE_URL ?>admin/menu.php">Menu</a>
        <a href="<?= BASE_URL ?>admin/users.php">Users</a>
        <a href="<?= BASE_URL ?>admin/login.php?logout=1" class="button button-slim">Logout</a>
    </nav>
</header>
<main class="page-shell admin-shell">
    <?php display_flash(); ?>


