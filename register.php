<?php
require_once 'includes/config.php';

// Если уже авторизован - редирект на dashboard
if (isLoggedIn()) {
    redirect('/dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = cleanInput($_POST['username'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'participant';
    
    // Валидация
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Все поля обязательны для заполнения';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email адрес';
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов';
    } elseif (!in_array($role, ['participant', 'leader'])) {
        $error = 'Недопустимая роль';
    } else {
        try {
            $pdo = getDBConnection();
            
            // Проверка существования пользователя
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if ($stmt->fetch()) {
                $error = 'Пользователь с таким именем или email уже существует';
            } else {
                // Хэширование пароля
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Создание пользователя
                $stmt = $pdo->prepare(
                    "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$username, $email, $password_hash, $role]);
                
                setFlashMessage('success', 'Регистрация успешна! Теперь вы можете войти.');
                redirect('/login.php');
            }
        } catch (PDOException $e) {
            $error = 'Ошибка регистрации: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Регистрация - ' . APP_NAME;
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card fade-in">
                <div class="card-body p-5">
                    <h2 class="neon-title text-center mb-4">
                        <i class="bi bi-person-plus"></i> Регистрация
                    </h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-neon">
                            <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">
                                <i class="bi bi-person"></i> Имя пользователя
                            </label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="username" 
                                name="username" 
                                value="<?= htmlspecialchars($username ?? '') ?>"
                                required
                                placeholder="Введите имя пользователя"
                            >
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i> Email
                            </label>
                            <input 
                                type="email" 
                                class="form-control" 
                                id="email" 
                                name="email" 
                                value="<?= htmlspecialchars($email ?? '') ?>"
                                required
                                placeholder="example@mail.ru"
                            >
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i> Пароль
                            </label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password" 
                                name="password" 
                                required
                                minlength="6"
                                placeholder="Минимум 6 символов"
                            >
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">
                                <i class="bi bi-lock-fill"></i> Подтверждение пароля
                            </label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="confirm_password" 
                                name="confirm_password" 
                                required
                                placeholder="Повторите пароль"
                            >
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-people"></i> Роль
                            </label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input 
                                        type="radio" 
                                        class="btn-check" 
                                        name="role" 
                                        id="role_participant" 
                                        value="participant"
                                        checked
                                    >
                                    <label class="btn btn-outline-secondary w-100" for="role_participant">
                                        <i class="bi bi-person"></i><br>Участник
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input 
                                        type="radio" 
                                        class="btn-check" 
                                        name="role" 
                                        id="role_leader" 
                                        value="leader"
                                    >
                                    <label class="btn btn-outline-secondary w-100" for="role_leader">
                                        <i class="bi bi-people-fill"></i><br>Руководитель
                                    </label>
                                </div>
                            </div>
                            <small class="text-secondary">
                                <i class="bi bi-info-circle"></i> 
                                Руководитель может подавать заявки от имени коллектива
                            </small>
                        </div>
                        
                        <button type="submit" class="btn btn-neon w-100 mb-3">
                            <i class="bi bi-check-circle"></i> Зарегистрироваться
                        </button>
                        
                        <p class="text-center text-secondary mb-0">
                            Уже есть аккаунт? 
                            <a href="/login.php" class="text-neon-blue">Войти</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
