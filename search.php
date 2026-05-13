<?php
/**
 * search.php - Поиск участников и коллективов
 */
$pageTitle = 'Поиск';
require_once 'header.php';

$searchQuery = trim($_GET['q'] ?? '');
$results = ['participants' => [], 'teams' => []];

if (!empty($searchQuery)) {
    try {
        // Поиск участников (индивидуальных)
        $stmt = $pdo->prepare("
            SELECT a.*, f.name as festival_name
            FROM applications a
            JOIN festivals f ON a.festival_id = f.id
            WHERE a.participant_type = 'individual'
            AND a.status != 'rejected'
            AND a.full_name LIKE ?
            ORDER BY a.created_at DESC
        ");
        $stmt->execute(['%' . $searchQuery . '%']);
        $results['participants'] = $stmt->fetchAll();
        
        // Поиск коллективов
        $stmt = $pdo->prepare("
            SELECT a.*, f.name as festival_name
            FROM applications a
            JOIN festivals f ON a.festival_id = f.id
            WHERE a.participant_type = 'team'
            AND a.status != 'rejected'
            AND (a.team_name LIKE ? OR a.full_name LIKE ?)
            ORDER BY a.created_at DESC
        ");
        $stmt->execute(['%' . $searchQuery . '%', '%' . $searchQuery . '%']);
        $results['teams'] = $stmt->fetchAll();
        
    } catch (PDOException $e) {
        // Ошибка поиска
    }
}
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">🔍 Поиск участников и коллективов</h1>
        <p class="text-muted">Найдите участников или коллективы по имени или названию</p>
    </div>
    
    <!-- Форма поиска -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <form method="GET" class="card p-4">
                <div class="input-group input-group-lg">
                    <input type="text" class="form-control" name="q" 
                           placeholder="Введите имя участника или название коллектива..."
                           value="<?php echo e($searchQuery); ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Найти
                    </button>
                    <?php if (!empty($searchQuery)): ?>
                        <a href="search.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    
    <?php if (!empty($searchQuery)): ?>
        <!-- Результаты поиска -->
        <div class="row">
            <!-- Участники -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user me-2"></i>Участники</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($results['participants'])): ?>
                            <p class="text-muted text-center py-4">Ничего не найдено</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($results['participants'] as $app): ?>
                                    <div class="list-group-item">
                                        <h6 class="fw-bold mb-1"><?php echo e($app['full_name']); ?></h6>
                                        <p class="mb-1 small text-muted">
                                            <i class="fas fa-theater-masks me-1"></i><?php echo e($app['dance_style']); ?> |
                                            <i class="fas fa-calendar me-1"></i><?php echo e($app['festival_name']); ?>
                                        </p>
                                        <span class="badge <?php echo $app['status'] === 'accepted' ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo $app['status'] === 'accepted' ? 'Принят' : 'Ожидает'; ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Коллективы -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Коллективы</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($results['teams'])): ?>
                            <p class="text-muted text-center py-4">Ничего не найдено</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($results['teams'] as $app): ?>
                                    <div class="list-group-item">
                                        <h6 class="fw-bold mb-1"><?php echo e($app['team_name']); ?></h6>
                                        <p class="mb-1 small text-muted">
                                            <i class="fas fa-user-tie me-1"></i>Рук: <?php echo e($app['leader_name'] ?: $app['full_name']); ?> |
                                            <i class="fas fa-users me-1"></i><?php echo $app['members_count']; ?> чел. |
                                            <i class="fas fa-calendar me-1"></i><?php echo e($app['festival_name']); ?>
                                        </p>
                                        <span class="badge <?php echo $app['status'] === 'accepted' ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo $app['status'] === 'accepted' ? 'Принят' : 'Ожидает'; ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Статистика -->
        <div class="text-center mt-4">
            <p class="text-muted">
                Найдено: <strong><?php echo count($results['participants']); ?> участников</strong> и 
                <strong><?php echo count($results['teams']); ?> коллективов</strong>
            </p>
        </div>
    <?php else: ?>
        <!-- Подсказка при пустом поиске -->
        <div class="text-center py-5">
            <i class="fas fa-search display-4 text-muted mb-3"></i>
            <p class="text-muted">Введите поисковый запрос для начала поиска</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
