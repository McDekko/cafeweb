<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

if (is_admin()) {
    header('Location: dashboard.php');
    exit;
}

$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = 'Fill in both fields.';
    }

    if (empty($errors)) {
        $conn = db_connect();
        $stmt = $conn->prepare('SELECT id, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($id, $hash, $role);
        if ($stmt->fetch() && password_verify($password, $hash) && $role === 'admin') {
            $_SESSION['user_id'] = $id;
            $stmt->close();
            $conn->close();
            header('Location: dashboard.php');
            exit;
        }
        $errors[] = 'Invalid admin credentials.';
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Cafe Ember</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body class="admin-login-body">
    <section class="auth-page admin-login-card">
        <div class="auth-card">
            <h2>Admin Login</h2>
            <p>Secure access for cafe managers and staff.</p>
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
        </div>
    </section>
</body>
</html>


