<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Prevent deleting self
if ($user_id === $_SESSION['user_id']) {
    header('Location: users.php?error=Cannot delete your own account');
    exit();
}

$stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->close();

header('Location: users.php');
exit();
?>
