<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (is_logged_in()) {
    header('Location: ../index.php');
    exit;
}

$email = '';
$name = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = 'Please fill in all fields.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if (empty($errors)) {
        $conn = db_connect();
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'This email is already registered.';
        }
        $stmt->close();

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "user")');
            $stmt->bind_param('sss', $name, $email, $hash);
            $stmt->execute();
            $stmt->close();
            $conn->close();
            flash('Your account is ready. Please login.', 'success');
            header('Location: login.php');
            exit;
        }
        $conn->close();
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="auth-page">
    <div class="auth-card">
        <h2>Create an account</h2>
        <p>Join Cafe Ember and order your favorite drinks with one easy checkout.</p>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= sanitize($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" action="register.php" class="auth-form">
            <label>Name</label>
            <input type="text" name="name" value="<?= $name ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?= $email ?>" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
            <button type="submit" class="button button-primary">Register</button>
        </form>
        <p class="small-text">Already registered? <a href="login.php">Login here</a>.</p>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


