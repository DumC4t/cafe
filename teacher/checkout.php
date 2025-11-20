<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../index.php');
    exit();
}

$cart = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_data'])) {
    $cart = json_decode($_POST['cart_data'], true) ?: [];
}

$total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart)) {
    // Calculate total
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Create order
    $stmt = $conn->prepare('INSERT INTO orders (user_id, total_price) VALUES (?, ?)');
    $stmt->bind_param('id', $_SESSION['user_id'], $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Add order items
    foreach ($cart as $item) {
        $item_total = $item['price'] * $item['quantity'];
        $stmt = $conn->prepare('INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('iiii', $order_id, $item['id'], $item['quantity'], $item['price']);
        $stmt->execute();
        $stmt->close();
    }

    // Clear cart
    unset($_SESSION['cart']);
    $_SESSION['order_success'] = true;
    $_SESSION['order_id'] = $order_id;
    header('Location: order-confirmation.php?order_id=' . $order_id);
    exit();
}

// Calculate total from cart
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Asianista</title>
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

        <div class="checkout-wrapper">
            <h2>Order Summary</h2>
            
            <!-- Display cart items from localStorage on page load -->
            <div id="cart-container">
                <?php if (empty($cart)): ?>
                    <p class="empty-message">Your cart is empty</p>
                    <a href="menu.php" class="btn btn-primary">Back to Menu</a>
                <?php else: ?>
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="total-section">
                        <h3>Total: ₱<?php echo number_format($total, 2); ?></h3>
                    </div>

                    <form method="POST" class="checkout-form">
                        <input type="hidden" id="cart-data-input" name="cart_data" value="">
                        <button type="submit" class="btn btn-primary btn-large">Place Order</button>
                        <a href="menu.php" class="btn btn-secondary btn-large">Continue Shopping</a>
                    </form>
                <?php endif; ?>
            </div>
            
            <script>
                window.addEventListener('load', function() {
                    const cart = JSON.parse(localStorage.getItem('cart')) || [];
                    console.log('[v0] Cart loaded from localStorage:', cart);
                    
                    if (cart.length === 0) {
                        document.getElementById('cart-container').innerHTML = '<p class="empty-message">Your cart is empty</p><a href="menu.php" class="btn btn-primary">Back to Menu</a>';
                    } else {
                        // Rebuild the cart display
                        let html = '<table class="order-table"><thead><tr><th>Item</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr></thead><tbody>';
                        let total = 0;
                        
                        cart.forEach(item => {
                            const subtotal = item.price * item.quantity;
                            total += subtotal;
                            html += `<tr>
                                <td>${item.name}</td>
                                <td>₱${parseFloat(item.price).toFixed(2)}</td>
                                <td>${item.quantity}</td>
                                <td>₱${subtotal.toFixed(2)}</td>
                            </tr>`;
                        });
                        
                        html += '</tbody></table>';
                        html += `<div class="total-section"><h3>Total: ₱${total.toFixed(2)}</h3></div>`;
                        html += `<form method="POST" class="checkout-form">
                            <input type="hidden" id="cart-data-input" name="cart_data" value="">
                            <button type="submit" class="btn btn-primary btn-large">Place Order</button>
                            <a href="menu.php" class="btn btn-secondary btn-large">Continue Shopping</a>
                        </form>`;
                        
                        document.getElementById('cart-container').innerHTML = html;
                        
                        // Re-attach form submit listener
                        document.querySelector('.checkout-form').addEventListener('submit', function(e) {
                            const cartData = JSON.parse(localStorage.getItem('cart')) || [];
                            document.getElementById('cart-data-input').value = JSON.stringify(cartData);
                        });
                    }
                });
            </script>
        </div>
    </div>
</body>
</html>
