<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$festivals = getAllFestivals();

$pageTitle = 'Festivals';
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-3">
    <h2 class="text-center mb-2">Dance Festivals</h2>
    
    <?php if (isLoggedIn()): ?>
        <p class="text-center mb-3">Browse and apply for upcoming dance festivals</p>
    <?php else: ?>
        <p class="text-center mb-3">Browse our dance festivals. <a href="login.php">Login</a> or <a href="register.php">Register</a> to apply!</p>
    <?php endif; ?>
    
    <?php if (count($festivals) > 0): ?>
        <div class="grid grid-3">
            <?php foreach ($festivals as $festival): ?>
                <div class="card">
                    <div class="card-header">
                        <h3><?php echo sanitize($festival['name']); ?></h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Dates:</strong> <?php echo date('M d, Y', strtotime($festival['start_date'])); ?> - <?php echo date('M d, Y', strtotime($festival['end_date'])); ?></p>
                        <p><strong>Location:</strong> <?php echo sanitize($festival['location'] ?: 'TBA'); ?></p>
                        <?php if ($festival['registration_deadline']): ?>
                            <p><strong>Registration Deadline:</strong> <?php echo date('M d, Y', strtotime($festival['registration_deadline'])); ?></p>
                        <?php endif; ?>
                        <p><strong>Status:</strong> 
                            <span class="badge <?php echo $festival['status'] === 'upcoming' ? 'badge-info' : ($festival['status'] === 'active' ? 'badge-success' : 'badge-danger'); ?>">
                                <?php echo ucfirst($festival['status']); ?>
                            </span>
                        </p>
                        <p><?php echo sanitize($festival['description']); ?></p>
                    </div>
                    <div class="card-footer">
                        <a href="festival-view.php?id=<?php echo $festival['id']; ?>" class="btn btn-secondary">View Details</a>
                        <?php if (isLoggedIn() && $festival['status'] !== 'completed'): ?>
                            <a href="applications.php?apply=1&id=<?php echo $festival['id']; ?>" class="btn btn-primary">Apply Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center">No festivals available at the moment. Check back later!</p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
