<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: ../index.php');
    exit();
}

// Get all menu items with their stock
$items = $conn->query('SELECT * FROM menu_items ORDER BY category_id, name');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Inventory</title>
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
                    <a href="orders.php" class="nav-item">Orders</a>
                    <a href="change-password.php" class="nav-item">Change Password</a>
                    <a href="inventory.php" class="nav-item active">Inventory</a>
                </nav>
            </aside>

            <main class="main-content">
                <h2>Inventory Management</h2>

                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Price</th>
                            <th>Available</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $items->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $item['available'] ? 'status-ready' : 'status-pending'; ?>">
                                        <?php echo $item['available'] ? 'In Stock' : 'Out of Stock'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="toggle-availability.php?id=<?php echo $item['id']; ?>" class="btn btn-small">
                                        <?php echo $item['available'] ? 'Mark Out' : 'Mark In'; ?>
                                    </a>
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
