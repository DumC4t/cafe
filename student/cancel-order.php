<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../index.php');
    exit();
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = "pending"');
$stmt->bind_param('ii', $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header('Location: orders.php');
    exit();
}

// Cancel the order
$stmt = $conn->prepare('UPDATE orders SET status = "cancelled" WHERE id = ?');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$stmt->close();

header('Location: order-details.php?order_id=' . $order_id);
exit();
?>
