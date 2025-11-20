<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../index.php');
    exit();
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if (!$order_id) {
    header('Location: my-orders.php');
    exit();
}

// Get order
$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order || $order['status'] !== 'pending') {
    header('Location: my-orders.php');
    exit();
}

// Cancel order
$stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
$status = 'cancelled';
$stmt->bind_param('si', $status, $order_id);
$stmt->execute();
$stmt->close();

header('Location: my-orders.php?status=cancelled');
exit();
?>
