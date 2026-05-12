<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
$error = '';
$success = '';

// Handle ensemble creation/editing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid security token';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'create' || $action === 'edit') {
            $name = sanitize($_POST['name'] ?? '');
            $directorName = sanitize($_POST['director_name'] ?? '');
            $style = sanitize($_POST['style'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            
            if ($action === 'create') {
                $result = createEnsemble($user['id'], $name, $directorName, $style, $description);
                if ($result['success']) {
                    setMessage('success', $result['message']);
                    redirect('ensembles.php');
                } else {
                    $error = $result['message'];
                }
            } else {
                $id = (int)($_POST['id'] ?? 0);
                $result = updateEnsemble($id, $user['id'], $name, $directorName, $style, $description);
                if ($result['success']) {
                    setMessage('success', $result['message']);
                    redirect('ensembles.php');
                } else {
                    $error = $result['message'];
                }
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $result = deleteEnsemble($id, $user['id']);
            if ($result['success']) {
                setMessage('success', $result['message']);
                redirect('ensembles.php');
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Get action and edit data
$action = $_GET['action'] ?? '';
$editEnsemble = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $editEnsemble = getEnsembleById((int)$_GET['id']);
    if (!$editEnsemble || $editEnsemble['user_id'] != $user['id']) {
        redirect('ensembles.php');
    }
}

$ensembles = getUserEnsembles($user['id']);

$pageTitle = 'My Ensembles';
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <div class="main-content">
            <h2 class="mb-2">My Ensembles</h2>
            
            <?php if ($error): ?>
                <div class="message message-error"><?php echo sanitize($error); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'create' || $action === 'edit'): ?>
                <div class="card mb-3">
                    <div class="card-header">
                        <h3><?php echo $action === 'create' ? 'Create New Ensemble' : 'Edit Ensemble'; ?></h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" data-validate>
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <input type="hidden" name="action" value="<?php echo $action; ?>">
                            <?php if ($action === 'edit'): ?>
                                <input type="hidden" name="id" value="<?php echo $editEnsemble['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label for="name">Ensemble Name *</label>
                                <input type="text" id="name" name="name" required value="<?php echo $action === 'edit' ? sanitize($editEnsemble['name']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="director_name">Director Name</label>
                                <input type="text" id="director_name" name="director_name" value="<?php echo $action === 'edit' ? sanitize($editEnsemble['director_name']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="style">Dance Style</label>
                                <select id="style" name="style">
                                    <option value="">Select Style</option>
                                    <option value="Ballet" <?php echo ($action === 'edit' && $editEnsemble['style'] === 'Ballet') ? 'selected' : ''; ?>>Ballet</option>
                                    <option value="Contemporary" <?php echo ($action === 'edit' && $editEnsemble['style'] === 'Contemporary') ? 'selected' : ''; ?>>Contemporary</option>
                                    <option value="Hip Hop" <?php echo ($action === 'edit' && $editEnsemble['style'] === 'Hip Hop') ? 'selected' : ''; ?>>Hip Hop</option>
                                    <option value="Jazz" <?php echo ($action === 'edit' && $editEnsemble['style'] === 'Jazz') ? 'selected' : ''; ?>>Jazz</option>
                                    <option value="Tap" <?php echo ($action === 'edit' && $editEnsemble['style'] === 'Tap') ? 'selected' : ''; ?>>Tap</option>
                                    <option value="Folk" <?php echo ($action === 'edit' && $editEnsemble['style'] === 'Folk') ? 'selected' : ''; ?>>Folk</option>
                                    <option value="Ballroom" <?php echo ($action === 'edit' && $editEnsemble['style'] === 'Ballroom') ? 'selected' : ''; ?>>Ballroom</option>
                                    <option value="Other" <?php echo ($action === 'edit' && $editEnsemble['style'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description"><?php echo $action === 'edit' ? sanitize($editEnsemble['description']) : ''; ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-secondary"><?php echo $action === 'create' ? 'Create' : 'Update'; ?> Ensemble</button>
                            <a href="ensembles.php" class="btn btn-primary">Cancel</a>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($action !== 'create' && $action !== 'edit'): ?>
                <a href="?action=create" class="btn btn-secondary mb-2">+ Create New Ensemble</a>
                
                <?php if (count($ensembles) > 0): ?>
                    <div class="grid grid-2">
                        <?php foreach ($ensembles as $ensemble): ?>
                            <div class="card">
                                <div class="card-header">
                                    <h3><?php echo sanitize($ensemble['name']); ?></h3>
                                </div>
                                <div class="card-body">
                                    <p><strong>Style:</strong> <?php echo sanitize($ensemble['style'] ?: 'Not specified'); ?></p>
                                    <p><strong>Director:</strong> <?php echo sanitize($ensemble['director_name'] ?: 'Not specified'); ?></p>
                                    <p><?php echo sanitize(substr($ensemble['description'], 0, 100)); ?></p>
                                </div>
                                <div class="card-footer">
                                    <a href="?action=edit&id=<?php echo $ensemble['id']; ?>" class="btn btn-secondary">Edit</a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this ensemble?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $ensemble['id']; ?>">
                                        <button type="submit" class="btn btn-primary" style="background: var(--danger);">Delete</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>You haven't created any ensembles yet. Click "Create New Ensemble" to get started!</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
