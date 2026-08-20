<?php
/**
 * Главная страница фестиваля ColorDance
 */

require_once 'includes/config.php';
$pageTitle = 'ColorDance - Фестиваль танцев';

include 'includes/header.php';
?>

<div class="container">
    <?php if (isset($_GET['error']) && $_GET['error'] === 'access_denied'): ?>
        <div class="alert alert-error">
            Доступ запрещен. У вас недостаточно прав для просмотра этой страницы.
        </div>
    <?php endif; ?>
    
    <section class="hero" style="text-align: center; padding: 4rem 0;">
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--primary-color);">
            Добро пожаловать на <span style="color: var(--accent-color);">ColorDance</span>
        </h1>
        <p style="font-size: 1.3rem; color: #666; max-width: 800px; margin: 0 auto 2rem;">
            Международный фестиваль танцевального искусства. Присоединяйтесь к тысячам участников 
            и продемонстрируйте свое мастерство на нашей сцене!
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <?php if (!isLoggedIn()): ?>
                <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-primary">Зарегистрироваться</a>
                <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-outline">Войти</a>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/festivals.php" class="btn btn-primary">Смотреть фестивали</a>
                <?php if (hasRole('participant')): ?>
                    <a href="<?php echo SITE_URL; ?>/participants/applications.php" class="btn btn-success">Подать заявку</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="features" style="margin-top: 4rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--dark-color);">Возможности платформы</h2>
        <div class="grid grid-3">
            <div class="card">
                <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🎭 Для участников</h3>
                <ul style="list-style: none; padding-left: 0;">
                    <li style="margin-bottom: 0.5rem;">✓ Подача заявок онлайн</li>
                    <li style="margin-bottom: 0.5rem;">✓ Сохранение черновиков</li>
                    <li style="margin-bottom: 0.5rem;">✓ Отслеживание статуса</li>
                    <li style="margin-bottom: 0.5rem;">✓ Просмотр расписания</li>
                </ul>
            </div>
            <div class="card">
                <h3 style="color: var(--accent-color); margin-bottom: 1rem;">⚖️ Для судей</h3>
                <ul style="list-style: none; padding-left: 0;">
                    <li style="margin-bottom: 0.5rem;">✓ Электронное судейство</li>
                    <li style="margin-bottom: 0.5rem;">✓ Автоматический подсчет</li>
                    <li style="margin-bottom: 0.5rem;">✓ Доступ с любого устройства</li>
                    <li style="margin-bottom: 0.5rem;">✓ История оценок</li>
                </ul>
            </div>
            <div class="card">
                <h3 style="color: var(--success-color); margin-bottom: 1rem;">📋 Для организаторов</h3>
                <ul style="list-style: none; padding-left: 0;">
                    <li style="margin-bottom: 0.5rem;">✓ Управление фестивалями</li>
                    <li style="margin-bottom: 0.5rem;">✓ Формирование программы</li>
                    <li style="margin-bottom: 0.5rem;">✓ Мониторинг в реальном времени</li>
                    <li style="margin-bottom: 0.5rem;">✓ Генерация результатов</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="upcoming-festivals" style="margin-top: 4rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--dark-color);">Предстоящие фестивали</h2>
        <?php
        $pdo = getDbConnection();
        $stmt = $pdo->query("SELECT * FROM festivals WHERE status = 'active' AND start_date >= CURDATE() ORDER BY start_date LIMIT 3");
        $festivals = $stmt->fetchAll();
        
        if (count($festivals) > 0):
        ?>
            <div class="grid grid-3">
                <?php foreach ($festivals as $festival): ?>
                    <div class="card">
                        <h3 style="color: var(--primary-color);"><?php echo e($festival['name']); ?></h3>
                        <p style="color: #666; margin: 1rem 0;"><?php echo e($festival['description']); ?></p>
                        <div style="margin-bottom: 1rem;">
                            <strong>📅 Даты:</strong> <?php echo formatDate($festival['start_date']); ?> - <?php echo formatDate($festival['end_date']); ?><br>
                            <strong>📍 Место:</strong> <?php echo e($festival['location']); ?>
                        </div>
                        <a href="<?php echo SITE_URL; ?>/festival.php?id=<?php echo $festival['id']; ?>" class="btn btn-primary btn-sm">Подробнее</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                В настоящее время нет активных фестивалей. Следите за обновлениями!
            </div>
        <?php endif; ?>
    </section>

    <section class="about" style="margin-top: 4rem; margin-bottom: 4rem;">
        <div class="card">
            <h2 style="color: var(--primary-color); margin-bottom: 1rem;">О фестивале ColorDance</h2>
            <p style="margin-bottom: 1rem;">
                ColorDance — это международный фестиваль танцевального искусства, который объединяет 
                талантливых исполнителей со всего мира. Наша миссия — создать платформу для обмена 
                опытом, демонстрации мастерства и развития танцевальной культуры.
            </p>
            <p>
                Мы предоставляем современные технологии для организации мероприятий, объективное 
                судейство и незабываемую атмосферу праздника для всех участников.
            </p>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
