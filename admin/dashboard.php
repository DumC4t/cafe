<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// Get statistics
$student_count = $conn->query('SELECT COUNT(*) as count FROM users WHERE role = "student"')->fetch_assoc()['count'];
$teacher_count = $conn->query('SELECT COUNT(*) as count FROM users WHERE role = "teacher"')->fetch_assoc()['count'];
$staff_count = $conn->query('SELECT COUNT(*) as count FROM users WHERE role = "staff"')->fetch_assoc()['count'];
$admin_count = $conn->query('SELECT COUNT(*) as count FROM users WHERE role = "admin"')->fetch_assoc()['count'];
$total_orders = $conn->query('SELECT COUNT(*) as count FROM orders')->fetch_assoc()['count'];
$pending_orders = $conn->query('SELECT COUNT(*) as count FROM orders WHERE status = "pending"')->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Asianista</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <img src="../logo.png" alt="ACT Logo" class="logo-small">
            <div class="header-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (Admin)</span>
                <a href="../logout.php" class="btn btn-small">Logout</a>
            </div>
        </header>

        <div class="dashboard">
            <aside class="sidebar">
                <nav class="nav-menu">
                    <a href="dashboard.php" class="nav-item active">Dashboard</a>
                    <a href="users.php" class="nav-item">Users</a>
                    <a href="menu.php" class="nav-item">Menu</a>
                </nav>
            </aside>

            <main class="main-content">
                <h2>Admin Dashboard</h2>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Students</h3>
                        <p class="stat-number"><?php echo $student_count; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Teachers</h3>
                        <p class="stat-number"><?php echo $teacher_count; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Staff</h3>
                        <p class="stat-number"><?php echo $staff_count; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Admins</h3>
                        <p class="stat-number"><?php echo $admin_count; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Orders</h3>
                        <p class="stat-number"><?php echo $total_orders; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Pending Orders</h3>
                        <p class="stat-number"><?php echo $pending_orders; ?></p>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
