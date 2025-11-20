<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$role_filter = isset($_GET['role']) ? $_GET['role'] : '';

// Get users with optional role filter
$query = 'SELECT id, username, name, role FROM users';
if ($role_filter && in_array($role_filter, ['student', 'teacher', 'staff', 'admin'])) {
    $query .= ' WHERE role = ?';
}
$query .= ' ORDER BY role, name';

$stmt = $conn->prepare($query);
if ($role_filter && in_array($role_filter, ['student', 'teacher', 'staff', 'admin'])) {
    $stmt->bind_param('s', $role_filter);
}
$stmt->execute();
$users = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Asianista</title>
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
                    <a href="users.php" class="nav-item active">Users</a>
                    <a href="menu.php" class="nav-item">Menu</a>
                </nav>
            </aside>

            <main class="main-content">
                <h2>User Management</h2>
                
                <div class="filter-section">
                    <a href="users.php" class="btn <?php echo !$role_filter ? 'btn-primary' : 'btn-secondary'; ?>">All Users</a>
                    <a href="?role=student" class="btn <?php echo $role_filter === 'student' ? 'btn-primary' : 'btn-secondary'; ?>">Students</a>
                    <a href="?role=teacher" class="btn <?php echo $role_filter === 'teacher' ? 'btn-primary' : 'btn-secondary'; ?>">Teachers</a>
                    <a href="?role=staff" class="btn <?php echo $role_filter === 'staff' ? 'btn-primary' : 'btn-secondary'; ?>">Staff</a>
                    <a href="?role=admin" class="btn <?php echo $role_filter === 'admin' ? 'btn-primary' : 'btn-secondary'; ?>">Admins</a>
                </div>

                <a href="create-user.php" class="btn btn-primary">Create New User</a>

                <table class="users-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo ucfirst($user['role']); ?></td>
                                <td>
                                    <a href="user-details.php?id=<?php echo $user['id']; ?>" class="btn btn-small">View</a>
                                    <a href="delete-user.php?id=<?php echo $user['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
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
