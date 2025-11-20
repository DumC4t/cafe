<?php
require_once 'config.php';

$role = isset($_GET['role']) ? $_GET['role'] : '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password';
    } else {
        $stmt = $conn->prepare('SELECT id, name, role, password FROM users WHERE username = ? AND role = ?');
        $stmt->bind_param('ss', $username, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            $password_valid = false;
            
            // Try password_verify first (for new accounts created by staff)
            if (password_verify($password, $user['password'])) {
                $password_valid = true;
            } 
            // Fall back to MD5 for old accounts
            elseif (md5($password) === $user['password']) {
                $password_valid = true;
            }
            
            if ($password_valid) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $username;
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Invalid username or password';
            }
        } else {
            $error = 'Invalid username or password';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Asianista Click and Dine</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="login-wrapper">
            <div class="logo-section">
                <img src="logo.png" alt="ACT Logo" class="logo">
                <h2>ACT Senior High School</h2>
            </div>

            <form method="POST" class="login-form">
                <input type="hidden" name="role" value="<?php echo htmlspecialchars($role); ?>">
                
                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Enter</button>
                <a href="index.php" class="btn btn-secondary btn-block">Back</a>
            </form>
        </div>
    </div>
</body>
</html>
