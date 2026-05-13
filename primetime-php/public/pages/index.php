<?php
/**
 * Главная страница
 */

require_once SRC_PATH . '/models/Event.php';

$eventModel = new Event();
$upcomingEvents = $eventModel->getUpcoming(6);

$pageTitle = 'Главная';
$currentPage = 'home';

ob_start();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Организация и проведение мероприятий</h1>
        <p>Единая платформа для создания, управления и участия в конкурсах, фестивалях и соревнованиях</p>
        <div class="hero-buttons">
            <?php if (!isLoggedIn()): ?>
                <a href="/register" class="btn btn-secondary btn-lg">Начать работу</a>
                <a href="/events" class="btn btn-primary btn-lg" style="background: rgba(255,255,255,0.2); border: 2px solid white;">Смотреть мероприятия</a>
            <?php else: ?>
                <a href="/events" class="btn btn-secondary btn-lg">Найти мероприятие</a>
                <a href="/applications" class="btn btn-primary btn-lg" style="background: rgba(255,255,255,0.2); border: 2px solid white;">Мои заявки</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5">
    <div class="container py-5">
        <h2 class="text-center mb-4" style="font-size: 2rem; font-weight: 700;">Возможности платформы</h2>
        <div class="events-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title" style="color: var(--primary-color);">📅 Создание мероприятий</h3>
                    <p class="card-text">Полный цикл организации: от анонса до подведения итогов. Гибкие настройки и категории.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title" style="color: var(--success-color);">📝 Онлайн-заявки</h3>
                    <p class="card-text">Удобная подача заявок с загрузкой документов, фонограмм и видео материалов.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title" style="color: var(--info-color);">⏰ Автоматическое расписание</h3>
                    <p class="card-text">Генерация расписания выступлений с учетом всех параметров и пожеланий.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title" style="color: var(--warning-color);">⭐ Система судейства</h3>
                    <p class="card-text">Оценка по критериям, автоматический подсчет баллов, определение победителей.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title" style="color: var(--secondary-color);">🏆 Результаты и дипломы</h3>
                    <p class="card-text">Публикация результатов, генерация дипломов с уникальными кодами проверки.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title" style="color: var(--danger-color);">✓ Проверка подлинности</h3>
                    <p class="card-text">Онлайн-проверка дипломов по уникальному коду или номеру документа.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="py-5" style="background: white;">
    <div class="container py-5">
        <div class="flex justify-between items-center mb-4">
            <h2 style="font-size: 2rem; font-weight: 700;">Ближайшие мероприятия</h2>
            <a href="/events" class="btn btn-primary">Все мероприятия →</a>
        </div>
        
        <?php if (empty($upcomingEvents)): ?>
            <div class="alert alert-info">
                <span>Пока нет запланированных мероприятий. Загляните позже!</span>
            </div>
        <?php else: ?>
            <div class="events-grid">
                <?php foreach ($upcomingEvents as $event): ?>
                    <div class="card event-card">
                        <div class="event-card-status status-open">Регистрация открыта</div>
                        <div class="event-card-image" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--primary-light), var(--primary-color)); color: white; font-size: 3rem; font-weight: bold;">
                            <?php echo htmlspecialchars(mb_substr($event['title'], 0, 1)); ?>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="card-text" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($event['description'] ?? 'Описание мероприятия'); ?>
                            </p>
                            <div class="event-card-meta">
                                <span>📅 <?php echo formatDate($event['start_date']); ?></span>
                                <span>📍 <?php echo htmlspecialchars($event['location'] ?? 'Онлайн'); ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="/events/view?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-block">Подробнее</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Stats -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
    <div class="container py-5">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; text-align: center;">
            <div>
                <div style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem;">100+</div>
                <div style="opacity: 0.9;">Проведённых мероприятий</div>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem;">10000+</div>
                <div style="opacity: 0.9;">Участников</div>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem;">50000+</div>
                <div style="opacity: 0.9;">Выданных дипломов</div>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem;">24/7</div>
                <div style="opacity: 0.9;">Проверка дипломов</div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include 'layout.php';
?>
