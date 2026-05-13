<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'PrimeTime Clone'; ?> - <?php echo $config['app']['name']; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-content">
            <a href="/" class="logo">
                <div class="logo-icon">PT</div>
                <span>PrimeTime</span>
            </a>
            
            <nav class="nav-menu">
                <a href="/events" class="nav-link <?php echo ($currentPage ?? '') === 'events' ? 'active' : ''; ?>">Мероприятия</a>
                <a href="/results" class="nav-link <?php echo ($currentPage ?? '') === 'results' ? 'active' : ''; ?>">Результаты</a>
                <a href="/diplomas/verify" class="nav-link <?php echo ($currentPage ?? '') === 'diplomas' ? 'active' : ''; ?>">Проверка дипломов</a>
                <?php if (isLoggedIn()): ?>
                    <a href="/applications" class="nav-link <?php echo ($currentPage ?? '') === 'applications' ? 'active' : ''; ?>">Мои заявки</a>
                    <?php if (hasRole(['admin', 'organizer'])): ?>
                        <a href="/admin" class="nav-link">Администрирование</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>
            
            <div class="auth-buttons">
                <?php if (isLoggedIn()): ?>
                    <span class="text-muted"><?php echo htmlspecialchars(currentUser()['first_name'] . ' ' . currentUser()['last_name']); ?></span>
                    <a href="/profile" class="btn btn-secondary">Профиль</a>
                    <a href="/logout" class="btn btn-primary">Выход</a>
                <?php else: ?>
                    <a href="/login" class="btn btn-secondary">Вход</a>
                    <a href="/register" class="btn btn-primary">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <?php $flashes = flash(); ?>
    <?php foreach ($flashes as $type => $message): ?>
        <div class="container mt-3">
            <div class="alert alert-<?php echo $type; ?>" data-auto-hide>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Main Content -->
    <main>
        <?php echo $content ?? ''; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>PrimeTime Clone</h4>
                    <p class="text-muted">Система управления мероприятиями и конкурсами</p>
                </div>
                <div class="footer-section">
                    <h4>Разделы</h4>
                    <ul>
                        <li><a href="/events">Мероприятия</a></li>
                        <li><a href="/results">Результаты</a></li>
                        <li><a href="/diplomas/verify">Проверка дипломов</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Пользователям</h4>
                    <ul>
                        <?php if (!isLoggedIn()): ?>
                            <li><a href="/login">Вход</a></li>
                            <li><a href="/register">Регистрация</a></li>
                        <?php else: ?>
                            <li><a href="/profile">Профиль</a></li>
                            <li><a href="/applications">Мои заявки</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Контакты</h4>
                    <ul>
                        <li><a href="mailto:info@primetime.local">info@primetime.local</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> PrimeTime Clone. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo asset('js/main.js'); ?>"></script>
    <?php echo $scripts ?? ''; ?>
</body>
</html>
