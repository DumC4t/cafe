<?php
require_once 'config.php';

// If user is already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asianista Click and Dine</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="login-wrapper">
            <div class="logo-section">
                <img src="logo.png" alt="ACT Logo" class="logo">
                <h1>Asianista's Click and Dine System</h1>
            </div>

            <div class="role-selection">
                <p>Select your role:</p>
                <div class="role-buttons">
                    <a href="login.php?role=student" class="btn btn-primary">Student</a>
                    <a href="login.php?role=teacher" class="btn btn-primary">Teacher</a>
                    <a href="login.php?role=staff" class="btn btn-primary">Canteen Staff</a>
                    <a href="login.php?role=admin" class="btn btn-primary">Admin</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
