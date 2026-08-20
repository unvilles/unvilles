<?php
/**
 * Страница входа
 */

require_once 'includes/config.php';
startSession();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Введите имя пользователя и пароль';
    } else {
        try {
            $pdo = getDbConnection();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = TRUE");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && verifyPassword($password, $user['password_hash'])) {
                // Успешный вход
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['username'] = $user['username'];
                
                logActivity('login', 'user', $user['id'], "Вход в систему");
                
                // Перенаправление в зависимости от роли
                switch ($user['role']) {
                    case 'organizer':
                        header('Location: ' . SITE_URL . '/admin/dashboard.php');
                        break;
                    case 'judge':
                        header('Location: ' . SITE_URL . '/judges/schedule.php');
                        break;
                    case 'participant':
                        header('Location: ' . SITE_URL . '/participants/applications.php');
                        break;
                    default:
                        header('Location: ' . SITE_URL . '/index.php');
                }
                exit;
            } else {
                $error = 'Неверное имя пользователя или пароль';
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $error = 'Произошла ошибка при входе. Попробуйте позже.';
        }
    }
}

$pageTitle = 'Вход - ColorDance';
include 'includes/header.php';
?>

<div class="container" style="max-width: 450px; margin: 3rem auto;">
    <div class="card">
        <h2 class="card-title" style="text-align: center; margin-bottom: 1.5rem;">Вход в систему</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo e($error); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">
                Регистрация успешна! Теперь вы можете войти.
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="username">Имя пользователя</label>
                <input type="text" name="username" id="username" class="form-control" 
                       value="<?php echo e($_POST['username'] ?? ''); ?>" required autofocus>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Пароль</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Войти</button>
        </form>
        
        <div style="margin-top: 1.5rem; text-align: center;">
            <p>Нет аккаунта? <a href="<?php echo SITE_URL; ?>/register.php">Зарегистрироваться</a></p>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e0e0e0;">
            <p style="font-size: 0.9rem; color: #666; text-align: center;">
                <strong>Тестовые учетные записи:</strong><br>
                Организатор: admin / password<br>
                Судья: judge1 / password<br>
                Участник: participant1 / password
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
