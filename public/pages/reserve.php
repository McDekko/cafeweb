<?php
require_once __DIR__ . '/../includes/functions.php';
$_base = '../';

if (!is_logged_in()) {
    flash('Please login to make a reservation.', 'error');
    header('Location: login.php');
    exit;
}

$date = date('Y-m-d');
$time = '18:00';
$people = 2;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = sanitize($_POST['reservation_date'] ?? '');
    $time = sanitize($_POST['reservation_time'] ?? '');
    $people = intval($_POST['people'] ?? 2);

    if (empty($date) || empty($time) || $people < 1) {
        $errors[] = 'Please complete all reservation fields.';
    }
    if (strtotime($date) < strtotime(date('Y-m-d'))) {
        $errors[] = 'Please choose a future date.';
    }

    if (empty($errors)) {
        $conn = db_connect();
        $stmt = $conn->prepare('INSERT INTO reservations (user_id, date, time, people) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('issi', $_SESSION['user_id'], $date, $time, $people);
        if ($stmt->execute()) {
            flash('Reservation confirmed for ' . sanitize($date) . ' at ' . sanitize($time) . '.', 'success');
            $stmt->close();
            $conn->close();
            header('Location: reserve.php');
            exit;
        }
        $errors[] = 'Could not save reservation. Please try again.';
        $stmt->close();
        $conn->close();
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="section-intro reservation-page">
    <div class="section-header">
        <span>Reserve a Table</span>
        <h2>Plan your next visit with ease.</h2>
    </div>
    <div class="reservation-grid">
        <div class="reservation-copy">
            <p>Take a seat in our cozy space. Reserve a table for your group with a few clicks and we will have everything ready for your arrival.</p>
            <ul>
                <li>Flexible seating for small groups</li>
                <li>Special requests handled with care</li>
                <li>Family-friendly atmosphere</li>
            </ul>
        </div>
        <form class="reservation-form" method="post" action="reserve.php">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= sanitize($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <label>Name</label>
            <input type="text" value="<?= sanitize(current_user()['name'] ?? '') ?>" disabled>
            <label>Date</label>
            <input type="date" name="reservation_date" value="<?= sanitize($date) ?>" required>
            <label>Time</label>
            <input type="time" name="reservation_time" value="<?= sanitize($time) ?>" required>
            <label>Number of People</label>
            <input type="number" name="people" value="<?= sanitize($people) ?>" min="1" required>
            <button type="submit" class="button button-primary">Confirm Reservation</button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


