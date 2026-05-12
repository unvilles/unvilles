<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
$stats = [
    'ensembles' => count(getUserEnsembles($user['id'])),
    'applications' => count(getUserApplications($user['id']))
];

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <div class="main-content">
            <h2 class="mb-2">Welcome, <?php echo sanitize($user['username']); ?>!</h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $stats['ensembles']; ?></h3>
                    <p>My Ensembles</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['applications']; ?></h3>
                    <p>Applications</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo count(getAllFestivals()); ?></h3>
                    <p>Total Festivals</p>
                </div>
            </div>
            
            <h3 class="mb-2">Quick Actions</h3>
            <div class="grid grid-3">
                <a href="<?php echo SITE_URL; ?>/ensembles.php?action=create" class="card">
                    <div class="card-body text-center">
                        <h4>Create Ensemble</h4>
                        <p>Add a new dance group</p>
                    </div>
                </a>
                <a href="<?php echo SITE_URL; ?>/festivals.php" class="card">
                    <div class="card-body text-center">
                        <h4>Browse Festivals</h4>
                        <p>Find upcoming events</p>
                    </div>
                </a>
                <a href="<?php echo SITE_URL; ?>/applications.php" class="card">
                    <div class="card-body text-center">
                        <h4>View Applications</h4>
                        <p>Check application status</p>
                    </div>
                </a>
            </div>
            
            <hr class="mt-3 mb-3">
            
            <h3 class="mb-2">Recent Applications</h3>
            <?php
            $recentApps = array_slice(getUserApplications($user['id']), 0, 5);
            if (count($recentApps) > 0):
            ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Festival</th>
                                <th>Ensemble</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentApps as $app): ?>
                                <tr>
                                    <td><?php echo sanitize($app['festival_name']); ?></td>
                                    <td><?php echo sanitize($app['ensemble_name']); ?></td>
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
                <p>No applications yet. <a href="<?php echo SITE_URL; ?>/festivals.php">Browse festivals</a> to apply!</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
