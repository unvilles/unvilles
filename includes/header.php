<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <a href="<?php echo SITE_URL; ?>" class="logo">🩰 <?php echo SITE_NAME; ?></a>
            <button class="mobile-menu-btn" aria-label="Toggle menu">☰</button>
            <nav>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>"><?php echo t('home', 'Главная'); ?></a></li>
                    <li><a href="<?php echo SITE_URL; ?>/festivals.php"><?php echo t('festivals', 'Фестивали'); ?></a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?php echo SITE_URL; ?>/dashboard.php"><?php echo t('dashboard', 'Личный кабинет'); ?></a></li>
                        <?php if (isAdmin()): ?>
                            <li><a href="<?php echo SITE_URL; ?>/admin/" class="admin-link">⚙️ <?php echo t('admin_panel', 'Админ-панель'); ?></a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo SITE_URL; ?>/logout.php"><?php echo t('logout', 'Выход'); ?></a></li>
                    <?php else: ?>
                        <li><a href="<?php echo SITE_URL; ?>/login.php"><?php echo t('login', 'Вход'); ?></a></li>
                        <li><a href="<?php echo SITE_URL; ?>/register.php"><?php echo t('register', 'Регистрация'); ?></a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
