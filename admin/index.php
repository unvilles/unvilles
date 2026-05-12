<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Require admin login
if (!isLoggedIn() || !isAdmin()) {
    setMessage('error', 'Access denied. Admin privileges required.');
    redirect('../login.php');
}

$user = getCurrentUser();
$stats = getDashboardStats();

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <div class="sidebar">
            <h3 class="mb-2">⚙️ Admin Panel</h3>
            <ul>
                <li><a href="index.php" class="active">📊 Dashboard</a></li>
                <li><a href="users.php">👥 Users</a></li>
                <li><a href="festivals.php">🎪 Festivals</a></li>
                <li><a href="applications.php">📝 Applications</a></li>
                <li><a href="search.php">🔍 Search</a></li>
                <li><a href="../dashboard.php">← Back to Site</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h2 class="mb-2">Admin Dashboard</h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $stats['total_users']; ?></h3>
                    <p>Total Users</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['total_ensembles']; ?></h3>
                    <p>Total Ensembles</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['total_festivals']; ?></h3>
                    <p>Total Festivals</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['total_applications']; ?></h3>
                    <p>Total Applications</p>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, var(--warning), #f57c00);">
                    <h3><?php echo $stats['pending_applications']; ?></h3>
                    <p>Pending Review</p>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, var(--success), #388e3c);">
                    <h3><?php echo $stats['approved_applications']; ?></h3>
                    <p>Approved</p>
                </div>
            </div>
            
            <h3 class="mt-3 mb-2">Quick Actions</h3>
            <div class="grid grid-3">
                <a href="festivals.php?action=create" class="card">
                    <div class="card-body text-center">
                        <h4>Create Festival</h4>
                        <p>Add new event</p>
                    </div>
                </a>
                <a href="applications.php?status=pending" class="card">
                    <div class="card-body text-center">
                        <h4>Review Applications</h4>
                        <p><?php echo $stats['pending_applications']; ?> pending</p>
                    </div>
                </a>
                <a href="users.php" class="card">
                    <div class="card-body text-center">
                        <h4>Manage Users</h4>
                        <p>View all users</p>
                    </div>
                </a>
            </div>
            
            <hr class="mt-3 mb-3">
            
            <h3 class="mb-2">Recent Applications</h3>
            <?php
            $recentApps = array_slice(getAllApplications(), 0, 10);
            if (count($recentApps) > 0):
            ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Festival</th>
                                <th>Ensemble</th>
                                <th>User</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentApps as $app): ?>
                                <tr>
                                    <td>#<?php echo $app['id']; ?></td>
                                    <td><?php echo sanitize($app['festival_name']); ?></td>
                                    <td><?php echo sanitize($app['ensemble_name']); ?></td>
                                    <td><?php echo sanitize($app['username']); ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = match($app['status']) {
                                            'pending' => 'badge-warning',
                                            'approved' => 'badge-success',
                                            'rejected' => 'badge-danger',
                                            'cancelled' => 'badge-info',
                                            default => 'badge-info'
                                        };
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($app['status']); ?></span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($app['submitted_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No applications yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
