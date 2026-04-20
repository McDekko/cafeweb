<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$editItem = null;
$errors = [];
$categories = ['coffee', 'non-coffee', 'food', 'snacks'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize($_POST['action'] ?? '');
    $conn = db_connect();

    if ($action === 'add') {
        $name = sanitize($_POST['name'] ?? '');
        $category = sanitize($_POST['category'] ?? 'coffee');
        $price = floatval($_POST['price'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $image = sanitize($_POST['image'] ?? 'coffee-1.svg');

        if (!$name || !$description || $price <= 0) {
            $errors[] = 'Complete all fields for a new menu item.';
        }
        if (empty($errors)) {
            $stmt = $conn->prepare('INSERT INTO menu (name, category, price, description, image) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('ssdss', $name, $category, $price, $description, $image);
            $stmt->execute();
            $stmt->close();
            flash('Menu item added successfully.', 'success');
            header('Location: menu.php');
            exit;
        }
    }

    if ($action === 'update') {
        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $category = sanitize($_POST['category'] ?? 'coffee');
        $price = floatval($_POST['price'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $image = sanitize($_POST['image'] ?? 'coffee-1.svg');

        if (!$id || !$name || !$description || $price <= 0) {
            $errors[] = 'Complete all fields to update the item.';
        }
        if (empty($errors)) {
            $stmt = $conn->prepare('UPDATE menu SET name = ?, category = ?, price = ?, description = ?, image = ? WHERE id = ?');
            $stmt->bind_param('ssdssi', $name, $category, $price, $description, $image, $id);
            $stmt->execute();
            $stmt->close();
            flash('Menu item updated.', 'success');
            header('Location: menu.php');
            exit;
        }
    }

    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare('DELETE FROM menu WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            flash('Menu item removed.', 'success');
            header('Location: menu.php');
            exit;
        }
    }
    $conn->close();
}

if (!empty($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $editItem = get_menu_item($editId);
}

$items = get_admin_menu();
?>
<?php include __DIR__ . '/header.php'; ?>
<section class="admin-page-section">
    <div class="section-header admin-section-header">
        <span>Menu Management</span>
        <h2>Add, edit, and remove menu items.</h2>
    </div>
    <div class="admin-action-grid">
        <div class="menu-management-panel">
            <h3><?= $editItem ? 'Edit Item' : 'Add New Item' ?></h3>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= sanitize($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="post" action="menu.php" class="admin-form">
                <?php if ($editItem): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= sanitize($editItem['id']) ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="add">
                <?php endif; ?>
                <label>Name</label>
                <input type="text" name="name" value="<?= sanitize($editItem['name'] ?? '') ?>" required>
                <label>Category</label>
                <select name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= sanitize($cat) ?>" <?= ($editItem['category'] ?? '') === $cat ? 'selected' : '' ?>><?= ucfirst($cat) ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Price</label>
                <input type="number" step="0.01" name="price" value="<?= sanitize($editItem['price'] ?? '') ?>" required>
                <label>Description</label>
                <textarea name="description" rows="4" required><?= sanitize($editItem['description'] ?? '') ?></textarea>
                <label>Image file</label>
                <input type="text" name="image" value="<?= sanitize($editItem['image'] ?? 'coffee-1.svg') ?>" required>
                <button type="submit" class="button button-primary"><?= $editItem ? 'Update Item' : 'Add Item' ?></button>
                <?php if ($editItem): ?>
                    <a href="menu.php" class="button button-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="admin-table menu-admin-table">
            <div class="table-row table-header">
                <span>Name</span>
                <span>Category</span>
                <span>Price</span>
                <span>Actions</span>
            </div>
            <?php foreach ($items as $item): ?>
                <div class="table-row">
                    <span><?= sanitize($item['name']) ?></span>
                    <span><?= ucfirst(sanitize($item['category'])) ?></span>
                    <span>$<?= number_format($item['price'], 2) ?></span>
                    <span class="admin-actions">
                        <a href="menu.php?edit=<?= sanitize($item['id']) ?>" class="button button-slim">Edit</a>
                        <form method="post" action="menu.php" class="inline-form" onsubmit="return confirm('Delete this menu item?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= sanitize($item['id']) ?>">
                            <button type="submit" class="button button-danger button-slim">Delete</button>
                        </form>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>


