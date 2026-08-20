<?php
/**
 * Страница регистрации
 */

require_once 'includes/config.php';
startSession();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? 'participant';
    
    // Валидация
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Все обязательные поля должны быть заполнены';
    } elseif ($password !== $confirmPassword) {
        $error = 'Пароли не совпадают';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email адрес';
    } elseif (!in_array($role, ['participant', 'judge'])) {
        $error = 'Недопустимая роль';
    } else {
        try {
            $pdo = getDbConnection();
            
            // Проверка существования пользователя
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error = 'Пользователь с таким именем или email уже существует';
            } else {
                // Регистрация нового пользователя
                $passwordHash = hashPassword($password);
                $stmt = $pdo->prepare(
                    "INSERT INTO users (username, email, password_hash, role, full_name, phone) 
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmt->execute([$username, $email, $passwordHash, $role, $fullName, $phone]);
                
                logActivity('register', 'user', $pdo->lastInsertId(), "Регистрация пользователя $username");
                
                $success = 'Регистрация успешна! Теперь вы можете войти.';
            }
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            $error = 'Произошла ошибка при регистрации. Попробуйте позже.';
        }
    }
}

$pageTitle = 'Регистрация - ColorDance';
include 'includes/header.php';
?>

<div class="container" style="max-width: 500px; margin: 2rem auto;">
    <div class="card">
        <h2 class="card-title" style="text-align: center; margin-bottom: 1.5rem;">Регистрация</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo e($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo e($success); ?>
                <br><a href="<?php echo SITE_URL; ?>/login.php" style="font-weight: 600;">Войти</a>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="role">Тип регистрации *</label>
                    <select name="role" id="role" class="form-control" required>
                        <option value="participant">Участник (руководитель коллектива)</option>
                        <option value="judge">Судья</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="username">Имя пользователя *</label>
                    <input type="text" name="username" id="username" class="form-control" 
                           value="<?php echo e($_POST['username'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email *</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="<?php echo e($_POST['email'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="full_name">Полное имя</label>
                    <input type="text" name="full_name" id="full_name" class="form-control" 
                           value="<?php echo e($_POST['full_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="phone">Телефон</label>
                    <input type="tel" name="phone" id="phone" class="form-control" 
                           value="<?php echo e($_POST['phone'] ?? ''); ?>" placeholder="+7 (___) ___-__-__">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Пароль *</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Подтверждение пароля *</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Зарегистрироваться</button>
            </form>
            
            <p style="text-align: center; margin-top: 1.5rem;">
                Уже есть аккаунт? <a href="<?php echo SITE_URL; ?>/login.php">Войти</a>
            </p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
