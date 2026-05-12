<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <a href="<?php echo SITE_URL; ?>" class="logo">🩰 Dance Festival</a>
            <button class="mobile-menu-btn" aria-label="Toggle menu">☰</button>
            <nav>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/festivals.php">Festivals</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?php echo SITE_URL; ?>/dashboard.php">Dashboard</a></li>
                        <?php if (isAdmin()): ?>
                            <li><a href="<?php echo SITE_URL; ?>/admin/">Admin</a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo SITE_URL; ?>/login.php">Login</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
