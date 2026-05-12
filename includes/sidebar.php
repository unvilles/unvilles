<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<div class="sidebar">
    <h3 class="mb-2"><?php echo t('dashboard', 'Личный кабинет'); ?></h3>
    <ul>
        <li><a href="<?php echo SITE_URL; ?>/dashboard.php" class="<?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">📊 <?php echo t('overview', 'Обзор'); ?></a></li>
        <li><a href="<?php echo SITE_URL; ?>/profile.php" class="<?php echo $currentPage === 'profile' ? 'active' : ''; ?>">👤 <?php echo t('my_profile', 'Мой профиль'); ?></a></li>
        <li><a href="<?php echo SITE_URL; ?>/ensembles.php" class="<?php echo $currentPage === 'ensembles' ? 'active' : ''; ?>">🎭 <?php echo t('my_ensembles_title', 'Мои коллективы'); ?></a></li>
        <li><a href="<?php echo SITE_URL; ?>/applications.php" class="<?php echo $currentPage === 'applications' ? 'active' : ''; ?>">📝 <?php echo t('my_applications_title', 'Мои заявки'); ?></a></li>
        <li><a href="<?php echo SITE_URL; ?>/festivals.php" class="<?php echo $currentPage === 'festivals' ? 'active' : ''; ?>">🎪 <?php echo t('browse_festivals', 'Смотреть фестивали'); ?></a></li>
        <?php if (isAdmin()): ?>
            <li><a href="<?php echo SITE_URL; ?>/admin/" class="<?php echo strpos($currentPage, 'admin') !== false ? 'active' : ''; ?>">⚙️ <?php echo t('admin_panel', 'Админ-панель'); ?></a></li>
        <?php endif; ?>
    </ul>
</div>
