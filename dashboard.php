<?php
/**
 * dashboard.php - Личный кабинет пользователя
 */
$pageTitle = 'Личный кабинет';
require_once 'header.php';

// Проверка авторизации
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Получаем заявки пользователя
try {
    $stmt = $pdo->prepare("
        SELECT a.*, f.name as festival_name, f.start_date
        FROM applications a
        JOIN festivals f ON a.festival_id = f.id
        WHERE a.user_id = ?
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$userId]);
    $applications = $stmt->fetchAll();
    
    // Для каждой заявки получаем участников и номера
    foreach ($applications as &$app) {
        // Участники коллектива
        if ($app['participant_type'] === 'team') {
            $stmt = $pdo->prepare("SELECT full_name FROM team_members WHERE application_id = ?");
            $stmt->execute([$app['id']]);
            $app['team_members'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
        } else {
            $app['team_members'] = [];
        }
        
        // Танцевальные номера
        $stmt = $pdo->prepare("SELECT number_name, league FROM dance_numbers WHERE application_id = ?");
        $stmt->execute([$app['id']]);
        $app['dance_numbers'] = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $applications = [];
}

// Получаем данные пользователя
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $currentUser = $stmt->fetch();
} catch (PDOException $e) {
    $currentUser = null;
}
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">👤 Личный кабинет</h1>
            <p class="text-muted">Добро пожаловать, <?php echo e($currentUser['username']); ?>!</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="apply.php" class="btn btn-primary btn-lg">
                <i class="fas fa-plus-circle me-2"></i>Подать новую заявку
            </a>
        </div>
    </div>
    
    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">
            Регистрация прошла успешно! Теперь вы можете подать заявку на участие.
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['submitted'])): ?>
        <div class="alert alert-success">
            Заявка успешно submittedа! Ожидайте рассмотрения администратором.
        </div>
    <?php endif; ?>
    
    <!-- Информация о пользователе -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold">Информация о пользователе</h5>
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Роль:</strong> 
                        <?php 
                        $roleLabels = ['user' => 'Участник', 'owner' => 'Руководитель коллектива', 'admin' => 'Администратор'];
                        echo e($roleLabels[$currentUser['role']] ?? $currentUser['role']);
                        ?>
                    </p>
                    <p class="mb-1"><strong>Email:</strong> <?php echo e($currentUser['email']); ?></p>
                </div>
                <div class="col-md-6">
                    <?php if ($currentUser['phone']): ?>
                        <p class="mb-1"><strong>Телефон:</strong> <?php echo e($currentUser['phone']); ?></p>
                    <?php endif; ?>
                    <?php if ($currentUser['city']): ?>
                        <p class="mb-1"><strong>Город:</strong> <?php echo e($currentUser['city']); ?></p>
                    <?php endif; ?>
                    <?php if ($currentUser['team_name']): ?>
                        <p class="mb-1"><strong>Коллектив:</strong> <?php echo e($currentUser['team_name']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Список заявок -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-4">Мои заявки</h5>
            
            <?php if (empty($applications)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-folder-open display-4 text-muted mb-3"></i>
                    <p class="text-muted">У вас пока нет заявок</p>
                    <a href="apply.php" class="btn btn-primary">Подать первую заявку</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Фестиваль</th>
                                <th>Тип</th>
                                <th>ФИО/Коллектив</th>
                                <th>Статус</th>
                                <th>Дата подачи</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e($app['festival_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo date('d.m.Y', strtotime($app['start_date'])); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($app['participant_type'] === 'team'): ?>
                                            <span class="badge bg-info">Коллектив</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Индивидуально</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($app['participant_type'] === 'team'): ?>
                                            <?php echo e($app['team_name']); ?><br>
                                            <small class="text-muted">Рук: <?php echo e($app['leader_name']); ?></small>
                                        <?php else: ?>
                                            <?php echo e($app['full_name']); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $statusLabels = [
                                            'pending' => ['Ожидает', 'badge-pending'],
                                            'accepted' => ['Принята', 'badge-accepted'],
                                            'rejected' => ['Отклонена', 'badge-rejected']
                                        ];
                                        $status = $statusLabels[$app['status']] ?? ['Неизвестно', ''];
                                        ?>
                                        <span class="badge <?php echo $status[1]; ?>"><?php echo $status[0]; ?></span>
                                    </td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="showAppDetails(<?php echo $app['id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Модальное окно с деталями заявки -->
<div class="modal fade" id="appDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Детали заявки</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="appDetailsBody">
                <!-- Заполняется через JS -->
            </div>
        </div>
    </div>
</div>

<script>
const applicationsData = <?php echo json_encode($applications); ?>;

function showAppDetails(appId) {
    const app = applicationsData.find(a => a.id == appId);
    if (!app) return;
    
    let html = `
        <div class="mb-3">
            <strong>Фестиваль:</strong> ${app.festival_name}<br>
            <strong>Статус:</strong> ${app.status}<br>
            <strong>Тип участия:</strong> ${app.participant_type === 'team' ? 'Коллектив' : 'Индивидуальный'}<br>
            <strong>ФИО:</strong> ${app.full_name}<br>
            <strong>Возраст:</strong> ${app.age}<br>
            <strong>Направление:</strong> ${app.dance_style}<br>
            <strong>Контактный телефон:</strong> ${app.contact_phone}<br>
            <strong>Контактный email:</strong> ${app.contact_email}
        </div>
    `;
    
    if (app.participant_type === 'team') {
        html += `
            <div class="mb-3">
                <strong>Название коллектива:</strong> ${app.team_name || '-'}<br>
                <strong>Количество участников:</strong> ${app.members_count}<br>
                <strong>Руководитель:</strong> ${app.leader_name || '-'}<br>
                <strong>Телефон руководителя:</strong> ${app.leader_phone || '-'}<br>
                <strong>Email руководителя:</strong> ${app.leader_email || '-'}
            </div>
        `;
        
        if (app.team_members && app.team_members.length > 0) {
            html += `<div class="mb-3"><strong>Участники коллектива:</strong><ul>`;
            app.team_members.forEach(member => {
                html += `<li>${member.full_name}</li>`;
            });
            html += `</ul></div>`;
        }
    }
    
    if (app.experience) {
        html += `<div class="mb-3"><strong>Опыт выступлений:</strong><br>${app.experience}</div>`;
    }
    
    if (app.dance_numbers && app.dance_numbers.length > 0) {
        html += `<div class="mb-3"><strong>Танцевальные номера:</strong><ul>`;
        app.dance_numbers.forEach(num => {
            html += `<li>${num.number_name} (${num.league})</li>`;
        });
        html += `</ul></div>`;
    }
    
    if (app.additional_info) {
        html += `<div class="mb-3"><strong>Дополнительная информация:</strong><br>${app.additional_info}</div>`;
    }
    
    document.getElementById('appDetailsBody').innerHTML = html;
    new bootstrap.Modal(document.getElementById('appDetailsModal')).show();
}
</script>

<?php require_once 'footer.php'; ?>
