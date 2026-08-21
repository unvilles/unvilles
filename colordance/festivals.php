<?php
/**
 * Страница списка фестивалей
 */

require_once 'includes/config.php';
$pageTitle = 'Фестивали - ColorDance';

$pdo = getDbConnection();

// Получение всех фестивалей
$statusFilter = $_GET['status'] ?? 'active';
$query = "SELECT * FROM festivals WHERE 1=1";
$params = [];

if ($statusFilter) {
    $query .= " AND status = ?";
    $params[] = $statusFilter;
}

$query .= " ORDER BY start_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$festivals = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container">
    <div class="card-header" style="margin-bottom: 2rem;">
        <h1 class="card-title">🎭 Фестивали</h1>
        <div>
            <a href="?status=active" class="btn btn-sm <?php echo $statusFilter === 'active' ? 'btn-primary' : 'btn-outline'; ?>">Активные</a>
            <a href="?status=completed" class="btn btn-sm <?php echo $statusFilter === 'completed' ? 'btn-primary' : 'btn-outline'; ?>">Завершенные</a>
            <a href="?status=" class="btn btn-sm <?php echo $statusFilter === '' ? 'btn-primary' : 'btn-outline'; ?>">Все</a>
        </div>
    </div>

    <?php if (count($festivals) > 0): ?>
        <div class="grid grid-3">
            <?php foreach ($festivals as $festival): ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><?php echo e($festival['name']); ?></h3>
                        <span class="badge badge-<?php echo $festival['status']; ?>">
                            <?php
                            $statusNames = [
                                'draft' => 'Черновик',
                                'active' => 'Активный',
                                'completed' => 'Завершен',
                                'archived' => 'Архив'
                            ];
                            echo $statusNames[$festival['status']] ?? $festival['status'];
                            ?>
                        </span>
                    </div>
                    <p style="color: #666; margin: 1rem 0;"><?php echo e($festival['description']); ?></p>
                    <div style="margin-bottom: 1rem;">
                        <p><strong>📅 Даты:</strong> <?php echo formatDate($festival['start_date']); ?> - <?php echo formatDate($festival['end_date']); ?></p>
                        <p><strong>📍 Место:</strong> <?php echo e($festival['location']); ?></p>
                    </div>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <a href="<?php echo SITE_URL; ?>/festival.php?id=<?php echo $festival['id']; ?>" class="btn btn-primary btn-sm">Подробнее</a>
                        <?php if (hasRole('organizer')): ?>
                            <a href="<?php echo SITE_URL; ?>/admin/festival_edit.php?id=<?php echo $festival['id']; ?>" class="btn btn-outline btn-sm">Редактировать</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Фестивалей не найдено.
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
