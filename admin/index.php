<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Require admin login
if (!isLoggedIn() || !isAdmin()) {
    setMessage('error', t('access_denied', 'Доступ запрещен'));
    redirect('../login.php');
}

$user = getCurrentUser();
$stats = getDashboardStats();

$pageTitle = t('admin_dashboard', 'Панель администратора');
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <div class="sidebar">
            <h3 class="mb-2">⚙️ <?php echo t('admin_panel', 'Админ-панель'); ?></h3>
            <ul>
                <li><a href="index.php" class="active">📊 <?php echo t('admin_dashboard', 'Панель администратора'); ?></a></li>
                <li><a href="users.php"><?php echo t('users', 'Пользователи'); ?></a></li>
                <li><a href="festivals.php">🎪 <?php echo t('festivals', 'Фестивали'); ?></a></li>
                <li><a href="applications.php">📝 <?php echo t('applications', 'Заявки'); ?></a></li>
                <li><a href="search.php">🔍 <?php echo t('search', 'Поиск'); ?></a></li>
                <li><a href="../dashboard.php">← <?php echo t('back_to_site', 'Вернуться на сайт'); ?></a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h2 class="mb-2"><?php echo t('admin_dashboard', 'Панель администратора'); ?></h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $stats['total_users']; ?></h3>
                    <p><?php echo t('total_users', 'Всего пользователей'); ?></p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['total_ensembles']; ?></h3>
                    <p><?php echo t('total_ensembles', 'Всего коллективов'); ?></p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['total_festivals']; ?></h3>
                    <p><?php echo t('total_festivals', 'Всего фестивалей'); ?></p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['total_applications']; ?></h3>
                    <p><?php echo t('total_applications', 'Всего заявок'); ?></p>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, var(--warning), #f57c00);">
                    <h3><?php echo $stats['pending_applications']; ?></h3>
                    <p><?php echo t('pending_review', 'Ожидают рассмотрения'); ?></p>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, var(--success), #388e3c);">
                    <h3><?php echo $stats['approved_applications']; ?></h3>
                    <p><?php echo t('approved', 'Одобрено'); ?></p>
                </div>
            </div>
            
            <h3 class="mt-3 mb-2"><?php echo t('quick_actions', 'Быстрые действия'); ?></h3>
            <div class="grid grid-3">
                <a href="festivals.php?action=create" class="card">
                    <div class="card-body text-center">
                        <h4><?php echo t('create_festival', 'Создать фестиваль'); ?></h4>
                        <p><?php echo t('add_new_event', 'Добавить новое событие'); ?></p>
                    </div>
                </a>
                <a href="applications.php?status=pending" class="card">
                    <div class="card-body text-center">
                        <h4><?php echo t('review_applications', 'Рассмотреть заявки'); ?></h4>
                        <p><?php echo $stats['pending_applications']; ?> <?php echo t('pending', 'На рассмотрении'); ?></p>
                    </div>
                </a>
                <a href="users.php" class="card">
                    <div class="card-body text-center">
                        <h4><?php echo t('manage_users', 'Управление пользователями'); ?></h4>
                        <p><?php echo t('view_all_users', 'Посмотреть всех пользователей'); ?></p>
                    </div>
                </a>
            </div>
            
            <hr class="mt-3 mb-3">
            
            <h3 class="mb-2"><?php echo t('recent_applications', 'Последние заявки'); ?></h3>
            <?php
            $recentApps = array_slice(getAllApplications(), 0, 10);
            if (count($recentApps) > 0):
            ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th><?php echo t('festival', 'Фестиваль'); ?></th>
                                <th><?php echo t('ensemble', 'Коллектив'); ?></th>
                                <th><?php echo t('user', 'Пользователь'); ?></th>
                                <th><?php echo t('status', 'Статус'); ?></th>
                                <th><?php echo t('date', 'Дата'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentApps as $app): ?>
                                <tr>
                                    <td>#<?php echo $app['id']; ?></td>
                                    <td><?php echo sanitize($app['festival_name']); ?></td>
                                    <td><?php echo sanitize($app['ensemble_name']); ?></td>
                                    <td><?php echo sanitize($app['username']); ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = match($app['status']) {
                                            'pending' => 'badge-warning',
                                            'approved' => 'badge-success',
                                            'rejected' => 'badge-danger',
                                            'cancelled' => 'badge-info',
                                            default => 'badge-info'
                                        };
                                        $statusText = match($app['status']) {
                                            'pending' => t('pending', 'На рассмотрении'),
                                            'approved' => t('approved', 'Одобрено'),
                                            'rejected' => t('rejected', 'Отклонено'),
                                            'cancelled' => t('cancelled', 'Отменено'),
                                            default => $app['status']
                                        };
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo $statusText; ?></span>
                                    </td>
                                    <td><?php echo date('d.m.Y', strtotime($app['submitted_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p><?php echo t('no_applications_yet', 'Пока нет заявок.'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
