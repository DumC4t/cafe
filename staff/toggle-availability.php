<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: ../index.php');
    exit();
}

$item_id = $_GET['id'] ?? 0;

if ($item_id) {
    $stmt = $conn->prepare('UPDATE menu_items SET available = NOT available WHERE id = ?');
    $stmt->bind_param('i', $item_id);
    $stmt->execute();
    $stmt->close();
}

header('Location: inventory.php');
exit();
