<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_logged_in()) {
    flash('Please login to manage your cart.', 'error');
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['quantity'] as $id => $quantity) {
        $id = intval($id);
        $quantity = max(0, intval($quantity));
        if ($quantity === 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $quantity;
        }
    }
    flash('Cart updated successfully.', 'success');
    header('Location: cart.php');
    exit;
}

$items = cart_items();
$total = cart_total();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="section-intro">
    <div class="section-header">
        <span>Your Cart</span>
        <h2>Review items before checkout.</h2>
    </div>
    <?php if (empty($items)): ?>
        <div class="empty-state">
            <p>Your cart is empty. Browse the <a href="menu.php">menu</a> and add something delicious.</p>
        </div>
    <?php else: ?>
        <form method="post" action="cart.php" class="cart-table">
            <div class="cart-header">
                <span>Item</span>
                <span>Qty</span>
                <span>Price</span>
                <span>Total</span>
            </div>
            <?php foreach ($items as $item): ?>
                <div class="cart-row">
                    <div>
                        <strong><?= sanitize($item['name']) ?></strong>
                        <small><?= sanitize($item['description']) ?></small>
                    </div>
                    <div><input type="number" name="quantity[<?= sanitize($item['id']) ?>]" value="<?= sanitize($item['quantity']) ?>" min="0"></div>
                    <div>$<?= number_format($item['price'], 2) ?></div>
                    <div>$<?= number_format($item['subtotal'], 2) ?></div>
                </div>
            <?php endforeach; ?>
            <div class="cart-summary">
                <span>Subtotal</span>
                <strong>$<?= number_format($total, 2) ?></strong>
            </div>
            <div class="cart-actions">
                <button type="submit" class="button button-secondary">Update Cart</button>
                <a href="checkout.php" class="button button-primary">Checkout</a>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


