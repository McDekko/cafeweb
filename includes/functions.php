<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

if (!defined('BASE_URL')) {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $baseUrl = dirname(dirname(str_replace('\\', '/', $scriptName)));
    if ($baseUrl === '/' || $baseUrl === '\\' || $baseUrl === '.') {
        $baseUrl = '/';
    } else {
        $baseUrl = rtrim($baseUrl, '/') . '/';
    }
    define('BASE_URL', $baseUrl);
}

$config = require ROOT_PATH . '/config/db.php';

function db_connect()
{
    global $config;

    $host = $config['host'] ?? '127.0.0.1';
    $port = $config['port'] ?? 3306;
    $conn = new mysqli($host, $config['user'], $config['pass'], $config['name'], $port);
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function sanitize($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function display_flash()
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        echo '<div class="flash flash-' . sanitize($flash['type']) . '">' . sanitize($flash['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}

function current_user()
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $conn = db_connect();
    $stmt = $conn->prepare('SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user;
}

function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}

function is_admin()
{
    $user = current_user();
    return $user && $user['role'] === 'admin';
}

function get_menu_items($category = null)
{
    $conn = db_connect();
    if ($category) {
        $stmt = $conn->prepare('SELECT * FROM menu WHERE category = ? ORDER BY name ASC');
        $stmt->bind_param('s', $category);
    } else {
        $stmt = $conn->prepare('SELECT * FROM menu ORDER BY category, name ASC');
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    $stmt->close();
    $conn->close();
    return $items;
}

function get_menu_item($id)
{
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT * FROM menu WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $item;
}

function cart_items()
{
    $cart = $_SESSION['cart'] ?? [];
    $items = [];
    if (empty($cart)) {
        return $items;
    }

    $conn = db_connect();
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));

    $stmt = $conn->prepare('SELECT * FROM menu WHERE id IN (' . $placeholders . ')');
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $cart[$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $items[] = $row;
    }

    $stmt->close();
    $conn->close();
    return $items;
}

function cart_total()
{
    $items = cart_items();
    $total = 0;
    foreach ($items as $item) {
        $total += $item['subtotal'];
    }
    return $total;
}

function create_order($userId, $cart, $paymentMethod)
{
    $conn = db_connect();
    $conn->begin_transaction();
    try {
        $total = 0;
        foreach ($cart as $menuId => $quantity) {
            $item = get_menu_item($menuId);
            if ($item) {
                $total += $item['price'] * $quantity;
            }
        }

        $status = 'paid';
        $stmt = $conn->prepare('INSERT INTO orders (user_id, total_price, status, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->bind_param('ids', $userId, $total, $status);
        $stmt->execute();
        $orderId = $conn->insert_id;
        $stmt->close();

        foreach ($cart as $menuId => $quantity) {
            $stmt = $conn->prepare('INSERT INTO order_items (order_id, menu_id, quantity) VALUES (?, ?, ?)');
            $stmt->bind_param('iii', $orderId, $menuId, $quantity);
            $stmt->execute();
            $stmt->close();
        }

        $paymentStatus = 'completed';
        $paymentProof = 'REF-' . strtoupper(substr(md5($orderId . microtime(true)), 0, 10));
        $stmt = $conn->prepare('INSERT INTO payments (order_id, method, status, proof) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('isss', $orderId, $paymentMethod, $paymentStatus, $paymentProof);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        $conn->close();
        return $orderId;
    } catch (Exception $e) {
        $conn->rollback();
        $conn->close();
        return null;
    }
}

function get_order_history($userId)
{
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = [];
    while ($order = $result->fetch_assoc()) {
        $orders[] = $order;
    }
    $stmt->close();
    $conn->close();
    return $orders;
}

function get_order_items($orderId)
{
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT oi.quantity, m.name, m.price FROM order_items oi JOIN menu m ON oi.menu_id = m.id WHERE oi.order_id = ?');
    $stmt->bind_param('i', $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = [];
    while ($item = $result->fetch_assoc()) {
        $items[] = $item;
    }
    $stmt->close();
    $conn->close();
    return $items;
}

function get_reservation_history($userId)
{
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT * FROM reservations WHERE user_id = ? ORDER BY date DESC, time DESC');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $reservations = [];
    while ($reservation = $result->fetch_assoc()) {
        $reservations[] = $reservation;
    }
    $stmt->close();
    $conn->close();
    return $reservations;
}

function get_all_orders()
{
    $conn = db_connect();
    $query = 'SELECT o.*, u.name AS user_name, p.method AS payment_method, p.status AS payment_status, p.proof AS payment_proof
              FROM orders o
              JOIN users u ON o.user_id = u.id
              LEFT JOIN payments p ON p.order_id = o.id
              ORDER BY o.created_at DESC';

    $result = $conn->query($query);
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    $conn->close();
    return $orders;
}

function record_visit($path = null)
{
    $conn = db_connect();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $path = $path ?: ($_SERVER['REQUEST_URI'] ?? '/');
    $stmt = $conn->prepare('INSERT INTO site_visits (ip_address, path, created_at) VALUES (?, ?, NOW())');
    $stmt->bind_param('ss', $ip, $path);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

function get_visit_count()
{
    $conn = db_connect();
    $result = $conn->query('SELECT COUNT(*) AS total FROM site_visits');
    $row = $result->fetch_assoc();
    $conn->close();
    return intval($row['total'] ?? 0);
}

function get_unique_visitors()
{
    $conn = db_connect();
    $result = $conn->query('SELECT COUNT(DISTINCT ip_address) AS total FROM site_visits');
    $row = $result->fetch_assoc();
    $conn->close();
    return intval($row['total'] ?? 0);
}

function get_recent_visits($limit = 10)
{
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT * FROM site_visits ORDER BY created_at DESC LIMIT ?');
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $visits = [];
    while ($row = $result->fetch_assoc()) {
        $visits[] = $row;
    }
    $stmt->close();
    $conn->close();
    return $visits;
}

function get_all_reservations()
{
    $conn = db_connect();
    $query = 'SELECT r.*, u.name AS user_name, u.email FROM reservations r JOIN users u ON r.user_id = u.id ORDER BY r.date DESC, r.time DESC';
    $result = $conn->query($query);
    $reservations = [];
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
    $conn->close();
    return $reservations;
}

function get_all_users()
{
    $conn = db_connect();
    $result = $conn->query('SELECT id, name, email, role FROM users ORDER BY name ASC');
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $conn->close();
    return $users;
}

function get_admin_menu()
{
    return get_menu_items();
}

function get_order_item_count($orderId)
{
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT SUM(quantity) AS total FROM order_items WHERE order_id = ?');
    $stmt->bind_param('i', $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $row['total'] ?? 0;
}
