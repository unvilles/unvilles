<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? SITE_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="main-header">
        <div class="container header-content">
            <a href="<?php echo SITE_URL; ?>" class="logo">
                <span class="logo-text">Color<span>Dance</span></span>
            </a>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>">Главная</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/festivals.php">Фестивали</a></li>
                    <?php if (isLoggedIn()): ?>
                        <?php if (hasRole('organizer')): ?>
                            <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php">Панель управления</a></li>
                        <?php elseif (hasRole('judge')): ?>
                            <li><a href="<?php echo SITE_URL; ?>/judges/schedule.php">Судейство</a></li>
                        <?php elseif (hasRole('participant')): ?>
                            <li><a href="<?php echo SITE_URL; ?>/participants/applications.php">Мои заявки</a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo SITE_URL; ?>/logout.php">Выход</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo SITE_URL; ?>/login.php">Вход</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <?php if (isLoggedIn()): ?>
                <div class="user-info">
                    <span class="user-name"><?php echo e(getCurrentUser()['full_name'] ?? getCurrentUser()['username']); ?></span>
                    <span class="user-role badge badge-<?php echo getCurrentUser()['role']; ?>">
                        <?php
                        $roleNames = ['organizer' => 'Организатор', 'judge' => 'Судья', 'participant' => 'Участник'];
                        echo $roleNames[getCurrentUser()['role']] ?? '';
                        ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <main class="main-content">
