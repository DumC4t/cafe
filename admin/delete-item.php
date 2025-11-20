<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$item_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare('DELETE FROM menu_items WHERE id = ?');
$stmt->bind_param('i', $item_id);
$stmt->execute();
$stmt->close();

header('Location: menu.php');
exit();
?>
