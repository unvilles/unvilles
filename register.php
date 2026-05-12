<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = t('invalid_credentials', 'Неверные учетные данные');
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if ($password !== $confirmPassword) {
            $error = t('passwords_do_not_match', 'Пароли не совпадают');
        } else {
            $result = registerUser($username, $email, $password);
            
            if ($result['success']) {
                setMessage('success', $result['message']);
                redirect('login.php');
            } else {
                $error = $result['message'];
            }
        }
    }
}

$pageTitle = t('register', 'Регистрация');
include __DIR__ . '/includes/header.php';
?>

<div class="form-container">
    <h2 class="text-center mb-2"><?php echo t('register_button', 'Зарегистрироваться'); ?></h2>
    
    <?php if ($error): ?>
        <div class="message message-error"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    
    <form method="POST" data-validate>
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="form-group">
            <label for="username"><?php echo t('username', 'Имя пользователя'); ?> *</label>
            <input type="text" id="username" name="username" required minlength="3" value="<?php echo isset($_POST['username']) ? sanitize($_POST['username']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password"><?php echo t('password', 'Пароль'); ?> *</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        
        <div class="form-group">
            <label for="confirm_password"><?php echo t('confirm_password', 'Подтвердите пароль'); ?> *</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
        </div>
        
        <button type="submit" class="btn btn-secondary" style="width: 100%;"><?php echo t('register_button', 'Зарегистрироваться'); ?></button>
    </form>
    
    <p class="text-center mt-2"><?php echo t('already_have_account', 'Уже есть аккаунт?'); ?> <a href="login.php"><?php echo t('login', 'Войти'); ?></a></p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
