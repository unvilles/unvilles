<?php
/**
 * admin/festivals.php - Управление фестивалями
 */
$pageTitle = 'Управление фестивалями';
require_once '../header.php';

// Проверка прав администратора
if (!isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$errors = [];
$successMessage = '';

// Обработка создания/редактирования фестиваля
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($name)) $errors[] = 'Введите название фестиваля';
    if (empty($start_date)) $errors[] = 'Выберите дату начала';
    if (empty($end_date)) $errors[] = 'Выберите дату окончания';
    if (empty($location)) $errors[] = 'Укажите место проведения';
    
    if (empty($errors)) {
        try {
            if ($action === 'edit' && !empty($_POST['festival_id'])) {
                // Редактирование
                $stmt = $pdo->prepare("
                    UPDATE festivals SET name = ?, start_date = ?, end_date = ?, 
                    location = ?, description = ?, is_active = ? WHERE id = ?
                ");
                $stmt->execute([
                    $name, $start_date, $end_date, $location, $description, $is_active,
                    $_POST['festival_id']
                ]);
                $successMessage = 'Фестиваль обновлен';
            } else {
                // Создание
                $stmt = $pdo->prepare("
                    INSERT INTO festivals (name, start_date, end_date, location, description, is_active)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $start_date, $end_date, $location, $description, $is_active]);
                $successMessage = 'Фестиваль создан';
            }
        } catch (PDOException $e) {
            $errors[] = 'Ошибка при сохранении: ' . $e->getMessage();
        }
    }
}

// Обработка удаления
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM festivals WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $successMessage = 'Фестиваль удален';
    } catch (PDOException $e) {
        $errors[] = 'Ошибка при удалении: ' . $e->getMessage();
    }
}

// Получаем все фестивали
try {
    $stmt = $pdo->query("SELECT * FROM festivals ORDER BY start_date DESC");
    $festivals = $stmt->fetchAll();
} catch (PDOException $e) {
    $festivals = [];
}

// Данные для редактирования
$editFestival = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM festivals WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $editFestival = $stmt->fetch();
    } catch (PDOException $e) {
        // Ошибка
    }
}
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">🎭 Управление фестивалями</h1>
            <p class="text-muted">Создание и редактирование фестивалей</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Назад
            </a>
        </div>
    </div>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?php echo e($successMessage); ?></div>
    <?php endif; ?>
    
    <!-- Кнопка добавления -->
    <div class="card mb-4">
        <div class="card-body">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#festivalModal"
                    onclick="openAddModal()">
                <i class="fas fa-plus me-2"></i>Добавить фестиваль
            </button>
        </div>
    </div>
    
    <!-- Таблица фестивалей -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Даты</th>
                            <th>Место</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($festivals)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Фестивалей не найдено</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($festivals as $fest): ?>
                                <tr>
                                    <td><strong>#<?php echo $fest['id']; ?></strong></td>
                                    <td><?php echo e($fest['name']); ?></td>
                                    <td>
                                        <?php echo date('d.m.Y', strtotime($fest['start_date'])); ?> - 
                                        <?php echo date('d.m.Y', strtotime($fest['end_date'])); ?>
                                    </td>
                                    <td><?php echo e($fest['location']); ?></td>
                                    <td>
                                        <?php if ($fest['is_active']): ?>
                                            <span class="badge bg-success">Прием заявок открыт</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Не активен</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                onclick='openEditModal(<?php echo json_encode($fest); ?>)'>
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="?delete=<?php echo $fest['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Вы уверены?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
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

<!-- Модальное окно для создания/редактирования -->
<div class="modal fade" id="festivalModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Добавить фестиваль</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="festival_id" id="festivalId">
                    
                    <div class="mb-3">
                        <label for="festName" class="form-label">Название фестиваля *</label>
                        <input type="text" class="form-control" id="festName" name="name" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="startDate" class="form-label">Дата начала *</label>
                            <input type="date" class="form-control" id="startDate" name="start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="endDate" class="form-label">Дата окончания *</label>
                            <input type="date" class="form-control" id="endDate" name="end_date" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="location" class="form-label">Место проведения *</label>
                        <input type="text" class="form-control" id="location" name="location" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="isActive" name="is_active">
                        <label class="form-check-label" for="isActive">Прием заявок открыт</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Добавить фестиваль';
    document.getElementById('formAction').value = 'add';
    document.getElementById('festivalId').value = '';
    document.getElementById('festName').value = '';
    document.getElementById('startDate').value = '';
    document.getElementById('endDate').value = '';
    document.getElementById('location').value = '';
    document.getElementById('description').value = '';
    document.getElementById('isActive').checked = false;
}

function openEditModal(festival) {
    document.getElementById('modalTitle').textContent = 'Редактировать фестиваль';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('festivalId').value = festival.id;
    document.getElementById('festName').value = festival.name;
    document.getElementById('startDate').value = festival.start_date;
    document.getElementById('endDate').value = festival.end_date;
    document.getElementById('location').value = festival.location;
    document.getElementById('description').value = festival.description || '';
    document.getElementById('isActive').checked = festival.is_active == 1;
}
</script>

<?php require_once '../footer.php'; ?>
