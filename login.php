<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = t('invalid_credentials', 'Неверные учетные данные');
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $result = loginUser($username, $password);
        
        if ($result['success']) {
            setMessage('success', $result['message']);
            redirect('dashboard.php');
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = t('login', 'Вход');
include __DIR__ . '/includes/header.php';
?>

<div class="form-container">
    <h2 class="text-center mb-2"><?php echo t('login_button', 'Войти'); ?></h2>
    
    <?php if ($error): ?>
        <div class="message message-error"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    
    <form method="POST" data-validate>
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="form-group">
            <label for="username"><?php echo t('username', 'Имя пользователя'); ?> / Email *</label>
            <input type="text" id="username" name="username" required value="<?php echo isset($_POST['username']) ? sanitize($_POST['username']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password"><?php echo t('password', 'Пароль'); ?> *</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-secondary" style="width: 100%;"><?php echo t('login_button', 'Войти'); ?></button>
    </form>
    
    <p class="text-center mt-2"><?php echo t('dont_have_account', 'Нет аккаунта?'); ?> <a href="register.php"><?php echo t('register', 'Зарегистрироваться'); ?></a></p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
