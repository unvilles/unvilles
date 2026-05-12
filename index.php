<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';

// Display messages
$message = getMessage();
if ($message): ?>
    <div class="container mt-3">
        <div class="message message-<?php echo $message['type']; ?>">
            <?php echo sanitize($message['text']); ?>
        </div>
    </div>
<?php endif; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Welcome to Dance Festival Portal</h1>
        <p>Discover, register, and participate in the best dance festivals around the world</p>
        <?php if (!isLoggedIn()): ?>
            <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-primary">Get Started</a>
            <a href="<?php echo SITE_URL; ?>/festivals.php" class="btn btn-primary" style="margin-left: 10px;">View Festivals</a>
        <?php else: ?>
            <a href="<?php echo SITE_URL; ?>/dashboard.php" class="btn btn-primary">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</section>

<!-- Features Section -->
<section class="container mt-3">
    <h2 class="text-center mb-2">Why Choose Us?</h2>
    <div class="grid grid-3">
        <div class="card">
            <div class="card-body text-center">
                <h3>🎭 Multiple Festivals</h3>
                <p>Browse and register for various dance festivals throughout the year</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <h3>👥 Ensemble Management</h3>
                <p>Create and manage your dance ensemble with ease</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <h3>📊 Easy Tracking</h3>
                <p>Track all your applications and their status in one place</p>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Festivals Preview -->
<section class="container mt-3 mb-3">
    <h2 class="text-center mb-2">Upcoming Festivals</h2>
    <?php
    $festivals = getAllFestivals('upcoming');
    if (count($festivals) > 0):
    ?>
        <div class="grid grid-3">
            <?php foreach (array_slice($festivals, 0, 3) as $festival): ?>
                <div class="card">
                    <div class="card-header">
                        <h3><?php echo sanitize($festival['name']); ?></h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Dates:</strong> <?php echo date('M d, Y', strtotime($festival['start_date'])); ?> - <?php echo date('M d, Y', strtotime($festival['end_date'])); ?></p>
                        <p><strong>Location:</strong> <?php echo sanitize($festival['location']); ?></p>
                        <p><?php echo sanitize(substr($festival['description'], 0, 100)); ?>...</p>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo SITE_URL; ?>/festival-view.php?id=<?php echo $festival['id']; ?>" class="btn btn-secondary">Learn More</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center">No upcoming festivals at the moment. Check back later!</p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
