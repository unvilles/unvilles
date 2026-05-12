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
        $error = 'Invalid security token';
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

$pageTitle = 'Login';
include __DIR__ . '/includes/header.php';
?>

<div class="form-container">
    <h2 class="text-center mb-2">Login to Your Account</h2>
    
    <?php if ($error): ?>
        <div class="message message-error"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    
    <form method="POST" data-validate>
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="form-group">
            <label for="username">Username or Email *</label>
            <input type="text" id="username" name="username" required value="<?php echo isset($_POST['username']) ? sanitize($_POST['username']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-secondary" style="width: 100%;">Login</button>
    </form>
    
    <p class="text-center mt-2">Don't have an account? <a href="register.php">Register here</a></p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
