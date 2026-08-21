<?php
/**
 * Страница информации о фестивале
 */

require_once 'includes/config.php';
$pageTitle = 'Фестиваль - ColorDance';

$festivalId = $_GET['id'] ?? null;

if (!$festivalId) {
    header('Location: ' . SITE_URL . '/festivals.php');
    exit;
}

$pdo = getDbConnection();

// Получение информации о фестивале
$stmt = $pdo->prepare("SELECT * FROM festivals WHERE id = ?");
$stmt->execute([$festivalId]);
$festival = $stmt->fetch();

if (!$festival) {
    header('Location: ' . SITE_URL . '/festivals.php?error=not_found');
    exit;
}

// Получение категорий
$stmt = $pdo->prepare("SELECT * FROM categories WHERE festival_id = ?");
$stmt->execute([$festivalId]);
$categories = $stmt->fetchAll();

// Получение расписания
$stmt = $pdo->prepare("
    SELECT s.*, a.performance_name, t.name as team_name 
    FROM schedule s
    JOIN applications a ON s.application_id = a.id
    JOIN teams t ON a.team_id = t.id
    WHERE s.festival_id = ?
    ORDER BY s.performance_date, s.start_time
");
$stmt->execute([$festivalId]);
$schedule = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container">
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h1 class="card-title"><?php echo e($festival['name']); ?></h1>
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
        
        <p style="font-size: 1.1rem; margin-bottom: 1rem;"><?php echo e($festival['description']); ?></p>
        
        <div class="grid grid-3" style="margin-top: 1.5rem;">
            <div>
                <strong>📅 Даты проведения:</strong><br>
                <?php echo formatDate($festival['start_date']); ?> - <?php echo formatDate($festival['end_date']); ?>
            </div>
            <div>
                <strong>📍 Место проведения:</strong><br>
                <?php echo e($festival['location']); ?>
            </div>
            <div>
                <strong>👥 Организатор:</strong><br>
                <?php 
                if ($festival['created_by']) {
                    $orgStmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
                    $orgStmt->execute([$festival['created_by']]);
                    $org = $orgStmt->fetch();
                    echo e($org['full_name'] ?? 'Не указан');
                } else {
                    echo 'Не указан';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Категории -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">🏆 Категории</h3>
        </div>
        
        <?php if (count($categories) > 0): ?>
            <div class="grid grid-3">
                <?php foreach ($categories as $cat): ?>
                    <div style="background: var(--light-color); padding: 1rem; border-radius: var(--border-radius);">
                        <strong><?php echo e($cat['name']); ?></strong><br>
                        <small>
                            Возраст: <?php echo e($cat['age_group']); ?><br>
                            Стиль: <?php echo e($cat['style']); ?><br>
                            Макс. длительность: <?php echo $cat['duration_limit']; ?> мин
                        </small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Категории пока не добавлены</div>
        <?php endif; ?>
    </div>

    <!-- Расписание -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">📅 Расписание выступлений</h3>
            <button class="btn btn-sm btn-outline" onclick="printPage()">🖨️ Печать</button>
        </div>
        
        <?php if (count($schedule) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Команда</th>
                            <th>Номер</th>
                            <th>Сцена</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedule as $item): ?>
                            <tr>
                                <td><?php echo formatDate($item['performance_date']); ?></td>
                                <td><?php echo formatTime($item['start_time']); ?></td>
                                <td><?php echo e($item['team_name']); ?></td>
                                <td><?php echo e($item['performance_name']); ?></td>
                                <td><?php echo e($item['stage']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $item['status']; ?>">
                                        <?php
                                        $statusNames = [
                                            'scheduled' => 'Запланировано',
                                            'in_progress' => 'Идет',
                                            'completed' => 'Завершено',
                                            'cancelled' => 'Отменено'
                                        ];
                                        echo $statusNames[$item['status']] ?? $item['status'];
                                        ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Расписание пока не сформировано</div>
        <?php endif; ?>
    </div>

    <!-- Результаты (если фестиваль завершен) -->
    <?php if ($festival['status'] === 'completed'): ?>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">🏆 Результаты</h3>
            <button class="btn btn-sm btn-primary" onclick="exportToCSV('resultsTable', 'results.csv')">📥 Экспорт CSV</button>
        </div>
        
        <?php
        $stmt = $pdo->prepare("
            SELECT r.*, a.performance_name, t.name as team_name, c.name as category_name
            FROM results r
            JOIN schedule s ON r.schedule_id = s.id
            JOIN applications a ON s.application_id = a.id
            JOIN teams t ON a.team_id = t.id
            JOIN categories c ON r.category_id = c.id
            WHERE c.festival_id = ?
            ORDER BY r.category_id, r.rank
        ");
        $stmt->execute([$festivalId]);
        $results = $stmt->fetchAll();
        ?>
        
        <?php if (count($results) > 0): ?>
            <div class="table-responsive" id="resultsTable">
                <table>
                    <thead>
                        <tr>
                            <th>Категория</th>
                            <th>Место</th>
                            <th>Команда</th>
                            <th>Номер</th>
                            <th>Баллы</th>
                            <th>Награда</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $res): ?>
                            <tr>
                                <td><?php echo e($res['category_name']); ?></td>
                                <td><strong><?php echo $res['rank']; ?></strong></td>
                                <td><?php echo e($res['team_name']); ?></td>
                                <td><?php echo e($res['performance_name']); ?></td>
                                <td><?php echo number_format($res['total_score'], 2); ?></td>
                                <td>
                                    <?php
                                    $awardIcons = [
                                        'gold' => '🥇 Золото',
                                        'silver' => '🥈 Серебро',
                                        'bronze' => '🥉 Бронза',
                                        'diploma' => '📜 Диплом'
                                    ];
                                    echo $awardIcons[$res['award_type']] ?? $res['award_type'];
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Результаты еще не опубликованы</div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
