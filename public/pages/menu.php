<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) {
        flash('Please login before adding items to cart.', 'error');
        header('Location: login.php');
        exit;
    }
    $menuId = intval($_POST['menu_id'] ?? 0);
    $quantity = max(1, intval($_POST['quantity'] ?? 1));
    if ($menuId) {
        $_SESSION['cart'][$menuId] = ($_SESSION['cart'][$menuId] ?? 0) + $quantity;
        flash('Added to cart.', 'success');
        header('Location: menu.php');
        exit;
    }
}

$category = sanitize($_GET['category'] ?? 'all');
$categories = ['all' => 'All', 'coffee' => 'Coffee', 'non-coffee' => 'Non-Coffee', 'food' => 'Food', 'snacks' => 'Snacks'];
$items = $category === 'all' ? get_menu_items() : get_menu_items($category);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="section-intro">
    <div class="section-header">
        <span>Menu</span>
        <h2>Explore our crafted selections.</h2>
    </div>
    <div class="category-filter">
        <?php foreach ($categories as $key => $label): ?>
            <a href="menu.php?category=<?= sanitize($key) ?>" class="button button-filter <?= $category === $key ? 'active' : '' ?>"><?= sanitize($label) ?></a>
        <?php endforeach; ?>
    </div>
    <div class="menu-grid menu-page-grid">
        <?php foreach ($items as $item): ?>
            <article class="menu-card hover-rise">
                <img src="<?= BASE_URL ?>assets/images/<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['name']) ?>">
                <div class="menu-info">
                    <div>
                        <h4><?= sanitize($item['name']) ?></h4>
                        <p><?= sanitize($item['description']) ?></p>
                    </div>
                    <span class="price">$<?= number_format($item['price'], 2) ?></span>
                </div>
                <form method="post" action="menu.php" class="menu-action">
                    <input type="hidden" name="menu_id" value="<?= sanitize($item['id']) ?>">
                    <button type="submit" class="button button-primary">Add to Cart</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


