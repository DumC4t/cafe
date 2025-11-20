<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: ../index.php');
    exit();
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Get all orders with filtering
$query = 'SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id';
if ($status_filter) {
    $query .= ' WHERE o.status = ?';
}
$query .= ' ORDER BY o.order_date DESC';

$stmt = $conn->prepare($query);
if ($status_filter) {
    $stmt->bind_param('s', $status_filter);
}
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Orders</title>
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
                    <a href="orders.php" class="nav-item active">Orders</a>
                    <a href="change-password.php" class="nav-item">Change Password</a>
                    <a href="inventory.php" class="nav-item">Inventory</a>
                </nav>
            </aside>

            <main class="main-content">
                <h2>Order Management</h2>
                
                <div class="filter-section">
                    <a href="orders.php" class="btn <?php echo !$status_filter ? 'btn-primary' : 'btn-secondary'; ?>">All Orders</a>
                    <a href="?status=pending" class="btn <?php echo $status_filter === 'pending' ? 'btn-primary' : 'btn-secondary'; ?>">Pending</a>
                    <a href="?status=preparing" class="btn <?php echo $status_filter === 'preparing' ? 'btn-primary' : 'btn-secondary'; ?>">Preparing</a>
                    <a href="?status=ready" class="btn <?php echo $status_filter === 'ready' ? 'btn-primary' : 'btn-secondary'; ?>">Ready</a>
                </div>

                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <a href="update-order.php?id=<?php echo $order['id']; ?>" class="btn btn-small">Update</a>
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
