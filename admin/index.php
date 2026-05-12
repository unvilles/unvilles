<?php
require_once '../includes/config.php';

// Проверка прав администратора
if (!isAdmin()) {
    redirect('/login.php');
}

$stats = getAdminStats();
$festivals = getAllFestivals();

$pageTitle = 'Админ-панель - ' . APP_NAME;
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="neon-title">
                <i class="bi bi-gear-fill"></i> Административная панель
            </h1>
        </div>
    </div>
    
    <!-- Статистика -->
    <div class="row g-4 mb-5">
        <div class="col-md-3 fade-in">
            <div class="card text-center p-4">
                <i class="bi bi-inbox fs-1 mb-2" style="color: var(--neon-pink);"></i>
                <h3 class="neon-title"><?= $stats['pending_applications'] ?></h3>
                <p class="text-secondary mb-0">Новых заявок</p>
            </div>
        </div>
        
        <div class="col-md-3 fade-in">
            <div class="card text-center p-4">
                <i class="bi bi-file-text fs-1 mb-2" style="color: var(--neon-blue);"></i>
                <h3 class="neon-title-blue"><?= $stats['total_applications'] ?></h3>
                <p class="text-secondary mb-0">Всего заявок</p>
            </div>
        </div>
        
        <div class="col-md-3 fade-in">
            <div class="card text-center p-4">
                <i class="bi bi-calendar-check fs-1 mb-2" style="color: var(--neon-green);"></i>
                <h3 class="neon-title" style="color: var(--neon-green);"><?= $stats['approved_applications'] ?></h3>
                <p class="text-secondary mb-0">Принято</p>
            </div>
        </div>
        
        <div class="col-md-3 fade-in">
            <div class="card text-center p-4">
                <i class="bi bi-calendar-event fs-1 mb-2" style="color: var(--neon-purple);"></i>
                <h3 class="neon-title" style="color: var(--neon-purple);"><?= $stats['active_festivals'] ?></h3>
                <p class="text-secondary mb-0">Активных фестивалей</p>
            </div>
        </div>
    </div>
    
    <!-- Управление заявками и фестивалями -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card fade-in">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-file-earmark-text"></i> Заявки на участие</span>
                    <a href="applications.php" class="btn btn-neon btn-sm">Все заявки</a>
                </div>
                <div class="card-body">
                    <?php
                    $pdo = getDBConnection();
                    $stmt = $pdo->query("
                        SELECT a.*, f.name as festival_name, u.username 
                        FROM applications a 
                        JOIN festivals f ON a.festival_id = f.id 
                        JOIN users u ON a.user_id = u.id 
                        ORDER BY a.created_at DESC 
                        LIMIT 5
                    ");
                    $recentApplications = $stmt->fetchAll();
                    
                    if (count($recentApplications) > 0):
                    ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th>Пользователь</th>
                                        <th>Фестиваль</th>
                                        <th>Тип</th>
                                        <th>Статус</th>
                                        <th>Дата</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentApplications as $app): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($app['username']) ?></td>
                                            <td><?= htmlspecialchars($app['festival_name']) ?></td>
                                            <td>
                                                <span class="badge <?= $app['type'] === 'individual' ? 'badge-status-pending' : 'badge-status-approved' ?>">
                                                    <?= $app['type'] === 'individual' ? 'Индив.' : 'Коллектив' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-status-<?= $app['status'] ?>">
                                                    <?= $app['status'] === 'pending' ? 'На рассмотрении' : ($app['status'] === 'approved' ? 'Принята' : 'Отклонена') ?>
                                                </span>
                                            </td>
                                            <td><?= formatDate($app['created_at']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-secondary">Заявок пока нет</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card fade-in">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-event"></i> Фестивали</span>
                    <button class="btn btn-neon btn-sm" data-bs-toggle="modal" data-bs-target="#addFestivalModal">
                        <i class="bi bi-plus-circle"></i> Добавить
                    </button>
                </div>
                <div class="card-body">
                    <?php if (count($festivals) > 0): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($festivals as $festival): ?>
                                <li class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($festival['name']) ?></strong>
                                        <br>
                                        <small class="text-secondary"><?= formatDate($festival['start_date']) ?></small>
                                    </div>
                                    <span class="badge <?= $festival['is_active'] ? 'badge-status-approved' : 'badge-status-rejected' ?>">
                                        <?= $festival['is_active'] ? 'Активен' : 'Неактивен' ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-center text-secondary">Фестивалей пока нет</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card mt-4 fade-in">
                <div class="card-header">
                    <i class="bi bi-lightning"></i> Быстрые действия
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="applications.php" class="btn btn-neon">
                            <i class="bi bi-list-ul"></i> Управление заявками
                        </a>
                        <a href="festivals.php" class="btn btn-neon-blue">
                            <i class="bi bi-calendar-range"></i> Управление фестивалями
                        </a>
                        <a href="/" class="btn btn-outline-secondary">
                            <i class="bi bi-house"></i> На сайт
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно добавления фестиваля -->
<div class="modal fade" id="addFestivalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title neon-title">Добавить фестиваль</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="festivals.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Название</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Дата начала</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Дата окончания</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3 mt-2">
                        <label class="form-label">Место проведения</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
                        <label class="form-check-label">Активный фестиваль</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-neon">Добавить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
