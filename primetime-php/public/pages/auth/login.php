<?php
/**
 * Страница входа
 */

require_once SRC_PATH . '/middleware/Auth.php';

$auth = new Auth();
$error = '';

// Обработка формы входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $error = 'Введите email и пароль';
    } else {
        $result = $auth->login($email, $password, $remember);
        
        if ($result['success']) {
            flash('success', 'Добро пожаловать, ' . $result['user']['first_name'] . '!');
            
            // Редирект в зависимости от роли
            switch ($result['user']['role']) {
                case 'admin':
                case 'organizer':
                    redirect('/admin');
                    break;
                case 'judge':
                    redirect('/judges');
                    break;
                default:
                    redirect('/events');
            }
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Вход';
$currentPage = 'login';

ob_start();
?>

<div class="auth-container">
    <div class="auth-card">
        <h1 class="auth-title">Вход в систему</h1>
        <p class="auth-subtitle">Введите свои данные для входа</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" data-validate>
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                       required placeholder="your@email.com">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Пароль</label>
                <input type="password" id="password" name="password" class="form-control" 
                       required placeholder="••••••••">
            </div>
            
            <div class="form-group flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember" style="font-size: 0.875rem; color: var(--gray-600);">Запомнить меня</label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block btn-lg">Войти</button>
        </form>
        
        <div class="auth-divider">или</div>
        
        <p class="text-center text-muted">
            Нет аккаунта? <a href="/register">Зарегистрироваться</a>
        </p>
        
        <div class="mt-4 text-center">
            <a href="/" class="text-muted" style="font-size: 0.875rem;">← Вернуться на главную</a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>
