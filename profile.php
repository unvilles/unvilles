<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
$profile = getUserProfile($user['id']);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid security token';
    } else {
        $fullName = sanitize($_POST['full_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $city = sanitize($_POST['city'] ?? '');
        $country = sanitize($_POST['country'] ?? '');
        
        $result = updateUserProfile($user['id'], $fullName, $phone, $city, $country);
        
        if ($result['success']) {
            $success = $result['message'];
            $profile = getUserProfile($user['id']);
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'My Profile';
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <div class="main-content">
            <h2 class="mb-2">My Profile</h2>
            
            <?php if ($error): ?>
                <div class="message message-error"><?php echo sanitize($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="message message-success"><?php echo sanitize($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" data-validate>
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" value="<?php echo sanitize($user['username']); ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="<?php echo sanitize($user['email']); ?>" disabled>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo sanitize($profile['full_name'] ?? ''); ?>">
                </div>
                
                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone" value="<?php echo sanitize($profile['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" value="<?php echo sanitize($profile['city'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" id="country" name="country" value="<?php echo sanitize($profile['country'] ?? ''); ?>">
                </div>
                
                <button type="submit" class="btn btn-secondary">Update Profile</button>
            </form>
            
            <hr class="mt-3 mb-3">
            
            <h3 class="mb-2">Account Information</h3>
            <p><strong>Role:</strong> <?php echo ucfirst($user['role']); ?></p>
            <p><strong>Member since:</strong> <?php echo date('F d, Y', strtotime($profile['created_at'] ?? 'now')); ?></p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
