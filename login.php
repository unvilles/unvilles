<?php
require_once 'includes/config.php';

// Если уже авторизован - редирект на dashboard
if (isLoggedIn()) {
    redirect('/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = cleanInput($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($login) || empty($password)) {
        $error = 'Введите логин и пароль';
    } else {
        try {
            $pdo = getDBConnection();
            
            // Поиск по username или email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$login, $login]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Успешная авторизация
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                setFlashMessage('success', 'Добро пожаловать, ' . htmlspecialchars($user['username']) . '!');
                
                // Редирект в админку для админов
                if ($user['role'] === 'admin') {
                    redirect('/admin/');
                } else {
                    redirect('/dashboard.php');
                }
            } else {
                $error = 'Неверный логин или пароль';
            }
        } catch (PDOException $e) {
            $error = 'Ошибка входа: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Вход - ' . APP_NAME;
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card fade-in">
                <div class="card-body p-5">
                    <h2 class="neon-title text-center mb-4">
                        <i class="bi bi-box-arrow-in-right"></i> Вход
                    </h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-neon">
                            <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="login" class="form-label">
                                <i class="bi bi-person"></i> Логин или Email
                            </label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="login" 
                                name="login" 
                                value="<?= htmlspecialchars($login ?? '') ?>"
                                required
                                placeholder="Введите логин или email"
                            >
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i> Пароль
                            </label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password" 
                                name="password" 
                                required
                                placeholder="Введите пароль"
                            >
                        </div>
                        
                        <button type="submit" class="btn btn-neon w-100 mb-3">
                            <i class="bi bi-check-circle"></i> Войти
                        </button>
                        
                        <p class="text-center text-secondary mb-0">
                            Нет аккаунта? 
                            <a href="/register.php" class="text-neon-blue">Зарегистрироваться</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
