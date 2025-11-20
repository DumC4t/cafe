<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$role = $_SESSION['role'];

if ($role === 'student') {
    header('Location: student/menu.php');
} elseif ($role === 'teacher') {
    header('Location: teacher/menu.php');
} elseif ($role === 'staff') {
    header('Location: staff/inventory.php');
} elseif ($role === 'admin') {
    header('Location: admin/dashboard.php');
} else {
    header('Location: index.php');
}
exit();
?>
