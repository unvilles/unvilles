<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Require admin login
if (!isLoggedIn() || !isAdmin()) {
    setMessage('error', 'Access denied. Admin privileges required.');
    redirect('../login.php');
}

$users = getAllUsers();

$pageTitle = 'Manage Users';
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <div class="sidebar">
            <h3 class="mb-2">⚙️ Admin Panel</h3>
            <ul>
                <li><a href="index.php">📊 Dashboard</a></li>
                <li><a href="users.php" class="active">👥 Users</a></li>
                <li><a href="festivals.php">🎪 Festivals</a></li>
                <li><a href="applications.php">📝 Applications</a></li>
                <li><a href="search.php">🔍 Search</a></li>
                <li><a href="../dashboard.php">← Back to Site</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h2 class="mb-2">Manage Users</h2>
            
            <?php if (count($users) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Full Name</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Country</th>
                                <th>Role</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo sanitize($user['username']); ?></td>
                                    <td><?php echo sanitize($user['email']); ?></td>
                                    <td><?php echo sanitize($user['full_name'] ?: '-'); ?></td>
                                    <td><?php echo sanitize($user['phone'] ?: '-'); ?></td>
                                    <td><?php echo sanitize($user['city'] ?: '-'); ?></td>
                                    <td><?php echo sanitize($user['country'] ?: '-'); ?></td>
                                    <td>
                                        <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-danger' : 'badge-info'; ?>">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No users found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
