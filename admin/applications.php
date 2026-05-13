<?php
/**
 * admin/applications.php - Управление заявками
 */
$pageTitle = 'Управление заявками';
require_once '../header.php';

// Проверка прав администратора
if (!isAdmin()) {
    header('Location: ../index.php');
    exit;
}

// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {
    $appId = (int)$_POST['application_id'];
    $newStatus = $_POST['new_status'];
    
    if (in_array($newStatus, ['pending', 'accepted', 'rejected'])) {
        try {
            $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $appId]);
            $successMessage = 'Статус заявки изменен';
        } catch (PDOException $e) {
            $errorMessage = 'Ошибка при изменении статуса';
        }
    }
}

// Фильтрация по статусу
$statusFilter = $_GET['status'] ?? 'all';
$whereClause = '';
$params = [];

if ($statusFilter !== 'all') {
    $whereClause = "WHERE a.status = ?";
    $params[] = $statusFilter;
}

// Получаем все заявки
try {
    $stmt = $pdo->prepare("
        SELECT a.*, f.name as festival_name, u.username as user_username
        FROM applications a
        JOIN festivals f ON a.festival_id = f.id
        JOIN users u ON a.user_id = u.id
        $whereClause
        ORDER BY a.created_at DESC
    ");
    $stmt->execute($params);
    $applications = $stmt->fetchAll();
    
    // Для каждой заявки получаем участников и номера
    foreach ($applications as &$app) {
        if ($app['participant_type'] === 'team') {
            $stmt = $pdo->prepare("SELECT full_name FROM team_members WHERE application_id = ?");
            $stmt->execute([$app['id']]);
            $app['team_members'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
        } else {
            $app['team_members'] = [];
        }
        
        $stmt = $pdo->prepare("SELECT number_name, league FROM dance_numbers WHERE application_id = ?");
        $stmt->execute([$app['id']]);
        $app['dance_numbers'] = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $applications = [];
}
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">📋 Управление заявками</h1>
            <p class="text-muted">Просмотр и редактирование заявок на участие</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Назад
            </a>
        </div>
    </div>
    
    <?php if (isset($successMessage)): ?>
        <div class="alert alert-success"><?php echo e($successMessage); ?></div>
    <?php endif; ?>
    
    <?php if (isset($errorMessage)): ?>
        <div class="alert alert-danger"><?php echo e($errorMessage); ?></div>
    <?php endif; ?>
    
    <!-- Фильтры -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="btn-group" role="group">
                <a href="?status=all" class="btn btn-<?php echo $statusFilter === 'all' ? 'primary' : 'outline-primary'; ?>">
                    Все (<?php 
                        $stmt = $pdo->query("SELECT COUNT(*) FROM applications");
                        echo $stmt->fetchColumn();
                    ?>)
                </a>
                <a href="?status=pending" class="btn btn-<?php echo $statusFilter === 'pending' ? 'warning' : 'outline-warning'; ?>">
                    Ожидают (<?php 
                        $stmt = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'");
                        echo $stmt->fetchColumn();
                    ?>)
                </a>
                <a href="?status=accepted" class="btn btn-<?php echo $statusFilter === 'accepted' ? 'success' : 'outline-success'; ?>">
                    Приняты (<?php 
                        $stmt = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'accepted'");
                        echo $stmt->fetchColumn();
                    ?>)
                </a>
                <a href="?status=rejected" class="btn btn-<?php echo $statusFilter === 'rejected' ? 'danger' : 'outline-danger'; ?>">
                    Отклонены (<?php 
                        $stmt = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'rejected'");
                        echo $stmt->fetchColumn();
                    ?>)
                </a>
            </div>
        </div>
    </div>
    
    <!-- Таблица заявок -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ФИО/Коллектив</th>
                            <th>Фестиваль</th>
                            <th>Тип</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($applications)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Заявок не найдено</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td><strong>#<?php echo $app['id']; ?></strong></td>
                                    <td>
                                        <?php if ($app['participant_type'] === 'team'): ?>
                                            <strong><?php echo e($app['team_name']); ?></strong><br>
                                            <small class="text-muted">Рук: <?php echo e($app['leader_name'] ?: $app['full_name']); ?></small>
                                        <?php else: ?>
                                            <?php echo e($app['full_name']); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($app['festival_name']); ?></td>
                                    <td>
                                        <?php if ($app['participant_type'] === 'team'): ?>
                                            <span class="badge bg-info">Коллектив</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Индив.</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $statusLabels = [
                                            'pending' => ['Ожидает', 'bg-warning'],
                                            'accepted' => ['Принята', 'bg-success'],
                                            'rejected' => ['Отклонена', 'bg-danger']
                                        ];
                                        $status = $statusLabels[$app['status']] ?? ['?', ''];
                                        ?>
                                        <span class="badge <?php echo $status[1]; ?>"><?php echo $status[0]; ?></span>
                                    </td>
                                    <td><?php echo date('d.m.Y', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <!-- Кнопки печати дипломов -->
                                            <a href="print_diploma.php?id=<?php echo $app['id']; ?>&type=individual" target="_blank" class="btn btn-outline-primary" title="Диплом участника">
                                                <i class="fas fa-certificate"></i>
                                            </a>
                                            <a href="print_diploma.php?id=<?php echo $app['id']; ?>&type=team" target="_blank" class="btn btn-outline-info" title="Диплом коллектива">
                                                <i class="fas fa-users"></i>
                                            </a>
                                            <a href="print_diploma.php?id=<?php echo $app['id']; ?>&type=thank" target="_blank" class="btn btn-outline-success" title="Благодарность">
                                                <i class="fas fa-heart"></i>
                                            </a>
                                        </div>
                                        
                                        <!-- Форма изменения статуса -->
                                        <form method="POST" class="d-inline-flex align-items-center ms-2">
                                            <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                            <select name="new_status" class="form-select form-select-sm" style="width: auto;">
                                                <option value="pending" <?php echo $app['status'] === 'pending' ? 'selected' : ''; ?>>Ожидает</option>
                                                <option value="accepted" <?php echo $app['status'] === 'accepted' ? 'selected' : ''; ?>>Принята</option>
                                                <option value="rejected" <?php echo $app['status'] === 'rejected' ? 'selected' : ''; ?>>Отклонена</option>
                                            </select>
                                            <button type="submit" name="change_status" class="btn btn-sm btn-outline-secondary ms-1">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../footer.php'; ?>
