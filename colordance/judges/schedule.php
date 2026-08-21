<?php
/**
 * Страница просмотра и управления расписанием для судьи
 */

require_once '../includes/config.php';
requireRole('judge');

$pdo = getDbConnection();
$user = getCurrentUser();

$festivalId = $_GET['festival'] ?? null;

// Получение расписания
$query = "
    SELECT s.*, a.performance_name, t.name as team_name, c.name as category_name,
           f.name as festival_name
    FROM schedule s
    JOIN applications a ON s.application_id = a.id
    JOIN teams t ON a.team_id = t.id
    JOIN categories c ON a.category_id = c.id
    JOIN festivals f ON s.festival_id = f.id
    WHERE s.performance_date >= CURDATE()
";

$params = [];
if ($festivalId) {
    $query .= " AND s.festival_id = ?";
    $params[] = $festivalId;
}
$query .= " ORDER BY s.performance_date, s.start_time";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$schedule = $stmt->fetchAll();

// Получение фестивалей для фильтра
$stmt = $pdo->query("SELECT id, name FROM festivals WHERE status = 'active'");
$festivals = $stmt->fetchAll();

$pageTitle = 'Судейство - ColorDance';
include '../includes/header.php';
?>

<div class="container">
    <div class="card-header" style="margin-bottom: 2rem;">
        <h1 class="card-title">📋 Расписание выступлений</h1>
        <div>
            <select id="festivalFilter" class="form-control" style="display: inline-block; width: auto;" 
                    onchange="location.href='?festival='+this.value">
                <option value="">Все фестивали</option>
                <?php foreach ($festivals as $fest): ?>
                    <option value="<?php echo $fest['id']; ?>" <?php echo $festivalId == $fest['id'] ? 'selected' : ''; ?>>
                        <?php echo e($fest['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <?php if (count($schedule) > 0): ?>
        <div class="timeline">
            <?php
            $currentDate = '';
            foreach ($schedule as $item):
                if ($currentDate !== $item['performance_date']):
                    $currentDate = $item['performance_date'];
                    ?>
                    <div style="margin: 2rem 0 1rem; font-weight: 600; color: var(--primary-color);">
                        <?php echo formatDate($currentDate, 'd.m.Y (l)'); ?>
                    </div>
                <?php endif; ?>
                
                <div class="timeline-item">
                    <div class="timeline-time">
                        <?php echo formatTime($item['start_time']); ?> - <?php echo formatTime($item['end_time']); ?>
                    </div>
                    <div style="margin-top: 0.5rem;">
                        <strong><?php echo e($item['performance_name']); ?></strong><br>
                        <span style="color: #666;"><?php echo e($item['team_name']); ?></span><br>
                        <span class="badge badge-<?php echo $item['category_name']; ?>">
                            <?php echo e($item['category_name']); ?>
                        </span>
                        <?php if ($item['status'] === 'in_progress'): ?>
                            <span class="badge badge-in_progress">Идет выступление</span>
                        <?php endif; ?>
                    </div>
                    <div style="margin-top: 1rem;">
                        <a href="<?php echo SITE_URL; ?>/judges/score.php?schedule=<?php echo $item['id']; ?>" 
                           class="btn btn-primary btn-sm">
                            <?php 
                            // Проверка, есть ли уже оценки
                            $checkStmt = $pdo->prepare("SELECT COUNT(*) as count FROM scores WHERE schedule_id = ? AND judge_id = ?");
                            $checkStmt->execute([$item['id'], $user['id']]);
                            $hasScores = $checkStmt->fetch()['count'] > 0;
                            echo $hasScores ? '✏️ Редактировать оценки' : '📝 Оценить';
                            ?>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/festival.php?id=<?php echo $item['festival_id']; ?>" 
                           class="btn btn-outline btn-sm">
                            ℹ️ Информация
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Нет запланированных выступлений на текущий момент.
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
