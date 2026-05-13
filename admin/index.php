<?php
/**
 * admin/index.php - Админ-панель (дашборд)
 */
$pageTitle = 'Админ-панель';
require_once '../header.php';

// Проверка прав администратора
if (!isAdmin()) {
    header('Location: ../index.php');
    exit;
}

// Получаем статистику
try {
    // Количество новых заявок (pending)
    $stmt = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'");
    $pendingCount = $stmt->fetchColumn();
    
    // Общее количество заявок
    $stmt = $pdo->query("SELECT COUNT(*) FROM applications");
    $totalApplications = $stmt->fetchColumn();
    
    // Количество активных фестивалей
    $stmt = $pdo->query("SELECT COUNT(*) FROM festivals WHERE is_active = 1");
    $activeFestivals = $stmt->fetchColumn();
    
    // Количество пользователей
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    
} catch (PDOException $e) {
    $pendingCount = $totalApplications = $activeFestivals = $userCount = 0;
}
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">🛡️ Админ-панель</h1>
            <p class="text-muted">Управление фестивалями и заявками</p>
        </div>
    </div>
    
    <!-- Статистика -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card text-center p-4 border-warning">
                <div class="display-4 text-warning mb-2">⏳</div>
                <h3 class="fw-bold"><?php echo $pendingCount; ?></h3>
                <p class="text-muted mb-0">Новых заявок</p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center p-4 border-primary">
                <div class="display-4 text-primary mb-2">📋</div>
                <h3 class="fw-bold"><?php echo $totalApplications; ?></h3>
                <p class="text-muted mb-0">Всего заявок</p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center p-4 border-success">
                <div class="display-4 text-success mb-2">🎭</div>
                <h3 class="fw-bold"><?php echo $activeFestivals; ?></h3>
                <p class="text-muted mb-0">Активных фестивалей</p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center p-4 border-info">
                <div class="display-4 text-info mb-2">👥</div>
                <h3 class="fw-bold"><?php echo $userCount; ?></h3>
                <p class="text-muted mb-0">Пользователей</p>
            </div>
        </div>
    </div>
    
    <!-- Кнопки управления -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-clipboard-list display-4 text-primary mb-3"></i>
                    <h4 class="fw-bold mb-3">Управление заявками</h4>
                    <p class="text-muted mb-4">Просмотр, редактирование статусов и печать дипломов</p>
                    <a href="applications.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-arrow-right me-2"></i>Перейти к заявкам
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-alt display-4 text-success mb-3"></i>
                    <h4 class="fw-bold mb-3">Управление фестивалями</h4>
                    <p class="text-muted mb-4">Создание, редактирование и удаление фестивалей</p>
                    <a href="festivals.php" class="btn btn-success btn-lg">
                        <i class="fas fa-arrow-right me-2"></i>Перейти к фестивалям
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../footer.php'; ?>
