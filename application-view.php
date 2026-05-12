<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

$user = getCurrentUser();
$appId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($appId <= 0) {
    redirect('/dashboard.php');
}

$app = getApplicationById($appId);

// Проверка что заявка принадлежит пользователю или пользователь админ
if (!$app || ($app['user_id'] != $user['id'] && !isAdmin())) {
    redirect('/dashboard.php');
}

$festival = null;
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT * FROM festivals WHERE id = ?");
$stmt->execute([$app['festival_id']]);
$festival = $stmt->fetch();

$teamMembers = $app['type'] === 'team' ? getTeamMembers($appId) : [];
$danceNumbers = getDanceNumbers($appId);

$pageTitle = 'Заявка #' . $appId . ' - ' . APP_NAME;
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <a href="/dashboard.php" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Назад к списку
            </a>
            <h1 class="neon-title">
                <i class="bi bi-file-earmark-text"></i> Заявка #<?= $appId ?>
            </h1>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Основная информация -->
            <div class="card fade-in mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> Основная информация
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-secondary small">Фестиваль</label>
                            <p class="mb-0"><?= htmlspecialchars($festival['name'] ?? '-') ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-secondary small">Дата подачи</label>
                            <p class="mb-0"><?= formatDate($app['created_at']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-secondary small">Тип участия</label>
                            <p class="mb-0">
                                <span class="badge <?= $app['type'] === 'individual' ? 'badge-status-pending' : 'badge-status-approved' ?>">
                                    <?= $app['type'] === 'individual' ? 'Индивидуальный' : 'Коллектив' ?>
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-secondary small">Статус</label>
                            <p class="mb-0">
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
                                <span class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Данные участника -->
            <div class="card fade-in mb-4">
                <div class="card-header">
                    <i class="bi bi-person-vcard"></i> Данные участника
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-secondary small">ФИО</label>
                            <p class="mb-0"><?= htmlspecialchars($app['participant_name']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-secondary small">Возраст</label>
                            <p class="mb-0"><?= $app['age'] ? $app['age'] . ' лет' : '-' ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-secondary small">Танцевальное направление</label>
                            <p class="mb-0"><?= htmlspecialchars($app['dance_style'] ?? '-') ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-secondary small">Телефон</label>
                            <p class="mb-0"><?= htmlspecialchars($app['phone']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-secondary small">Email</label>
                            <p class="mb-0"><?= htmlspecialchars($app['email_contact']) ?></p>
                        </div>
                        <?php if ($app['experience']): ?>
                            <div class="col-12">
                                <label class="text-secondary small">Опыт выступлений</label>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($app['experience'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Данные коллектива -->
            <?php if ($app['type'] === 'team'): ?>
                <div class="card fade-in mb-4">
                    <div class="card-header">
                        <i class="bi bi-people-fill"></i> Данные коллектива
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="text-secondary small">Название коллектива</label>
                                <p class="mb-0"><?= htmlspecialchars($app['team_name']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-secondary small">Руководитель</label>
                                <p class="mb-0"><?= htmlspecialchars($app['leader_name']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-secondary small">Телефон руководителя</label>
                                <p class="mb-0"><?= htmlspecialchars($app['leader_phone'] ?? '-') ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-secondary small">Email руководителя</label>
                                <p class="mb-0"><?= htmlspecialchars($app['leader_email'] ?? '-') ?></p>
                            </div>
                        </div>
                        
                        <?php if (count($teamMembers) > 0): ?>
                            <hr class="neon-divider">
                            <h5 class="neon-title-blue mb-3">Состав коллектива</h5>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($teamMembers as $member): ?>
                                    <li class="list-group-item list-group-item-dark">
                                        <i class="bi bi-person"></i> <?= htmlspecialchars($member['full_name']) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Танцевальные номера -->
            <div class="card fade-in mb-4">
                <div class="card-header">
                    <i class="bi bi-music-note-beamed"></i> Танцевальные номера
                </div>
                <div class="card-body">
                    <?php if (count($danceNumbers) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-dark">
                                <thead>
                                    <tr>
                                        <th>Название</th>
                                        <th>Лига</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($danceNumbers as $number): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($number['number_name']) ?></td>
                                            <td><span class="badge badge-status-pending"><?= htmlspecialchars($number['league']) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-secondary">Номера не указаны</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Боковая панель -->
        <div class="col-lg-4">
            <div class="card fade-in">
                <div class="card-header">
                    <i class="bi bi-lightning"></i> Действия
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if ($app['status'] === 'approved'): ?>
                            <?php if ($app['type'] === 'individual'): ?>
                                <button class="btn btn-neon" onclick="printDiploma(<?= $appId ?>, 'participant')">
                                    <i class="bi bi-printer"></i> Печать диплома участника
                                </button>
                            <?php else: ?>
                                <button class="btn btn-neon" onclick="printDiploma(<?= $appId ?>, 'team')">
                                    <i class="bi bi-printer"></i> Диплом коллектива
                                </button>
                                <button class="btn btn-neon-blue" onclick="printDiploma(<?= $appId ?>, 'leader')">
                                    <i class="bi bi-printer"></i> Благодарность руководителю
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if (isAdmin()): ?>
                            <a href="/admin/applications.php?id=<?= $appId ?>" class="btn btn-neon-purple">
                                <i class="bi bi-gear"></i> Управление в админке
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printDiploma(applicationId, type) {
    window.open('/print-diploma.php?id=' + applicationId + '&type=' + type, '_blank');
}
</script>

<?php include 'includes/footer.php'; ?>
