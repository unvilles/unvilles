<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
$stats = [
    'ensembles' => count(getUserEnsembles($user['id'])),
    'applications' => count(getUserApplications($user['id']))
];

$pageTitle = t('dashboard', 'Личный кабинет');
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <div class="main-content">
            <h2 class="mb-2"><?php echo t('welcome', 'Добро пожаловать'); ?>, <?php echo sanitize($user['username']); ?>!</h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $stats['ensembles']; ?></h3>
                    <p><?php echo t('my_ensembles', 'Мои коллективы'); ?></p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['applications']; ?></h3>
                    <p><?php echo t('applications', 'Заявки'); ?></p>
                </div>
                <div class="stat-card">
                    <h3><?php echo count(getAllFestivals()); ?></h3>
                    <p><?php echo t('total_festivals', 'Всего фестивалей'); ?></p>
                </div>
            </div>
            
            <h3 class="mb-2"><?php echo t('quick_actions', 'Быстрые действия'); ?></h3>
            <div class="grid grid-3">
                <a href="<?php echo SITE_URL; ?>/ensembles.php?action=create" class="card">
                    <div class="card-body text-center">
                        <h4><?php echo t('create_ensemble', 'Создать коллектив'); ?></h4>
                        <p><?php echo t('add_new_dance_group', 'Добавить новую танцевальную группу'); ?></p>
                    </div>
                </a>
                <a href="<?php echo SITE_URL; ?>/festivals.php" class="card">
                    <div class="card-body text-center">
                        <h4><?php echo t('browse_festivals', 'Смотреть фестивали'); ?></h4>
                        <p><?php echo t('find_upcoming_events', 'Найти предстоящие события'); ?></p>
                    </div>
                </a>
                <a href="<?php echo SITE_URL; ?>/applications.php" class="card">
                    <div class="card-body text-center">
                        <h4><?php echo t('view_applications', 'Мои заявки'); ?></h4>
                        <p><?php echo t('check_application_status', 'Проверить статус заявок'); ?></p>
                    </div>
                </a>
            </div>
            
            <hr class="mt-3 mb-3">
            
            <h3 class="mb-2"><?php echo t('recent_applications', 'Последние заявки'); ?></h3>
            <?php
            $recentApps = array_slice(getUserApplications($user['id']), 0, 5);
            if (count($recentApps) > 0):
            ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th><?php echo t('festival', 'Фестиваль'); ?></th>
                                <th><?php echo t('ensemble', 'Коллектив'); ?></th>
                                <th><?php echo t('status', 'Статус'); ?></th>
                                <th><?php echo t('date', 'Дата'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentApps as $app): ?>
                                <tr>
                                    <td><?php echo sanitize($app['festival_name']); ?></td>
                                    <td><?php echo sanitize($app['ensemble_name']); ?></td>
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
                <p><?php echo t('no_applications_yet_browse', 'Пока нет заявок. <a href="festivals.php">Посмотреть фестивали</a> чтобы подать заявку!'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
