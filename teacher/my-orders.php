<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../index.php');
    exit();
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$query = 'SELECT * FROM orders WHERE user_id = ?';

if ($status_filter !== 'all') {
    $query .= ' AND status = ?';
}

$query .= ' ORDER BY order_date DESC';

if ($status_filter !== 'all') {
    $stmt = $conn->prepare($query);
    $stmt->bind_param('is', $_SESSION['user_id'], $status_filter);
    $stmt->execute();
    $orders = $stmt->get_result();
    $stmt->close();
} else {
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $orders = $stmt->get_result();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Asianista</title>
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
                    <a href="my-orders.php" class="nav-item active">My Orders</a>
                    <a href="change-password.php" class="nav-item">Change Password</a>
                    <a href="menu.php" class="nav-item">Menu</a>
                </nav>
            </aside>

            <main class="main-content">
                <h2>My Orders</h2>
                
                <div class="status-filter-tabs">
                    <a href="?status=all" class="filter-tab <?php echo $status_filter === 'all' ? 'active' : ''; ?>">All</a>
                    <a href="?status=pending" class="filter-tab <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">Pending</a>
                    <a href="?status=preparing" class="filter-tab <?php echo $status_filter === 'preparing' ? 'active' : ''; ?>">Preparing</a>
                    <a href="?status=ready" class="filter-tab <?php echo $status_filter === 'ready' ? 'active' : ''; ?>">Ready</a>
                    <a href="?status=cancelled" class="filter-tab <?php echo $status_filter === 'cancelled' ? 'active' : ''; ?>">Cancelled</a>
                </div>

                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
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
                                <td><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></td>
                                <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                                <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                <td>
                                    <a href="order-details.php?order_id=<?php echo $order['id']; ?>" class="btn btn-small">View</a>
                                    <?php if ($order['status'] === 'pending'): ?>
                                        <a href="cancel-order.php?order_id=<?php echo $order['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Cancel this order?');">Cancel</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </main>
        </div>
    </div>
</body>
</html>
