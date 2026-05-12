<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<div class="sidebar">
    <h3 class="mb-2">Dashboard</h3>
    <ul>
        <li><a href="<?php echo SITE_URL; ?>/dashboard.php" class="<?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">📊 Overview</a></li>
        <li><a href="<?php echo SITE_URL; ?>/profile.php" class="<?php echo $currentPage === 'profile' ? 'active' : ''; ?>">👤 My Profile</a></li>
        <li><a href="<?php echo SITE_URL; ?>/ensembles.php" class="<?php echo $currentPage === 'ensembles' ? 'active' : ''; ?>">🎭 My Ensembles</a></li>
        <li><a href="<?php echo SITE_URL; ?>/applications.php" class="<?php echo $currentPage === 'applications' ? 'active' : ''; ?>">📝 My Applications</a></li>
        <li><a href="<?php echo SITE_URL; ?>/festivals.php" class="<?php echo $currentPage === 'festivals' ? 'active' : ''; ?>">🎪 Browse Festivals</a></li>
        <?php if (isAdmin()): ?>
            <li><a href="<?php echo SITE_URL; ?>/admin/" class="<?php echo strpos($currentPage, 'admin') !== false ? 'active' : ''; ?>">⚙️ Admin Panel</a></li>
        <?php endif; ?>
    </ul>
</div>
