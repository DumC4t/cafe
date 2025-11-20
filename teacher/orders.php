<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../index.php');
    exit();
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$query = 'SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id';

if ($status_filter !== 'all') {
    $query .= ' WHERE o.status = ?';
}

$query .= ' ORDER BY o.order_date DESC';

if ($status_filter !== 'all') {
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $status_filter);
    $stmt->execute();
    $orders = $stmt->get_result();
    $stmt->close();
} else {
    $orders = $conn->query($query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Orders - Asianista</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <img src="../logo.png" alt="ACT Logo" class="logo-small">
            <div class="header-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="../logout.php" class="btn btn-small">Logout</a>
            </div>
        </header>

        <div class="dashboard">
            <aside class="sidebar">
                <nav class="nav-menu">
                    <a href="menu.php" class="nav-item">Menu</a>
                    <a href="orders.php" class="nav-item active">Orders</a>
                </nav>
            </aside>

            <main class="main-content">
                <h2>All Orders</h2>
                
                <!-- Add status filter tabs -->
                <div class="status-filter-tabs">
                    <a href="?status=all" class="filter-tab <?php echo $status_filter === 'all' ? 'active' : ''; ?>">All Orders</a>
                    <a href="?status=pending" class="filter-tab <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">Pending</a>
                    <a href="?status=preparing" class="filter-tab <?php echo $status_filter === 'preparing' ? 'active' : ''; ?>">Preparing</a>
                    <a href="?status=ready" class="filter-tab <?php echo $status_filter === 'ready' ? 'active' : ''; ?>">Ready</a>
                    <a href="?status=cancelled" class="filter-tab <?php echo $status_filter === 'cancelled' ? 'active' : ''; ?>">Cancelled</a>
                </div>

                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Student</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['name']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></td>
                                <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                                <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                <td><a href="order-details.php?order_id=<?php echo $order['id']; ?>" class="btn btn-small">View</a></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </main>
        </div>
    </div>
</body>
</html>
