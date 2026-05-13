<?php
/**
 * register.php - Регистрация пользователя
 */
$pageTitle = 'Регистрация';
require_once 'header.php';

$errors = [];
$success = false;

// Обработка формы регистрации
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $team_name = trim($_POST['team_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $birth_date = $_POST['birth_date'] ?? null;
    
    // Валидация
    if (empty($username)) {
        $errors[] = 'Введите логин';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email';
    }
    
    if (strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не менее 6 символов';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Пароли не совпадают';
    }
    
    if ($role === 'owner' && empty($team_name)) {
        $errors[] = 'Руководитель должен указать название коллектива';
    }
    
    // Проверка уникальности
    if (!empty($username)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'Такой логин уже занят';
        }
    }
    
    if (!empty($email)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'Такой email уже зарегистрирован';
        }
    }
    
    // Если нет ошибок - регистрируем
    if (empty($errors)) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, team_name, phone, city, birth_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $username,
                $email,
                $hashedPassword,
                $role,
                $role === 'owner' ? $team_name : null,
                $phone,
                $city,
                $birth_date ?: null
            ]);
            
            $userId = $pdo->lastInsertId();
            
            // Автоматический вход
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_username'] = $username;
            $_SESSION['user_role'] = $role;
            
            header('Location: dashboard.php?registered=1');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Ошибка при регистрации: ' . $e->getMessage();
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card p-4">
                <h1 class="text-center fw-bold mb-4">Регистрация</h1>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="registerForm">
                    <div class="mb-3">
                        <label for="username" class="form-label">Логин *</label>
                        <input type="text" class="form-control" id="username" name="username" 
                               value="<?php echo e($_POST['username'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo e($_POST['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль *</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                        <div class="form-text">Минимум 6 символов</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Подтверждение пароля *</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Роль *</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" checked onchange="toggleTeamField()">
                                <label class="form-check-label" for="roleUser">Участник</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="role" id="roleOwner" value="owner" onchange="toggleTeamField()">
                                <label class="form-check-label" for="roleOwner">Руководитель коллектива</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3 d-none" id="teamNameField">
                        <label for="team_name" class="form-label">Название коллектива *</label>
                        <input type="text" class="form-control" id="team_name" name="team_name" 
                               value="<?php echo e($_POST['team_name'] ?? ''); ?>">
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo e($_POST['phone'] ?? ''); ?>" placeholder="+7 (___) ___-__-__">
                    </div>
                    
                    <div class="mb-3">
                        <label for="city" class="form-label">Город</label>
                        <input type="text" class="form-control" id="city" name="city" 
                               value="<?php echo e($_POST['city'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="birth_date" class="form-label">Дата рождения</label>
                        <input type="date" class="form-control" id="birth_date" name="birth_date" 
                               value="<?php echo e($_POST['birth_date'] ?? ''); ?>">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Зарегистрироваться</button>
                    </div>
                </form>
                
                <div class="text-center mt-4">
                    <p class="mb-0">Уже есть аккаунт? <a href="login.php">Войти</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleTeamField() {
    const isOwner = document.querySelector('input[name="role"]:checked').value === 'owner';
    const teamField = document.getElementById('teamNameField');
    const teamInput = document.getElementById('team_name');
    
    if (isOwner) {
        teamField.classList.remove('d-none');
        teamInput.setAttribute('required', 'required');
    } else {
        teamField.classList.add('d-none');
        teamInput.removeAttribute('required');
    }
}

// Инициализация при загрузке
toggleTeamField();
</script>

<?php require_once 'footer.php'; ?>
