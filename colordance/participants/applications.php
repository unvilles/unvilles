<?php
/**
 * Страница подачи и управления заявками для участника
 */

require_once '../includes/config.php';
requireRole('participant');

$pdo = getDbConnection();
$user = getCurrentUser();

// Получение команд пользователя
$stmt = $pdo->prepare("SELECT * FROM teams WHERE user_id = ?");
$stmt->execute([$user['id']]);
$teams = $stmt->fetchAll();

// Получение фестивалей
$stmt = $pdo->query("SELECT * FROM festivals WHERE status = 'active' AND end_date >= CURDATE()");
$festivals = $stmt->fetchAll();

$pageTitle = 'Мои заявки - ColorDance';
include '../includes/header.php';
?>

<div class="container">
    <div class="card-header" style="margin-bottom: 2rem;">
        <h1 class="card-title">📝 Мои заявки</h1>
        <button class="btn btn-primary" onclick="showModal('newApplicationModal')">+ Новая заявка</button>
    </div>

    <!-- Информация о командах -->
    <?php if (count($teams) === 0): ?>
        <div class="alert alert-info">
            У вас пока нет зарегистрированных команд. 
            <button class="btn btn-primary btn-sm" onclick="showModal('newTeamModal')">Создать команду</button>
        </div>
    <?php else: ?>
        <div class="grid grid-2" style="margin-bottom: 2rem;">
            <?php foreach ($teams as $team): ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><?php echo e($team['name']); ?></h3>
                        <span class="badge badge-<?php echo $team['status']; ?>">
                            <?php
                            $statusNames = ['pending' => 'На проверке', 'approved' => 'Одобрена', 'rejected' => 'Отклонена'];
                            echo $statusNames[$team['status']] ?? $team['status'];
                            ?>
                        </span>
                    </div>
                    <p><strong>Город:</strong> <?php echo e($team['city']); ?></p>
                    <p><strong>Руководитель:</strong> <?php echo e($team['leader_name']); ?></p>
                    <p><strong>Участников:</strong> <?php echo $team['members_count']; ?></p>
                    <div style="margin-top: 1rem;">
                        <a href="?team=<?php echo $team['id']; ?>" class="btn btn-outline btn-sm">Заявки команды</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Заявки -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Все заявки</h3>
        </div>
        
        <?php
        $stmt = $pdo->prepare("
            SELECT a.*, t.name as team_name, c.name as category_name, f.name as festival_name
            FROM applications a
            JOIN teams t ON a.team_id = t.id
            LEFT JOIN categories c ON a.category_id = c.id
            LEFT JOIN festivals f ON c.festival_id = f.id
            WHERE t.user_id = ?
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$user['id']]);
        $applications = $stmt->fetchAll();
        ?>
        
        <?php if (count($applications) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Фестиваль</th>
                            <th>Команда</th>
                            <th>Категория</th>
                            <th>Номер</th>
                            <th>Статус</th>
                            <th>Дата подачи</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td><?php echo e($app['festival_name'] ?? '-'); ?></td>
                                <td><?php echo e($app['team_name']); ?></td>
                                <td><?php echo e($app['category_name'] ?? '-'); ?></td>
                                <td><?php echo e($app['performance_name']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $app['status']; ?>">
                                        <?php
                                        $statusNames = [
                                            'draft' => 'Черновик',
                                            'submitted' => 'Отправлена',
                                            'approved' => 'Одобрена',
                                            'rejected' => 'Отклонена'
                                        ];
                                        echo $statusNames[$app['status']] ?? $app['status'];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($app['created_at'], 'd.m.Y'); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $app['id']; ?>" class="btn btn-sm btn-primary">✏️</a>
                                    <?php if ($app['status'] === 'draft'): ?>
                                        <form method="POST" action="application_submit.php" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success" 
                                                    onclick="return confirm('Отправить заявку?')">✓</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                У вас пока нет заявок. Создайте новую заявку, нажав кнопку выше.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Модальное окно: Новая команда -->
<div id="newTeamModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Регистрация команды</h3>
            <button class="modal-close" onclick="hideModal('newTeamModal')">&times;</button>
        </div>
        <form method="POST" action="team_create.php">
            <div class="form-group">
                <label class="form-label">Название команды *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Город</label>
                    <input type="text" name="city" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Страна</label>
                    <input type="text" name="country" class="form-control" value="Россия">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">ФИО руководителя *</label>
                <input type="text" name="leader_name" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="leader_email" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Телефон</label>
                    <input type="tel" name="leader_phone" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Количество участников</label>
                <input type="number" name="members_count" class="form-control" min="1">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Создать команду</button>
        </form>
    </div>
</div>

<!-- Модальное окно: Новая заявка -->
<div id="newApplicationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Новая заявка</h3>
            <button class="modal-close" onclick="hideModal('newApplicationModal')">&times;</button>
        </div>
        <form method="POST" action="application_create.php">
            <div class="form-group">
                <label class="form-label">Команда *</label>
                <select name="team_id" class="form-control" required>
                    <?php foreach ($teams as $team): ?>
                        <option value="<?php echo $team['id']; ?>"><?php echo e($team['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Фестиваль *</label>
                <select name="festival_id" class="form-control" required onchange="loadCategories(this.value)">
                    <option value="">Выберите фестиваль</option>
                    <?php foreach ($festivals as $fest): ?>
                        <option value="<?php echo $fest['id']; ?>"><?php echo e($fest['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Категория *</label>
                <select name="category_id" id="categorySelect" class="form-control" required>
                    <option value="">Сначала выберите фестиваль</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Название номера *</label>
                <input type="text" name="performance_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Длительность (секунды)</label>
                <input type="number" name="duration" class="form-control" placeholder="180">
            </div>
            <div class="form-group">
                <label class="form-label">Дополнительная информация</label>
                <textarea name="additional_info" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Сохранить черновик</button>
        </form>
    </div>
</div>

<script>
function showModal(id) {
    document.getElementById(id).classList.add('active');
}

function hideModal(id) {
    document.getElementById(id).classList.remove('active');
}

async function loadCategories(festivalId) {
    if (!festivalId) return;
    
    const response = await fetch(`api/categories.php?festival_id=${festivalId}`);
    const categories = await response.json();
    
    const select = document.getElementById('categorySelect');
    select.innerHTML = '<option value="">Выберите категорию</option>';
    
    categories.forEach(cat => {
        select.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;
    });
}

// Закрытие модального окна по клику вне его
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
    }
}
</script>

<?php include '../includes/footer.php'; ?>
