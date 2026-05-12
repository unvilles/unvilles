<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = t('home', 'Главная');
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
        <h1><?php echo t('hero_title', 'Портал Танцевальных Фестивалей'); ?></h1>
        <p><?php echo t('hero_subtitle', 'Открывайте, регистрируйтесь и участвуйте в лучших танцевальных фестивалях по всему миру'); ?></p>
        <?php if (!isLoggedIn()): ?>
            <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-primary"><?php echo t('get_started', 'Начать'); ?></a>
            <a href="<?php echo SITE_URL; ?>/festivals.php" class="btn btn-primary" style="margin-left: 10px;"><?php echo t('view_festivals', 'Смотреть фестивали'); ?></a>
        <?php else: ?>
            <a href="<?php echo SITE_URL; ?>/dashboard.php" class="btn btn-primary"><?php echo t('go_to_dashboard', 'Перейти в личный кабинет'); ?></a>
        <?php endif; ?>
    </div>
</section>

<!-- Features Section -->
<section class="container mt-3">
    <h2 class="text-center mb-2"><?php echo t('why_choose_us', 'Почему выбирают нас?'); ?></h2>
    <div class="grid grid-3">
        <div class="card">
            <div class="card-body text-center">
                <h3>🎭 <?php echo t('multiple_festivals', 'Множество фестивалей'); ?></h3>
                <p><?php echo t('multiple_festivals_desc', 'Просматривайте и регистрируйтесь на различные танцевальные фестивали в течение года'); ?></p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <h3>👥 <?php echo t('ensemble_management', 'Управление коллективами'); ?></h3>
                <p><?php echo t('ensemble_management_desc', 'Создавайте и управляйте своим танцевальным коллективом легко'); ?></p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <h3>📊 <?php echo t('easy_tracking', 'Простое отслеживание'); ?></h3>
                <p><?php echo t('easy_tracking_desc', 'Отслеживайте все свои заявки и их статус в одном месте'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Festivals Preview -->
<section class="container mt-3 mb-3">
    <h2 class="text-center mb-2"><?php echo t('upcoming_festivals', 'Предстоящие фестивали'); ?></h2>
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
                        <p><strong><?php echo t('dates', 'Даты'); ?>:</strong> <?php echo date('d.m.Y', strtotime($festival['start_date'])); ?> - <?php echo date('d.m.Y', strtotime($festival['end_date'])); ?></p>
                        <p><strong><?php echo t('location', 'Место проведения'); ?>:</strong> <?php echo sanitize($festival['location']); ?></p>
                        <p><?php echo sanitize(substr($festival['description'], 0, 100)); ?>...</p>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo SITE_URL; ?>/festival-view.php?id=<?php echo $festival['id']; ?>" class="btn btn-secondary"><?php echo t('learn_more', 'Подробнее'); ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center"><?php echo t('no_upcoming_festivals', 'В настоящее время нет предстоящих фестивалей. Загляните позже!'); ?></p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
