<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../index.php');
    exit();
}

$selected_category = isset($_GET['category']) ? (int)$_GET['category'] : 1;
$categories = $conn->query('SELECT * FROM categories ORDER BY id');

$stmt = $conn->prepare('SELECT * FROM menu_items WHERE category_id = ? AND available = TRUE');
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
    <title>Teacher Dashboard - Menu - Asianista</title>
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
                    <!-- Added link to My Orders for teachers -->
                    <a href="my-orders.php" class="nav-item">My Orders</a>
                    <!-- Added change password link and removed "All Orders" link (only staff can see all orders) -->
                    <a href="change-password.php" class="nav-item">Change Password</a>
                    <!-- Changed Menu link to active state and added category navigation -->
                    <a href="menu.php" class="nav-item <?php echo !isset($_GET['category']) ? 'active' : ''; ?>">Menu</a>
                </nav>
            </aside>

            <main class="main-content">
                <h2>Order Menu</h2>
                <!-- Added category tabs for menu browsing -->
                <div class="category-tabs">
                    <?php $categories->data_seek(0); ?>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <a href="?category=<?php echo $cat['id']; ?>" 
                           class="tab <?php echo $cat['id'] === $selected_category ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    <?php endwhile; ?>
                </div>

                <!-- Changed from table view to grid view with Add to Cart buttons -->
                <div class="menu-grid">
                    <?php while ($item = $items->fetch_assoc()): ?>
                        <div class="menu-card">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="price">₱<?php echo number_format($item['price'], 2); ?></p>
                            <button class="btn btn-primary add-to-cart" data-item-id="<?php echo $item['id']; ?>" data-item-name="<?php echo htmlspecialchars($item['name']); ?>" data-item-price="<?php echo $item['price']; ?>">Add to Cart</button>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Added cart summary with checkout button -->
                <div class="cart-summary">
                    <span>Items in cart: <strong id="cart-count">0</strong></span>
                    <a href="checkout.php" class="btn btn-primary">Check Order</a>
                </div>
            </main>
        </div>
    </div>

    <script src="../cart.js"></script>
</body>
</html>
