<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$selected_category = isset($_GET['category']) ? (int)$_GET['category'] : 1;
$categories = $conn->query('SELECT * FROM categories ORDER BY id');

$stmt = $conn->prepare('SELECT * FROM menu_items WHERE category_id = ?');
$stmt->bind_param('i', $selected_category);
$stmt->execute();
$items = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - Asianista</title>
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
                    <a href="dashboard.php" class="nav-item">Dashboard</a>
                    <a href="users.php" class="nav-item">Users</a>
                    <a href="menu.php" class="nav-item active">Menu</a>
                </nav>
            </aside>

            <main class="main-content">
                <h2>Menu Management</h2>
                <div class="category-tabs">
                    <?php $categories->data_seek(0); ?>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <a href="?category=<?php echo $cat['id']; ?>" 
                           class="tab <?php echo $cat['id'] === $selected_category ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    <?php endwhile; ?>
                </div>

                <table class="menu-table">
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
                                <td><?php echo $item['available'] ? 'Yes' : 'No'; ?></td>
                                <td>
                                    <a href="edit-item.php?id=<?php echo $item['id']; ?>" class="btn btn-small">Edit</a>
                                    <a href="delete-item.php?id=<?php echo $item['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <a href="add-item.php" class="btn btn-primary">Add New Item</a>
            </main>
        </div>
    </div>
</body>
</html>
