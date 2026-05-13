<?php
/**
 * apply.php - Подача заявки на участие в фестивале
 */
$pageTitle = 'Подать заявку';
require_once 'header.php';

// Проверка авторизации
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$errors = [];
$success = false;

// Получаем активные фестивали
try {
    $stmt = $pdo->query("SELECT * FROM festivals WHERE is_active = 1 ORDER BY start_date ASC");
    $festivals = $stmt->fetchAll();
} catch (PDOException $e) {
    $festivals = [];
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $festival_id = $_POST['festival_id'] ?? null;
    $participant_type = $_POST['participant_type'] ?? 'individual';
    $team_name = trim($_POST['team_name'] ?? '');
    $members_count = (int)($_POST['members_count'] ?? 1);
    $full_name = trim($_POST['full_name'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $dance_style = $_POST['dance_style'] ?? '';
    $experience = trim($_POST['experience'] ?? '');
    $additional_info = trim($_POST['additional_info'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $leader_name = trim($_POST['leader_name'] ?? '');
    $leader_phone = trim($_POST['leader_phone'] ?? '');
    $leader_email = trim($_POST['leader_email'] ?? '');
    $team_members = $_POST['team_members'] ?? [];
    $dance_numbers_name = $_POST['dance_numbers_name'] ?? [];
    $dance_numbers_league = $_POST['dance_numbers_league'] ?? [];
    
    // Валидация
    if (empty($festival_id)) {
        $errors[] = 'Выберите фестиваль';
    }
    
    if (empty($full_name)) {
        $errors[] = 'Введите ФИО';
    }
    
    if ($age <= 0 || $age > 100) {
        $errors[] = 'Введите корректный возраст';
    }
    
    if (empty($dance_style)) {
        $errors[] = 'Выберите танцевальное направление';
    }
    
    if (empty($contact_phone)) {
        $errors[] = 'Введите контактный телефон';
    }
    
    if (empty($contact_email) || !filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный контактный email';
    }
    
    if ($participant_type === 'team') {
        if (empty($team_name)) {
            $errors[] = 'Введите название коллектива';
        }
        if (empty($leader_name)) {
            $errors[] = 'Введите ФИО руководителя';
        }
        if (empty($team_members) || count(array_filter($team_members)) === 0) {
            $errors[] = 'Добавьте хотя бы одного участника коллектива';
        }
    }
    
    if (empty($dance_numbers_name) || count(array_filter($dance_numbers_name)) === 0) {
        $errors[] = 'Добавьте хотя бы один танцевальный номер';
    }
    
    // Если нет ошибок - сохраняем заявку
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Создаем заявку
            $stmt = $pdo->prepare("
                INSERT INTO applications (
                    user_id, festival_id, participant_type, team_name, members_count,
                    full_name, age, dance_style, experience, additional_info,
                    contact_phone, contact_email, leader_name, leader_phone, leader_email
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_SESSION['user_id'],
                $festival_id,
                $participant_type,
                $participant_type === 'team' ? $team_name : null,
                $participant_type === 'team' ? $members_count : 1,
                $full_name,
                $age,
                $dance_style,
                $experience ?: null,
                $additional_info ?: null,
                $contact_phone,
                $contact_email,
                $participant_type === 'team' ? $leader_name : null,
                $participant_type === 'team' ? $leader_phone : null,
                $participant_type === 'team' ? $leader_email : null
            ]);
            
            $applicationId = $pdo->lastInsertId();
            
            // Сохраняем участников коллектива
            if ($participant_type === 'team' && !empty($team_members)) {
                $stmt = $pdo->prepare("INSERT INTO team_members (application_id, full_name) VALUES (?, ?)");
                foreach ($team_members as $member) {
                    if (!empty(trim($member))) {
                        $stmt->execute([$applicationId, trim($member)]);
                    }
                }
            }
            
            // Сохраняем танцевальные номера
            $stmt = $pdo->prepare("INSERT INTO dance_numbers (application_id, number_name, league) VALUES (?, ?, ?)");
            foreach ($dance_numbers_name as $index => $numberName) {
                if (!empty(trim($numberName)) && !empty($dance_numbers_league[$index])) {
                    $stmt->execute([
                        $applicationId,
                        trim($numberName),
                        $dance_numbers_league[$index]
                    ]);
                }
            }
            
            $pdo->commit();
            
            header('Location: dashboard.php?submitted=1');
            exit;
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = 'Ошибка при сохранении заявки: ' . $e->getMessage();
        }
    }
}

// Предвыбор фестиваля из URL
$selectedFestival = $_GET['festival_id'] ?? null;
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card p-4">
                <h1 class="text-center fw-bold mb-4">📝 Подать заявку на участие</h1>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($festivals)): ?>
                    <div class="alert alert-warning">
                        В данный момент нет активных фестивалей для подачи заявок.
                    </div>
                <?php else: ?>
                    <form method="POST" onsubmit="return validateApplicationForm()">
                        <!-- Выбор фестиваля -->
                        <div class="mb-4">
                            <label for="festival_id" class="form-label fw-bold">Выберите фестиваль *</label>
                            <select class="form-select" id="festival_id" name="festival_id" required>
                                <option value="">-- Выберите фестиваль --</option>
                                <?php foreach ($festivals as $festival): ?>
                                    <option value="<?php echo $festival['id']; ?>" 
                                            <?php echo $selectedFestival == $festival['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($festival['name']); ?> 
                                        (<?php echo date('d.m.Y', strtotime($festival['start_date'])); ?> - 
                                        <?php echo date('d.m.Y', strtotime($festival['end_date'])); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Тип участия -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Тип участия *</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="participant_type" 
                                           id="typeIndividual" value="individual" checked onchange="toggleParticipantType()">
                                    <label class="form-check-label" for="typeIndividual">Индивидуальный</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="participant_type" 
                                           id="typeTeam" value="team" onchange="toggleParticipantType()">
                                    <label class="form-check-label" for="typeTeam">Коллектив</label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Поля для коллектива -->
                        <div id="teamFields" class="d-none mb-4 p-3 bg-light rounded">
                            <h5 class="fw-bold mb-3">Информация о коллективе</h5>
                            
                            <div class="mb-3">
                                <label for="team_name" class="form-label">Название коллектива *</label>
                                <input type="text" class="form-control" id="team_name" name="team_name" 
                                       value="<?php echo e($_POST['team_name'] ?? ''); ?>" required-team>
                            </div>
                            
                            <div class="mb-3">
                                <label for="members_count" class="form-label">Количество участников *</label>
                                <input type="number" class="form-control" id="members_count" name="members_count" 
                                       value="<?php echo e($_POST['members_count'] ?? '1'); ?>" min="2" required-team>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Участники коллектива *</label>
                                <div id="teamMembersContainer">
                                    <?php 
                                    $teamMembersPost = $_POST['team_members'] ?? [''];
                                    foreach ($teamMembersPost as $member): 
                                    ?>
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control" name="team_members[]" 
                                                   placeholder="ФИО участника" value="<?php echo e($member); ?>" required-team>
                                            <button type="button" class="btn btn-outline-danger" onclick="removeField(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addTeamMember()">
                                    <i class="fas fa-plus me-1"></i>Добавить участника
                                </button>
                            </div>
                            
                            <hr>
                            
                            <div class="mb-3">
                                <label for="leader_name" class="form-label">ФИО руководителя *</label>
                                <input type="text" class="form-control" id="leader_name" name="leader_name" 
                                       value="<?php echo e($_POST['leader_name'] ?? ''); ?>" required-team>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="leader_phone" class="form-label">Телефон руководителя</label>
                                    <input type="tel" class="form-control" id="leader_phone" name="leader_phone" 
                                           value="<?php echo e($_POST['leader_phone'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="leader_email" class="form-label">Email руководителя</label>
                                    <input type="email" class="form-control" id="leader_email" name="leader_email" 
                                           value="<?php echo e($_POST['leader_email'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Общие поля -->
                        <div id="individualFields" class="mb-4">
                            <h5 class="fw-bold mb-3">Основная информация</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label">ФИО <?php echo $participant_type === 'team' ? 'руководителя' : 'участника'; ?> *</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo e($_POST['full_name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="age" class="form-label">Возраст *</label>
                                    <input type="number" class="form-control" id="age" name="age" 
                                           value="<?php echo e($_POST['age'] ?? ''); ?>" min="3" max="100" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="dance_style" class="form-label">Танцевальное направление *</label>
                                    <select class="form-select" id="dance_style" name="dance_style" required>
                                        <option value="">-- Выберите направление --</option>
                                        <option value="hiphop">Hip-Hop</option>
                                        <option value="contemporary">Contemporary</option>
                                        <option value="ballet">Ballet</option>
                                        <option value="breakdance">Breakdance</option>
                                        <option value="jazz">Jazz</option>
                                        <option value="folk">Folk</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="experience" class="form-label">Опыт выступлений</label>
                                    <textarea class="form-control" id="experience" name="experience" rows="2"><?php echo e($_POST['experience'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="additional_info" class="form-label">Дополнительная информация</label>
                                <textarea class="form-control" id="additional_info" name="additional_info" rows="2"><?php echo e($_POST['additional_info'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="contact_phone" class="form-label">Контактный телефон *</label>
                                    <input type="tel" class="form-control" id="contact_phone" name="contact_phone" 
                                           value="<?php echo e($_POST['contact_phone'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contact_email" class="form-label">Контактный email *</label>
                                    <input type="email" class="form-control" id="contact_email" name="contact_email" 
                                           value="<?php echo e($_POST['contact_email'] ?? ''); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Танцевальные номера -->
                        <div class="mb-4">
                            <h5 class="fw-bold mb-3">🎭 Танцевальные номера и лиги *</h5>
                            <div id="danceNumbersContainer">
                                <?php 
                                $dnNames = $_POST['dance_numbers_name'] ?? [''];
                                $dnLeagues = $_POST['dance_numbers_league'] ?? [''];
                                foreach ($dnNames as $index => $name): 
                                ?>
                                    <div class="row g-2 mb-2 align-items-end">
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="dance_numbers_name[]" 
                                                   placeholder="Название номера" value="<?php echo e($name); ?>" required>
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select" name="dance_numbers_league[]" required>
                                                <option value="">Выберите лигу</option>
                                                <option value="PRO" <?php echo ($dnLeagues[$index] ?? '') === 'PRO' ? 'selected' : ''; ?>>PRO</option>
                                                <option value="STARTER" <?php echo ($dnLeagues[$index] ?? '') === 'STARTER' ? 'selected' : ''; ?>>STARTER</option>
                                                <option value="CHILDREN" <?php echo ($dnLeagues[$index] ?? '') === 'CHILDREN' ? 'selected' : ''; ?>>CHILDREN</option>
                                                <option value="OPEN" <?php echo ($dnLeagues[$index] ?? '') === 'OPEN' ? 'selected' : ''; ?>>OPEN</option>
                                                <option value="SOLO" <?php echo ($dnLeagues[$index] ?? '') === 'SOLO' ? 'selected' : ''; ?>>SOLO</option>
                                                <option value="DUO" <?php echo ($dnLeagues[$index] ?? '') === 'DUO' ? 'selected' : ''; ?>>DUO</option>
                                            </select>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger w-100" onclick="removeField(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addDanceNumber()">
                                <i class="fas fa-plus me-1"></i>Добавить номер
                            </button>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Отправить заявку
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
