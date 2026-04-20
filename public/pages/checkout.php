<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_logged_in()) {
    flash('Please login before checkout.', 'error');
    header('Location: login.php');
    exit;
}

$items = cart_items();
if (empty($items)) {
    flash('Your cart is empty. Add items before checking out.', 'error');
    header('Location: menu.php');
    exit;
}

$total = cart_total();
$paymentMethod = 'cod';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentMethod = sanitize($_POST['payment_method'] ?? 'cod');
    $allowed = ['cod', 'bank-transfer', 'e-wallet'];
    if (!in_array($paymentMethod, $allowed, true)) {
        $errors[] = 'Select a valid payment method.';
    }
    if (empty($errors)) {
        $orderId = create_order($_SESSION['user_id'], $_SESSION['cart'] ?? [], $paymentMethod);
        if ($orderId) {
            unset($_SESSION['cart']);
            header('Location: payment-success.php?order_id=' . intval($orderId));
            exit;
        }
        $errors[] = 'Unable to complete the order. Please try again.';
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="section-intro">
    <div class="section-header">
        <span>Checkout</span>
        <h2>Choose your payment method and confirm.</h2>
    </div>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= sanitize($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <div class="checkout-grid">
        <div class="checkout-summary">
            <h3>Order Summary</h3>
            <?php foreach ($items as $item): ?>
                <div class="checkout-item">
                    <span><?= sanitize($item['name']) ?> x <?= sanitize($item['quantity']) ?></span>
                    <span>$<?= number_format($item['subtotal'], 2) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="checkout-total">
                <strong>Total</strong>
                <strong>$<?= number_format($total, 2) ?></strong>
            </div>
        </div>
        <form method="post" action="checkout.php" class="checkout-form">
            <h3>Payment Options</h3>
            <label class="radio-field">
                <input type="radio" name="payment_method" value="cod" <?= $paymentMethod === 'cod' ? 'checked' : '' ?>> Cash on Delivery
            </label>
            <label class="radio-field">
                <input type="radio" name="payment_method" value="bank-transfer" <?= $paymentMethod === 'bank-transfer' ? 'checked' : '' ?>> Bank Transfer
            </label>
            <label class="radio-field">
                <input type="radio" name="payment_method" value="e-wallet" <?= $paymentMethod === 'e-wallet' ? 'checked' : '' ?>> E-Wallet
            </label>
            <button type="submit" class="button button-primary">Confirm Payment</button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


