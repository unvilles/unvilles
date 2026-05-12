<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

$user = getCurrentUser();
$error = '';

$festivals = getActiveFestivals();
$selectedFestival = isset($_GET['festival_id']) ? (int)$_GET['festival_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (!validateCSRFToken($csrf_token)) {
        $error = 'Ошибка безопасности. Попробуйте снова.';
    } else {
        $festival_id = (int)($_POST['festival_id'] ?? 0);
        $type = $_POST['type'] ?? 'individual';
        
        $participant_name = cleanInput($_POST['participant_name'] ?? '');
        $age = (int)($_POST['age'] ?? 0);
        $dance_style = cleanInput($_POST['dance_style'] ?? '');
        $phone = cleanInput($_POST['phone'] ?? '');
        $email_contact = cleanInput($_POST['email_contact'] ?? '');
        $experience = cleanInput($_POST['experience'] ?? '');
        
        $team_name = cleanInput($_POST['team_name'] ?? '');
        $leader_name = cleanInput($_POST['leader_name'] ?? '');
        $leader_phone = cleanInput($_POST['leader_phone'] ?? '');
        $leader_email = cleanInput($_POST['leader_email'] ?? '');
        
        if ($festival_id <= 0 || empty($participant_name) || empty($phone) || empty($email_contact)) {
            $error = 'Заполните все обязательные поля';
        } elseif ($type === 'team' && (empty($team_name) || empty($leader_name))) {
            $error = 'Для коллектива заполните название и данные руководителя';
        } else {
            try {
                $pdo = getDBConnection();
                
                $stmt = $pdo->prepare("
                    INSERT INTO applications 
                    (user_id, festival_id, type, participant_name, age, dance_style, phone, email_contact, experience,
                     team_name, leader_name, leader_phone, leader_email)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                
                $stmt->execute([
                    $user['id'], $festival_id, $type, $participant_name, $age, $dance_style,
                    $phone, $email_contact, $experience,
                    $type === 'team' ? $team_name : null,
                    $type === 'team' ? $leader_name : null,
                    $type === 'team' ? $leader_phone : null,
                    $type === 'team' ? $leader_email : null
                ]);
                
                $application_id = $pdo->lastInsertId();
                
                if ($type === 'team' && isset($_POST['members'])) {
                    $stmt_member = $pdo->prepare("INSERT INTO team_members (application_id, full_name) VALUES (?, ?)");
                    foreach ($_POST['members'] as $member) {
                        if (!empty($member['full_name'])) {
                            $stmt_member->execute([$application_id, cleanInput($member['full_name'])]);
                        }
                    }
                }
                
                if (isset($_POST['numbers'])) {
                    $stmt_number = $pdo->prepare("INSERT INTO dance_numbers (application_id, number_name, league) VALUES (?, ?, ?)");
                    foreach ($_POST['numbers'] as $number) {
                        if (!empty($number['name']) && !empty($number['league'])) {
                            $stmt_number->execute([$application_id, cleanInput($number['name']), cleanInput($number['league'])]);
                        }
                    }
                }
                
                setFlashMessage('success', 'Заявка успешно подана!');
                redirect('/dashboard.php');
                
            } catch (PDOException $e) {
                $error = 'Ошибка: ' . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Подать заявку - ' . APP_NAME;
include 'includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="neon-title mb-4 fade-in"><i class="bi bi-file-earmark-plus"></i> Подать заявку</h1>
            <?php if ($error): ?>
                <div class="alert alert-danger alert-neon fade-in"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" class="fade-in">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                
                <div class="card mb-4">
                    <div class="card-header"><i class="bi bi-calendar-event"></i> Фестиваль</div>
                    <div class="card-body">
                        <select name="festival_id" class="form-select" required>
                            <option value="">Выберите фестиваль</option>
                            <?php foreach ($festivals as $f): ?>
                                <option value="<?= $f['id'] ?>" <?= $f['id'] == $selectedFestival ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($f['name']) ?> (<?= formatDate($f['start_date']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header"><i class="bi bi-people"></i> Тип участия</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="type" id="type_ind" value="individual" checked onchange="toggleAppType('individual')">
                                <label class="btn btn-outline-secondary w-100" for="type_ind"><i class="bi bi-person"></i><br>Индивидуальный</label>
                            </div>
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="type" id="type_team" value="team" onchange="toggleAppType('team')">
                                <label class="btn btn-outline-secondary w-100" for="type_team"><i class="bi bi-people-fill"></i><br>Коллектив</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header"><i class="bi bi-person-vcard"></i> Данные участника</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">ФИО *</label><input type="text" name="participant_name" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label">Возраст</label><input type="number" name="age" class="form-control" min="3" max="99"></div>
                            <div class="col-md-6"><label class="form-label">Направление</label><input type="text" name="dance_style" class="form-control"></div>
                            <div class="col-md-6"><label class="form-label">Телефон *</label><input type="tel" name="phone" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email_contact" class="form-control" required></div>
                            <div class="col-12"><label class="form-label">Опыт</label><textarea name="experience" class="form-control" rows="2"></textarea></div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4" id="team-fields" style="display:none;">
                    <div class="card-header"><i class="bi bi-people-fill"></i> Коллектив</div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label class="form-label">Название *</label><input type="text" name="team_name" class="form-control"></div>
                            <div class="col-md-6"><label class="form-label">Руководитель *</label><input type="text" name="leader_name" class="form-control"></div>
                            <div class="col-md-6"><label class="form-label">Телефон</label><input type="tel" name="leader_phone" class="form-control"></div>
                            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="leader_email" class="form-control"></div>
                        </div>
                        <hr class="neon-divider">
                        <h6 class="neon-title-blue mb-3">Участники</h6>
                        <div id="team-members-container"></div>
                        <button type="button" class="btn btn-neon-blue btn-sm mt-2" onclick="addTeamMember()"><i class="bi bi-plus"></i> Добавить</button>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header"><i class="bi bi-music-note"></i> Номера</div>
                    <div class="card-body">
                        <div id="dance-numbers-container"></div>
                        <button type="button" class="btn btn-neon btn-sm" onclick="addDanceNumber()"><i class="bi bi-plus"></i> Добавить номер</button>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-neon btn-lg"><i class="bi bi-check-circle"></i> Подать заявку</button>
                    <a href="/dashboard.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Назад</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function toggleAppType(t) { document.getElementById('team-fields').style.display = t === 'team' ? 'block' : 'none'; }
function addTeamMember() {
    const c = document.getElementById('team-members-container');
    const i = c.querySelectorAll('.team-member-item').length;
    c.insertAdjacentHTML('beforeend', '<div class="dynamic-field mb-2 team-member-item input-group"><input type="text" name="members['+i+'][full_name]" class="form-control" placeholder="ФИО"><button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="bi bi-trash"></i></button></div>');
}
function addDanceNumber() {
    const c = document.getElementById('dance-numbers-container');
    const i = c.querySelectorAll('.dance-number-item').length;
    c.insertAdjacentHTML('beforeend', '<div class="card dynamic-field mb-3 dance-number-item"><div class="card-body"><div class="row g-3"><div class="col-md-7"><input type="text" name="numbers['+i+'][name]" class="form-control" placeholder="Название номера" required></div><div class="col-md-3"><select name="numbers['+i+'][league]" class="form-select" required><option value="">Лига</option><option value="PRO">PRO</option><option value="STARTER">STARTER</option><option value="CHILDREN">CHILDREN</option><option value="OPEN">OPEN</option><option value="SOLO">SOLO</option><option value="DUO">DUO</option><option value="GROUP">GROUP</option></select></div><div class="col-md-2"><button type="button" class="btn btn-danger w-100" onclick="this.closest(\'div.card\').remove()"><i class="bi bi-trash"></i></button></div></div></div></div>');
}
</script>
<?php include 'includes/footer.php'; ?>
