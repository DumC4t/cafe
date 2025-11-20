<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// fetch user for display
$stmt = $conn->prepare('SELECT id, username, name, role FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: users.php');
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pass = trim($_POST['new_password'] ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');

    if ($new_pass === '' || $confirm === '') {
        $error = 'Please fill out both fields.';
    } elseif ($new_pass !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($new_pass) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param('si', $hashed, $user_id);
        $stmt->execute();
        $stmt->close();

        $success = 'Password reset successfully.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - Admin</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div style="display: flex; align-items: center; gap: 12px;">
        <img src="../logo.png" alt="Logo" class="logo-small">
        <div>
          <h2>User Details</h2>
          <p style="color: var(--text-secondary); font-size: 14px;">
            Reset password for account: <strong><?= htmlspecialchars($user['username']); ?></strong>
          </p>
        </div>
      </div>

      <div class="header-info">
        <span>Welcome, <?= htmlspecialchars($_SESSION['name']); ?> (Admin)</span>
        <a href="../logout.php" class="btn btn-primary">Logout</a>
      </div>
    </div>


      <main class="main-content">
        <h2 style="margin-bottom: 15px;">Reset Password</h2>

        <div class="order-info">
          <p><strong>Username:</strong> <?= htmlspecialchars($user['username']); ?></p>
          <p><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
          <p><strong>Role:</strong> <?= ucfirst($user['role']); ?></p>
        </div>

        <?php if ($success): ?>
          <div class="success-message">
            <h2>Success!</h2>
            <p><?= $success; ?></p>
          </div>
        <?php endif; ?>

        <?php if ($error): ?>
          <div class="error-message">
            <?= $error; ?>
          </div>
        <?php endif; ?>

        <form method="POST" class="login-form" style="max-width: 400px;">
          <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" required>
          </div>
          <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
          </div>

          <div class="action-buttons">
            <button type="submit" class="btn btn-primary">Set New Password</button>
            <a href="user-details.php?id=<?= $user['id']; ?>" class="btn btn-secondary">Back to User</a>
          </div>
        </form>
      </main>
    </div>
  </div>
</body>
</html>
