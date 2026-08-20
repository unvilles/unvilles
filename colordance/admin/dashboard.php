<?php
/**
 * Панель управления организатора
 */

require_once '../includes/config.php';
requireRole('organizer');

$pdo = getDbConnection();
$user = getCurrentUser();

// Получение статистики
$stats = [];

// Количество фестивалей
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM festivals WHERE created_by = ?");
$stmt->execute([$user['id']]);
$stats['festivals'] = $stmt->fetch()['count'];

// Количество заявок
$stmt = $pdo->query("SELECT COUNT(*) as count FROM applications");
$stats['applications'] = $stmt->fetch()['count'];

// Количество участников
$stmt = $pdo->query("SELECT COUNT(*) as count FROM teams");
$stats['teams'] = $stmt->fetch()['count'];

// Количество судей
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'judge'");
$stats['judges'] = $stmt->fetch()['count'];

// Последние заявки
$stmt = $pdo->query("
    SELECT a.*, t.name as team_name, c.name as category_name 
    FROM applications a
    JOIN teams t ON a.team_id = t.id
    JOIN categories c ON a.category_id = c.id
    ORDER BY a.created_at DESC LIMIT 5
");
$recentApplications = $stmt->fetchAll();

$pageTitle = 'Панель управления - ColorDance';
include '../includes/header.php';
?>

<div class="container">
    <div class="card-header" style="margin-bottom: 2rem;">
        <h1 class="card-title">Панель управления</h1>
        <a href="<?php echo SITE_URL; ?>/admin/festival_create.php" class="btn btn-primary">+ Новый фестиваль</a>
    </div>

    <!-- Статистика -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['festivals']; ?></div>
            <div class="stat-label">Фестивалей</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['applications']; ?></div>
            <div class="stat-label">Заявок</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['teams']; ?></div>
            <div class="stat-label">Участников</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['judges']; ?></div>
            <div class="stat-label">Судей</div>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="grid grid-3" style="margin-bottom: 2rem;">
        <div class="card">
            <h3 class="card-title">📋 Управление фестивалями</h3>
            <p style="margin: 1rem 0;">Создание и редактирование фестивалей, настройка параметров</p>
            <a href="<?php echo SITE_URL; ?>/admin/festivals.php" class="btn btn-outline btn-sm">Перейти</a>
        </div>
        <div class="card">
            <h3 class="card-title">👥 Заявки участников</h3>
            <p style="margin: 1rem 0;">Просмотр и обработка заявок на участие</p>
            <a href="<?php echo SITE_URL; ?>/admin/applications.php" class="btn btn-outline btn-sm">Перейти</a>
        </div>
        <div class="card">
            <h3 class="card-title">📅 Расписание</h3>
            <p style="margin: 1rem 0;">Формирование программы выступлений</p>
            <a href="<?php echo SITE_URL; ?>/admin/schedule.php" class="btn btn-outline btn-sm">Перейти</a>
        </div>
        <div class="card">
            <h3 class="card-title">⚖️ Судейство</h3>
            <p style="margin: 1rem 0;">Управление судьями и критериями оценки</p>
            <a href="<?php echo SITE_URL; ?>/admin/judges.php" class="btn btn-outline btn-sm">Перейти</a>
        </div>
        <div class="card">
            <h3 class="card-title">🏆 Результаты</h3>
            <p style="margin: 1rem 0;">Просмотр результатов и генерация наград</p>
            <a href="<?php echo SITE_URL; ?>/admin/results.php" class="btn btn-outline btn-sm">Перейти</a>
        </div>
        <div class="card">
            <h3 class="card-title">⚙️ Настройки</h3>
            <p style="margin: 1rem 0;">Настройки системы и параметры фестиваля</p>
            <a href="<?php echo SITE_URL; ?>/admin/settings.php" class="btn btn-outline btn-sm">Перейти</a>
        </div>
    </div>

    <!-- Последние заявки -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Последние заявки</h3>
            <a href="<?php echo SITE_URL; ?>/admin/applications.php" class="btn btn-sm btn-outline">Все заявки</a>
        </div>
        
        <?php if (count($recentApplications) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Команда</th>
                            <th>Категория</th>
                            <th>Номер</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentApplications as $app): ?>
                            <tr>
                                <td><?php echo e($app['team_name']); ?></td>
                                <td><?php echo e($app['category_name']); ?></td>
                                <td><?php echo e($app['performance_name']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $app['status']; ?>">
                                        <?php
                                        $statusNames = [
                                            'draft' => 'Черновик',
                                            'submitted' => 'Отправлена',
                                            'approved' => 'Одобрена',
                                            'rejected' => 'Отклонена'
                                        ];
                                        echo $statusNames[$app['status']] ?? $app['status'];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($app['created_at'], 'd.m.Y H:i'); ?></td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>/admin/application_view.php?id=<?php echo $app['id']; ?>" 
                                       class="btn btn-sm btn-primary">Просмотр</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Пока нет заявок</div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
