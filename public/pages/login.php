<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (is_logged_in()) {
    header('Location: ../index.php');
    exit;
}

$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = 'Please enter both email and password.';
    }

    if (empty($errors)) {
        $conn = db_connect();
        $stmt = $conn->prepare('SELECT id, password FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($id, $hash);
        if ($stmt->fetch() && password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $stmt->close();
            $conn->close();
            flash('Welcome back!', 'success');
            header('Location: ../index.php');
            exit;
        }
        $errors[] = 'Invalid email or password.';
        $stmt->close();
        $conn->close();
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="auth-page">
    <div class="auth-card">
        <h2>Login to Cafe Ember</h2>
        <p>Access your orders, save reservations, and checkout smoothly.</p>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= sanitize($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" action="login.php" class="auth-form">
            <label>Email</label>
            <input type="email" name="email" value="<?= $email ?>" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" class="button button-primary">Login</button>
        </form>
        <p class="small-text">New customer? <a href="register.php">Create an account</a>.</p>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


