<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$festival = getFestivalById($id);

if (!$festival) {
    setMessage('error', 'Festival not found');
    redirect('festivals.php');
}

$pageTitle = $festival['name'];
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-3">
    <div class="card">
        <div class="card-header">
            <h2><?php echo sanitize($festival['name']); ?></h2>
        </div>
        <div class="card-body">
            <div class="grid grid-2">
                <div>
                    <p><strong>Start Date:</strong> <?php echo date('F d, Y', strtotime($festival['start_date'])); ?></p>
                    <p><strong>End Date:</strong> <?php echo date('F d, Y', strtotime($festival['end_date'])); ?></p>
                    <p><strong>Location:</strong> <?php echo sanitize($festival['location'] ?: 'TBA'); ?></p>
                </div>
                <div>
                    <p><strong>Status:</strong> 
                        <span class="badge <?php echo $festival['status'] === 'upcoming' ? 'badge-info' : ($festival['status'] === 'active' ? 'badge-success' : 'badge-danger'); ?>">
                            <?php echo ucfirst($festival['status']); ?>
                        </span>
                    </p>
                    <?php if ($festival['registration_deadline']): ?>
                        <p><strong>Registration Deadline:</strong> <?php echo date('F d, Y', strtotime($festival['registration_deadline'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <hr class="mt-2 mb-2">
            
            <h3 class="mb-2">About This Festival</h3>
            <p><?php echo nl2br(sanitize($festival['description'])); ?></p>
        </div>
        <div class="card-footer">
            <a href="festivals.php" class="btn btn-primary">Back to Festivals</a>
            <?php if (isLoggedIn() && $festival['status'] !== 'completed'): ?>
                <a href="applications.php?apply=1&id=<?php echo $festival['id']; ?>" class="btn btn-secondary">Apply Now</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
