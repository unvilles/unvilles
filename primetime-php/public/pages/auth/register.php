<?php
/**
 * Страница регистрации
 */

require_once SRC_PATH . '/middleware/Auth.php';

$auth = new Auth();
$error = '';
$success = false;

// Обработка формы регистрации
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'email' => sanitize($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'password_confirmation' => $_POST['password_confirmation'] ?? '',
        'first_name' => sanitize($_POST['first_name'] ?? ''),
        'last_name' => sanitize($_POST['last_name'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? '')
    ];
    
    // Валидация
    if (empty($data['email']) || empty($data['password']) || 
        empty($data['first_name']) || empty($data['last_name'])) {
        $error = 'Все обязательные поля должны быть заполнены';
    } elseif ($data['password'] !== $data['password_confirmation']) {
        $error = 'Пароли не совпадают';
    } elseif (strlen($data['password']) < 8) {
        $error = 'Пароль должен содержать минимум 8 символов';
    } else {
        unset($data['password_confirmation']);
        $result = $auth->register($data);
        
        if ($result['success']) {
            flash('success', 'Регистрация успешна! Теперь вы можете войти.');
            redirect('/login');
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Регистрация';
$currentPage = 'register';

ob_start();
?>

<div class="auth-container">
    <div class="auth-card">
        <h1 class="auth-title">Регистрация</h1>
        <p class="auth-subtitle">Создайте аккаунт для участия в мероприятиях</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" data-validate>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="first_name">Имя *</label>
                    <input type="text" id="first_name" name="first_name" class="form-control" 
                           value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" 
                           required placeholder="Иван">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="last_name">Фамилия *</label>
                    <input type="text" id="last_name" name="last_name" class="form-control" 
                           value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" 
                           required placeholder="Иванов">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                       required placeholder="your@email.com">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="phone">Телефон</label>
                <input type="tel" id="phone" name="phone" class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                       placeholder="+7 (999) 000-00-00">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Пароль *</label>
                <input type="password" id="password" name="password" class="form-control" 
                       required placeholder="••••••••" minlength="8">
                <small class="text-muted" style="font-size: 0.75rem;">Минимум 8 символов</small>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Подтверждение пароля *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" 
                       class="form-control" required placeholder="••••••••">
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: flex-start; gap: 0.5rem; font-size: 0.875rem; color: var(--gray-600); cursor: pointer;">
                    <input type="checkbox" required style="margin-top: 0.25rem;">
                    <span>Я согласен с <a href="#" target="_blank">условиями обработки персональных данных</a> и <a href="#" target="_blank">правилами платформы</a></span>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block btn-lg">Зарегистрироваться</button>
        </form>
        
        <div class="auth-divider">или</div>
        
        <p class="text-center text-muted">
            Уже есть аккаунт? <a href="/login">Войти</a>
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
