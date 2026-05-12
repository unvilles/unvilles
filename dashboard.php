<?php
require_once 'includes/config.php';

// Проверка авторизации
if (!isLoggedIn()) {
    redirect('/login.php');
}

$user = getCurrentUser();

$pageTitle = 'Личный кабинет - ' . APP_NAME;
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="neon-title fade-in">
                <i class="bi bi-person-circle"></i> Личный кабинет
            </h1>
            <p class="text-secondary fade-in">
                Добро пожаловать, <?= htmlspecialchars($user['username']) ?>!
                <?php if ($user['role'] === 'leader'): ?>
                    <span class="badge badge-status-approved ms-2">Руководитель коллектива</span>
                <?php else: ?>
                    <span class="badge badge-status-pending ms-2">Участник</span>
                <?php endif; ?>
            </p>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Быстрые действия -->
        <div class="col-md-4 fade-in">
            <div class="card h-100">
                <div class="card-body text-center p-4">
                    <i class="bi bi-file-earmark-plus fs-1 mb-3" style="color: var(--neon-pink);"></i>
                    <h5 class="mb-3">Новая заявка</h5>
                    <p class="text-secondary mb-3">Подать заявку на участие в фестивале</p>
                    <a href="/application.php" class="btn btn-neon">
                        <i class="bi bi-plus-circle"></i> Подать заявку
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 fade-in">
            <div class="card h-100">
                <div class="card-body text-center p-4">
                    <i class="bi bi-list-check fs-1 mb-3" style="color: var(--neon-blue);"></i>
                    <h5 class="mb-3">Мои заявки</h5>
                    <p class="text-secondary mb-3">Просмотр всех поданных заявок</p>
                    <a href="#applications" class="btn btn-neon-blue">
                        <i class="bi bi-eye"></i> Смотреть заявки
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 fade-in">
            <div class="card h-100">
                <div class="card-body text-center p-4">
                    <i class="bi bi-calendar-event fs-1 mb-3" style="color: var(--neon-purple);"></i>
                    <h5 class="mb-3">Фестивали</h5>
                    <p class="text-secondary mb-3">Активные фестивали для участия</p>
                    <a href="/#festivals" class="btn btn-neon-purple">
                        <i class="bi bi-calendar-range"></i> Смотреть фестивали
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Список заявок -->
    <div class="row mt-5" id="applications">
        <div class="col-12">
            <h2 class="neon-title-blue mb-4 fade-in">
                <i class="bi bi-file-earmark-text"></i> Мои заявки
            </h2>
            
            <?php
            $applications = getUserApplications($user['id']);
            
            if (count($applications) > 0):
            ?>
                <div class="table-responsive fade-in">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>Фестиваль</th>
                                <th>Тип</th>
                                <th>Статус</th>
                                <th>Дата подачи</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($app['festival_name']) ?></strong>
                                    </td>
                                    <td>
                                        <?php if ($app['type'] === 'individual'): ?>
                                            <span class="badge badge-status-pending">
                                                <i class="bi bi-person"></i> Индивидуальная
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-status-approved">
                                                <i class="bi bi-people"></i> Коллектив
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = 'badge-status-pending';
                                        $statusText = 'На рассмотрении';
                                        
                                        if ($app['status'] === 'approved') {
                                            $statusClass = 'badge-status-approved';
                                            $statusText = 'Принята';
                                        } elseif ($app['status'] === 'rejected') {
                                            $statusClass = 'badge-status-rejected';
                                            $statusText = 'Отклонена';
                                        }
                                        ?>
                                        <span class="badge <?= $statusClass ?>">
                                            <?= $statusText ?>
                                        </span>
                                    </td>
                                    <td><?= formatDate($app['created_at']) ?></td>
                                    <td>
                                        <a href="/application-view.php?id=<?= $app['id'] ?>" class="btn btn-sm btn-neon">
                                            <i class="bi bi-eye"></i> Просмотр
                                        </a>
                                        
                                        <?php if ($app['status'] === 'approved'): ?>
                                            <button class="btn btn-sm btn-neon-blue" onclick="printDiploma(<?= $app['id'] ?>, 'participant')">
                                                <i class="bi bi-printer"></i> Диплом
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="card fade-in">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-inbox fs-1 mb-3" style="color: var(--neon-pink);"></i>
                        <h5>У вас пока нет заявок</h5>
                        <p class="text-secondary mb-3">
                            Подайте первую заявку на участие в фестивале!
                        </p>
                        <a href="/application.php" class="btn btn-neon">
                            <i class="bi bi-plus-circle"></i> Подать заявку
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function printDiploma(applicationId, type) {
    window.open('/print-diploma.php?id=' + applicationId + '&type=' + type, '_blank');
}
</script>

<?php include 'includes/footer.php'; ?>
